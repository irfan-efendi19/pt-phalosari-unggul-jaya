<?php

namespace App\Filament\Resources\Settings\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class SettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('group')
                    ->label('Kelompok')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'general' => 'Umum',
                        'contact' => 'Kontak',
                        'social' => 'Sosial Media',
                        'seo' => 'SEO',
                        'banner' => 'Banner',
                        default => ucfirst($state),
                    }),
                TextColumn::make('label')
                    ->label('Pengaturan')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('value')
                    ->label('Nilai')
                    ->limit(60)
                    ->wrap(),
            ])
            ->defaultPaginationPageOption(25)
            ->filters([
                SelectFilter::make('group')
                    ->label('Kelompok')
                    ->options([
                        'general' => 'Umum',
                        'contact' => 'Kontak & Lokasi',
                        'social' => 'Sosial Media',
                        'seo' => 'SEO Default',
                        'banner' => 'Banner & Hero',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
