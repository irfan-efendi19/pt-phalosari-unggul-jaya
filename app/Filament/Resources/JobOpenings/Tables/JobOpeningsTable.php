<?php

namespace App\Filament\Resources\JobOpenings\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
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
                    ->label('Lokasi'),
                TextColumn::make('employment_type')
                    ->label('Tipe')
                    ->badge(),
                TextColumn::make('applications_count')
                    ->counts('applications')
                    ->label('Pelamar'),
                TextColumn::make('deadline')
                    ->label('Tenggat')
                    ->date('d M Y'),
                IconColumn::make('is_published')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
