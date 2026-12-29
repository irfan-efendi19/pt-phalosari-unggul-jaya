<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use Database\Seeders\ArticleSampleSeeder;
use Database\Seeders\CategorySeeder;

test('category seeder creates the five initial categories idempotently', function (): void {
    $this->seed(CategorySeeder::class);
    $this->seed(CategorySeeder::class);

    expect(Category::query()->count())->toBe(5);
    expect(Category::query()->pluck('name')->all())->toContain(
        'Panduan Produk',
        'Penyimpanan & Rantai Dingin',
        'Keamanan Pangan & Halal',
        'Ide Menu',
        'Berita Perusahaan',
    );
});

test('article visible scope returns only published and past scheduled articles', function (): void {
    $published = Article::factory()->published()->create();
    $scheduledPast = Article::factory()->scheduled(now()->subMinute())->create();
    $scheduledFuture = Article::factory()->scheduled(now()->addHour())->create();
    $draft = Article::factory()->draft()->create();
    $trashed = Article::factory()->published()->create();
    $trashed->delete();

    $visibleIds = Article::query()->visible()->pluck('id')->all();

    expect($visibleIds)->toContain($published->id, $scheduledPast->id)
        ->not->toContain($scheduledFuture->id, $draft->id, $trashed->id);

    expect($published->isVisible())->toBeTrue()
        ->and($scheduledPast->isVisible())->toBeTrue()
        ->and($scheduledFuture->isVisible())->toBeFalse()
        ->and($draft->isVisible())->toBeFalse();
});

test('category cannot be deleted while it still has articles including soft deleted ones', function (): void {
    $category = Category::factory()->create();
    $article = Article::factory()->create(['category_id' => $category->id]);

    expect($category->delete())->toBeFalse();
    expect(Category::query()->whereKey($category->id)->exists())->toBeTrue();

    $article->delete(); // soft delete
    expect($category->delete())->toBeFalse();
    expect(Category::query()->whereKey($category->id)->exists())->toBeTrue();

    $article->forceDelete();
    expect($category->delete())->toBeTrue();
    expect(Category::query()->whereKey($category->id)->exists())->toBeFalse();
});

test('article relates optionally to multiple products', function (): void {
    $productCategory = ProductCategory::query()->create([
        'name' => 'Kategori Uji',
        'slug' => 'kategori-uji',
        'is_active' => true,
    ]);
    $product = Product::query()->create([
        'product_category_id' => $productCategory->id,
        'name' => 'Produk Uji',
        'slug' => 'produk-uji',
        'is_published' => true,
    ]);

    $article = Article::factory()->published()->create();
    expect($article->products)->toHaveCount(0);

    $article->products()->attach($product->id);
    expect($article->fresh()->products)->toHaveCount(1)
        ->and($product->fresh()->articles)->toHaveCount(1);
});

test('article sample seeder creates clearly marked sample records outside production', function (): void {
    $this->seed(ArticleSampleSeeder::class);

    $titles = Article::query()->pluck('title');
    expect($titles->count())->toBeGreaterThanOrEqual(3);
    $titles->each(fn (string $title) => expect($title)->toContain('Contoh'));
});
