<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Support\OptimizedFileUpload;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identitas Produk')
                ->columns(2)
                ->schema([
                    Select::make('product_category_id')
                        ->label('Kategori Produk')
                        ->relationship('category', 'name')
                        ->required()
                        ->preload(),
                    TextInput::make('sku')
                        ->label('Kode SKU')
                        ->unique(ignoreRecord: true)
                        ->maxLength(64)
                        ->placeholder('cth: PUJ-KRK-0910'),
                    TextInput::make('name')
                        ->label('Nama Produk')
                        ->required()
                        ->maxLength(160)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => filled($state) ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')
                        ->label('Slug URL')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(180),
                    Textarea::make('short_description')
                        ->label('Ringkasan Singkat')
                        ->rows(2)
                        ->columnSpanFull(),
                    OptimizedFileUpload::configureRichEditor(
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap')
                            ->columnSpanFull(),
                        directory: 'products/content',
                    ),
                ]),

            Section::make('Spesifikasi Teknis & Penyimpanan (QAQC)')
                ->columns(2)
                ->schema([
                    TextInput::make('weight_per_pcs')
                        ->label('Berat per Pcs / Unit')
                        ->placeholder('cth: 0,90 – 1,00 kg / ekor'),
                    TextInput::make('packaging')
                        ->label('Kemasan Standar')
                        ->placeholder('cth: Vakum food-grade 2 kg / Karton 20 kg'),
                    Select::make('storage_type')
                        ->label('Tipe Rantai Dingin')
                        ->options([
                            'chilled' => 'Fresh (0–4°C)',
                            'frozen' => 'Frozen (-18°C)',
                            'chilled_frozen' => 'Fresh & Frozen',
                        ])
                        ->default('frozen')
                        ->required(),
                    TextInput::make('storage_condition')
                        ->label('Detail Kondisi Penyimpanan')
                        ->placeholder('cth: Fresh 0–4°C atau Frozen -18°C'),
                    TextInput::make('shelf_life')
                        ->label('Masa Simpan')
                        ->placeholder('cth: 3 hari (Fresh) / 12 bulan (Frozen)'),
                    TextInput::make('minimum_order')
                        ->label('Minimum Pemesanan (MOQ)')
                        ->placeholder('cth: 100 kg per pengiriman'),
                    TagsInput::make('applications')
                        ->label('Segmen Aplikasi Kuliner / Industri')
                        ->placeholder('Tambah aplikasi lalu tekan Enter')
                        ->columnSpanFull(),
                    KeyValue::make('specifications')
                        ->label('Parameter Tambahan QAQC')
                        ->keyLabel('Parameter')
                        ->valueLabel('Standar / Nilai')
                        ->columnSpanFull(),
                ]),

            Section::make('Foto & Galeri Produk')
                ->columns(1)
                ->schema([
                    OptimizedFileUpload::configureOgImageCropper(
                        OptimizedFileUpload::configureImage(
                            FileUpload::make('thumbnail')
                                ->label('Foto Utama Produk')
                                ->helperText('Otomatis membuka Cropper.js ukuran Open Graph 1200×630 px dan dikonversi ke WebP.'),
                            directory: 'products',
                        ),
                        width: Product::OG_IMAGE_WIDTH,
                        height: Product::OG_IMAGE_HEIGHT,
                        enforceAspectRatio: true,
                    ),
                    Repeater::make('images')
                        ->label('Galeri Foto Tambahan')
                        ->relationship()
                        ->schema([
                            OptimizedFileUpload::configureOgImageCropper(
                                OptimizedFileUpload::configureImage(
                                    FileUpload::make('path')
                                        ->label('Gambar')
                                        ->helperText('Klik ikon edit untuk memotong gambar (preset Open Graph 1200×630 px).')
                                        ->required(),
                                    directory: 'products/gallery',
                                ),
                                width: Product::OG_IMAGE_WIDTH,
                                height: Product::OG_IMAGE_HEIGHT,
                                enforceAspectRatio: false,
                            ),
                            TextInput::make('alt_text')
                                ->label('Teks Alternatif (SEO & Aksesibilitas)'),
                            TextInput::make('sort_order')
                                ->label('Urutan')
                                ->numeric()
                                ->default(0),
                        ])
                        ->columns(3)
                        ->collapsed(),
                ]),

            Section::make('Publikasi & SEO')
                ->columns(3)
                ->schema([
                    Toggle::make('is_published')->label('Terbitkan ke Website')->default(true),
                    Toggle::make('is_featured')->label('Produk Unggulan Beranda')->default(false),
                    TextInput::make('sort_order')->label('Urutan Tampil')->numeric()->default(0),
                    TextInput::make('meta_title')->label('Meta Title SEO')->columnSpan(2),
                    Textarea::make('meta_description')->label('Meta Description SEO')->rows(2)->columnSpanFull(),
                ]),
        ]);
    }
}
