<?php

use App\Models\Article;
use App\Services\ArticleMediaService;
use App\Services\ImageOptimizer;
use App\Services\MediaDiskResolver;
use App\Services\MediaStorageService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Log;

return new class extends Migration
{
    /**
     * Regenerate existing article thumbnails to the 1200x630 Open Graph size.
     */
    public function up(): void
    {
        $mediaService = app(ArticleMediaService::class);
        $optimizer = app(ImageOptimizer::class);

        Article::withTrashed()
            ->where(function ($query): void {
                $query->whereNotNull('image_path')
                    ->orWhereNotNull('thumbnail_path');
            })
            ->chunkById(50, function ($articles) use ($mediaService, $optimizer): void {
                foreach ($articles as $article) {
                    try {
                        if ($article->is_thumbnail_manual && filled($article->thumbnail_path)) {
                            $previous = (string) $article->thumbnail_path;
                            $newThumbnail = $optimizer->storeThumbnailFromStoredImage(
                                sourcePath: $previous,
                                directory: ArticleMediaService::THUMBNAIL_DIRECTORY,
                                disk: MediaDiskResolver::publicDisk(),
                                width: Article::THUMBNAIL_WIDTH,
                                height: Article::THUMBNAIL_HEIGHT,
                            );

                            if ($newThumbnail !== null) {
                                $article->thumbnail_path = $newThumbnail;
                                $article->saveQuietly();

                                app(MediaStorageService::class)->delete(
                                    $previous,
                                    MediaDiskResolver::publicDisk(),
                                    'public',
                                );
                            }
                        } elseif (filled($article->image_path)) {
                            $mediaService->resetToAutomaticThumbnail($article);
                        }
                    } catch (Throwable $exception) {
                        Log::warning('Regenerasi thumbnail artikel gagal saat migrasi', [
                            'article_id' => $article->id,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }
            });
    }

    public function down(): void
    {
        // Tidak ada yang perlu dibalikkan.
    }
};
