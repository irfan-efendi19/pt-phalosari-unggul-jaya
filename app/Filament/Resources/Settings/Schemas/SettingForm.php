<?php

namespace App\Filament\Resources\Settings\Schemas;

use App\Models\Setting;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SettingForm
{
    public const WHATSAPP_CONTACTS_KEY = 'contact_whatsapp_contacts';

    public const ADDRESS_KEY = 'contact_address';

    /**
     * Setting keys that are edited with a simple single-line input.
     *
     * @var array<int, string>
     */
    public const SIMPLE_KEYS = [
        'contact_email',
        'contact_whatsapp',
        'contact_phone',
        'contact_hours',
        'maps_embed_url',
        'social_facebook',
        'social_instagram',
        'social_linkedin',
    ];

    public static function isCustomKey(?string $key): bool
    {
        return $key === self::WHATSAPP_CONTACTS_KEY
            || $key === self::ADDRESS_KEY
            || in_array($key, self::SIMPLE_KEYS, true);
    }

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
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => ! self::isCustomKey($record?->key)),

                    Repeater::make('whatsapp_contacts')
                        ->label('Daftar Kontak WhatsApp Resmi')
                        ->schema([
                            TextInput::make('label')
                                ->label('Nama / Label')
                                ->placeholder('CS PT. Phalosari Unggul Jaya')
                                ->required(),
                            TextInput::make('phone')
                                ->label('Nomor WhatsApp')
                                ->placeholder('6285-8888-8888')
                                ->tel()
                                ->required(),
                        ])
                        ->columns(2)
                        ->addActionLabel('Tambah kontak WhatsApp')
                        ->defaultItems(0)
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => $record?->key === self::WHATSAPP_CONTACTS_KEY),

                    Textarea::make('setting_textarea')
                        ->label(fn (?Setting $record): string => $record instanceof Setting ? $record->label : 'Nilai Pengaturan')
                        ->helperText('Satu alamat per baris. Gunakan format "Label: Alamat" agar label tampil tebal.')
                        ->rows(4)
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => $record?->key === self::ADDRESS_KEY),

                    TextInput::make('setting_value')
                        ->label(fn (?Setting $record): string => $record instanceof Setting ? $record->label : 'Nilai Pengaturan')
                        ->type(fn ($record): string => match ($record?->key) {
                            'contact_email' => 'email',
                            'maps_embed_url', 'social_facebook', 'social_instagram', 'social_linkedin' => 'url',
                            'contact_phone', 'contact_whatsapp' => 'tel',
                            default => 'text',
                        })
                        ->helperText(fn ($record): ?string => match ($record?->key) {
                            'contact_whatsapp' => 'Gunakan format 628... tanpa spasi. Nomor ini dipakai untuk tombol chat WhatsApp.',
                            default => null,
                        })
                        ->required(fn ($record): bool => in_array($record?->key, ['contact_email', 'contact_whatsapp'], true))
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => in_array($record?->key, self::SIMPLE_KEYS, true)),
                ]),
        ]);
    }
}
