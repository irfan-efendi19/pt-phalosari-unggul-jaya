<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Filament\Support\OptimizedFileUpload;
use App\Models\Article;
use App\Services\ArticleMediaService;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\RichEditorTool;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Grid::make(['default' => 1, 'lg' => 3])
                ->columnSpanFull()
                ->schema([
                    // Kolom utama (kiri): fokus menulis judul, ringkasan, dan isi artikel
                    Group::make()
                        ->columnSpan(['lg' => 2])
                        ->schema([
                            Section::make('Tulis Artikel')
                                ->description('Isi judul, ringkasan singkat, dan konten utama. Anda bisa menyisipkan gambar langsung di dalam isi artikel.')
                                ->icon(Heroicon::OutlinedDocumentText)
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Judul Artikel')
                                        ->placeholder('cth: Tips Memilih Potongan Ayam untuk Usaha Katering')
                                        ->required()
                                        ->maxLength(100)
                                        ->live(debounce: 300)
                                        ->hint(fn (?string $state): string => mb_strlen((string) $state).' / 100 karakter')
                                        ->afterStateUpdated(fn ($state, callable $set, ?string $operation) => $operation === 'create' && filled($state) ? $set('slug', Str::slug((string) $state)) : null),
                                    Textarea::make('excerpt')
                                        ->label('Ringkasan Singkat (Excerpt)')
                                        ->placeholder('Tulis 1–2 kalimat ringkas yang menggambarkan isi artikel...')
                                        ->required()
                                        ->maxLength(160)
                                        ->rows(3)
                                        ->live(debounce: 300)
                                        ->hint(fn (?string $state): string => mb_strlen((string) $state).' / 160 karakter')
                                        ->helperText('Tampil pada kartu daftar artikel, beranda, dan meta description SEO.'),
                                    OptimizedFileUpload::configureRichEditor(
                                        RichEditor::make('body')
                                            ->label('Isi Artikel')
                                            ->placeholder('Mulai tulis isi artikel di sini...')
                                            ->required()
                                            ->minHeight('26rem')
                                            ->toolbarButtons([
                                                ['h2', 'h3', 'paragraph'],
                                                ['bold', 'italic', 'underline', 'strike'],
                                                ['bulletList', 'orderedList', 'blockquote'],
                                                ['link', 'table', 'horizontalRule'],
                                                ['attachFiles'],
                                                ['clearFormatting', 'undo', 'redo'],
                                            ])
                                            ->tools([
                                                RichEditorTool::make('attachFiles')
                                                    ->label('Sisipkan Gambar')
                                                    ->hiddenLabel(false)
                                                    ->action(arguments: '{ alt: $getEditor().getAttributes(\'image\')?.alt, id: $getEditor().getAttributes(\'image\')?.id, src: $getEditor().getAttributes(\'image\')?.src }')
                                                    ->activeKey('image')
                                                    ->icon(Heroicon::OutlinedPhoto),
                                            ])
                                            ->getFileAttachmentUrlUsing(
                                                fn (mixed $file): ?string => is_string($file) ? Article::resolveMediaUrl($file) : null
                                            )
                                            ->helperText('Klik tombol "Sisipkan Gambar" di toolbar (atau tarik & lepas file gambar ke editor) untuk menambahkan foto ke dalam isi artikel. Format JPG, PNG, atau WebP (maks. 2 MB), otomatis dikonversi ke WebP.'),
                                        directory: ArticleMediaService::IMAGE_DIRECTORY.'/content',
                                        maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
                                        allowedMimesOverride: ArticleMediaService::ALLOWED_MIMES,
                                    ),
                                ]),
                        ]),

                    // Panel samping (kanan): publikasi, kategori, gambar, dan pengaturan lanjutan
                    Group::make()
                        ->columnSpan(['lg' => 1])
                        ->schema([
                            Section::make('Status & Publikasi')
                                ->icon(Heroicon::OutlinedPaperAirplane)
                                ->schema([
                                    ToggleButtons::make('status')
                                        ->label('Status Artikel')
                                        ->options(Article::STATUSES)
                                        ->icons([
                                            Article::STATUS_DRAFT => Heroicon::OutlinedPencilSquare,
                                            Article::STATUS_SCHEDULED => Heroicon::OutlinedClock,
                                            Article::STATUS_PUBLISHED => Heroicon::OutlinedCheckCircle,
                                        ])
                                        ->colors([
                                            Article::STATUS_DRAFT => 'gray',
                                            Article::STATUS_SCHEDULED => 'warning',
                                            Article::STATUS_PUBLISHED => 'success',
                                        ])
                                        ->default(Article::STATUS_DRAFT)
                                        ->inline()
                                        ->required()
                                        ->live(),
                                    DateTimePicker::make('published_at')
                                        ->label('Waktu Terbit (WIB)')
                                        ->timezone('Asia/Jakarta')
                                        ->seconds(false)
                                        ->native(false)
                                        ->required(fn (Get $get): bool => $get('status') === Article::STATUS_SCHEDULED)
                                        ->visible(fn (Get $get): bool => in_array($get('status'), [Article::STATUS_SCHEDULED, Article::STATUS_PUBLISHED], true))
                                        ->helperText('Untuk status Terjadwal, artikel otomatis tampil publik setelah waktu ini.'),
                                    Select::make('category_id')
                                        ->label('Kategori Artikel')
                                        ->relationship('category', 'name')
                                        ->required()
                                        ->preload()
                                        ->searchable()
                                        ->createOptionForm([
                                            TextInput::make('name')
                                                ->label('Nama Kategori')
                                                ->required()
                                                ->maxLength(120)
                                                ->live(onBlur: true)
                                                ->afterStateUpdated(fn ($state, callable $set) => filled($state) ? $set('slug', Str::slug((string) $state)) : null),
                                            TextInput::make('slug')
                                                ->label('Slug URL')
                                                ->required()
                                                ->unique('categories', 'slug')
                                                ->maxLength(140),
                                        ]),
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
                                ]),

                            Section::make('Gambar Utama')
                                ->description('Dipakai di halaman detail dan pratinjau media sosial (Open Graph).')
                                ->icon(Heroicon::OutlinedPhoto)
                                ->schema([
                                    OptimizedFileUpload::configureOgImageCropper(
                                        OptimizedFileUpload::configureImage(
                                            FileUpload::make('image_path')
                                                ->label('Foto Utama')
                                                ->imagePreviewHeight('170')
                                                ->helperText('JPG, PNG, atau WebP (maks. 2 MB). Klik ikon edit untuk memotong (preset Open Graph 1200×630 px). Otomatis dikompres ke WebP.'),
                                            directory: ArticleMediaService::IMAGE_DIRECTORY,
                                            maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
                                            allowedMimesOverride: ArticleMediaService::ALLOWED_MIMES,
                                        ),
                                        width: Article::THUMBNAIL_WIDTH,
                                        height: Article::THUMBNAIL_HEIGHT,
                                        enforceAspectRatio: false,
                                    ),
                                    TextInput::make('image_alt')
                                        ->label('Teks Alternatif (Alt Text)')
                                        ->maxLength(160)
                                        ->placeholder('cth: Penyimpanan dingin di fasilitas RPA')
                                        ->helperText('Jika kosong, memakai judul artikel.'),
                                    TextEntry::make('thumbnail_mode')
                                        ->label('Status Thumbnail Kartu')
                                        ->badge()
                                        ->color(fn (?Article $record): string => $record?->is_thumbnail_manual ? 'warning' : 'success')
                                        ->state(fn (?Article $record): string => $record?->is_thumbnail_manual
                                            ? 'Unggahan Manual (tidak ditimpa)'
                                            : 'Otomatis OG (1200×630 px WebP)'),
                                ]),

                            Section::make('Thumbnail Kustom (Opsional)')
                                ->description('Isi hanya jika ingin thumbnail kartu & Open Graph berbeda dari gambar utama.')
                                ->collapsible()
                                ->collapsed(fn (?Article $record): bool => ! ($record->is_thumbnail_manual ?? false))
                                ->schema([
                                    OptimizedFileUpload::configureOgImageCropper(
                                        OptimizedFileUpload::configureThumbnail(
                                            FileUpload::make('thumbnail_path')
                                                ->label('Unggah Thumbnail 1200×630')
                                                ->imagePreviewHeight('140')
                                                ->helperText('JPG, PNG, atau WebP (maks. 2 MB). Otomatis membuka Cropper.js ukuran Open Graph 1200×630 px dan dikonversi ke WebP.'),
                                            directory: ArticleMediaService::THUMBNAIL_DIRECTORY,
                                            width: Article::THUMBNAIL_WIDTH,
                                            height: Article::THUMBNAIL_HEIGHT,
                                            maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
                                            allowedMimes: ArticleMediaService::ALLOWED_MIMES,
                                        ),
                                        width: Article::THUMBNAIL_WIDTH,
                                        height: Article::THUMBNAIL_HEIGHT,
                                        enforceAspectRatio: true,
                                    ),
                                ]),

                            Section::make('Produk Terkait & URL')
                                ->description('Opsional — tautkan produk agar tombol penawaran terisi otomatis.')
                                ->collapsible()
                                ->schema([
                                    Select::make('products')
                                        ->label('Produk Terkait')
                                        ->relationship('products', 'name')
                                        ->multiple()
                                        ->preload()
                                        ->searchable(),
                                    TextInput::make('slug')
                                        ->label('Slug URL')
                                        ->required()
                                        ->unique(ignoreRecord: true)
                                        ->maxLength(180)
                                        ->prefix('/artikel/')
                                        ->helperText('Otomatis dibuat dari judul saat artikel baru dibuat.'),
                                ]),
                        ]),
                ]),
        ]);
    }
}
