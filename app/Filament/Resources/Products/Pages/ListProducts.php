<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Produk'),
        ];
    }

    public function getTabs(): array
    {
        $total = Product::query()->count();
        $published = Product::query()->where('is_published', true)->count();
        $featured = Product::query()->where('is_featured', true)->count();
        $draft = Product::query()->where('is_published', false)->count();

        return [
            'all' => Tab::make('Semua')
                ->badge($total > 0 ? $total : null),
            'published' => Tab::make('Terbit')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_published', true))
                ->badge($published > 0 ? $published : null)
                ->badgeColor('success'),
            'featured' => Tab::make('Unggulan')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_featured', true))
                ->badge($featured > 0 ? $featured : null)
                ->badgeColor('warning'),
            'draft' => Tab::make('Draf')
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('is_published', false))
                ->badge($draft > 0 ? $draft : null)
                ->badgeColor('gray'),
        ];
    }
}
