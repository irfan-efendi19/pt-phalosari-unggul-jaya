<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Article;
use App\Services\ArticleMediaService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['author_id'])) {
            $data['author_id'] = Auth::id();
        }

        $data['is_thumbnail_manual'] = filled($data['thumbnail_path'] ?? null);

        if (($data['status'] ?? null) === Article::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        /** @var Article $article */
        $article = $this->record;

        app(ArticleMediaService::class)->syncThumbnail(
            article: $article,
            previousImagePath: null,
            previousThumbnailPath: null,
            thumbnailChanged: filled($article->thumbnail_path),
        );
    }
}
