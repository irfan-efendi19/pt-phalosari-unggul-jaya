<?php

namespace App\Filament\Resources\Settings\Tables;

use App\Filament\Resources\Settings\Schemas\SettingForm;
use App\Models\Setting;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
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
                    ->color(fn (string $state): string => match ($state) {
                        'general' => 'primary',
                        'contact' => 'success',
                        'social' => 'info',
                        'seo' => 'warning',
                        'banner' => 'gray',
                        default => 'gray',
                    })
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
                    ->searchable(['label', 'key'])
                    ->weight('bold')
                    ->description(fn (Setting $record): string => $record->key),
                TextColumn::make('value')
                    ->label('Nilai')
                    ->state(fn (Setting $record): string => match ($record->key) {
                        SettingForm::CATALOG_PDF_KEY => filled($record->value) ? 'File PDF terunggah' : 'Belum diunggah (katalog otomatis)',
                        SettingForm::MAINTENANCE_MODE_KEY => in_array(strtolower(trim((string) $record->value)), ['1', 'true', 'on', 'yes'], true)
                            ? 'Aktif — seluruh halaman publik terkunci'
                            : 'Nonaktif',
                        default => (string) $record->value,
                    })
                    ->placeholder('-')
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
                EditAction::make()
                    ->label('Ubah'),
            ])
            ->emptyStateHeading('Belum ada pengaturan')
            ->emptyStateDescription('Pengaturan situs publik akan tampil di sini.')
            ->emptyStateIcon(Heroicon::OutlinedCog6Tooth);
    }
}
