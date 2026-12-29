<?php

namespace App\Console\Commands;

use App\Services\MediaDiskResolver;
use App\Services\MediaStorageService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

class SyncMediaOutboxCommand extends Command
{
    protected $signature = 'media:sync-pending';

    protected $description = 'Sinkronisasi berkas media tertunda dari penyimpanan lokal ke RustFS S3';

    /** @var list<int> */
    private const BACKOFF_MINUTES = [1, 2, 5, 15, 30];

    public function handle(MediaStorageService $storage): int
    {
        $freeBytes = @disk_free_space(storage_path('app'));
        if ($freeBytes !== false && $freeBytes < 2 * 1024 ** 3) {
            Log::error('[SyncMediaOutbox] Ruang kosong penyimpanan lokal kurang dari 2 GB.', [
                'free_bytes' => (int) $freeBytes,
            ]);
        }

        // Pulihkan item yang macet pada status processing > 5 menit.
        DB::table('media_storage_outbox')
            ->where('status', 'processing')
            ->where('updated_at', '<', now()->subMinutes(5))
            ->update([
                'status' => 'pending',
                'next_retry_at' => now(),
                'updated_at' => now(),
            ]);

        $startedAt = time();
        for ($i = 0; $i < 50 && (time() - $startedAt) < 45; $i++) {
            $item = $this->claimNext();
            if ($item === null) {
                break;
            }

            if (! $this->syncItem($item, $storage)) {
                break;
            }
        }

        // Bersihkan sisa file lokal untuk baris yang sudah synced.
        $completed = DB::table('media_storage_outbox')
            ->where('status', 'synced')
            ->whereNotNull('local_path')
            ->orderBy('id')
            ->limit(100)
            ->get(['id', 'local_path']);

        foreach ($completed as $row) {
            if ($storage->discardDiskFile(MediaStorageService::pendingDiskName(), (string) $row->local_path)) {
                DB::table('media_storage_outbox')
                    ->where('id', (int) $row->id)
                    ->update([
                        'local_path' => null,
                        'updated_at' => now(),
                    ]);
            }
        }

        return self::SUCCESS;
    }

    private function claimNext(): ?\stdClass
    {
        return DB::transaction(function (): ?\stdClass {
            $row = DB::table('media_storage_outbox')
                ->where('status', 'pending')
                ->where(function ($query): void {
                    $query->whereNull('next_retry_at')
                        ->orWhere('next_retry_at', '<=', now());
                })
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if ($row === null) {
                return null;
            }

            $attempts = (int) $row->attempts + 1;

            DB::table('media_storage_outbox')
                ->where('id', (int) $row->id)
                ->update([
                    'status' => 'processing',
                    'attempts' => $attempts,
                    'updated_at' => now(),
                ]);

            $row->attempts = $attempts;

            return $row;
        });
    }

    private function syncItem(\stdClass $item, MediaStorageService $storage): bool
    {
        $pendingDisk = Storage::disk(MediaStorageService::pendingDiskName());
        $localPath = (string) ($item->local_path ?? '');

        try {
            $bytes = ($localPath !== '' && $pendingDisk->exists($localPath))
                ? $pendingDisk->get($localPath)
                : null;
        } catch (Throwable $e) {
            $this->markStatus((int) $item->id, 'failed', 'Salinan lokal tidak dapat dibaca: '.$e->getMessage());
            Log::error('[SyncMediaOutbox] Gagal membaca salinan lokal pending.', [
                'outbox_id' => $item->id,
                'object_key' => $item->object_key,
                'error' => $e->getMessage(),
            ]);

            return true;
        }

        $checksum = (string) $item->checksum;
        if (! MediaStorageService::matches($bytes, $checksum) || ! is_string($bytes)) {
            if ($bytes === null) {
                $this->markStatus((int) $item->id, 'missing', 'Salinan lokal tidak ditemukan.');
                Log::error('[SyncMediaOutbox] Salinan lokal pending hilang sebelum tersinkron.', [
                    'outbox_id' => $item->id,
                    'object_key' => $item->object_key,
                ]);
            } else {
                $this->markStatus((int) $item->id, 'failed', 'Checksum salinan lokal tidak cocok.');
                Log::error('[SyncMediaOutbox] Checksum SHA-256 salinan lokal tidak cocok.', [
                    'outbox_id' => $item->id,
                    'object_key' => $item->object_key,
                ]);
            }

            return true;
        }

        $targetDisk = (string) $item->target_disk;
        $objectKey = (string) $item->object_key;
        $mimeType = (string) $item->mime_type;

        try {
            $primary = Storage::disk($targetDisk);

            $alreadySynced = false;
            if ($primary->exists($objectKey)) {
                $existing = $primary->get($objectKey);
                if (is_string($existing) && MediaStorageService::matches($existing, $checksum)) {
                    $alreadySynced = true;
                }
            }

            if (! $alreadySynced) {
                $putOptions = MediaDiskResolver::isS3($targetDisk)
                    ? ['ContentType' => $mimeType]
                    : ((string) $item->scope === 'public'
                        ? ['visibility' => 'public', 'mimetype' => $mimeType]
                        : ['visibility' => 'private']);

                if (! $storage->uploadRawToDisk($targetDisk, $objectKey, $bytes, $putOptions)) {
                    throw new \RuntimeException('Upload ke storage tujuan mengembalikan false.');
                }

                $verified = $primary->get($objectKey);
                if (! is_string($verified) || ! MediaStorageService::matches($verified, $checksum)) {
                    throw new \RuntimeException('Verifikasi checksum objek pada storage tujuan gagal.');
                }
            }
        } catch (Throwable $e) {
            $attempts = max(1, (int) $item->attempts);
            $delayMinutes = self::BACKOFF_MINUTES[min($attempts - 1, count(self::BACKOFF_MINUTES) - 1)];

            DB::table('media_storage_outbox')
                ->where('id', (int) $item->id)
                ->update([
                    'status' => 'pending',
                    'last_error' => 'Pengiriman ke RustFS belum terverifikasi: '.$e->getMessage(),
                    'next_retry_at' => now()->addMinutes($delayMinutes),
                    'updated_at' => now(),
                ]);

            Log::warning('[SyncMediaOutbox] Sinkronisasi tertunda karena storage belum pulih.', [
                'outbox_id' => $item->id,
                'object_key' => $objectKey,
                'next_retry_minutes' => $delayMinutes,
                'error' => $e->getMessage(),
            ]);

            return false;
        }

        $discarded = $storage->discardDiskFile(MediaStorageService::pendingDiskName(), $localPath);

        DB::table('media_storage_outbox')
            ->where('id', (int) $item->id)
            ->update([
                'status' => 'synced',
                'local_path' => $discarded ? null : $localPath,
                'last_error' => null,
                'next_retry_at' => null,
                'synced_at' => now(),
                'updated_at' => now(),
            ]);

        return true;
    }

    private function markStatus(int $id, string $status, string $error): void
    {
        DB::table('media_storage_outbox')
            ->where('id', $id)
            ->update([
                'status' => $status,
                'last_error' => $error,
                'next_retry_at' => null,
                'updated_at' => now(),
            ]);
    }
}
