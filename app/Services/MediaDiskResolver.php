<?php

namespace App\Services;

class MediaDiskResolver
{
    /**
     * Resolve disk untuk media publik (gambar WebP & dokumen sertifikasi).
     * Fallback aman ke disk 'public' jika 's3' dipilih tetapi bucket/endpoint belum dikonfigurasi.
     */
    public static function publicDisk(?string $override = null): string
    {
        $disk = $override ?? (string) config('image.disk', 'public');

        if ($disk === 's3' && ! self::hasS3Configuration()) {
            return 'public';
        }

        return $disk;
    }

    /**
     * Resolve disk privat untuk CV pelamar.
     * Fallback aman ke disk 'local' jika 's3' dipilih tetapi bucket/endpoint belum dikonfigurasi.
     */
    public static function cvDisk(): string
    {
        $disk = (string) config('filesystems.cv_disk', 'local');

        if ($disk === 's3' && ! self::hasS3Configuration()) {
            return 'local';
        }

        return $disk;
    }

    public static function isS3(string $disk): bool
    {
        return config("filesystems.disks.{$disk}.driver") === 's3';
    }

    private static function hasS3Configuration(): bool
    {
        $bucket = trim((string) config('filesystems.disks.s3.bucket', ''));
        $endpoint = trim((string) config('filesystems.disks.s3.endpoint', ''));

        return $bucket !== '' && $endpoint !== '';
    }
}
