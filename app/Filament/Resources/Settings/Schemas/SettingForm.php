<?php

namespace App\Filament\Resources\Settings\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Konfigurasi Situs')
                ->columns(2)
                ->schema([
                    TextInput::make('key')
                        ->label('Kunci Pengaturan')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->disabled(fn ($record): bool => $record !== null),
                    Select::make('group')
                        ->label('Kelompok')
                        ->options([
                            'general' => 'Umum',
                            'contact' => 'Kontak & Lokasi',
                            'social' => 'Sosial Media',
                            'seo' => 'SEO Default',
                            'banner' => 'Banner & Hero',
                        ])
                        ->required(),
                    TextInput::make('label')
                        ->label('Label Pengaturan')
                        ->required()
                        ->columnSpanFull(),
                    Textarea::make('value')
                        ->label('Nilai Pengaturan')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
