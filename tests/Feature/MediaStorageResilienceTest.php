<?php

use App\Models\Article;
use App\Models\Certification;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\Setting;
use App\Services\MediaStorageService;
use Aws\Command;
use Aws\S3\Exception\S3Exception;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

function configureS3PublicDisk(): void
{
    config()->set('image.disk', 's3');
    config()->set('filesystems.cv_disk', 's3');
    config()->set('filesystems.disks.s3.driver', 's3');
    config()->set('filesystems.disks.s3.bucket', 'rpa-puj');
    config()->set('filesystems.disks.s3.endpoint', 'http://192.168.102.176:9000');
}

test('s3 media urls resolve properly for products, categories, product images, articles, certifications, settings, and picture component', function (): void {
    configureS3PublicDisk();
    Storage::fake('s3');
    Storage::fake('media_pending');

    $category = new ProductCategory(['image' => 'categories/karkas.webp']);
    $product = new Product(['thumbnail' => 'products/ayam-utuh.webp']);
    $productImage = new ProductImage(['path' => 'products/gallery/detail.webp']);
    $article = new Article(['image_path' => 'articles/main.webp', 'thumbnail_path' => 'articles/thumbnails/card.webp']);

    expect($category->image_url)->toBe(url('/storage/categories/karkas.webp'))
        ->and($product->thumbnail_url)->toBe(url('/storage/products/ayam-utuh.webp'))
        ->and($productImage->url)->toBe(url('/storage/products/gallery/detail.webp'))
        ->and($article->image_url)->toBe(url('/storage/articles/main.webp'))
        ->and($article->thumbnail_url)->toBe(url('/storage/articles/thumbnails/card.webp'));

    // Private cvs prefix must never resolve to a public URL
    expect(ProductCategory::existingImageUrl('cvs/rahasia.pdf'))->toBeNull();

    // Blade <x-public.picture> resolves S3 relative path instead of falling back to default placeholder
    $rendered = Blade::render('<x-public.picture src="products/ayam-utuh.webp" alt="Ayam Utuh" />');
    expect($rendered)->toContain(url('/storage/products/ayam-utuh.webp'))
        ->not->toContain(ProductCategory::DEFAULT_IMAGE);

    // Certification::hasDocumentFile and Setting::hasCatalogPdf detect files stored on S3
    Storage::disk('s3')->put('certifications/halal.pdf', '%PDF-1.4 halal');
    Storage::disk('s3')->put('catalogs/katalog.pdf', '%PDF-1.4 katalog');

    $cert = new Certification(['document_path' => 'certifications/halal.pdf']);
    expect($cert->hasDocumentFile())->toBeTrue();
    expect(Setting::hasCatalogPdf(['catalog_pdf' => 'catalogs/katalog.pdf']))->toBeTrue();
});

test('s3 write failure falls back to media_pending with sha256 outbox and serves immediately until synced', function (): void {
    configureS3PublicDisk();
    Storage::fake('media_pending');

    $webpBytes = "RIFF\x12\x00\x00\x00WEBPVP8 sample-bytes";
    $objectKey = 'products/fallback-sample.webp';

    // Simulate S3 write outage
    $failingS3 = Mockery::mock(Filesystem::class);
    $failingS3->shouldReceive('put')->once()->andThrow(new RuntimeException('Connection timed out'));
    Storage::set('s3', $failingS3);

    $service = app(MediaStorageService::class);
    $stored = $service->storeBytes($webpBytes, $objectKey, 's3', 'image/webp', 'public');

    expect($stored)->toBeTrue();

    $outbox = DB::table('media_storage_outbox')->where('object_key', $objectKey)->first();
    expect($outbox)->not->toBeNull()
        ->and($outbox->status)->toBe('pending')
        ->and($outbox->checksum)->toBe(hash('sha256', $webpBytes))
        ->and($outbox->local_path)->not->toBeNull();

    Storage::disk('media_pending')->assertExists((string) $outbox->local_path);

    // Public route serves immediately from Layer 1 (media_pending) without caching temporary state
    $pendingResponse = $this->get('/storage/'.$objectKey);
    $pendingResponse->assertOk()
        ->assertHeader('Content-Type', 'image/webp')
        ->assertHeader('X-Content-Type-Options', 'nosniff');
    expect((string) $pendingResponse->headers->get('Cache-Control'))->toContain('no-store')
        ->and($pendingResponse->getContent())->toBe($webpBytes);

    // Simulate RustFS recovery and run media:sync-pending
    $recoveredS3 = Storage::fake('s3');
    DB::table('media_storage_outbox')
        ->where('id', $outbox->id)
        ->update(['next_retry_at' => now()->subMinute()]);

    $this->artisan('media:sync-pending')->assertSuccessful();

    $synced = DB::table('media_storage_outbox')->where('id', $outbox->id)->first();
    expect($synced->status)->toBe('synced')
        ->and($synced->local_path)->toBeNull()
        ->and($synced->synced_at)->not->toBeNull();

    Storage::disk('media_pending')->assertMissing((string) $outbox->local_path);
    $recoveredS3->assertExists($objectKey);
    expect($recoveredS3->get($objectKey))->toBe($webpBytes);

    // Public route now streams from S3 with public cache & ETag
    $syncedResponse = $this->get('/storage/'.$objectKey);
    $syncedResponse->assertOk()
        ->assertHeader('Content-Type', 'image/webp');
    expect($syncedResponse->headers->get('ETag'))->not->toBeNull()
        ->and((string) $syncedResponse->headers->get('Cache-Control'))->toContain('max-age=604800');
});

test('public media route returns non-cacheable svg placeholder on image outage, 503 on pdf outage, and 404 on genuine missing key', function (): void {
    configureS3PublicDisk();
    Storage::fake('media_pending');

    // 1. Simulate S3 network/503 outage
    $outageS3 = Mockery::mock(Filesystem::class);
    $outageS3->shouldReceive('readStream')->andThrow(new RuntimeException('cURL error 28: Operation timed out'));
    Storage::set('s3', $outageS3);

    $imgResponse = $this->get('/storage/products/outage.webp');
    $imgResponse->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml')
        ->assertHeader('X-Content-Type-Options', 'nosniff');
    expect((string) $imgResponse->headers->get('Cache-Control'))->toContain('no-store');

    $this->get('/storage/certifications/outage.pdf')->assertStatus(503);
    $this->get('/storage/cvs/secret.pdf')->assertNotFound();

    // 2. Simulate genuine S3 NoSuchKey (404)
    $notFoundS3 = Mockery::mock(Filesystem::class);
    $notFoundS3->shouldReceive('readStream')->andThrow(
        new S3Exception('NoSuchKey', new Command('GetObject'), ['code' => 'NoSuchKey'])
    );
    Storage::set('s3', $notFoundS3);

    $this->get('/storage/products/genuinely-missing.webp')->assertNotFound();
});

test('delete swallows storage exceptions and cleans up pending outbox copy safely', function (): void {
    configureS3PublicDisk();
    Storage::fake('media_pending');

    $objectKey = 'catalogs/old-catalog.pdf';
    $pdfBytes = "%PDF-1.4\n%%EOF\n";

    $failingS3 = Mockery::mock(Filesystem::class);
    $failingS3->shouldReceive('put')->andThrow(new RuntimeException('RustFS down'));
    $failingS3->shouldReceive('exists')->andThrow(new RuntimeException('RustFS down'));
    Storage::set('s3', $failingS3);

    $service = app(MediaStorageService::class);
    expect($service->storeBytes($pdfBytes, $objectKey, 's3', 'application/pdf', 'public'))->toBeTrue();

    $outbox = DB::table('media_storage_outbox')->where('object_key', $objectKey)->first();
    expect($outbox)->not->toBeNull();
    Storage::disk('media_pending')->assertExists((string) $outbox->local_path);

    // Must not throw 500 even while S3 throws exceptions
    $service->delete($objectKey, 's3', 'public');

    expect(DB::table('media_storage_outbox')->where('object_key', $objectKey)->exists())->toBeFalse();
    Storage::disk('media_pending')->assertMissing((string) $outbox->local_path);
});
