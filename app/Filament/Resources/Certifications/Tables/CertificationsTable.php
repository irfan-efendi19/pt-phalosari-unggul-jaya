<?php

namespace App\Filament\Resources\Certifications\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CertificationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')->label('#')->sortable(),
                TextColumn::make('title')
                    ->label('Sertifikasi')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn ($record): string => $record->issuer),
                TextColumn::make('certificate_number')
                    ->label('Nomor')
                    ->searchable()
                    ->badge()
                    ->color('gray'),
                TextColumn::make('valid_until')
                    ->label('Masa Berlaku')
                    ->formatStateUsing(fn ($record): string => $record->validityLabel()),
                IconColumn::make('is_published')
                    ->label('Terbit')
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
