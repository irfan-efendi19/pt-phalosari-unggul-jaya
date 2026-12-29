<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $subtitle
 * @property string|null $description
 * @property array<string, string>|null $subcategory_descriptions
 * @property string|null $image
 * @property string|null $storage_summary
 * @property string|null $weight_range_summary
 * @property int|null $sort_order
 * @property bool $is_active
 * @property string|null $meta_title
 * @property string|null $meta_description
 */
class ProductCategory extends Model
{
    use LogsAdminActivity;

    public const DEFAULT_IMAGE = 'images/facilities/potong.png';

    protected $fillable = [
        'name',
        'slug',
        'subtitle',
        'description',
        'subcategory_descriptions',
        'image',
        'storage_summary',
        'weight_range_summary',
        'sort_order',
        'is_active',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'subcategory_descriptions' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $category): void {
            if ($category->sort_order === null) {
                $category->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });

        static::saving(function (self $category): void {
            if (blank($category->slug)) {
                $category->slug = Str::slug($category->name);
            }
        });
    }

    /**
     * @return HasMany<Product, $this>
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class)->orderBy('sort_order');
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public static function defaultImageUrl(): string
    {
        return asset(self::DEFAULT_IMAGE);
    }

    /**
     * Resolve a stored image path to a browsable URL (S3/RustFS & local public disk aware).
     */
    public static function existingImageUrl(?string $image): ?string
    {
        return app(MediaStorageService::class)->publicUrl($image);
    }

    public function getImageUrlAttribute(): ?string
    {
        return self::existingImageUrl($this->image);
    }
}
