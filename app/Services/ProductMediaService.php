<?php

namespace App\Services;

use App\Models\Product;

class ProductMediaService
{
    public const OG_IMAGE_DIRECTORY = 'products/og';

    public function syncOgImage(Product $product): void
    {
        $currentThumbnail = filled($product->thumbnail) ? (string) $product->thumbnail : null;
        $previousOgImage = filled($product->og_image) ? (string) $product->og_image : null;
        $disk = MediaDiskResolver::publicDisk();

        if ($currentThumbnail === null) {
            if ($previousOgImage !== null) {
                $product->og_image = null;
                $product->saveQuietly();
                app(MediaStorageService::class)->delete($previousOgImage, $disk, 'public');
            }

            return;
        }

        $newOgImage = app(ImageOptimizer::class)->storeThumbnailFromStoredImage(
            sourcePath: $currentThumbnail,
            directory: self::OG_IMAGE_DIRECTORY,
            disk: $disk,
            width: Product::OG_IMAGE_WIDTH,
            height: Product::OG_IMAGE_HEIGHT,
        );

        if ($newOgImage === null) {
            return;
        }

        $product->og_image = $newOgImage;
        $product->saveQuietly();

        if ($previousOgImage !== null && $previousOgImage !== $newOgImage) {
            app(MediaStorageService::class)->delete($previousOgImage, $disk, 'public');
        }
    }
}
