<?php

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\QuoteRequests\QuoteRequestResource;
use App\Filament\Resources\Users\UserResource;
use App\Mail\QuoteRequestConfirmationMail;
use App\Mail\QuoteRequestSalesNotificationMail;
use App\Models\ActivityLog;
use App\Models\CatalogDownload;
use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\QuoteRequest;
use App\Models\User;
use App\Services\ImageOptimizer;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

test('all public pages render successfully', function (): void {
    $category = ProductCategory::query()->firstOrFail();
    $product = Product::query()->firstOrFail();
    $job = JobOpening::query()->create([
        'title' => 'Staff QAQC (Posisi Uji)',
        'slug' => 'staff-qaqc-posisi-uji',
        'department' => 'QAQC',
        'location' => 'Jawa Timur',
        'description' => 'Deskripsi pekerjaan untuk pengujian.',
        'requirements' => 'Persyaratan untuk pengujian.',
        'is_published' => true,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('PT. Phalosari Unggul Jaya')
        ->assertSee('Fasilitas RPA PT. Phalosari Unggul Jaya')
        ->assertSee('Video Company Profile')
        ->assertSee('https://www.youtube.com/watch?v=crXbkPTZdbY', false)
        ->assertSee('https://www.youtube-nocookie.com/embed/crXbkPTZdbY', false)
        ->assertSee('ABF (Air Blast Freezer)')
        ->assertSee('Gudang Cold Storage')
        ->assertSee('Tanya Jawab Seputar Pasokan &amp; Layanan', false)
        ->assertSee('FAQPage')
        ->assertSee('Produk daging ayam apa saja yang tersedia?');
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Profil Perusahaan')
        ->assertSee('Video Company Profile')
        ->assertSee('https://www.youtube.com/watch?v=crXbkPTZdbY', false)
        ->assertSee('https://www.youtube-nocookie.com/embed/crXbkPTZdbY', false)
        ->assertSee('±35.000 ekor per hari')
        ->assertSee('Eviscerasi')
        ->assertSee('Marinasi')
        ->assertSee('ABF (Air Blast Freezer)')
        ->assertSee('±1.000 ton');
    $this->get(route('products.index'))->assertOk()->assertSee($product->name);
    $this->get(route('products.category', $category))->assertOk()->assertSee($category->name);
    $this->get(route('products.show', $product))->assertOk()->assertSee('Spesifikasi Standar QAQC');
    $this->get(route('certifications'))
        ->assertOk()
        ->assertSee('ID35320000001170220')
        ->assertSee('27845-QMS-001')
        ->assertSee('26 Oktober 2026 – 30 September 2029')
        ->assertSee('812021319027400050007')
        ->assertSee('PHD351704052400258')
        ->assertSee('812021319027400050008')
        ->assertSee('PHD351705052400183')
        ->assertSee('Laporan Hasil Uji Mikrobiologi, AI, dengan parameter sesuai SNI 1 bulan sekali.');
    $this->get(route('careers.index'))->assertOk()->assertSee($job->title);
    $this->get(route('careers.show', $job))->assertOk()->assertSee('Kirim Lamaran');
    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('WhatsApp Customer Service')
        ->assertDontSee('Formulir Resmi RFQ')
        ->assertDontSee('Formulir Permintaan Penawaran');
    $this->get(route('privacy'))->assertOk()->assertSee('UU PDP');
    $this->get(route('sitemap'))->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
    $this->get(route('robots'))->assertOk()->assertSee('Sitemap:');
});

test('product catalog filters by category and keyword', function (): void {
    $this->get(route('products.index', ['kategori' => 'mdm']))
        ->assertOk()
        ->assertSee('MDM Diva')
        ->assertSee('MDM Permata');

    $this->get(route('products.index', ['kategori' => 'parting']))
        ->assertOk()
        ->assertSee('Potongan Karkas Utuh')
        ->assertSee('Potongan Paha &amp; Dada', false)
        ->assertSee('AP 4')
        ->assertSee('Dada Utuh');

    $this->get(route('products.index', ['q' => 'SBB Dice']))
        ->assertOk()
        ->assertSee('SBB Dice');
});

test('product detail outputs 1200x630 Open Graph thumbnail metadata', function (): void {
    Storage::fake('public');

    $category = ProductCategory::query()->firstOrFail();
    $thumbnail = app(ImageOptimizer::class)->store(
        file: UploadedFile::fake()->image('produk.jpg', 800, 600),
        directory: 'products',
    );

    $product = Product::query()->create([
        'product_category_id' => $category->id,
        'name' => 'Produk Uji Open Graph dengan Nama Sangat Panjang Sekali untuk Menguji Batas Meta Title',
        'slug' => 'produk-uji-open-graph',
        'thumbnail' => $thumbnail,
        'is_published' => true,
    ])->refresh();

    expect($product->og_image)->not->toBeNull();

    $ogImage = ImageManager::gd()->read(Storage::disk('public')->get($product->og_image));
    expect($ogImage->width())->toBe(1200)
        ->and($ogImage->height())->toBe(630);

    $this->get(route('products.show', $product))
        ->assertOk()
        ->assertSee('og:type" content="product"', false)
        ->assertSee('og:image" content="'.$product->og_image_url.'"', false)
        ->assertSee('og:image:width" content="1200"', false)
        ->assertSee('og:image:height" content="630"', false)
        ->assertSee('og:image:type" content="image/webp"', false)
        ->assertSee('twitter:image" content="'.$product->og_image_url.'"', false)
        ->assertSee('Bagikan Produk')
        ->assertSee('facebook.com/sharer/sharer.php', false)
        ->assertSee('wa.me/?text=', false)
        ->assertSee('x.com/intent/tweet', false)
        ->assertSee('linkedin.com/sharing/share-offsite', false)
        ->assertSee('aria-label="Bagikan ke Facebook"', false)
        ->assertSee('aria-label="Bagikan ke WhatsApp"', false)
        ->assertSee('aria-label="Bagikan ke X"', false)
        ->assertSee('aria-label="Bagikan ke LinkedIn"', false)
        ->assertSee('fa-link', false);
});

test('catalog pdf download returns pdf and records download metric', function (): void {
    $response = $this->post(route('catalog.download'), [
        'name' => 'Andi Procurement',
        'company' => 'PT Mitra Kuliner',
        'email' => 'andi@mitrakuliner.id',
    ]);

    $response->assertOk();
    $response->assertHeader('Content-Type', 'application/pdf');
    expect($response->getContent())->toStartWith('%PDF-1.4');

    expect(CatalogDownload::query()->where('email', 'andi@mitrakuliner.id')->exists())->toBeTrue();
});

test('quote request form validates, blocks spam, saves lead, and queues emails', function (): void {
    Mail::fake();

    // Spam honeypot fails
    $this->post(route('quotes.store'), [
        'name' => 'Bot',
        'company' => 'Spam Co',
        'business_type' => 'Lainnya',
        'email' => 'bot@spam.test',
        'whatsapp' => '08123456789',
        'interested_products' => ['SP (Karkas Reguler)'],
        'monthly_volume' => '100 – 500 kg / bulan',
        'destination_city' => 'Surabaya',
        'privacy_agreed' => '1',
        'spam_answer' => '7',
        'website' => 'https://spam.example',
    ])->assertSessionHasErrors('website');

    // Valid quote submission
    $response = $this->post(route('quotes.store'), [
        'name' => 'Dewi Lestari',
        'company' => 'PT Rasa Nusantara',
        'business_type' => 'Katering / Jasa Boga',
        'email' => 'dewi@rasanusantara.co.id',
        'whatsapp' => '081299887766',
        'interested_products' => ['SP (Karkas Reguler)'],
        'monthly_volume' => '1 – 3 Ton / bulan',
        'destination_city' => 'Semarang',
        'notes' => 'Pengiriman rutin mingguan.',
        'privacy_agreed' => '1',
        'spam_answer' => '7',
    ]);

    $response->assertRedirect(route('contact'));
    $response->assertSessionHas('quote_success');

    $quote = QuoteRequest::query()->where('email', 'dewi@rasanusantara.co.id')->first();
    expect($quote)->not->toBeNull()
        ->and($quote->status)->toBe('baru')
        ->and($quote->company)->toBe('PT Rasa Nusantara');

    Mail::assertQueued(QuoteRequestConfirmationMail::class);
    Mail::assertQueued(QuoteRequestSalesNotificationMail::class);
});

test('career application uploads cv and records application', function (): void {
    Storage::fake('local');

    $job = JobOpening::query()->create([
        'title' => 'Staff QAQC (Posisi Uji)',
        'slug' => 'staff-qaqc-posisi-uji-lamaran',
        'department' => 'QAQC',
        'location' => 'Jawa Timur',
        'description' => 'Deskripsi pekerjaan untuk pengujian.',
        'requirements' => 'Persyaratan untuk pengujian.',
        'is_published' => true,
    ]);
    $file = UploadedFile::fake()->create('cv-pelamar.pdf', 250, 'application/pdf');

    $response = $this->post(route('careers.apply', $job), [
        'applicant_name' => 'Fajar Pratama',
        'email' => 'fajar@example.com',
        'phone' => '081234001122',
        'city' => 'Sidoarjo',
        'education' => 'S1 Teknologi Pangan',
        'experience_years' => '2 tahun',
        'cover_letter' => 'Siap bergabung dengan tim QAQC.',
        'cv' => $file,
        'privacy_agreed' => '1',
    ]);

    $response->assertRedirect(route('careers.show', $job));
    $response->assertSessionHas('career_success');

    $application = JobApplication::query()->where('email', 'fajar@example.com')->first();
    expect($application)->not->toBeNull();
    Storage::disk('local')->assertExists($application->cv_path);
});

test('filament admin access and role permissions work as specified', function (): void {
    $this->get('/admin')->assertRedirect('/admin/login');

    $superAdmin = User::query()->where('role', 'super_admin')->firstOrFail();
    $sales = User::query()->where('role', 'sales')->firstOrFail();

    $this->actingAs($superAdmin)->get('/admin')->assertOk();

    $quote = QuoteRequest::query()->create([
        'name' => 'Lead Uji',
        'company' => 'PT Uji Coba',
        'business_type' => 'Lainnya',
        'email' => 'lead.uji@example.com',
        'whatsapp' => '081200000000',
        'interested_products' => ['SP (Karkas Reguler)'],
        'monthly_volume' => '100 – 500 kg / bulan',
        'destination_city' => 'Surabaya',
        'status' => 'baru',
    ]);

    expect(UserResource::canViewAny())->toBeTrue()
        ->and(ProductResource::canCreate())->toBeTrue()
        ->and(QuoteRequestResource::canEdit($quote))->toBeTrue();

    // Activity logging when admin creates a category
    $category = ProductCategory::query()->create([
        'name' => 'Olahan Uji',
        'slug' => 'olahan-uji',
        'sort_order' => 99,
        'is_active' => true,
    ]);
    expect(ActivityLog::query()->where('subject_id', $category->id)->where('action', 'created')->exists())->toBeTrue();

    $this->flushSession();
    $this->actingAs($sales)->get('/admin')->assertOk();
    expect(UserResource::canViewAny())->toBeFalse()
        ->and(ProductResource::canCreate())->toBeFalse()
        ->and(QuoteRequestResource::canEdit($quote))->toBeTrue();
});
