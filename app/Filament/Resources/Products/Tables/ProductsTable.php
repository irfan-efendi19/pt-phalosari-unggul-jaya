<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('#')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ImageColumn::make('thumbnail_url')
                    ->label('Foto')
                    ->imageWidth(64)
                    ->imageHeight(44)
                    ->defaultImageUrl(asset('images/logo/pack.png'))
                    ->extraImgAttributes(['class' => 'puj-table-thumb']),
                TextColumn::make('sku')
                    ->label('SKU')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('SKU disalin')
                    ->placeholder('-')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn ($record): ?string => $record->weight_per_pcs),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('storage_type')
                    ->label('Suhu')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'chilled' => 'info',
                        'frozen' => 'primary',
                        'chilled_frozen' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'chilled' => 'Fresh',
                        'frozen' => 'Frozen',
                        'chilled_frozen' => 'Fresh & Frozen',
                        default => $state,
                    }),
                IconColumn::make('is_featured')
                    ->label('Unggulan')
                    ->boolean(),
                IconColumn::make('is_published')
                    ->label('Terbit')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering): Action => $action
                    ->button()
                    ->label($isReordering ? 'Selesai Mengurutkan' : 'Atur Urutan'),
            )
            ->description('Klik "Atur Urutan" lalu seret baris untuk mengubah urutan tampil produk.')
            ->filters([
                SelectFilter::make('product_category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                SelectFilter::make('storage_type')
                    ->label('Tipe Suhu')
                    ->options([
                        'chilled' => 'Fresh (0–4°C)',
                        'frozen' => 'Frozen (-18°C)',
                        'chilled_frozen' => 'Fresh & Frozen',
                    ]),
                TernaryFilter::make('is_published')->label('Status Publikasi'),
                TernaryFilter::make('is_featured')->label('Produk Unggulan'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada produk')
            ->emptyStateDescription('Tambahkan produk RPA untuk menampilkannya di katalog situs publik.')
            ->emptyStateIcon(Heroicon::OutlinedCube);
    }
}
