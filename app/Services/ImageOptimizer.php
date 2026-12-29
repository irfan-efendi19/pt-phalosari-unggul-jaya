<?php

namespace App\Services;

use App\Exceptions\ImageOptimizationException;
use finfo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Imagick;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\EncodedImageInterface;
use Throwable;

class ImageOptimizer
{
    /**
     * Validate, auto-orient, strip EXIF/GPS metadata, scale down, compress to WebP,
     * and store only the resulting WebP image with a unique filename.
     *
     * @param  array<int, string>|null  $allowedMimes
     *
     * @throws ImageOptimizationException
     */
    public function store(
        UploadedFile $file,
        string $directory,
        ?string $disk = null,
        ?int $maxWidth = null,
        ?int $quality = null,
        ?int $maxUploadKb = null,
        ?array $allowedMimes = null,
    ): string {
        $targetDisk = MediaDiskResolver::publicDisk($disk);
        $targetMaxWidth = max(1, $maxWidth ?? (int) config('image.max_width', 1920));
        $targetQuality = max(1, min(100, $quality ?? (int) config('image.webp_quality', 80)));

        $path = null;

        try {
            $realPath = $this->validateUpload($file, $maxUploadKb, $allowedMimes);
            $mimeType = $this->detectMimeType($realPath);

            $manager = $this->resolveManager();
            $image = $manager->read($realPath);

            if ($mimeType === 'image/gif' && $image->isAnimated()) {
                throw new ImageOptimizationException(
                    'GIF animasi tidak didukung. Unggah gambar statis (JPG, PNG, GIF statis, BMP, atau WebP).'
                );
            }

            if ($image->width() > $targetMaxWidth) {
                $image->scaleDown(width: $targetMaxWidth);
            }

            $this->stripMetadata($image);

            /** @var EncodedImageInterface $encoded */
            $encoded = $image->toWebp($targetQuality);

            $filename = sprintf('%s-%d.webp', Str::uuid()->toString(), now()->timestamp);
            $trimmedDirectory = trim($directory, '/');
            $path = $trimmedDirectory !== '' ? $trimmedDirectory.'/'.$filename : $filename;

            $putOptions = MediaDiskResolver::isS3($targetDisk)
                ? ['ContentType' => 'image/webp']
                : [
                    'visibility' => 'public',
                    'mimetype' => 'image/webp',
                ];

            $stored = Storage::disk($targetDisk)->put($path, (string) $encoded, $putOptions);

            if (! $stored) {
                throw new ImageOptimizationException('Gagal menyimpan gambar WebP ke storage.');
            }

            return $path;
        } catch (ImageOptimizationException $exception) {
            $this->cleanupOnFailure($targetDisk, $path);
            $this->logFailure($file, $exception);

            throw $exception;
        } catch (Throwable $exception) {
            $this->cleanupOnFailure($targetDisk, $path);
            $this->logFailure($file, $exception);

            throw new ImageOptimizationException(
                'Gagal memproses gambar. Pastikan file gambar valid dan tidak rusak.',
                0,
                $exception
            );
        }
    }

    /**
     * Validate an uploaded image, crop/cover it to exact 16:9 dimensions (default 600×338 px),
     * strip metadata, encode to WebP, and store with a unique filename.
     *
     * @param  array<int, string>|null  $allowedMimes
     *
     * @throws ImageOptimizationException
     */
    public function storeThumbnailFromUpload(
        UploadedFile $file,
        string $directory,
        ?string $disk = null,
        int $width = 600,
        int $height = 338,
        ?int $quality = null,
        ?int $maxUploadKb = 2048,
        ?array $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'],
    ): string {
        $targetDisk = MediaDiskResolver::publicDisk($disk);
        $targetQuality = max(1, min(100, $quality ?? (int) config('image.webp_quality', 80)));

        $path = null;

        try {
            $realPath = $this->validateUpload($file, $maxUploadKb, $allowedMimes);

            $manager = $this->resolveManager();
            $image = $manager->read($realPath);
            $image->cover(max(1, $width), max(1, $height));
            $this->stripMetadata($image);

            /** @var EncodedImageInterface $encoded */
            $encoded = $image->toWebp($targetQuality);

            $filename = sprintf('%s-%d.webp', Str::uuid()->toString(), now()->timestamp);
            $trimmedDirectory = trim($directory, '/');
            $path = $trimmedDirectory !== '' ? $trimmedDirectory.'/'.$filename : $filename;

            $putOptions = MediaDiskResolver::isS3($targetDisk)
                ? ['ContentType' => 'image/webp']
                : [
                    'visibility' => 'public',
                    'mimetype' => 'image/webp',
                ];

            $stored = Storage::disk($targetDisk)->put($path, (string) $encoded, $putOptions);

            if (! $stored) {
                throw new ImageOptimizationException('Gagal menyimpan thumbnail WebP ke storage.');
            }

            return $path;
        } catch (ImageOptimizationException $exception) {
            $this->cleanupOnFailure($targetDisk, $path);
            $this->logFailure($file, $exception);

            throw $exception;
        } catch (Throwable $exception) {
            $this->cleanupOnFailure($targetDisk, $path);
            $this->logFailure($file, $exception);

            throw new ImageOptimizationException(
                'Gagal memproses thumbnail. Pastikan file gambar valid dan tidak rusak.',
                0,
                $exception
            );
        }
    }

    /**
     * Generate a 16:9 WebP thumbnail from an already stored image on the public disk.
     */
    public function storeThumbnailFromStoredImage(
        string $sourcePath,
        string $directory,
        ?string $disk = null,
        int $width = 600,
        int $height = 338,
        ?int $quality = null,
    ): ?string {
        $targetDisk = MediaDiskResolver::publicDisk($disk);
        $storage = Storage::disk($targetDisk);

        if (! $storage->exists($sourcePath)) {
            return null;
        }

        $bytes = $storage->get($sourcePath);
        if (! is_string($bytes) || $bytes === '') {
            return null;
        }

        $targetQuality = max(1, min(100, $quality ?? (int) config('image.webp_quality', 80)));
        $path = null;

        try {
            $manager = $this->resolveManager();
            $image = $manager->read($bytes);
            $image->cover(max(1, $width), max(1, $height));
            $this->stripMetadata($image);

            /** @var EncodedImageInterface $encoded */
            $encoded = $image->toWebp($targetQuality);

            $filename = sprintf('%s-%d.webp', Str::uuid()->toString(), now()->timestamp);
            $trimmedDirectory = trim($directory, '/');
            $path = $trimmedDirectory !== '' ? $trimmedDirectory.'/'.$filename : $filename;

            $putOptions = MediaDiskResolver::isS3($targetDisk)
                ? ['ContentType' => 'image/webp']
                : [
                    'visibility' => 'public',
                    'mimetype' => 'image/webp',
                ];

            $stored = $storage->put($path, (string) $encoded, $putOptions);

            return $stored ? $path : null;
        } catch (Throwable $exception) {
            $this->cleanupOnFailure($targetDisk, $path);
            Log::error('Automatic article thumbnail generation failed', [
                'source_path' => $sourcePath,
                'error' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Check whether the uploaded file has a verified image MIME type supported for WebP conversion.
     */
    public function isAllowedImage(UploadedFile $file): bool
    {
        $realPath = $file->getRealPath();

        if ($realPath === false || ! is_file($realPath) || ! is_readable($realPath)) {
            return false;
        }

        $mimeType = $this->detectMimeType($realPath);

        /** @var array<int, string> $allowedMimes */
        $allowedMimes = config('image.allowed_mimes', []);

        return in_array($mimeType, $allowedMimes, true);
    }

    /**
     * Detect the actual MIME type from file contents rather than relying on file extensions.
     */
    public function detectMimeType(string $filePath): string
    {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detected = $finfo->file($filePath);

        return is_string($detected) ? strtolower(trim($detected)) : '';
    }

    /**
     * Check server capabilities for WebP conversion (useful for deploy/health checks).
     *
     * @return array{driver: string|null, webp: bool, imagick: bool, gd: bool, exif: bool}
     */
    public function checkServerSupport(): array
    {
        $imagickWebp = $this->supportsImagickWebp();
        $gdWebp = $this->supportsGdWebp();
        $driver = null;

        $configured = strtolower((string) config('image.driver', 'auto'));

        if ($configured === 'imagick' && $imagickWebp) {
            $driver = 'imagick';
        } elseif ($configured === 'gd' && $gdWebp) {
            $driver = 'gd';
        } elseif ($configured === 'auto') {
            $driver = $imagickWebp ? 'imagick' : ($gdWebp ? 'gd' : null);
        }

        return [
            'driver' => $driver,
            'webp' => $driver !== null,
            'imagick' => $imagickWebp,
            'gd' => $gdWebp,
            'exif' => extension_loaded('exif'),
        ];
    }

    /**
     * Validate file readability, maximum upload size, and real MIME type.
     *
     * @param  array<int, string>|null  $allowedMimesOverride
     *
     * @throws ImageOptimizationException
     */
    protected function validateUpload(
        UploadedFile $file,
        ?int $maxUploadKbOverride = null,
        ?array $allowedMimesOverride = null,
    ): string {
        $realPath = $file->getRealPath();

        if ($realPath === false || ! is_file($realPath) || ! is_readable($realPath)) {
            throw new ImageOptimizationException('File yang diunggah tidak dapat dibaca.');
        }

        $fileSize = filesize($realPath);

        if ($fileSize === false || $fileSize === 0) {
            throw new ImageOptimizationException('File gambar kosong atau tidak valid.');
        }

        $maxKb = max(1, $maxUploadKbOverride ?? (int) config('image.max_upload_kb', 10240));
        $maxBytes = $maxKb * 1024;

        if ($fileSize > $maxBytes) {
            $maxMb = round($maxKb / 1024, 1);

            throw new ImageOptimizationException("Ukuran gambar melebihi batas maksimum ({$maxMb} MB).");
        }

        $mimeType = $this->detectMimeType($realPath);

        /** @var array<int, string> $allowedMimes */
        $allowedMimes = $allowedMimesOverride ?? config('image.allowed_mimes', []);

        if (! in_array($mimeType, $allowedMimes, true)) {
            throw new ImageOptimizationException(
                $allowedMimesOverride !== null
                    ? 'Format file tidak didukung. Gunakan JPG, PNG, atau WebP.'
                    : 'Format file tidak didukung. Gunakan JPG, PNG, GIF statis, BMP, atau WebP.'
            );
        }

        return $realPath;
    }

    /**
     * Resolve Intervention Image manager using Imagick when available, falling back to GD.
     *
     * @throws ImageOptimizationException
     */
    protected function resolveManager(): ImageManager
    {
        $configured = strtolower((string) config('image.driver', 'auto'));

        if ($configured === 'imagick') {
            if (! $this->supportsImagickWebp()) {
                throw new ImageOptimizationException(
                    'Driver Imagick dengan dukungan WebP tidak tersedia di server.'
                );
            }

            return ImageManager::imagick();
        }

        if ($configured === 'gd') {
            if (! $this->supportsGdWebp()) {
                throw new ImageOptimizationException(
                    'Driver GD dengan dukungan WebP tidak tersedia di server.'
                );
            }

            return ImageManager::gd();
        }

        if ($this->supportsImagickWebp()) {
            return ImageManager::imagick();
        }

        if ($this->supportsGdWebp()) {
            return ImageManager::gd();
        }

        throw new ImageOptimizationException(
            'Server tidak mendukung konversi WebP. Pastikan ekstensi Imagick atau GD dengan dukungan WebP aktif.'
        );
    }

    /**
     * Strip EXIF/GPS/IPTC/XMP metadata from Imagick images before encoding.
     * GD strips all metadata automatically when encoding to WebP.
     */
    protected function stripMetadata(object $image): void
    {
        if (! method_exists($image, 'core')) {
            return;
        }

        $native = $image->core()->native();

        if (class_exists(Imagick::class) && $native instanceof Imagick) {
            $native->stripImage();
        }
    }

    protected function supportsImagickWebp(): bool
    {
        if (! extension_loaded('imagick') || ! class_exists(Imagick::class)) {
            return false;
        }

        try {
            $formats = Imagick::queryFormats('WEBP');

            return ! empty($formats);
        } catch (Throwable) {
            return false;
        }
    }

    protected function supportsGdWebp(): bool
    {
        if (! extension_loaded('gd') || ! function_exists('gd_info')) {
            return false;
        }

        $info = gd_info();

        return (bool) ($info['WebP Support'] ?? false);
    }

    protected function cleanupOnFailure(string $disk, ?string $path): void
    {
        if ($path === null) {
            return;
        }

        try {
            $storage = Storage::disk($disk);

            if ($storage->exists($path)) {
                $storage->delete($path);
            }
        } catch (Throwable) {
            // Do not mask the primary optimization exception.
        }
    }

    protected function logFailure(UploadedFile $file, Throwable $exception): void
    {
        $user = Auth::user();

        Log::error('Image WebP optimization failed', [
            'user_id' => $user?->getAuthIdentifier(),
            'user_email' => $user !== null ? data_get($user, 'email') : null,
            'original_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'size_bytes' => $file->getSize(),
            'error' => $exception->getMessage(),
        ]);
    }
}
