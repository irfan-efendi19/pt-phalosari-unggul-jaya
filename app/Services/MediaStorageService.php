<?php

namespace App\Services;

use App\Http\Controllers\PublicMediaController;
use Aws\S3\Exception\S3Exception;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use League\Flysystem\UnableToReadFile;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

/**
 * Layanan penyimpanan dan penayangan media terpusat yang tahan gangguan
 * (Write-through RustFS S3 + fallback lokal terverifikasi SHA-256 + layered read fallback).
 */
class MediaStorageService
{
    /** @var array<string, string> */
    private const MIME_MAP = [
        'webp' => 'image/webp',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'bmp' => 'image/bmp',
        'pdf' => 'application/pdf',
    ];

    /** @var list<string> */
    private const IMAGE_EXTENSIONS = [
        'webp',
        'jpg',
        'jpeg',
        'png',
        'gif',
        'bmp',
    ];

    public static function pendingDiskName(): string
    {
        return (string) config('filesystems.media_pending_disk', 'media_pending');
    }

    public static function isSafePath(?string $path): bool
    {
        if (! is_string($path)) {
            return false;
        }

        $trimmed = trim($path);
        if ($trimmed === '' || str_contains($trimmed, "\0") || str_contains($trimmed, '\\')) {
            return false;
        }

        return ! in_array('..', explode('/', $trimmed), true);
    }

    public static function matches(?string $bytes, string $checksum): bool
    {
        return $bytes !== null && hash('sha256', $bytes) === $checksum;
    }

    public static function mimeTypeForPath(string $path): string
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return self::MIME_MAP[$ext] ?? 'application/octet-stream';
    }

    public static function isImageExtension(string $path): bool
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return in_array($ext, self::IMAGE_EXTENSIONS, true);
    }

    /**
     * Resolve URL publik media yang S3-aware tanpa memicu N+1 S3 HeadObject pada daftar produk/artikel.
     */
    public function publicUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        $trimmed = trim((string) $path);
        if (Str::startsWith($trimmed, ['http://', 'https://'])) {
            return $trimmed;
        }

        $normalized = ltrim($trimmed, '/');

        if (Str::startsWith($normalized, 'images/')) {
            return file_exists(public_path($normalized))
                ? asset($normalized)
                : null;
        }

        if (Str::startsWith($normalized, 'storage/')) {
            $normalized = Str::after($normalized, 'storage/');
        }

        $safePublicPath = PublicMediaController::normalizePublicPath($normalized);
        if ($safePublicPath === null) {
            return null;
        }

        $publicDisk = MediaDiskResolver::publicDisk();

        if (MediaDiskResolver::isS3($publicDisk)) {
            return url('/storage/'.$safePublicPath);
        }

        if (file_exists(public_path('storage/'.$safePublicPath)) || $this->exists($safePublicPath, $publicDisk, 'public')) {
            return url('/storage/'.$safePublicPath);
        }

        return null;
    }

    /**
     * Simpan byte berkas ke target disk (write-through ke RustFS S3).
     * Bila target adalah S3 dan RustFS sedang gangguan, simpan salinan terverifikasi SHA-256
     * ke disk lokal privat `media_pending` + catat antrean di `media_storage_outbox`.
     */
    public function storeBytes(
        string $bytes,
        string $objectKey,
        string $targetDisk,
        string $mimeType,
        string $scope = 'public',
    ): bool {
        if (! self::isSafePath($objectKey)) {
            return false;
        }

        $cleanKey = ltrim(trim($objectKey), '/');
        $isS3 = MediaDiskResolver::isS3($targetDisk);

        $putOptions = $isS3
            ? ['ContentType' => $mimeType]
            : ($scope === 'public'
                ? ['visibility' => 'public', 'mimetype' => $mimeType]
                : ['visibility' => 'private']);

        if ($this->uploadRawToDisk($targetDisk, $cleanKey, $bytes, $putOptions)) {
            $this->supersedePendingForKeySafely($cleanKey);

            return true;
        }

        if (! $isS3) {
            return false;
        }

        $ext = strtolower(pathinfo($cleanKey, PATHINFO_EXTENSION) ?: 'bin');
        $localFilename = Str::uuid()->toString().'.'.$ext;
        $checksum = hash('sha256', $bytes);
        $fileSize = strlen($bytes);

        try {
            $pendingDisk = Storage::disk(self::pendingDiskName());
            if (! $pendingDisk->put($localFilename, $bytes) || ! self::matches($pendingDisk->get($localFilename), $checksum)) {
                throw new \RuntimeException('Verifikasi checksum salinan lokal gagal.');
            }
        } catch (Throwable $e) {
            $this->discardDiskFile(self::pendingDiskName(), $localFilename);
            Log::error('[MediaStorageService] Gagal menyimpan media ke RustFS maupun disk lokal pending.', [
                'key' => $cleanKey,
                'scope' => $scope,
                'error' => $e->getMessage(),
            ]);

            return false;
        }

        try {
            $this->supersedePendingForKey($cleanKey);

            $now = now();
            DB::table('media_storage_outbox')->insert([
                'target_disk' => $targetDisk,
                'scope' => $scope,
                'object_key' => $cleanKey,
                'local_path' => $localFilename,
                'checksum' => $checksum,
                'mime_type' => $mimeType,
                'file_size' => $fileSize,
                'status' => 'pending',
                'attempts' => 1,
                'last_error' => 'RustFS belum menerima berkas. Salinan lokal sementara tersedia.',
                'next_retry_at' => $now->copy()->addMinute(),
                'synced_at' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            Log::warning('[MediaStorageService] RustFS tidak tersedia; berkas disimpan ke antrean lokal media_pending.', [
                'key' => $cleanKey,
                'scope' => $scope,
                'local_path' => $localFilename,
            ]);

            return true;
        } catch (Throwable $e) {
            $this->discardDiskFile(self::pendingDiskName(), $localFilename);
            Log::error('[MediaStorageService] Gagal mencatat antrean media_storage_outbox.', [
                'key' => $cleanKey,
                'scope' => $scope,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Unggah langsung ke disk tertentu dengan penanganan exception aman.
     *
     * @param  array<string, mixed>  $options
     */
    public function uploadRawToDisk(string $disk, string $key, string $bytes, array $options = []): bool
    {
        $cleanKey = ltrim($key, '/');

        try {
            return (bool) Storage::disk($disk)->put($cleanKey, $bytes, $options);
        } catch (Throwable $e) {
            Log::warning('[MediaStorageService] Gagal unggah ke disk penyimpanan.', [
                'disk' => $disk,
                'key' => $cleanKey,
                'exception' => $e::class,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    /**
     * Tayangkan media publik via /storage/{path} dengan fallback berantai 4 lapis:
     * 1. Salinan lokal media_pending (terverifikasi SHA-256, no-store)
     * 2. Stream langsung dari primary disk (1 request GetObject, ETag/304)
     * 3. Fallback read-only disk lokal `public` (dengan batas realpath)
     * 4. Fallback aman: SVG placeholder non-cacheable (gambar saat outage) / 503 (PDF saat outage) / 404 (NoSuchKey).
     */
    public function servePublic(Request $request, string $normalizedPath): Response
    {
        // Layer 1: Salinan lokal pending outbox (terverifikasi SHA-256)
        $pending = $this->readPendingOutbox($normalizedPath);
        if ($pending !== null) {
            return response($pending['bytes'], 200, [
                'Content-Type' => $pending['mime_type'],
                'Content-Length' => (string) strlen($pending['bytes']),
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        // Layer 2: Stream langsung dari primary disk (RustFS S3 atau public lokal)
        $primaryDiskName = MediaDiskResolver::publicDisk();
        $primaryDisk = Storage::disk($primaryDiskName);
        $streamResult = $this->openStreamSafely($primaryDisk, $normalizedPath);
        $storageUnavailable = $streamResult['unavailable'];

        if (is_resource($streamResult['stream'])) {
            $stream = $streamResult['stream'];
            $etag = '"'.sha1($normalizedPath).'"';
            $ifNoneMatch = trim((string) $request->header('If-None-Match', ''));

            if ($ifNoneMatch === $etag || $ifNoneMatch === 'W/'.$etag) {
                fclose($stream);

                return response('', 304, [
                    'ETag' => $etag,
                    'Cache-Control' => 'public, max-age=604800',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }

            return new StreamedResponse(function () use ($stream): void {
                try {
                    fpassthru($stream);
                } finally {
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                }
            }, 200, [
                'Content-Type' => self::mimeTypeForPath($normalizedPath),
                'ETag' => $etag,
                'Cache-Control' => 'public, max-age=604800',
                'X-Content-Type-Options' => 'nosniff',
            ]);
        }

        // Layer 3: Fallback read-only disk lokal `public` saat primary disk adalah S3
        if (MediaDiskResolver::isS3($primaryDiskName)) {
            $localFile = $this->resolveLegacyLocalFile($normalizedPath, 'public');
            if ($localFile !== null) {
                $etag = '"'.sha1($normalizedPath.':'.filemtime($localFile)).'"';
                $ifNoneMatch = trim((string) $request->header('If-None-Match', ''));

                if ($ifNoneMatch === $etag || $ifNoneMatch === 'W/'.$etag) {
                    return response('', 304, [
                        'ETag' => $etag,
                        'Cache-Control' => 'public, max-age=604800',
                        'X-Content-Type-Options' => 'nosniff',
                    ]);
                }

                return response()->file($localFile, [
                    'Content-Type' => self::mimeTypeForPath($normalizedPath),
                    'ETag' => $etag,
                    'Cache-Control' => 'public, max-age=604800',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }
        }

        // Layer 4: Fallback aman saat storage gangguan vs berkas benar-benar tidak ada
        if ($storageUnavailable) {
            if (self::isImageExtension($normalizedPath)) {
                return self::placeholderImageResponse();
            }

            abort(503, 'Layanan penyimpanan berkas sedang mengalami gangguan sementara.');
        }

        abort(404);
    }

    /**
     * Baca konten byte berkas dengan fallback berantai: media_pending -> primary disk -> disk lokal legacy.
     */
    public function readBytes(string $objectKey, string $targetDisk, string $scope = 'public'): ?string
    {
        if (! self::isSafePath($objectKey)) {
            return null;
        }

        $cleanKey = ltrim(trim($objectKey), '/');

        $pending = $this->readPendingOutbox($cleanKey);
        if ($pending !== null) {
            return $pending['bytes'];
        }

        try {
            $bytes = Storage::disk($targetDisk)->get($cleanKey);
            if (is_string($bytes) && $bytes !== '') {
                return $bytes;
            }
        } catch (Throwable $e) {
            Log::warning('[MediaStorageService] Gagal membaca berkas dari primary disk.', [
                'disk' => $targetDisk,
                'key' => $cleanKey,
                'error' => $e->getMessage(),
            ]);
        }

        if (MediaDiskResolver::isS3($targetDisk)) {
            $localFile = $this->resolveLegacyLocalFile($cleanKey, $scope);
            if ($localFile !== null) {
                $localBytes = file_get_contents($localFile);
                if (is_string($localBytes) && $localBytes !== '') {
                    return $localBytes;
                }
            }
        }

        return null;
    }

    /**
     * Cek keberadaan berkas secara aman melintasi media_pending -> primary disk -> fallback lokal.
     */
    public function exists(string $objectKey, string $targetDisk, string $scope = 'public'): bool
    {
        if (! self::isSafePath($objectKey)) {
            return false;
        }

        $cleanKey = ltrim(trim($objectKey), '/');

        $pendingRow = $this->findLatestLocalOutbox($cleanKey);
        if ($pendingRow !== null && ! empty($pendingRow->local_path)) {
            try {
                if (Storage::disk(self::pendingDiskName())->exists((string) $pendingRow->local_path)) {
                    return true;
                }
            } catch (Throwable) {
                // Lanjut cek primary disk.
            }
        }

        try {
            if (Storage::disk($targetDisk)->exists($cleanKey)) {
                return true;
            }
        } catch (Throwable $e) {
            Log::warning('[MediaStorageService] Gagal mengecek keberadaan berkas pada primary disk.', [
                'disk' => $targetDisk,
                'key' => $cleanKey,
                'error' => $e->getMessage(),
            ]);
        }

        if (MediaDiskResolver::isS3($targetDisk)) {
            $fallbackDisk = $scope === 'public' ? 'public' : 'local';

            try {
                if (Storage::disk($fallbackDisk)->exists($cleanKey)) {
                    return true;
                }
            } catch (Throwable) {
                return false;
            }
        }

        return false;
    }

    /**
     * Unduh berkas (katalog PDF atau CV privat) dengan fallback berantai.
     * Mempertahankan BinaryFileResponse pada disk lokal demi kompatibilitas kontrak respons & pengujian.
     *
     * @param  array<string, string>  $headers
     */
    public function download(
        string $objectKey,
        string $targetDisk,
        ?string $downloadName = null,
        array $headers = [],
        string $scope = 'public',
    ): ?Response {
        if (! self::isSafePath($objectKey)) {
            return null;
        }

        $cleanKey = ltrim(trim($objectKey), '/');
        $filename = ($downloadName !== null && $downloadName !== '') ? $downloadName : basename($cleanKey);

        // Layer 1: Salinan lokal pending outbox
        $pending = $this->readPendingOutbox($cleanKey);
        if ($pending !== null) {
            $responseHeaders = array_merge([
                'Content-Type' => $pending['mime_type'],
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ], $headers, [
                'Content-Disposition' => self::buildAttachmentDisposition($filename),
            ]);

            return response($pending['bytes'], 200, $responseHeaders);
        }

        // Layer 2: Primary disk
        $isS3 = MediaDiskResolver::isS3($targetDisk);
        $disk = Storage::disk($targetDisk);

        if (! $isS3) {
            try {
                if ($disk->exists($cleanKey)) {
                    return response()->download($disk->path($cleanKey), $filename, $headers);
                }
            } catch (Throwable $e) {
                Log::warning('[MediaStorageService] Gagal menyiapkan unduhan lokal.', [
                    'disk' => $targetDisk,
                    'key' => $cleanKey,
                    'error' => $e->getMessage(),
                ]);
            }

            return null;
        }

        $streamResult = $this->openStreamSafely($disk, $cleanKey);
        if (is_resource($streamResult['stream'])) {
            $stream = $streamResult['stream'];
            $responseHeaders = array_merge([
                'Content-Type' => self::mimeTypeForPath($cleanKey),
                'X-Content-Type-Options' => 'nosniff',
            ], $headers, [
                'Content-Disposition' => self::buildAttachmentDisposition($filename),
            ]);

            return new StreamedResponse(function () use ($stream): void {
                try {
                    fpassthru($stream);
                } finally {
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                }
            }, 200, $responseHeaders);
        }

        // Layer 3: Fallback disk lokal legacy saat primary adalah S3
        $localFile = $this->resolveLegacyLocalFile($cleanKey, $scope);
        if ($localFile !== null) {
            return response()->download($localFile, $filename, $headers);
        }

        return null;
    }

    /**
     * Hapus berkas dari antrean lokal, primary disk, dan fallback lokal secara aman (tanpa throw 500).
     */
    public function delete(?string $objectKey, ?string $targetDisk = null, string $scope = 'public'): void
    {
        if (! self::isSafePath($objectKey)) {
            return;
        }

        $cleanKey = ltrim(trim((string) $objectKey), '/');
        $this->supersedePendingForKeySafely($cleanKey);

        $diskName = $targetDisk ?? ($scope === 'public' ? MediaDiskResolver::publicDisk() : MediaDiskResolver::cvDisk());
        $this->discardDiskFile($diskName, $cleanKey);

        if (MediaDiskResolver::isS3($diskName)) {
            $fallbackDisk = $scope === 'public' ? 'public' : 'local';
            $this->discardDiskFile($fallbackDisk, $cleanKey);
        }
    }

    /**
     * Hapus satu berkas pada disk tertentu secara aman tanpa melempar exception.
     */
    public function discardDiskFile(string $diskName, string $path): bool
    {
        try {
            $disk = Storage::disk($diskName);
            if ($disk->exists($path)) {
                return (bool) $disk->delete($path);
            }

            return true;
        } catch (Throwable $e) {
            Log::warning('[MediaStorageService] Gagal menghapus berkas pada disk.', [
                'disk' => $diskName,
                'path' => $path,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }

    public static function placeholderImageResponse(): Response
    {
        $svg = <<<'SVG'
<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300">
  <rect width="400" height="300" fill="#f1f5f9"/>
  <rect x="145" y="95" width="110" height="80" rx="10" fill="#cbd5e1"/>
  <circle cx="176" cy="124" r="10" fill="#f8fafc"/>
  <path d="M155 165 L186 135 L208 156 L224 142 L245 165 Z" fill="#94a3b8"/>
  <text x="200" y="210" font-family="sans-serif" font-size="13" fill="#64748b" text-anchor="middle">Media Sedang Tidak Tersedia</text>
</svg>
SVG;

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private static function buildAttachmentDisposition(string $filename): string
    {
        $asciiFallback = preg_replace('/[^\x20-\x7E]/', '_', $filename) ?: 'berkas';
        $asciiFallback = str_replace(['"', '\\', '/', '%'], '_', $asciiFallback);

        return HeaderUtils::makeDisposition(HeaderUtils::DISPOSITION_ATTACHMENT, $filename, $asciiFallback);
    }

    /**
     * @return array{stream: resource|null, unavailable: bool}
     */
    private function openStreamSafely(Filesystem $disk, string $path): array
    {
        try {
            if ($disk instanceof FilesystemAdapter) {
                $isS3Driver = ($disk->getConfig()['driver'] ?? null) === 's3';
                if (! $isS3Driver && ! $disk->exists($path)) {
                    return ['stream' => null, 'unavailable' => false];
                }

                try {
                    $stream = $disk->getDriver()->readStream($path);

                    return ['stream' => is_resource($stream) ? $stream : null, 'unavailable' => false];
                } catch (UnableToReadFile $e) {
                    if ($this->isNotFoundException($e)) {
                        return ['stream' => null, 'unavailable' => false];
                    }

                    Log::warning('[MediaStorageService] Primary storage mengalami gangguan saat membaca berkas.', [
                        'path' => $path,
                        'error' => $e->getMessage(),
                    ]);

                    return ['stream' => null, 'unavailable' => true];
                }
            }

            $stream = $disk->readStream($path);

            return ['stream' => is_resource($stream) ? $stream : null, 'unavailable' => false];
        } catch (Throwable $e) {
            if ($this->isNotFoundException($e)) {
                return ['stream' => null, 'unavailable' => false];
            }

            Log::warning('[MediaStorageService] Exception saat membaca berkas dari primary storage.', [
                'path' => $path,
                'exception' => $e::class,
                'error' => $e->getMessage(),
            ]);

            return ['stream' => null, 'unavailable' => true];
        }
    }

    private function isNotFoundException(Throwable $e): bool
    {
        $cursor = $e;
        while ($cursor !== null) {
            if ($cursor instanceof S3Exception) {
                $awsCode = $cursor->getAwsErrorCode();
                $statusCode = $cursor->getStatusCode();
                if (in_array($awsCode, ['NoSuchKey', 'NotFound'], true) || $statusCode === 404) {
                    return true;
                }

                return false;
            }

            $msg = strtolower($cursor->getMessage());
            if (
                str_contains($msg, 'no such file or directory')
                || str_contains($msg, 'file does not exist')
                || str_contains($msg, 'nosuchkey')
                || str_contains($msg, '404 not found')
            ) {
                return true;
            }

            $cursor = $cursor->getPrevious();
        }

        return false;
    }

    /**
     * @return array{bytes: string, mime_type: string}|null
     */
    private function readPendingOutbox(string $objectKey): ?array
    {
        $row = $this->findLatestLocalOutbox($objectKey);
        if ($row === null || empty($row->local_path)) {
            return null;
        }

        try {
            $bytes = Storage::disk(self::pendingDiskName())->get((string) $row->local_path);
            if (! self::matches($bytes, (string) $row->checksum) || ! is_string($bytes)) {
                return null;
            }

            $mime = is_string($row->mime_type) && $row->mime_type !== ''
                ? $row->mime_type
                : self::mimeTypeForPath($objectKey);

            return [
                'bytes' => $bytes,
                'mime_type' => $mime,
            ];
        } catch (Throwable) {
            // Worker dapat menghapus salinan lokal tepat di antara lookup dan pembacaan; lanjut ke S3.
            return null;
        }
    }

    private function findLatestLocalOutbox(string $objectKey): ?\stdClass
    {
        try {
            return DB::table('media_storage_outbox')
                ->where('object_key', $objectKey)
                ->whereNotNull('local_path')
                ->orderByDesc('id')
                ->first(['id', 'local_path', 'checksum', 'mime_type', 'status']);
        } catch (Throwable) {
            return null;
        }
    }

    private function supersedePendingForKeySafely(string $objectKey): void
    {
        try {
            $this->supersedePendingForKey($objectKey);
        } catch (Throwable $e) {
            Log::warning('[MediaStorageService] Gagal membersihkan antrean outbox lama.', [
                'key' => $objectKey,
                'error' => $e->getMessage(),
            ]);
        }
    }

    private function supersedePendingForKey(string $objectKey): void
    {
        $staleRows = DB::table('media_storage_outbox')
            ->where('object_key', $objectKey)
            ->where(function ($query): void {
                $query->whereNotNull('local_path')
                    ->orWhereIn('status', ['pending', 'failed']);
            })
            ->get(['id', 'local_path', 'status']);

        foreach ($staleRows as $row) {
            if (! empty($row->local_path)) {
                $this->discardDiskFile(self::pendingDiskName(), (string) $row->local_path);
            }

            if (in_array($row->status, ['pending', 'failed'], true)) {
                DB::table('media_storage_outbox')->where('id', (int) $row->id)->delete();
            } elseif (! empty($row->local_path)) {
                DB::table('media_storage_outbox')->where('id', (int) $row->id)->update([
                    'local_path' => null,
                    'updated_at' => now(),
                ]);
            }
        }
    }

    private function resolveLegacyLocalFile(string $cleanKey, string $scope): ?string
    {
        $baseDir = realpath(storage_path($scope === 'public' ? 'app/public' : 'app/private'));
        if ($baseDir === false) {
            return null;
        }

        $candidate = storage_path(($scope === 'public' ? 'app/public/' : 'app/private/').$cleanKey);
        $real = realpath($candidate);

        if ($real === false || ! str_starts_with($real, $baseDir.DIRECTORY_SEPARATOR) || ! is_file($real)) {
            return null;
        }

        return $real;
    }
}
