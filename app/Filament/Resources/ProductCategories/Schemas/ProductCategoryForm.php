<?php

namespace App\Filament\Resources\ProductCategories\Schemas;

use App\Filament\Support\OptimizedFileUpload;
use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informasi Kategori')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Kategori')
                        ->required()
                        ->maxLength(120),
                    TextInput::make('subtitle')
                        ->label('Subjudul Singkat')
                        ->maxLength(160),
                    TextInput::make('weight_range_summary')
                        ->label('Ringkasan Rentang Berat')
                        ->placeholder('cth: 0,7 – 2,0 kg / ekor'),
                    TextInput::make('storage_summary')
                        ->label('Ringkasan Penyimpanan')
                        ->placeholder('cth: Fresh 0–4°C / Frozen -18°C'),
                    Textarea::make('description')
                        ->label('Deskripsi Kategori')
                        ->rows(3)
                        ->columnSpanFull(),
                    KeyValue::make('subcategory_descriptions')
                        ->label('Keterangan Subkategori')
                        ->keyLabel('Nama Subkategori')
                        ->valueLabel('Keterangan')
                        ->addActionLabel('Tambah Subkategori')
                        ->columnSpanFull(),
                    OptimizedFileUpload::configureOgImageCropper(
                        OptimizedFileUpload::configureImage(
                            FileUpload::make('image')
                                ->label('Foto Kategori')
                                ->helperText('Otomatis membuka Cropper.js ukuran Open Graph 1200×630 px dan dikonversi ke WebP.')
                                ->columnSpanFull(),
                            directory: 'categories',
                        ),
                        width: Product::OG_IMAGE_WIDTH,
                        height: Product::OG_IMAGE_HEIGHT,
                        enforceAspectRatio: true,
                    ),
                    Toggle::make('is_active')
                        ->label('Aktif Ditampilkan')
                        ->default(true),
                ]),
            Section::make('SEO Kategori')
                ->columns(1)
                ->collapsed()
                ->schema([
                    TextInput::make('meta_title')->label('Meta Title')->maxLength(160),
                    Textarea::make('meta_description')->label('Meta Description')->rows(2)->maxLength(320),
                ]),
        ]);
    }
}
