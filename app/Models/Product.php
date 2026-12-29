<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use App\Services\ProductMediaService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $product_category_id
 * @property string $name
 * @property string $slug
 * @property string|null $sku
 * @property string|null $short_description
 * @property string|null $description
 * @property string|null $weight_per_pcs
 * @property string|null $packaging
 * @property string|null $storage_condition
 * @property string $storage_type
 * @property string|null $shelf_life
 * @property string|null $minimum_order
 * @property array<int, string>|null $applications
 * @property array<string, string>|null $specifications
 * @property string|null $thumbnail
 * @property string|null $og_image
 * @property-read string $og_image_url
 * @property-read string $og_image_mime_type
 * @property bool $is_featured
 * @property bool $is_published
 * @property int|null $sort_order
 * @property string|null $meta_title
 * @property string|null $meta_description
 */
class Product extends Model
{
    use LogsAdminActivity;

    public const OG_IMAGE_WIDTH = 1200;

    public const OG_IMAGE_HEIGHT = 630;

    protected $fillable = [
        'product_category_id',
        'name',
        'slug',
        'sku',
        'short_description',
        'description',
        'weight_per_pcs',
        'packaging',
        'storage_condition',
        'storage_type',
        'shelf_life',
        'minimum_order',
        'applications',
        'specifications',
        'thumbnail',
        'og_image',
        'is_featured',
        'is_published',
        'sort_order',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'applications' => 'array',
            'specifications' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $product): void {
            if ($product->sort_order === null) {
                $product->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });

        static::saving(function (self $product): void {
            if (blank($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
        });

        static::saved(function (self $product): void {
            if (! $product->wasRecentlyCreated && ! $product->wasChanged('thumbnail')) {
                return;
            }

            app(ProductMediaService::class)->syncOgImage($product);
        });
    }

    /**
     * @return BelongsTo<ProductCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    /**
     * @return HasMany<ProductImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    /**
     * @return BelongsToMany<Article, $this>
     */
    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(Article::class, 'article_product');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return ProductCategory::existingImageUrl($this->thumbnail);
    }

    public function getOgImageUrlAttribute(): string
    {
        return ProductCategory::existingImageUrl($this->og_image) ?: asset('images/og-image.jpg');
    }

    public function getOgImageMimeTypeAttribute(): string
    {
        return filled($this->og_image) ? 'image/webp' : 'image/jpeg';
    }

    public function storageTypeLabel(): string
    {
        return match ($this->storage_type) {
            'chilled' => 'Fresh (0–4°C)',
            'frozen' => 'Frozen (-18°C)',
            'chilled_frozen' => 'Fresh & Frozen',
            default => ucfirst($this->storage_type),
        };
    }
}
