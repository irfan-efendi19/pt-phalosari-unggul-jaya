<?php

use App\Models\Product;
use App\Services\ImageOptimizer;
use App\Services\MediaDiskResolver;
use App\Services\ProductMediaService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->string('og_image')->nullable()->after('thumbnail');
        });

        $optimizer = app(ImageOptimizer::class);

        Product::query()
            ->whereNotNull('thumbnail')
            ->where('thumbnail', '<>', '')
            ->chunkById(50, function ($products) use ($optimizer): void {
                foreach ($products as $product) {
                    try {
                        $ogImage = $optimizer->storeThumbnailFromStoredImage(
                            sourcePath: (string) $product->thumbnail,
                            directory: ProductMediaService::OG_IMAGE_DIRECTORY,
                            disk: MediaDiskResolver::publicDisk(),
                            width: Product::OG_IMAGE_WIDTH,
                            height: Product::OG_IMAGE_HEIGHT,
                        );

                        if ($ogImage !== null) {
                            $product->og_image = $ogImage;
                            $product->saveQuietly();
                        }
                    } catch (Throwable $exception) {
                        Log::warning('Pembuatan gambar OG produk gagal saat migrasi', [
                            'product_id' => $product->id,
                            'error' => $exception->getMessage(),
                        ]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn('og_image');
        });
    }
};
