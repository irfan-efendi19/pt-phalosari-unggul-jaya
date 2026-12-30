<?php

use App\Exceptions\ImageOptimizationException;
use App\Filament\Resources\Certifications\Pages\CreateCertification;
use App\Filament\Resources\ProductCategories\Pages\CreateProductCategory;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Models\Certification;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Services\ImageOptimizer;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Gif\Builder;
use Intervention\Image\ImageManager;
use Livewire\Livewire;

beforeEach(function (): void {
    Storage::fake('public');
});

/**
 * Create a temporary JPEG file on disk with optional EXIF Orientation + GPS tags.
 */
function makeSampleJpeg(int $width, int $height, int $quality = 95, bool $noisy = false): UploadedFile
{
    $image = imagecreatetruecolor($width, $height);

    if ($noisy) {
        // High-entropy gradient + noise so file size is substantial and compression is measurable.
        for ($y = 0; $y < $height; $y += 4) {
            for ($x = 0; $x < $width; $x += 4) {
                $color = imagecolorallocate(
                    $image,
                    ($x * 13 + $y * 7) % 256,
                    ($x * 5 + $y * 17) % 256,
                    ($x * 11 + $y * 3 + random_int(0, 60)) % 256,
                );
                imagefilledrectangle($image, $x, $y, $x + 3, $y + 3, $color);
            }
        }
    } else {
        $bg = imagecolorallocate($image, 43, 139, 203);
        imagefill($image, 0, 0, $bg);
        $accent = imagecolorallocate($image, 227, 119, 22);
        imagefilledrectangle($image, 0, 0, (int) ($width / 3), $height, $accent);
    }

    $tmpPath = tempnam(sys_get_temp_dir(), 'puj_jpg_').'.jpg';
    imagejpeg($image, $tmpPath, $quality);
    imagedestroy($image);

    return new UploadedFile($tmpPath, 'foto-kamera.jpg', 'image/jpeg', null, true);
}

/**
 * Build a minimal valid JPEG binary with an APP1 EXIF segment containing
 * Orientation = 6 (Rotate 90 CW) and GPS latitude metadata.
 */
function injectExifOrientationAndGps(string $jpegPath, int $orientation = 6): void
{
    $raw = file_get_contents($jpegPath);
    if ($raw === false || ! str_starts_with($raw, "\xFF\xD8")) {
        throw new RuntimeException('Invalid JPEG input');
    }

    // Little-endian TIFF header
    $tiff = "II\x2A\x00".pack('V', 8);

    // IFD0 has 2 entries: Orientation (0x0112) and GPSInfoIFDPointer (0x8825)
    $ifd0Offset = 8;
    $ifd0 = pack('v', 2);
    $ifd0 .= pack('vvVV', 0x0112, 3, 1, $orientation); // SHORT orientation
    $gpsIfdOffset = $ifd0Offset + 2 + (2 * 12) + 4; // right after IFD0
    $ifd0 .= pack('vvVV', 0x8825, 4, 1, $gpsIfdOffset); // LONG pointer to GPS IFD
    $ifd0 .= pack('V', 0); // Next IFD = none

    // GPS IFD with 1 entry: GPSLatitudeRef (0x0001) = "S\0"
    $gpsIfd = pack('v', 1);
    $gpsIfd .= pack('vvV', 0x0001, 2, 2)."S\x00\x00\x00";
    $gpsIfd .= pack('V', 0);

    $exifPayload = "Exif\x00\x00".$tiff.$ifd0.$gpsIfd;
    $app1Segment = "\xFF\xE1".pack('n', strlen($exifPayload) + 2).$exifPayload;

    $patched = "\xFF\xD8".$app1Segment.substr($raw, 2);
    file_put_contents($jpegPath, $patched);
}

function makeTransparentPng(int $width = 200, int $height = 200): UploadedFile
{
    $image = imagecreatetruecolor($width, $height);
    imagealphablending($image, false);
    imagesavealpha($image, true);

    $transparent = imagecolorallocatealpha($image, 0, 0, 0, 127);
    imagefilledrectangle($image, 0, 0, $width, $height, $transparent);

    $solid = imagecolorallocatealpha($image, 227, 119, 22, 0);
    imagefilledrectangle($image, 50, 50, 150, 150, $solid);

    $tmpPath = tempnam(sys_get_temp_dir(), 'puj_png_').'.png';
    imagepng($image, $tmpPath);
    imagedestroy($image);

    return new UploadedFile($tmpPath, 'logo-transparan.png', 'image/png', null, true);
}

function makeBmpFile(int $width = 120, int $height = 80): UploadedFile
{
    $image = imagecreatetruecolor($width, $height);
    $color = imagecolorallocate($image, 43, 139, 203);
    imagefill($image, 0, 0, $color);

    $tmpPath = tempnam(sys_get_temp_dir(), 'puj_bmp_').'.bmp';
    imagebmp($image, $tmpPath);
    imagedestroy($image);

    return new UploadedFile($tmpPath, 'scan.bmp', 'image/bmp', null, true);
}

function makeStaticGifFile(int $width = 120, int $height = 80): UploadedFile
{
    $image = imagecreatetruecolor($width, $height);
    $color = imagecolorallocate($image, 215, 31, 35);
    imagefill($image, 0, 0, $color);

    $tmpPath = tempnam(sys_get_temp_dir(), 'puj_gif_').'.gif';
    imagegif($image, $tmpPath);
    imagedestroy($image);

    return new UploadedFile($tmpPath, 'ikon.gif', 'image/gif', null, true);
}

function makeAnimatedGifFile(): UploadedFile
{
    $frame1 = imagecreatetruecolor(10, 10);
    imagefill($frame1, 0, 0, imagecolorallocate($frame1, 255, 0, 0));
    $f1 = tempnam(sys_get_temp_dir(), 'puj_gf1_').'.gif';
    imagegif($frame1, $f1);
    imagedestroy($frame1);

    $frame2 = imagecreatetruecolor(10, 10);
    imagefill($frame2, 0, 0, imagecolorallocate($frame2, 0, 255, 0));
    $f2 = tempnam(sys_get_temp_dir(), 'puj_gf2_').'.gif';
    imagegif($frame2, $f2);
    imagedestroy($frame2);

    $builder = Builder::canvas(10, 10, 0)
        ->addFrame($f1, 0.2)
        ->addFrame($f2, 0.2);

    $tmpPath = tempnam(sys_get_temp_dir(), 'puj_agif_').'.gif';
    file_put_contents($tmpPath, $builder->encode());

    @unlink($f1);
    @unlink($f2);

    return new UploadedFile($tmpPath, 'animasi.gif', 'image/gif', null, true);
}

function makeWebpFile(int $width, int $height, int $quality = 100): UploadedFile
{
    $image = imagecreatetruecolor($width, $height);
    for ($y = 0; $y < $height; $y += 4) {
        for ($x = 0; $x < $width; $x += 4) {
            $color = imagecolorallocate($image, ($x * 9) % 256, ($y * 13) % 256, (($x + $y) * 5) % 256);
            imagefilledrectangle($image, $x, $y, $x + 3, $y + 3, $color);
        }
    }

    $tmpPath = tempnam(sys_get_temp_dir(), 'puj_webp_').'.webp';
    imagewebp($image, $tmpPath, $quality);
    imagedestroy($image);

    return new UploadedFile($tmpPath, 'sudah-webp.webp', 'image/webp', null, true);
}

test('server supports webp conversion', function (): void {
    $support = app(ImageOptimizer::class)->checkServerSupport();

    expect($support['webp'])->toBeTrue()
        ->and($support['driver'])->toBeIn(['gd', 'imagick']);
});

test('converts jpg, png, static gif, bmp, and webp uploads to unique webp files only', function (): void {
    $optimizer = app(ImageOptimizer::class);

    $uploads = [
        makeSampleJpeg(800, 600),
        makeTransparentPng(400, 300),
        makeStaticGifFile(120, 80),
        makeBmpFile(120, 80),
        makeWebpFile(2400, 1200, 100),
    ];

    foreach ($uploads as $file) {
        $originalPath = $file->getRealPath();
        $path = $optimizer->store($file, 'products');

        expect($path)->toStartWith('products/')
            ->and($path)->toEndWith('.webp')
            ->and($path)->not->toContain(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

        Storage::disk('public')->assertExists($path);

        $bytes = Storage::disk('public')->get($path);
        expect(substr($bytes, 0, 4))->toBe('RIFF')
            ->and(substr($bytes, 8, 4))->toBe('WEBP');

        @unlink($originalPath);
    }

    expect(Storage::disk('public')->allFiles('products'))->toHaveCount(5);
});

test('scales down images wider than max_width proportionally without upscaling smaller ones', function (): void {
    config()->set('image.max_width', 1920);
    $optimizer = app(ImageOptimizer::class);

    // Wide image: 3840x2160 -> should become 1920x1080
    $wideFile = makeSampleJpeg(3840, 2160);
    $widePath = $optimizer->store($wideFile, 'banners');
    $wideImage = ImageManager::gd()->read(Storage::disk('public')->path($widePath));
    expect($wideImage->width())->toBe(1920)
        ->and($wideImage->height())->toBe(1080);
    @unlink($wideFile->getRealPath());

    // Small image: 640x480 -> must NOT be upscaled
    $smallFile = makeSampleJpeg(640, 480);
    $smallPath = $optimizer->store($smallFile, 'thumbs');
    $smallImage = ImageManager::gd()->read(Storage::disk('public')->path($smallPath));
    expect($smallImage->width())->toBe(640)
        ->and($smallImage->height())->toBe(480);
    @unlink($smallFile->getRealPath());
});

test('recompresses webp uploads and respects max_width', function (): void {
    config()->set('image.max_width', 1200);
    config()->set('image.webp_quality', 60);

    $input = makeWebpFile(2400, 1200, 100);
    $originalSize = filesize($input->getRealPath());

    $path = app(ImageOptimizer::class)->store($input, 'gallery');
    $resultPath = Storage::disk('public')->path($path);
    $resultImage = ImageManager::gd()->read($resultPath);

    expect($resultImage->width())->toBe(1200)
        ->and($resultImage->height())->toBe(600)
        ->and(filesize($resultPath))->toBeLessThan($originalSize);

    @unlink($input->getRealPath());
});

test('preserves png transparency in converted webp output', function (): void {
    $png = makeTransparentPng(200, 200);
    $path = app(ImageOptimizer::class)->store($png, 'logos');

    $gd = imagecreatefromwebp(Storage::disk('public')->path($path));
    expect($gd)->not->toBeFalse();

    // Corner pixel should remain transparent (alpha 127 in GD)
    $cornerColor = imagecolorsforindex($gd, imagecolorat($gd, 5, 5));
    // Center pixel should remain opaque orange
    $centerColor = imagecolorsforindex($gd, imagecolorat($gd, 100, 100));

    expect($cornerColor['alpha'])->toBeGreaterThanOrEqual(120)
        ->and($centerColor['alpha'])->toBe(0);

    imagedestroy($gd);
    @unlink($png->getRealPath());
});

test('corrects exif orientation and strips exif and gps metadata', function (): void {
    // Create landscape 400x200 image with EXIF Orientation 6 (90 CW) + GPS metadata
    $jpg = makeSampleJpeg(400, 200);
    injectExifOrientationAndGps($jpg->getRealPath(), 6);

    $sourceExif = exif_read_data($jpg->getRealPath());
    expect($sourceExif['Orientation'] ?? null)->toBe(6)
        ->and($sourceExif['GPSLatitudeRef'] ?? null)->toBe('S');

    $path = app(ImageOptimizer::class)->store($jpg, 'exif-test');
    $savedBytes = Storage::disk('public')->get($path);

    // After orienting 90 CW, 400x200 becomes 200x400
    $resultImage = ImageManager::gd()->read($savedBytes);
    expect($resultImage->width())->toBe(200)
        ->and($resultImage->height())->toBe(400);

    // Ensure no EXIF/GPS chunk or GPS marker exists in the output WebP
    expect($savedBytes)->not->toContain('Exif')
        ->and($savedBytes)->not->toContain('GPSLatitude');

    @unlink($jpg->getRealPath());
});

test('changing webp_quality config affects output file size', function (): void {
    $sampleHigh = makeSampleJpeg(1200, 800, 100, noisy: true);
    $copyPath = tempnam(sys_get_temp_dir(), 'puj_copy_').'.jpg';
    copy($sampleHigh->getRealPath(), $copyPath);
    $sampleLow = new UploadedFile($copyPath, 'foto-copy.jpg', 'image/jpeg', null, true);

    $optimizer = app(ImageOptimizer::class);

    config()->set('image.webp_quality', 95);
    $highPath = $optimizer->store($sampleHigh, 'quality-test');

    config()->set('image.webp_quality', 30);
    $lowPath = $optimizer->store($sampleLow, 'quality-test');

    expect(Storage::disk('public')->size($lowPath))
        ->toBeLessThan(Storage::disk('public')->size($highPath));

    @unlink($sampleHigh->getRealPath());
    @unlink($sampleLow->getRealPath());
});

test('rejects non-image, spoofed extension, svg, animated gif, corrupt, and oversized files without storing anything', function (): void {
    Log::spy();
    $optimizer = app(ImageOptimizer::class);

    // 1. Spoofed PHP file renamed as .jpg
    $spoofedPath = tempnam(sys_get_temp_dir(), 'puj_spoof_').'.jpg';
    file_put_contents($spoofedPath, '<?php echo "hacked";');
    $spoofed = new UploadedFile($spoofedPath, 'fake.jpg', 'image/jpeg', null, true);
    expect(fn () => $optimizer->store($spoofed, 'products'))->toThrow(ImageOptimizationException::class);
    @unlink($spoofedPath);

    // 2. SVG file
    $svgPath = tempnam(sys_get_temp_dir(), 'puj_svg_').'.svg';
    file_put_contents($svgPath, '<svg xmlns="http://www.w3.org/2000/svg" width="10" height="10"></svg>');
    $svg = new UploadedFile($svgPath, 'vector.svg', 'image/svg+xml', null, true);
    expect(fn () => $optimizer->store($svg, 'products'))->toThrow(ImageOptimizationException::class);
    @unlink($svgPath);

    // 3. Animated GIF
    $animatedGif = makeAnimatedGifFile();
    expect(fn () => $optimizer->store($animatedGif, 'products'))->toThrow(ImageOptimizationException::class);
    @unlink($animatedGif->getRealPath());

    // 4. Oversized file (> configured max_upload_kb)
    config()->set('image.max_upload_kb', 10);
    $largeJpg = makeSampleJpeg(1600, 1200, 100, noisy: true);
    expect(fn () => $optimizer->store($largeJpg, 'products'))->toThrow(ImageOptimizationException::class);
    @unlink($largeJpg->getRealPath());

    // Reset limit and test corrupt JPEG header
    config()->set('image.max_upload_kb', 10240);
    $corruptPath = tempnam(sys_get_temp_dir(), 'puj_bad_').'.jpg';
    file_put_contents($corruptPath, "\xFF\xD8\xFF\xE0corrupteddata");
    $corrupt = new UploadedFile($corruptPath, 'corrupt.jpg', 'image/jpeg', null, true);
    expect(fn () => $optimizer->store($corrupt, 'products'))->toThrow(ImageOptimizationException::class);
    @unlink($corruptPath);

    expect(Storage::disk('public')->allFiles('products'))->toBeEmpty();
    Log::shouldHaveReceived('error')->atLeast()->times(5);
});

test('filament admin forms optimize uploaded images to webp and keep pdf documents as pdf', function (): void {
    $this->seed(DatabaseSeeder::class);
    $admin = User::query()->where('role', 'super_admin')->firstOrFail();
    $category = ProductCategory::query()->firstOrFail();

    $this->actingAs($admin);

    // Product Category image upload (OG 1200:630 ratio) -> WebP
    $categoryImage = UploadedFile::fake()->image('kategori.jpg', 2400, 1260);
    Livewire::test(CreateProductCategory::class)
        ->fillForm([
            'name' => 'Kategori WebP Test',
            'slug' => 'kategori-webp-test',
            'sort_order' => 50,
            'is_active' => true,
            'image' => $categoryImage,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $savedCategory = ProductCategory::query()->where('slug', 'kategori-webp-test')->firstOrFail();
    expect($savedCategory->image)->toEndWith('.webp');
    Storage::disk('public')->assertExists($savedCategory->image);

    // Product thumbnail (OG 1200:630 ratio) + gallery repeater upload -> WebP
    $productThumb = UploadedFile::fake()->image('produk.png', 2400, 1260);
    $galleryImage = UploadedFile::fake()->image('galeri.jpg', 1800, 1200);
    $productTest = Livewire::test(CreateProduct::class);
    $existingKeys = array_keys($productTest->get('data.images') ?? []);
    $galleryKey = $existingKeys[0] ?? 'item-1';

    $productTest
        ->fillForm([
            'product_category_id' => $category->id,
            'name' => 'Produk WebP Test',
            'slug' => 'produk-webp-test',
            'storage_type' => 'frozen',
            'is_published' => true,
            'is_featured' => false,
            'sort_order' => 50,
            'thumbnail' => $productThumb,
            'images' => [
                $galleryKey => [
                    'path' => null,
                    'alt_text' => 'Galeri Test',
                    'sort_order' => 1,
                ],
            ],
        ])
        ->set("data.images.{$galleryKey}.path", [$galleryImage])
        ->call('create')
        ->assertHasNoFormErrors();

    $savedProduct = Product::query()->with('images')->where('slug', 'produk-webp-test')->firstOrFail();
    expect($savedProduct->thumbnail)->toEndWith('.webp')
        ->and($savedProduct->images)->toHaveCount(1)
        ->and($savedProduct->images->first()->path)->toEndWith('.webp');
    Storage::disk('public')->assertExists($savedProduct->thumbnail);
    Storage::disk('public')->assertExists($savedProduct->images->first()->path);

    // Certification logo (image -> WebP) and document (PDF -> stays PDF)
    $certLogo = UploadedFile::fake()->image('lembaga.png', 800, 800);
    $certPdf = UploadedFile::fake()->createWithContent('sertifikat.pdf', "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF\n");
    Livewire::test(CreateCertification::class)
        ->fillForm([
            'title' => 'Sertifikasi WebP Test',
            'issuer' => 'Lembaga Uji',
            'certificate_number' => 'CERT-WEBP-001',
            'sort_order' => 50,
            'is_lifetime' => false,
            'is_published' => true,
            'logo_path' => $certLogo,
            'document_path' => $certPdf,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $savedCert = Certification::query()->where('certificate_number', 'CERT-WEBP-001')->firstOrFail();
    expect($savedCert->logo_path)->toEndWith('.webp')
        ->and($savedCert->document_path)->toEndWith('.pdf');
    Storage::disk('public')->assertExists($savedCert->logo_path);
    Storage::disk('public')->assertExists($savedCert->document_path);

    // Certification document uploaded as image -> converted to WebP
    $certImage = UploadedFile::fake()->image('sertifikat-scan.jpg', 2200, 1500);
    Livewire::test(CreateCertification::class)
        ->fillForm([
            'title' => 'Sertifikasi Gambar Test',
            'issuer' => 'Lembaga Uji',
            'certificate_number' => 'CERT-WEBP-002',
            'sort_order' => 51,
            'is_lifetime' => false,
            'is_published' => true,
            'document_path' => $certImage,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $savedCertImage = Certification::query()->where('certificate_number', 'CERT-WEBP-002')->firstOrFail();
    expect($savedCertImage->document_path)->toEndWith('.webp');
    Storage::disk('public')->assertExists($savedCertImage->document_path);
});
