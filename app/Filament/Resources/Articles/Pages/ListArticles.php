<?php

namespace App\Filament\Resources\Articles\Pages;

use App\Filament\Resources\Articles\ArticleResource;
use App\Models\Article;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ListArticles extends ListRecords
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tulis Artikel'),
        ];
    }

    public function getTabs(): array
    {
        $counts = Article::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $trashedCount = Article::onlyTrashed()->count();
        $total = (int) $counts->sum();

        return [
            'all' => Tab::make('Semua')
                ->badge($total > 0 ? $total : null),
            Article::STATUS_PUBLISHED => Tab::make(Article::STATUSES[Article::STATUS_PUBLISHED])
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Article::STATUS_PUBLISHED))
                ->badge((int) ($counts[Article::STATUS_PUBLISHED] ?? 0) ?: null)
                ->badgeColor('success'),
            Article::STATUS_SCHEDULED => Tab::make(Article::STATUSES[Article::STATUS_SCHEDULED])
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Article::STATUS_SCHEDULED))
                ->badge((int) ($counts[Article::STATUS_SCHEDULED] ?? 0) ?: null)
                ->badgeColor('warning'),
            Article::STATUS_DRAFT => Tab::make(Article::STATUSES[Article::STATUS_DRAFT])
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', Article::STATUS_DRAFT))
                ->badge((int) ($counts[Article::STATUS_DRAFT] ?? 0) ?: null)
                ->badgeColor('gray'),
            'trashed' => Tab::make('Sampah')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query
                    ->withoutGlobalScopes([SoftDeletingScope::class])
                    ->whereNotNull('deleted_at'))
                ->badge($trashedCount > 0 ? $trashedCount : null)
                ->badgeColor('danger'),
        ];
    }
}
