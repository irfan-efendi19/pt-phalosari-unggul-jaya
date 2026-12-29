<?php

use App\Filament\Resources\Articles\ArticleResource;
use App\Filament\Resources\Categories\CategoryResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use App\Services\ArticleHtmlSanitizer;
use App\Services\ArticleMediaService;
use App\Services\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;

test('only super admin and editor can access article and category admin resources', function (): void {
    $superAdmin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    $editor = User::factory()->create(['role' => 'editor', 'is_active' => true]);
    $sales = User::factory()->create(['role' => 'sales', 'is_active' => true]);
    $inactiveEditor = User::factory()->create(['role' => 'editor', 'is_active' => false]);

    $category = Category::factory()->create();
    $article = Article::factory()->create(['category_id' => $category->id, 'author_id' => $editor->id]);

    // Guest redirected to admin login
    $this->get('/admin/articles')->assertRedirect('/admin/login');
    $this->get('/admin/categories')->assertRedirect('/admin/login');

    // Super Admin allowed
    $this->actingAs($superAdmin);
    expect(ArticleResource::canViewAny())->toBeTrue()
        ->and(ArticleResource::canCreate())->toBeTrue()
        ->and(ArticleResource::canEdit($article))->toBeTrue()
        ->and(ArticleResource::canDelete($article))->toBeTrue()
        ->and(CategoryResource::canViewAny())->toBeTrue()
        ->and(CategoryResource::canCreate())->toBeTrue()
        ->and(CategoryResource::canEdit($category))->toBeTrue()
        ->and(CategoryResource::canDelete($category))->toBeFalse(); // still has article
    $this->get('/admin/articles')->assertOk();
    $this->get('/admin/articles/create')->assertOk()
        ->assertSee('Tulis Artikel')
        ->assertSee('data-rich-editor-tool="attachFiles"', false)
        ->assertSee('Sisipkan Gambar');
    $this->get("/admin/articles/{$article->id}/edit")->assertOk()
        ->assertSee('Status & Publikasi')
        ->assertSee('Gambar Utama')
        ->assertSee('Thumbnail Kustom')
        ->assertSee('data-rich-editor-tool="attachFiles"', false)
        ->assertSee('Sisipkan Gambar');
    $this->get('/admin/categories')->assertOk();

    // Editor allowed
    $this->flushSession();
    $this->actingAs($editor);
    expect(ArticleResource::canViewAny())->toBeTrue()
        ->and(ArticleResource::canCreate())->toBeTrue()
        ->and(CategoryResource::canViewAny())->toBeTrue();
    $this->get('/admin/articles')->assertOk();
    $this->get('/admin/articles/create')->assertOk()
        ->assertSee('Tulis Artikel')
        ->assertSee('data-rich-editor-tool="attachFiles"', false)
        ->assertSee('Sisipkan Gambar');
    $this->get("/admin/articles/{$article->id}/edit")->assertOk()
        ->assertSee('Status & Publikasi')
        ->assertSee('Gambar Utama')
        ->assertSee('Thumbnail Kustom')
        ->assertSee('data-rich-editor-tool="attachFiles"', false)
        ->assertSee('Sisipkan Gambar');
    $this->get('/admin/categories')->assertOk();

    // Sales denied
    $this->flushSession();
    $this->actingAs($sales);
    expect(ArticleResource::canViewAny())->toBeFalse()
        ->and(ArticleResource::canCreate())->toBeFalse()
        ->and(ArticleResource::canEdit($article))->toBeFalse()
        ->and(ArticleResource::canDelete($article))->toBeFalse()
        ->and(CategoryResource::canViewAny())->toBeFalse()
        ->and(CategoryResource::canCreate())->toBeFalse();
    $this->get('/admin/articles')->assertForbidden();
    $this->get('/admin/categories')->assertForbidden();

    // Inactive editor denied
    $this->flushSession();
    $this->actingAs($inactiveEditor);
    expect(ArticleResource::canViewAny())->toBeFalse()
        ->and(CategoryResource::canViewAny())->toBeFalse();
});

test('category resource allows delete only when category has no articles', function (): void {
    $editor = User::factory()->create(['role' => 'editor', 'is_active' => true]);
    $this->actingAs($editor);

    $emptyCategory = Category::factory()->create();
    $usedCategory = Category::factory()->create();
    Article::factory()->create(['category_id' => $usedCategory->id, 'author_id' => $editor->id]);

    expect(CategoryResource::canDelete($emptyCategory))->toBeTrue()
        ->and(CategoryResource::canDelete($usedCategory))->toBeFalse();
});

test('auto thumbnail generates 1200x630 webp and updates when main image changes', function (): void {
    Storage::fake('public');

    $optimizer = app(ImageOptimizer::class);
    $mediaService = app(ArticleMediaService::class);

    $firstUpload = UploadedFile::fake()->image('hero-1.jpg', 1200, 900);
    $firstImagePath = $optimizer->store(
        file: $firstUpload,
        directory: ArticleMediaService::IMAGE_DIRECTORY,
        maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
        allowedMimes: ArticleMediaService::ALLOWED_MIMES,
    );

    $article = Article::factory()->published()->create([
        'image_path' => $firstImagePath,
        'thumbnail_path' => null,
        'is_thumbnail_manual' => false,
    ]);

    $mediaService->syncThumbnail($article);
    $article->refresh();

    expect($article->is_thumbnail_manual)->toBeFalse()
        ->and($article->thumbnail_path)->not->toBeNull()
        ->and($article->thumbnail_path)->toEndWith('.webp');

    Storage::disk('public')->assertExists($article->thumbnail_path);

    $dimensions = ImageManager::gd()->read(Storage::disk('public')->get($article->thumbnail_path));
    expect($dimensions->width())->toBe(1200)
        ->and($dimensions->height())->toBe(630);

    // Replace main image -> auto thumbnail should regenerate
    $oldThumb = $article->thumbnail_path;
    $secondUpload = UploadedFile::fake()->image('hero-2.png', 1000, 1000);
    $secondImagePath = $optimizer->store(
        file: $secondUpload,
        directory: ArticleMediaService::IMAGE_DIRECTORY,
        maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
        allowedMimes: ArticleMediaService::ALLOWED_MIMES,
    );

    $article->update(['image_path' => $secondImagePath]);
    $mediaService->syncThumbnail($article, previousImagePath: $firstImagePath, previousThumbnailPath: $oldThumb);
    $article->refresh();

    expect($article->thumbnail_path)->not->toBe($oldThumb);
    Storage::disk('public')->assertMissing($oldThumb);
    Storage::disk('public')->assertMissing($firstImagePath);
    Storage::disk('public')->assertExists($article->thumbnail_path);
});

test('manual thumbnail is not overwritten when main image is replaced and can be reset', function (): void {
    Storage::fake('public');

    $optimizer = app(ImageOptimizer::class);
    $mediaService = app(ArticleMediaService::class);

    $mainImage = $optimizer->store(
        file: UploadedFile::fake()->image('main-1.jpg', 1200, 800),
        directory: ArticleMediaService::IMAGE_DIRECTORY,
        maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
        allowedMimes: ArticleMediaService::ALLOWED_MIMES,
    );
    $manualThumb = $optimizer->storeThumbnailFromUpload(
        file: UploadedFile::fake()->image('manual.png', 800, 800),
        directory: ArticleMediaService::THUMBNAIL_DIRECTORY,
        width: Article::THUMBNAIL_WIDTH,
        height: Article::THUMBNAIL_HEIGHT,
        maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
        allowedMimes: ArticleMediaService::ALLOWED_MIMES,
    );

    $article = Article::factory()->published()->create([
        'image_path' => $mainImage,
        'thumbnail_path' => $manualThumb,
        'is_thumbnail_manual' => true,
    ]);

    $newMainImage = $optimizer->store(
        file: UploadedFile::fake()->image('main-2.jpg', 1200, 800),
        directory: ArticleMediaService::IMAGE_DIRECTORY,
        maxUploadKb: Article::MAX_IMAGE_UPLOAD_KB,
        allowedMimes: ArticleMediaService::ALLOWED_MIMES,
    );

    $article->update(['image_path' => $newMainImage]);
    $mediaService->syncThumbnail(
        article: $article,
        previousImagePath: $mainImage,
        previousThumbnailPath: $manualThumb,
        thumbnailChanged: false,
    );
    $article->refresh();

    expect($article->is_thumbnail_manual)->toBeTrue()
        ->and($article->thumbnail_path)->toBe($manualThumb);
    Storage::disk('public')->assertExists($manualThumb);

    // Reset back to automatic thumbnail
    $mediaService->resetToAutomaticThumbnail($article);
    $article->refresh();

    expect($article->is_thumbnail_manual)->toBeFalse()
        ->and($article->thumbnail_path)->not->toBe($manualThumb);
    Storage::disk('public')->assertMissing($manualThumb);
    Storage::disk('public')->assertExists($article->thumbnail_path);
});

test('article html sanitizer strips scripts event handlers and dangerous urls', function (): void {
    $sanitizer = app(ArticleHtmlSanitizer::class);

    $dirty = '<p>Teks aman</p>'
        .'<script>alert("xss")</script>'
        .'<img src="/storage/articles/content/foto.webp" alt="Foto" data-id="articles/content/foto.webp" onerror="alert(1)">'
        .'<a href="javascript:alert(1)" onclick="alert(2)">Klik</a>'
        .'<a href="https://rpa.phalosari.co.id">Tautan Aman</a>'
        .'<iframe src="https://evil.test"></iframe>';

    $clean = $sanitizer->sanitize($dirty);

    expect($clean)
        ->toContain('Teks aman')
        ->toContain('https://rpa.phalosari.co.id')
        ->toContain('src="/storage/articles/content/foto.webp"')
        ->toContain('data-id="articles/content/foto.webp"')
        ->not->toContain('<script')
        ->not->toContain('alert(')
        ->not->toContain('onerror')
        ->not->toContain('onclick')
        ->not->toContain('javascript:')
        ->not->toContain('<iframe');
});

test('public media proxy allows articles prefix', function (): void {
    Storage::fake('public');

    $webpBytes = "RIFF\x12\x00\x00\x00WEBPVP8 ";
    Storage::disk('public')->put('articles/thumbnails/sample.webp', $webpBytes);

    $this->get('/storage/articles/thumbnails/sample.webp')
        ->assertOk()
        ->assertHeader('Content-Type', 'image/webp')
        ->assertHeader('X-Content-Type-Options', 'nosniff');
});
