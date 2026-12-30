<?php

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

test('article index paginates 9 per page newest first and excludes drafts and future scheduled', function (): void {
    $category = Category::factory()->create(['name' => 'Panduan Produk', 'slug' => 'panduan-produk']);

    $oldest = Article::factory()->published(now()->subDays(12))->create([
        'category_id' => $category->id,
        'title' => 'Artikel Paling Lama',
    ]);

    Article::factory()->count(9)->sequence(
        fn ($sequence) => [
            'category_id' => $category->id,
            'title' => 'Artikel Terbaru '.($sequence->index + 1),
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => now()->subHours($sequence->index + 1),
        ],
    )->create();

    $draft = Article::factory()->draft()->create([
        'category_id' => $category->id,
        'title' => 'Rahasia Draf Internal',
    ]);
    $scheduledFuture = Article::factory()->scheduled(now()->addDays(5))->create([
        'category_id' => $category->id,
        'title' => 'Artikel Masa Depan Terjadwal',
    ]);

    $page1 = $this->get(route('articles.index'))->assertOk();
    $page1->assertSee('Artikel Terbaru 1')
        ->assertDontSee($oldest->title)
        ->assertDontSee($draft->title)
        ->assertDontSee($scheduledFuture->title);

    $page2 = $this->get(route('articles.index', ['page' => 2]))->assertOk();
    $page2->assertSee($oldest->title);
});

test('article search filters title and excerpt and shows empty message when none found', function (): void {
    Article::factory()->published()->create([
        'title' => 'Panduan Rantai Dingin Modern',
        'excerpt' => 'Ringkasan umum artikel pertama.',
    ]);
    Article::factory()->published()->create([
        'title' => 'Artikel Umum Kedua',
        'excerpt' => 'Tips khusus pengemasan vakum higienis.',
    ]);
    Article::factory()->draft()->create([
        'title' => 'Panduan Rantai Dingin Draf',
    ]);

    $this->get(route('articles.index', ['q' => 'Rantai Dingin']))
        ->assertOk()
        ->assertSee('Panduan Rantai Dingin Modern')
        ->assertDontSee('Artikel Umum Kedua')
        ->assertDontSee('Panduan Rantai Dingin Draf');

    $this->get(route('articles.index', ['q' => 'pengemasan vakum']))
        ->assertOk()
        ->assertSee('Artikel Umum Kedua')
        ->assertDontSee('Panduan Rantai Dingin Modern');

    $this->get(route('articles.index', ['q' => 'kata-tidak-ada-xyz']))
        ->assertOk()
        ->assertSee('Belum Ada Artikel yang Ditemukan');
});

test('draft and future scheduled articles return 404 publicly and are excluded from sitemap', function (): void {
    $published = Article::factory()->published()->create(['slug' => 'artikel-terbit-uji']);
    $scheduledPast = Article::factory()->scheduled(now()->subMinutes(10))->create(['slug' => 'artikel-jadwal-lewat']);
    $scheduledFuture = Article::factory()->scheduled(now()->addDays(2))->create(['slug' => 'artikel-jadwal-nanti']);
    $draft = Article::factory()->draft()->create(['slug' => 'artikel-draf-uji']);

    $this->get(route('articles.show', $published))->assertOk();
    $this->get(route('articles.show', $scheduledPast))->assertOk();
    $this->get(route('articles.show', $scheduledFuture))->assertNotFound();
    $this->get(route('articles.show', $draft))->assertNotFound();

    $sitemap = $this->get(route('sitemap'))->assertOk();
    $sitemap->assertSee(route('articles.index'), false)
        ->assertSee(route('articles.show', $published), false)
        ->assertSee(route('articles.show', $scheduledPast), false)
        ->assertDontSee(route('articles.show', $scheduledFuture), false)
        ->assertDontSee(route('articles.show', $draft), false);
});

test('admin preview route requires super admin or editor and renders noindex banner', function (): void {
    $draft = Article::factory()->draft()->create(['title' => 'Pratinjau Draf Khusus']);
    $sales = User::factory()->create(['role' => 'sales', 'is_active' => true]);
    $editor = User::factory()->create(['role' => 'editor', 'is_active' => true]);

    $this->get(route('articles.preview', $draft))->assertRedirect('/login');

    $this->actingAs($sales)
        ->get(route('articles.preview', $draft))
        ->assertForbidden();

    $this->actingAs($editor)
        ->get(route('articles.preview', $draft))
        ->assertOk()
        ->assertSee('Mode Pratinjau Admin')
        ->assertSee('Pratinjau Draf Khusus')
        ->assertSee('noindex, nofollow', false);
});

test('article detail sanitizes scripts shows max 3 related articles share buttons and product quote link', function (): void {
    Storage::fake('public');
    Storage::disk('public')->put('articles/main.webp', 'webp-main');
    Storage::disk('public')->put('articles/thumbnails/thumb.webp', 'webp-thumb');

    $category = Category::factory()->create(['name' => 'Ide Menu', 'slug' => 'ide-menu']);
    $otherCategory = Category::factory()->create(['name' => 'Berita', 'slug' => 'berita']);

    $productCategory = ProductCategory::query()->create([
        'name' => 'Karkas',
        'slug' => 'karkas',
        'is_active' => true,
    ]);
    $product = Product::query()->create([
        'product_category_id' => $productCategory->id,
        'name' => 'SP (Karkas Reguler)',
        'slug' => 'sp-karkas-reguler',
        'is_published' => true,
    ]);

    $article = Article::factory()->published()->create([
        'category_id' => $category->id,
        'title' => 'Ide Menu Ayam Panggang',
        'slug' => 'ide-menu-ayam-panggang',
        'excerpt' => 'Ringkasan ide menu ayam panggang.',
        'body' => '<p>Konten aman.</p><script>window.__xss=true</script><p onclick="alert(1)">Klik sini</p>',
        'image_path' => 'articles/main.webp',
        'image_alt' => 'Foto Utama Ayam Panggang',
        'thumbnail_path' => 'articles/thumbnails/thumb.webp',
    ]);
    $article->products()->attach($product->id);

    Article::factory()->count(4)->published()->create(['category_id' => $category->id]);
    $otherArticle = Article::factory()->published()->create([
        'category_id' => $otherCategory->id,
        'title' => 'Artikel Kategori Berbeda',
    ]);

    Setting::query()->updateOrCreate(
        ['key' => 'contact_whatsapp_contacts'],
        ['group' => 'contact', 'label' => 'Daftar Kontak WhatsApp Resmi', 'type' => 'textarea', 'value' => 'CS Test: 0812-3456-7890'],
    );

    $response = $this->get(route('articles.show', $article))->assertOk();
    $response->assertSee('Konten aman.')
        ->assertDontSee('<script>window.__xss=true</script>', false)
        ->assertDontSee('onclick=', false)
        ->assertSee('og:image" content="'.url('/storage/articles/thumbnails/thumb.webp').'"', false)
        ->assertSee('og:image:width" content="1200"', false)
        ->assertSee('og:image:height" content="630"', false)
        ->assertSee('og:image:type" content="image/webp"', false)
        ->assertSee('og:type" content="article"', false)
        ->assertSee('facebook.com/sharer/sharer.php', false)
        ->assertSee('wa.me/?text=', false)
        ->assertSee('x.com/intent/tweet', false)
        ->assertSee('linkedin.com/sharing/share-offsite', false)
        ->assertSee('aria-label="Bagikan ke Facebook"', false)
        ->assertSee('aria-label="Bagikan ke WhatsApp"', false)
        ->assertSee('aria-label="Bagikan ke X"', false)
        ->assertSee('aria-label="Bagikan ke LinkedIn"', false)
        ->assertSee('fa-link', false)
        ->assertSee('Minta Penawaran')
        ->assertSee('https://wa.me/6281234567890?text='.rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta penawaran untuk produk: '.$product->name.'.'), false)
        ->assertDontSee($otherArticle->title);

    // Ensure max 3 related articles shown
    expect(substr_count($response->getContent(), 'Baca Selengkapnya'))->toBe(3);

    // Visiting the contact link with a product query shows it in the WhatsApp CS card
    $this->get(route('contact', ['produk' => $product->name]))
        ->assertOk()
        ->assertSee('WhatsApp Customer Service')
        ->assertSee($product->name)
        ->assertSee('https://wa.me/6281234567890?text='.rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta penawaran untuk produk: '.$product->name.'.'), false)
        ->assertDontSee('Formulir Permintaan Penawaran');
});

test('home page shows latest 3 articles with lazy 16:9 thumbnails and navigation links', function (): void {
    Storage::fake('public');
    Storage::disk('public')->put('articles/thumbnails/card.webp', 'webp-card');

    Article::factory()->count(4)->sequence(
        fn ($sequence) => [
            'title' => 'Berita Beranda '.($sequence->index + 1),
            'image_alt' => 'Alt Berita Beranda '.($sequence->index + 1),
            'thumbnail_path' => 'articles/thumbnails/card.webp',
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => now()->subHours($sequence->index + 1),
        ],
    )->create();

    $response = $this->get(route('home'))->assertOk();
    $response->assertSee(route('articles.index'), false)
        ->assertSee('Berita Beranda 1')
        ->assertSee('Berita Beranda 2')
        ->assertSee('Berita Beranda 3')
        ->assertDontSee('Berita Beranda 4')
        ->assertSee('aspect-video', false)
        ->assertSee('loading="lazy"', false)
        ->assertSee('Alt Berita Beranda 1');
});

test('category listing page filters articles by category slug', function (): void {
    $catA = Category::factory()->create(['name' => 'Kategori Alpha', 'slug' => 'kategori-alpha']);
    $catB = Category::factory()->create(['name' => 'Kategori Beta', 'slug' => 'kategori-beta']);

    Article::factory()->published()->create(['category_id' => $catA->id, 'title' => 'Artikel Alpha']);
    Article::factory()->published()->create(['category_id' => $catB->id, 'title' => 'Artikel Beta']);

    $this->get(route('articles.category', $catA))
        ->assertOk()
        ->assertSee('Artikel Alpha')
        ->assertDontSee('Artikel Beta');
});
