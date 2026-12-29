<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Facades\Storage;

class ArticleMediaService
{
    public const IMAGE_DIRECTORY = 'articles';

    public const THUMBNAIL_DIRECTORY = 'articles/thumbnails';

    /** @var array<int, string> */
    public const ALLOWED_MIMES = [
        'image/jpeg',
        'image/png',
        'image/webp',
    ];

    public function __construct(
        private readonly ImageOptimizer $optimizer,
    ) {}

    /**
     * Sinkronisasi thumbnail artikel berdasarkan perubahan gambar utama dan thumbnail manual.
     *
     * Aturan:
     * - Thumbnail manual tidak pernah ditimpa saat gambar utama diganti.
     * - Thumbnail otomatis (600×338 px WebP, rasio 16:9) dibuat saat gambar utama diunggah/diganti
     *   selama is_thumbnail_manual bernilai false.
     * - Jika thumbnail manual dihapus/dikosongkan, penanda direset ke otomatis dan thumbnail dibuat ulang
     *   dari gambar utama bila tersedia.
     */
    public function syncThumbnail(
        Article $article,
        ?string $previousImagePath = null,
        ?string $previousThumbnailPath = null,
        bool $thumbnailChanged = false,
    ): void {
        $currentImage = filled($article->image_path) ? (string) $article->image_path : null;
        $currentThumbnail = filled($article->thumbnail_path) ? (string) $article->thumbnail_path : null;
        $imageChanged = $previousImagePath !== $currentImage;
        $disk = MediaDiskResolver::publicDisk();

        // Kasus 1: Admin mengunggah thumbnail manual baru.
        if ($thumbnailChanged && $currentThumbnail !== null) {
            if (! $article->is_thumbnail_manual) {
                $article->is_thumbnail_manual = true;
                $article->saveQuietly();
            }

            if ($previousThumbnailPath !== null && $previousThumbnailPath !== $currentThumbnail) {
                $this->deleteQuietly($disk, $previousThumbnailPath);
            }

            if ($imageChanged && $previousImagePath !== null && $previousImagePath !== $currentImage) {
                $this->deleteQuietly($disk, $previousImagePath);
            }

            return;
        }

        // Kasus 2: Admin menghapus thumbnail manual (kembali ke mode otomatis).
        if ($thumbnailChanged && $currentThumbnail === null) {
            $newThumbnail = $currentImage !== null
                ? $this->optimizer->storeThumbnailFromStoredImage(
                    sourcePath: $currentImage,
                    directory: self::THUMBNAIL_DIRECTORY,
                    disk: $disk,
                    width: Article::THUMBNAIL_WIDTH,
                    height: Article::THUMBNAIL_HEIGHT,
                )
                : null;

            $article->is_thumbnail_manual = false;
            $article->thumbnail_path = $newThumbnail;
            $article->saveQuietly();

            if ($previousThumbnailPath !== null && $previousThumbnailPath !== $newThumbnail) {
                $this->deleteQuietly($disk, $previousThumbnailPath);
            }

            if ($imageChanged && $previousImagePath !== null && $previousImagePath !== $currentImage) {
                $this->deleteQuietly($disk, $previousImagePath);
            }

            return;
        }

        // Kasus 3: Thumbnail manual aktif dan tidak diubah -> jangan timpa walau gambar utama diganti.
        if ($article->is_thumbnail_manual && $currentThumbnail !== null) {
            if ($imageChanged && $previousImagePath !== null && $previousImagePath !== $currentImage) {
                $this->deleteQuietly($disk, $previousImagePath);
            }

            return;
        }

        // Kasus 4: Mode otomatis -> buat ulang thumbnail jika gambar utama baru/diganti atau thumbnail belum ada.
        $needsAutoThumbnail = $currentImage !== null && ($imageChanged || $currentThumbnail === null);

        if ($needsAutoThumbnail) {
            $newThumbnail = $this->optimizer->storeThumbnailFromStoredImage(
                sourcePath: $currentImage,
                directory: self::THUMBNAIL_DIRECTORY,
                disk: $disk,
                width: Article::THUMBNAIL_WIDTH,
                height: Article::THUMBNAIL_HEIGHT,
            );

            if ($newThumbnail !== null) {
                $article->is_thumbnail_manual = false;
                $article->thumbnail_path = $newThumbnail;
                $article->saveQuietly();

                if ($previousThumbnailPath !== null && $previousThumbnailPath !== $newThumbnail) {
                    $this->deleteQuietly($disk, $previousThumbnailPath);
                }
            }
        } elseif ($currentImage === null && ! $article->is_thumbnail_manual && $currentThumbnail !== null) {
            $article->thumbnail_path = null;
            $article->saveQuietly();

            $this->deleteQuietly($disk, $currentThumbnail);
        }

        if ($imageChanged && $previousImagePath !== null && $previousImagePath !== $currentImage) {
            $this->deleteQuietly($disk, $previousImagePath);
        }
    }

    /**
     * Reset thumbnail artikel ke mode otomatis dari gambar utama.
     */
    public function resetToAutomaticThumbnail(Article $article): void
    {
        $previousThumbnail = filled($article->thumbnail_path) ? (string) $article->thumbnail_path : null;
        $currentImage = filled($article->image_path) ? (string) $article->image_path : null;
        $disk = MediaDiskResolver::publicDisk();

        $newThumbnail = $currentImage !== null
            ? $this->optimizer->storeThumbnailFromStoredImage(
                sourcePath: $currentImage,
                directory: self::THUMBNAIL_DIRECTORY,
                disk: $disk,
                width: Article::THUMBNAIL_WIDTH,
                height: Article::THUMBNAIL_HEIGHT,
            )
            : null;

        $article->is_thumbnail_manual = false;
        $article->thumbnail_path = $newThumbnail;
        $article->saveQuietly();

        if ($previousThumbnail !== null && $previousThumbnail !== $newThumbnail) {
            $this->deleteQuietly($disk, $previousThumbnail);
        }
    }

    private function deleteQuietly(string $disk, string $path): void
    {
        try {
            $storage = Storage::disk($disk);
            if ($storage->exists($path)) {
                $storage->delete($path);
            }
        } catch (\Throwable) {
            // Abaikan error penghapusan file lama agar tidak menggagalkan penyimpanan artikel.
        }
    }
}
