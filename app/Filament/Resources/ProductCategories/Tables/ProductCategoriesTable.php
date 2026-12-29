<?php

namespace App\Filament\Resources\ProductCategories\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('#')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn ($record): ?string => $record->subtitle),
                TextColumn::make('weight_range_summary')
                    ->label('Rentang Berat')
                    ->placeholder('-'),
                TextColumn::make('storage_summary')
                    ->label('Suhu Simpan')
                    ->placeholder('-'),
                TextColumn::make('products_count')
                    ->counts('products')
                    ->label('Jumlah SKU')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering): Action => $action
                    ->button()
                    ->label($isReordering ? 'Selesai Mengurutkan' : 'Atur Urutan'),
            )
            ->description('Klik "Atur Urutan" lalu seret baris untuk mengubah urutan tampil kategori.')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada kategori produk')
            ->emptyStateDescription('Buat kategori produk untuk mengelompokkan katalog RPA Anda.')
            ->emptyStateIcon(Heroicon::OutlinedSquares2x2);
    }
}
