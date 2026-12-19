<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
 * @property bool $is_featured
 * @property bool $is_published
 * @property int $sort_order
 * @property string|null $meta_title
 * @property string|null $meta_description
 */
class Product extends Model
{
    use LogsAdminActivity;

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
        static::saving(function (self $product): void {
            if (blank($product->slug)) {
                $product->slug = Str::slug($product->name);
            }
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
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function getThumbnailUrlAttribute(): string
    {
        $source = $this->thumbnail;
        if (blank($source) && $this->relationLoaded('category') && $this->category) {
            return $this->category->image_url;
        }

        if (blank($source)) {
            return asset('images/categories/karkas.jpg');
        }

        if (Str::startsWith($source, ['http://', 'https://', '/'])) {
            return $source;
        }

        if (Str::startsWith($source, 'images/')) {
            return asset($source);
        }

        return asset('storage/'.$source);
    }

    public function storageTypeLabel(): string
    {
        return match ($this->storage_type) {
            'chilled' => 'Chilled (0–4°C)',
            'frozen' => 'Frozen (-18°C)',
            'chilled_frozen' => 'Chilled & Frozen',
            default => ucfirst($this->storage_type),
        };
    }
}
