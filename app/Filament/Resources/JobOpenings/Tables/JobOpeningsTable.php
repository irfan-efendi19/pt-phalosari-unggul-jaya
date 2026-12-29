<?php

namespace App\Filament\Resources\JobOpenings\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JobOpeningsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Posisi')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn ($record): string => $record->department),
                TextColumn::make('location')
                    ->label('Lokasi')
                    ->placeholder('-'),
                TextColumn::make('employment_type')
                    ->label('Tipe')
                    ->badge()
                    ->color('info'),
                TextColumn::make('applications_count')
                    ->counts('applications')
                    ->label('Pelamar')
                    ->badge()
                    ->color('gray')
                    ->sortable(),
                TextColumn::make('deadline')
                    ->label('Tenggat')
                    ->date('d M Y')
                    ->placeholder('Tanpa tenggat')
                    ->sortable(),
                IconColumn::make('is_published')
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
            ->description('Klik "Atur Urutan" lalu seret baris untuk mengubah urutan tampil lowongan.')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada lowongan kerja')
            ->emptyStateDescription('Tambahkan posisi terbuka untuk ditampilkan di halaman karier situs publik.')
            ->emptyStateIcon(Heroicon::OutlinedBriefcase);
    }
}
