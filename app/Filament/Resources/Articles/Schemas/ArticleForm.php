<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Filament\Support\OptimizedFileUpload;
use App\Models\Article;
use App\Services\ArticleMediaService;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Konten Artikel')
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Judul Artikel')
                        ->required()
                        ->maxLength(100)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set, ?string $operation) => $operation === 'create' && filled($state) ? $set('slug', Str::slug((string) $state)) : null)
                        ->helperText('Maksimal 100 karakter.')
                        ->columnSpanFull(),
                    TextInput::make('slug')
                        ->label('Slug URL')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(180)
                        ->helperText('Otomatis dibuat dari judul dan harus unik.'),
                    Select::make('category_id')
                        ->label('Kategori Artikel')
                        ->relationship('category', 'name')
                        ->required()
                        ->preload()
                        ->searchable(),
                    Select::make('author_id')
                        ->label('Penulis')
                        ->relationship(
                            name: 'author',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Builder $query): Builder => $query->whereIn('role', ['super_admin', 'editor'])->where('is_active', true),
                        )
                        ->default(fn () => Auth::id())
                        ->required()
                        ->preload()
                        ->searchable(),
                    Textarea::make('excerpt')
                        ->label('Ringkasan (Excerpt)')
                        ->required()
                        ->maxLength(160)
                        ->rows(2)
                        ->helperText('Maksimal 160 karakter. Digunakan pada daftar artikel dan meta description.')
                        ->columnSpanFull(),
                    OptimizedFileUpload::configureRichEditor(
                        RichEditor::make('body')
                            ->label('Isi Artikel')
                            ->required()
                            ->columnSpanFull(),
                        directory: ArticleMediaService::IMAGE_DIRECTORY.'/content',
                        maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
                    ),
                ]),

            Section::make('Gambar Utama & Thumbnail')
                ->columns(2)
                ->schema([
                    OptimizedFileUpload::configureImage(
                        FileUpload::make('image_path')
                            ->label('Gambar Utama')
                            ->image()
                            ->helperText('Format JPG, PNG, atau WebP (maks. 2 MB). Dikonversi otomatis ke WebP untuk halaman detail dan Open Graph.'),
                        directory: ArticleMediaService::IMAGE_DIRECTORY,
                        maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
                        allowedMimesOverride: ArticleMediaService::ALLOWED_MIMES,
                    ),
                    OptimizedFileUpload::configureThumbnail(
                        FileUpload::make('thumbnail_path')
                            ->label('Thumbnail Kustom (Opsional)')
                            ->image()
                            ->helperText('Rasio 16:9 (600×338 px, WebP). Kosongkan agar dibuat otomatis dari gambar utama. Jika diisi manual, thumbnail tidak akan ditimpa saat gambar utama diganti.'),
                        directory: ArticleMediaService::THUMBNAIL_DIRECTORY,
                        width: Article::THUMBNAIL_WIDTH,
                        height: Article::THUMBNAIL_HEIGHT,
                        maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
                        allowedMimes: ArticleMediaService::ALLOWED_MIMES,
                    ),
                    TextInput::make('image_alt')
                        ->label('Teks Alternatif Gambar (Alt Text)')
                        ->maxLength(160)
                        ->placeholder('cth: Proses penyimpanan dingin di fasilitas RPA')
                        ->helperText('Membantu aksesibilitas dan SEO. Jika kosong akan menggunakan judul artikel.'),
                    TextEntry::make('thumbnail_mode')
                        ->label('Sumber Thumbnail Saat Ini')
                        ->state(fn (?Article $record): string => $record?->is_thumbnail_manual
                            ? 'Unggahan Manual (tidak ditimpa saat gambar utama diganti)'
                            : 'Otomatis 16:9 (600×338 px WebP dari gambar utama)'),
                ]),

            Section::make('Produk Terkait (Opsional)')
                ->schema([
                    Select::make('products')
                        ->label('Produk Terkait')
                        ->relationship('products', 'name')
                        ->multiple()
                        ->preload()
                        ->searchable()
                        ->helperText('Jika dipilih, halaman detail artikel akan menampilkan tombol permintaan penawaran dengan nama produk terisi otomatis.'),
                ]),

            Section::make('Publikasi & Penjadwalan')
                ->columns(2)
                ->schema([
                    Select::make('status')
                        ->label('Status Artikel')
                        ->options(Article::STATUSES)
                        ->default(Article::STATUS_DRAFT)
                        ->required()
                        ->live(),
                    DateTimePicker::make('published_at')
                        ->label('Waktu Terbit (WIB)')
                        ->timezone('Asia/Jakarta')
                        ->seconds(false)
                        ->native(false)
                        ->required(fn (Get $get): bool => $get('status') === Article::STATUS_SCHEDULED)
                        ->visible(fn (Get $get): bool => in_array($get('status'), [Article::STATUS_SCHEDULED, Article::STATUS_PUBLISHED], true))
                        ->helperText('Untuk status Terjadwal, artikel otomatis tampil publik setelah waktu ini terlewati.'),
                ]),
        ]);
    }
}
