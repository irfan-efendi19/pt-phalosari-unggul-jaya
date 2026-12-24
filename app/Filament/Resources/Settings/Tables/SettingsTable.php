<?php

namespace App\Filament\Resources\Settings\Tables;

use App\Filament\Resources\Settings\Schemas\SettingForm;
use App\Models\Setting;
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
                    ->state(fn (Setting $record): string => $record->key === SettingForm::CATALOG_PDF_KEY
                        ? (filled($record->value) ? 'File PDF terunggah' : 'Belum diunggah (katalog otomatis)')
                        : (string) $record->value)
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
