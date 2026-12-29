<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Kategori')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('slug')
                    ->label('Slug')
                    ->searchable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('articles_count')
                    ->counts('articles')
                    ->label('Jumlah Artikel')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label('Diperbarui (WIB)')
                    ->dateTime('d M Y H:i', 'Asia/Jakarta')
                    ->sortable(),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->before(function (DeleteAction $action, Category $record): void {
                        if ($record->articles()->withTrashed()->exists()) {
                            Notification::make()
                                ->danger()
                                ->title('Kategori tidak dapat dihapus')
                                ->body("Kategori \"{$record->name}\" masih berisi artikel.")
                                ->send();

                            $action->halt();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->before(function (DeleteBulkAction $action, Collection $records): void {
                            $blocked = $records->filter(
                                fn (Model $record): bool => $record instanceof Category && $record->articles()->withTrashed()->exists()
                            );

                            if ($blocked->isNotEmpty()) {
                                Notification::make()
                                    ->danger()
                                    ->title('Sebagian kategori tidak dapat dihapus')
                                    ->body('Hapus atau pindahkan artikel terlebih dahulu dari kategori: '.$blocked->pluck('name')->implode(', '))
                                    ->send();

                                $action->halt();
                            }
                        }),
                ]),
            ])
            ->emptyStateHeading('Belum ada kategori artikel')
            ->emptyStateDescription('Tambahkan kategori untuk merapikan daftar artikel & tips.')
            ->emptyStateIcon(Heroicon::OutlinedTag);
    }
}
