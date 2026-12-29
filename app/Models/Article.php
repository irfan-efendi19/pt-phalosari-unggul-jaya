<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use App\Services\ArticleHtmlSanitizer;
use App\Services\MediaDiskResolver;
use Carbon\CarbonInterface;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property int $category_id
 * @property int $author_id
 * @property string $title
 * @property string $slug
 * @property string $excerpt
 * @property string $body
 * @property string|null $image_path
 * @property string|null $image_alt
 * @property string|null $thumbnail_path
 * @property bool $is_thumbnail_manual
 * @property string $status
 * @property CarbonInterface|null $published_at
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 * @property CarbonInterface|null $deleted_at
 * @property-read string|null $image_url
 * @property-read string|null $thumbnail_url
 * @property-read string $display_image_alt
 * @property-read string $sanitized_body
 * @property-read CarbonInterface|null $effective_published_at
 */
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory, LogsAdminActivity, SoftDeletes;

    public const STATUS_DRAFT = 'draft';

    public const STATUS_SCHEDULED = 'scheduled';

    public const STATUS_PUBLISHED = 'published';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draf',
        self::STATUS_SCHEDULED => 'Terjadwal',
        self::STATUS_PUBLISHED => 'Terbit',
    ];

    public const THUMBNAIL_WIDTH = 600;

    public const THUMBNAIL_HEIGHT = 338;

    public const MAX_IMAGE_UPLOAD_KB = 2048;

    protected $fillable = [
        'category_id',
        'author_id',
        'title',
        'slug',
        'excerpt',
        'body',
        'image_path',
        'image_alt',
        'thumbnail_path',
        'is_thumbnail_manual',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_thumbnail_manual' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $article): void {
            if (blank($article->slug)) {
                $article->slug = Str::slug($article->title);
            }

            if ($article->status === self::STATUS_PUBLISHED && $article->published_at === null) {
                $article->published_at = now();
            }

            if ($article->body !== '') {
                $article->body = app(ArticleHtmlSanitizer::class)->sanitize($article->body);
            }
        });
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @return BelongsToMany<Product, $this>
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'article_product');
    }

    /**
     * Hanya artikel berstatus published atau scheduled dengan published_at sudah lewat.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where(function (Builder $q): void {
            $q->where('status', self::STATUS_PUBLISHED)
                ->orWhere(function (Builder $scheduled): void {
                    $scheduled->where('status', self::STATUS_SCHEDULED)
                        ->whereNotNull('published_at')
                        ->where('published_at', '<=', now());
                });
        });
    }

    public function isVisible(): bool
    {
        if ($this->trashed()) {
            return false;
        }

        if ($this->status === self::STATUS_PUBLISHED) {
            return true;
        }

        return $this->status === self::STATUS_SCHEDULED
            && $this->published_at !== null
            && $this->published_at->lte(now());
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            self::STATUS_PUBLISHED => 'success',
            self::STATUS_SCHEDULED => 'warning',
            default => 'gray',
        };
    }

    public function getImageUrlAttribute(): ?string
    {
        return self::resolveMediaUrl($this->image_path);
    }

    public function getThumbnailUrlAttribute(): ?string
    {
        return self::resolveMediaUrl($this->thumbnail_path) ?? self::resolveMediaUrl($this->image_path);
    }

    public function getDisplayImageAltAttribute(): string
    {
        return filled($this->image_alt) ? (string) $this->image_alt : $this->title;
    }

    public function getSanitizedBodyAttribute(): string
    {
        return app(ArticleHtmlSanitizer::class)->sanitize($this->body);
    }

    public function getEffectivePublishedAtAttribute(): ?CarbonInterface
    {
        return $this->published_at ?? $this->created_at;
    }

    public function readingTimeMinutes(): int
    {
        $words = str_word_count(strip_tags((string) $this->body));

        return max(1, (int) ceil($words / 200));
    }

    public function ogImageMimeType(): string
    {
        $path = strtolower((string) ($this->image_path ?? ''));

        return match (pathinfo($path, PATHINFO_EXTENSION)) {
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };
    }

    public static function resolveMediaUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        if (Str::startsWith($normalized, 'images/')) {
            return file_exists(public_path($normalized))
                ? asset($normalized)
                : null;
        }

        if (Str::startsWith($normalized, 'storage/')) {
            $normalized = Str::after($normalized, 'storage/');
        }

        $publicDisk = MediaDiskResolver::publicDisk();

        if (MediaDiskResolver::isS3($publicDisk)) {
            return Storage::disk($publicDisk)->exists($normalized)
                ? url('/storage/'.$normalized)
                : null;
        }

        if (file_exists(public_path('storage/'.$normalized)) || Storage::disk($publicDisk)->exists($normalized)) {
            return url('/storage/'.$normalized);
        }

        return null;
    }
}
