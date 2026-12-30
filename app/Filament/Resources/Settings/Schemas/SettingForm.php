<?php

namespace App\Filament\Resources\Settings\Schemas;

use App\Models\Setting;
use App\Services\MediaDiskResolver;
use App\Services\MediaStorageService;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class SettingForm
{
    public const WHATSAPP_CONTACTS_KEY = 'contact_whatsapp_contacts';

    public const SALES_CONTACTS_KEY = 'contact_sales_contacts';

    public const ADDRESS_KEY = 'contact_address';

    public const CATALOG_PDF_KEY = 'catalog_pdf';

    public const MAINTENANCE_MODE_KEY = 'maintenance_mode';

    /**
     * Setting keys that are edited with a simple single-line input.
     *
     * @var array<int, string>
     */
    public const SIMPLE_KEYS = [
        'contact_email',
        'contact_whatsapp',
        'contact_hours',
        'maps_embed_url',
        'social_facebook',
        'social_instagram',
        'social_linkedin',
        'social_tiktok',
    ];

    public static function isCustomKey(?string $key): bool
    {
        return $key === self::WHATSAPP_CONTACTS_KEY
            || $key === self::SALES_CONTACTS_KEY
            || $key === self::ADDRESS_KEY
            || $key === self::CATALOG_PDF_KEY
            || $key === self::MAINTENANCE_MODE_KEY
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
                        ->label(fn ($record): string => $record->label ?? 'Daftar Kontak WhatsApp Resmi')
                        ->helperText('Label dan nomor tampil di footer & halaman Kontak. Kontak pertama menjadi nomor utama WhatsApp untuk floating chat dan tombol chat. Jika daftar kosong, seluruh kontak WhatsApp disembunyikan.')
                        ->schema([
                            TextInput::make('label')
                                ->label('Label (tampil di footer / halaman Kontak)')
                                ->placeholder('CS PT. Phalosari Unggul Jaya'),
                            TextInput::make('phone')
                                ->label('Nomor WhatsApp')
                                ->placeholder('62812-3456-7890')
                                ->helperText('Boleh diawali 08 atau 62; otomatis dinormalisasi ke format 62. Kosongkan nomor untuk menghapus kontak saat disimpan.')
                                ->tel(),
                        ])
                        ->itemLabel(fn (array $state): ?string => filled($state['label'] ?? null) ? (string) $state['label'] : null)
                        ->columns(2)
                        ->addActionLabel('Tambah kontak WhatsApp')
                        ->defaultItems(0)
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => $record?->key === self::WHATSAPP_CONTACTS_KEY),

                    Repeater::make('sales_contacts')
                        ->label(fn ($record): string => $record->label ?? 'Daftar Kontak Sales')
                        ->helperText('Tampil pada bagian Kontak Sales di halaman Kontak. Gunakan format nama dan wilayah, misalnya "Pak Azman - Surabaya". Kosongkan daftar untuk menyembunyikan bagian Kontak Sales.')
                        ->schema([
                            TextInput::make('label')
                                ->label('Nama & Wilayah')
                                ->placeholder('Pak Azman - Surabaya'),
                            TextInput::make('phone')
                                ->label('Nomor WhatsApp')
                                ->placeholder('62813-3046-3217')
                                ->helperText('Boleh diawali 08 atau 62; otomatis dinormalisasi ke format 62. Kosongkan nomor untuk menghapus kontak saat disimpan.')
                                ->tel(),
                        ])
                        ->itemLabel(fn (array $state): ?string => filled($state['label'] ?? null) ? (string) $state['label'] : null)
                        ->columns(2)
                        ->addActionLabel('Tambah kontak sales')
                        ->defaultItems(0)
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => $record?->key === self::SALES_CONTACTS_KEY),

                    Textarea::make('setting_textarea')
                        ->label(fn (?Setting $record): string => $record instanceof Setting ? $record->label : 'Nilai Pengaturan')
                        ->helperText('Satu alamat per baris. Gunakan format "Label: Alamat" agar label tampil tebal.')
                        ->rows(4)
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => $record?->key === self::ADDRESS_KEY),

                    FileUpload::make('catalog_file')
                        ->label(fn (?Setting $record): string => $record instanceof Setting ? $record->label : 'File Katalog PDF')
                        ->helperText('Unggah file PDF katalog produk. Kosongkan untuk memakai katalog PDF otomatis dari data produk.')
                        ->disk(fn (): string => MediaDiskResolver::publicDisk())
                        ->directory('catalogs')
                        ->visibility('public')
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(20480)
                        ->saveUploadedFileUsing(function (FileUpload $component, TemporaryUploadedFile $file): string {
                            $realPath = $file->getRealPath();
                            $contents = $realPath !== '' && is_file($realPath) ? file_get_contents($realPath) : false;
                            $path = 'catalogs/'.Str::uuid()->toString().'.pdf';
                            $disk = MediaDiskResolver::publicDisk();

                            if (
                                $contents === false
                                || ! app(MediaStorageService::class)->storeBytes($contents, $path, $disk, 'application/pdf', 'public')
                            ) {
                                throw ValidationException::withMessages([
                                    $component->getStatePath() => 'Gagal menyimpan file katalog PDF. Silakan coba lagi.',
                                ]);
                            }

                            return $path;
                        })
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => $record?->key === self::CATALOG_PDF_KEY),

                    Toggle::make('maintenance_mode')
                        ->label(fn (?Setting $record): string => $record instanceof Setting ? $record->label : 'Mode Pemeliharaan (Maintenance)')
                        ->helperText('Jika diaktifkan, seluruh halaman publik dikunci dan menampilkan halaman pemeliharaan (503). Panel admin tetap dapat diakses untuk menonaktifkan kembali.')
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => $record?->key === self::MAINTENANCE_MODE_KEY),

                    TextInput::make('setting_value')
                        ->label(fn (?Setting $record): string => $record instanceof Setting ? $record->label : 'Nilai Pengaturan')
                        ->type(fn ($record): string => match ($record?->key) {
                            'contact_email' => 'email',
                            'maps_embed_url', 'social_facebook', 'social_instagram', 'social_linkedin', 'social_tiktok' => 'url',
                            'contact_whatsapp' => 'tel',
                            default => 'text',
                        })
                        ->helperText(fn ($record): ?string => match ($record?->key) {
                            'contact_whatsapp' => 'Nomor utama untuk floating chat dan tombol WhatsApp. Otomatis disinkronkan dengan kontak pertama pada Daftar Kontak WhatsApp Resmi. Kosongkan untuk menghapus kontak utama.',
                            default => null,
                        })
                        ->columnSpanFull()
                        ->visible(fn ($record): bool => in_array($record?->key, self::SIMPLE_KEYS, true)),
                ]),
        ]);
    }
}
