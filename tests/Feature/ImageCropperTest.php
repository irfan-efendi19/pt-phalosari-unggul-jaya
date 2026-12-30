<?php

use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\ProductCategories\Pages\EditProductCategory;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Livewire\Livewire;

beforeEach(function (): void {
    Storage::fake('public');
});

test('product form configures cropper.js for og image size on thumbnail and gallery', function (): void {
    $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    $this->actingAs($admin);

    $component = Livewire::test(CreateProduct::class);
    $form = $component->instance()->form;

    /** @var FileUpload $thumbnail */
    $thumbnail = $form->getComponent(fn ($c): bool => $c instanceof FileUpload && $c->getName() === 'thumbnail');
    expect($thumbnail)->toBeInstanceOf(FileUpload::class)
        ->and($thumbnail->hasImageEditor())->toBeTrue()
        ->and($thumbnail->getImageEditorMode())->toBe(1)
        ->and($thumbnail->getImageAspectRatio())->toBe('1200:630')
        ->and($thumbnail->shouldAutomaticallyOpenImageEditorForAspectRatio())->toBeTrue()
        ->and($thumbnail->shouldAutomaticallyCropImagesToAspectRatio())->toBeTrue()
        ->and($thumbnail->getAutomaticallyResizeImagesWidth())->toBe('1200')
        ->and($thumbnail->getAutomaticallyResizeImagesHeight())->toBe('630')
        ->and($thumbnail->shouldAutomaticallyUpscaleImagesWhenResizing())->toBeFalse()
        ->and($thumbnail->getImageEditorViewportWidth())->toBe(360)
        ->and($thumbnail->getImageEditorViewportHeight())->toBe(189)
        ->and($thumbnail->getImageEditorAspectRatioOptionsForJs())->toBe([])
        ->and($thumbnail->getAcceptedFileTypes())->toContain('image/webp')
        ->and($thumbnail->getAcceptedFileTypes())->not->toContain('image/*');

    /** @var Repeater $galleryRepeater */
    $galleryRepeater = $form->getComponent(fn ($c): bool => $c instanceof Repeater && $c->getName() === 'images');
    $childSchemas = $galleryRepeater->getChildSchemas();
    $firstSchema = reset($childSchemas);

    /** @var FileUpload|null $galleryPath */
    $galleryPath = $firstSchema !== false ? $firstSchema->getComponent(fn ($c): bool => $c instanceof FileUpload && $c->getName() === 'path') : null;

    expect($galleryPath)->toBeInstanceOf(FileUpload::class)
        ->and($galleryPath->hasImageEditor())->toBeTrue()
        ->and($galleryPath->getImageEditorMode())->toBe(1)
        ->and($galleryPath->getImageEditorViewportWidth())->toBe(1200)
        ->and($galleryPath->getImageEditorViewportHeight())->toBe(630)
        ->and($galleryPath->shouldAutomaticallyOpenImageEditorForAspectRatio())->toBeFalse()
        ->and($galleryPath->getImageEditorAspectRatioOptionsForJs())->toHaveKey('1200:630');

    $this->get('/admin/products/create')
        ->assertOk()
        ->assertSee('automaticallyOpenImageEditorForAspectRatio', false)
        ->assertSee('Cropper.js', false)
        ->assertSee('1200×630', false);
});

test('article form configures cropper.js for og image size on thumbnail and main image', function (): void {
    $editor = User::factory()->create(['role' => 'editor', 'is_active' => true]);
    $this->actingAs($editor);

    $component = Livewire::test(CreateArticle::class);
    $form = $component->instance()->form;

    /** @var FileUpload $mainImage */
    $mainImage = $form->getComponent(fn ($c): bool => $c instanceof FileUpload && $c->getName() === 'image_path');
    expect($mainImage)->toBeInstanceOf(FileUpload::class)
        ->and($mainImage->hasImageEditor())->toBeTrue()
        ->and($mainImage->getImageEditorMode())->toBe(1)
        ->and($mainImage->getImageEditorViewportWidth())->toBe(1200)
        ->and($mainImage->getImageEditorViewportHeight())->toBe(630)
        ->and($mainImage->shouldAutomaticallyOpenImageEditorForAspectRatio())->toBeFalse()
        ->and($mainImage->getImageEditorAspectRatioOptionsForJs())->toHaveKey('1200:630')
        ->and($mainImage->getAcceptedFileTypes())->toBe(['image/jpeg', 'image/png', 'image/webp']);

    /** @var FileUpload $thumbnail */
    $thumbnail = $form->getComponent(fn ($c): bool => $c instanceof FileUpload && $c->getName() === 'thumbnail_path');
    expect($thumbnail)->toBeInstanceOf(FileUpload::class)
        ->and($thumbnail->hasImageEditor())->toBeTrue()
        ->and($thumbnail->getImageEditorMode())->toBe(1)
        ->and($thumbnail->getImageAspectRatio())->toBe('1200:630')
        ->and($thumbnail->shouldAutomaticallyOpenImageEditorForAspectRatio())->toBeTrue()
        ->and($thumbnail->shouldAutomaticallyCropImagesToAspectRatio())->toBeTrue()
        ->and($thumbnail->getAutomaticallyResizeImagesWidth())->toBe('1200')
        ->and($thumbnail->getAutomaticallyResizeImagesHeight())->toBe('630')
        ->and($thumbnail->shouldAutomaticallyUpscaleImagesWhenResizing())->toBeFalse()
        ->and($thumbnail->getImageEditorViewportWidth())->toBe(360)
        ->and($thumbnail->getImageEditorViewportHeight())->toBe(189)
        ->and($thumbnail->getImageEditorAspectRatioOptionsForJs())->toBe([])
        ->and($thumbnail->getAcceptedFileTypes())->toBe(['image/jpeg', 'image/png', 'image/webp']);

    $this->get('/admin/articles/create')
        ->assertOk()
        ->assertSee('Unggah Thumbnail 1200×630', false)
        ->assertSee('1200×630 px WebP', false)
        ->assertDontSee('1200?630', false)
        ->assertDontSee('600×338', false);
});

test('product thumbnail rejects non-og aspect ratio and accepts 1200x630', function (): void {
    $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    $category = ProductCategory::query()->create([
        'name' => 'Kategori Crop Test',
        'slug' => 'kategori-crop-test',
        'sort_order' => 1,
        'is_active' => true,
    ]);
    $this->actingAs($admin);

    Livewire::test(CreateProduct::class)
        ->fillForm([
            'product_category_id' => $category->id,
            'name' => 'Produk Rasio Salah',
            'slug' => 'produk-rasio-salah',
            'storage_type' => 'frozen',
            'images' => [],
            'thumbnail' => UploadedFile::fake()->image('square.jpg', 800, 800),
        ])
        ->call('create')
        ->assertHasFormErrors(['thumbnail']);

    Livewire::test(CreateProduct::class)
        ->fillForm([
            'product_category_id' => $category->id,
            'name' => 'Produk Rasio OG',
            'slug' => 'produk-rasio-og',
            'storage_type' => 'frozen',
            'is_published' => true,
            'images' => [],
            'thumbnail' => UploadedFile::fake()->image('og.jpg', 1200, 630),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $product = Product::query()->where('slug', 'produk-rasio-og')->firstOrFail();
    $savedImage = ImageManager::gd()->read(Storage::disk('public')->get($product->thumbnail));
    expect($savedImage->width())->toBe(1200)
        ->and($savedImage->height())->toBe(630);
});

test('article manual thumbnail rejects non-og aspect ratio and accepts 1200x630', function (): void {
    $editor = User::factory()->create(['role' => 'editor', 'is_active' => true]);
    $category = Category::factory()->create();
    $this->actingAs($editor);

    Livewire::test(CreateArticle::class)
        ->fillForm([
            'title' => 'Artikel Rasio Salah',
            'slug' => 'artikel-rasio-salah',
            'excerpt' => 'Ringkasan artikel uji rasio thumbnail.',
            'body' => '<p>Isi artikel uji.</p>',
            'status' => Article::STATUS_DRAFT,
            'category_id' => $category->id,
            'author_id' => $editor->id,
            'thumbnail_path' => UploadedFile::fake()->image('square.png', 800, 800),
        ])
        ->call('create')
        ->assertHasFormErrors(['thumbnail_path']);

    Livewire::test(CreateArticle::class)
        ->fillForm([
            'title' => 'Artikel Rasio OG',
            'slug' => 'artikel-rasio-og',
            'excerpt' => 'Ringkasan artikel uji rasio thumbnail.',
            'body' => '<p>Isi artikel uji.</p>',
            'status' => Article::STATUS_DRAFT,
            'category_id' => $category->id,
            'author_id' => $editor->id,
            'thumbnail_path' => UploadedFile::fake()->image('og.png', 1200, 630),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $article = Article::query()->where('slug', 'artikel-rasio-og')->firstOrFail();
    expect($article->is_thumbnail_manual)->toBeTrue()
        ->and($article->thumbnail_path)->toEndWith('.webp');

    $savedImage = ImageManager::gd()->read(Storage::disk('public')->get($article->thumbnail_path));
    expect($savedImage->width())->toBe(1200)
        ->and($savedImage->height())->toBe(630);
});

test('edit product category form configures cropper.js for og image size and enforces 1200x630', function (): void {
    $admin = User::factory()->create(['role' => 'super_admin', 'is_active' => true]);
    $category = ProductCategory::query()->create([
        'name' => 'Kategori Crop Edit',
        'slug' => 'kategori-crop-edit',
        'sort_order' => 1,
        'is_active' => true,
    ]);
    $this->actingAs($admin);

    $component = Livewire::test(EditProductCategory::class, ['record' => $category->getRouteKey()]);
    $form = $component->instance()->form;

    /** @var FileUpload $image */
    $image = $form->getComponent(fn ($c): bool => $c instanceof FileUpload && $c->getName() === 'image');
    expect($image)->toBeInstanceOf(FileUpload::class)
        ->and($image->hasImageEditor())->toBeTrue()
        ->and($image->getImageEditorMode())->toBe(1)
        ->and($image->getImageAspectRatio())->toBe('1200:630')
        ->and($image->shouldAutomaticallyOpenImageEditorForAspectRatio())->toBeTrue()
        ->and($image->shouldAutomaticallyCropImagesToAspectRatio())->toBeTrue()
        ->and($image->getAutomaticallyResizeImagesWidth())->toBe('1200')
        ->and($image->getAutomaticallyResizeImagesHeight())->toBe('630')
        ->and($image->shouldAutomaticallyUpscaleImagesWhenResizing())->toBeFalse()
        ->and($image->getImageEditorViewportWidth())->toBe(360)
        ->and($image->getImageEditorViewportHeight())->toBe(189)
        ->and($image->getImageEditorAspectRatioOptionsForJs())->toBe([])
        ->and($image->getAcceptedFileTypes())->toContain('image/webp')
        ->and($image->getAcceptedFileTypes())->not->toContain('image/*');

    $this->get("/admin/product-categories/{$category->id}/edit")
        ->assertOk()
        ->assertSee('automaticallyOpenImageEditorForAspectRatio', false)
        ->assertSee('Cropper.js', false)
        ->assertSee('1200×630', false);

    $component
        ->fillForm([
            'image' => UploadedFile::fake()->image('square.jpg', 800, 800),
        ])
        ->call('save')
        ->assertHasFormErrors(['image']);

    Livewire::test(EditProductCategory::class, ['record' => $category->getRouteKey()])
        ->fillForm([
            'image' => UploadedFile::fake()->image('og.jpg', 1200, 630),
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $category->refresh();
    expect($category->image)->toEndWith('.webp');

    $savedImage = ImageManager::gd()->read(Storage::disk('public')->get($category->image));
    expect($savedImage->width())->toBe(1200)
        ->and($savedImage->height())->toBe(630);
});
