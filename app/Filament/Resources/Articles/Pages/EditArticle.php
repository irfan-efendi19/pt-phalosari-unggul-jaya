<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Article;
use App\Services\ArticleMediaService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    private ?string $previousImagePath = null;

    private ?string $previousThumbnailPath = null;

    private bool $thumbnailChanged = false;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('open_public')
                ->label('Lihat di Website')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('info')
                ->url(fn (Article $record): string => route('articles.show', $record))
                ->openUrlInNewTab()
                ->visible(fn (Article $record): bool => $record->isVisible()),
            Action::make('preview')
                ->label('Pratinjau')
                ->icon(Heroicon::OutlinedEye)
                ->color('gray')
                ->url(fn (Article $record): string => route('articles.preview', $record))
                ->openUrlInNewTab()
                ->hidden(fn (Article $record): bool => $record->trashed()),
            Action::make('reset_thumbnail')
                ->label('Gunakan Thumbnail Otomatis')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('warning')
                ->requiresConfirmation()
                ->visible(fn (Article $record): bool => (bool) $record->is_thumbnail_manual)
                ->action(function (Article $record): void {
                    app(ArticleMediaService::class)->resetToAutomaticThumbnail($record);

                    $this->refreshFormData(['thumbnail_path', 'is_thumbnail_manual']);

                    Notification::make()
                        ->success()
                        ->title('Thumbnail dikembalikan ke otomatis')
                        ->body('Thumbnail 16:9 (600×338 px WebP) dibuat ulang dari gambar utama.')
                        ->send();
                }),
            Action::make('publish')
                ->label('Terbitkan Sekarang')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (Article $record): bool => ! $record->trashed() && $record->status !== Article::STATUS_PUBLISHED)
                ->action(function (Article $record): void {
                    $record->update([
                        'status' => Article::STATUS_PUBLISHED,
                        'published_at' => now(),
                    ]);

                    $this->refreshFormData(['status', 'published_at']);

                    Notification::make()
                        ->success()
                        ->title('Artikel diterbitkan')
                        ->body("\"{$record->title}\" kini tayang di halaman publik.")
                        ->send();
                }),
            DeleteAction::make(),
            RestoreAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
    {
        /** @var Article $article */
        $article = $this->record;

        $this->previousImagePath = filled($article->image_path) ? (string) $article->image_path : null;
        $this->previousThumbnailPath = filled($article->thumbnail_path) ? (string) $article->thumbnail_path : null;

        $newThumbnailPath = filled($data['thumbnail_path'] ?? null) ? (string) $data['thumbnail_path'] : null;
        $this->thumbnailChanged = $newThumbnailPath !== $this->previousThumbnailPath;

        if ($this->thumbnailChanged) {
            $data['is_thumbnail_manual'] = $newThumbnailPath !== null;
        }

        if (($data['status'] ?? null) === Article::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }

    protected function afterSave(): void
    {
        /** @var Article $article */
        $article = $this->record;

        app(ArticleMediaService::class)->syncThumbnail(
            article: $article,
            previousImagePath: $this->previousImagePath,
            previousThumbnailPath: $this->previousThumbnailPath,
            thumbnailChanged: $this->thumbnailChanged,
        );
    }
}
