<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $department
 * @property string $location
 * @property string $employment_type
 * @property string|null $experience_level
 * @property string $description
 * @property string $requirements
 * @property string|null $benefits
 * @property Carbon|null $deadline
 * @property bool $is_published
 * @property int|null $sort_order
 */
class JobOpening extends Model
{
    use LogsAdminActivity;

    protected $fillable = [
        'title',
        'slug',
        'department',
        'location',
        'employment_type',
        'experience_level',
        'description',
        'requirements',
        'requirements_points',
        'benefits',
        'benefits_points',
        'deadline',
        'is_published',
        'sort_order',
    ];

    protected $appends = [
        'requirements_points',
        'benefits_points',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $job): void {
            if ($job->sort_order === null) {
                $job->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });

        static::saving(function (self $job): void {
            if (blank($job->slug)) {
                $base = Str::slug($job->title) ?: 'lowongan';
                $slug = $base;
                $suffix = 2;

                while (static::query()
                    ->where('slug', $slug)
                    ->when($job->exists, fn ($query) => $query->whereKeyNot($job->getKey()))
                    ->exists()) {
                    $slug = $base.'-'.$suffix++;
                }

                $job->slug = $slug;
            }
        });
    }

    /**
     * @return Attribute<array<int, string>, array<int, string>|string|null>
     */
    protected function requirementsPoints(): Attribute
    {
        return Attribute::make(
            get: fn (): array => static::splitPoints($this->requirements),
            set: fn (array|string|null $value): array => [
                'requirements' => static::joinPoints($value),
            ],
        );
    }

    /**
     * @return Attribute<array<int, string>, array<int, string>|string|null>
     */
    protected function benefitsPoints(): Attribute
    {
        return Attribute::make(
            get: fn (): array => static::splitPoints($this->benefits),
            set: function (array|string|null $value): array {
                $joined = static::joinPoints($value);

                return ['benefits' => $joined !== '' ? $joined : null];
            },
        );
    }

    /**
     * @return array<int, string>
     */
    public static function splitPoints(?string $value): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $value) ?: [];

        return collect($lines)
            ->map(fn (string $line): string => static::cleanPoint($line))
            ->filter(fn (string $line): bool => $line !== '')
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string>|string|null  $value
     */
    public static function joinPoints(array|string|null $value): string
    {
        if (is_string($value)) {
            $value = static::splitPoints($value);
        }

        return collect($value ?? [])
            ->map(fn ($item): string => static::cleanPoint((string) $item))
            ->filter(fn (string $item): bool => $item !== '')
            ->implode("\n");
    }

    protected static function cleanPoint(string $value): string
    {
        return trim(preg_replace('/^\s*(?:[-*•]|\d+[\.\)])\s*/u', '', $value) ?? $value);
    }

    /**
     * @return HasMany<JobApplication, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class)->latest();
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $q): void {
                $q->whereNull('deadline')->orWhereDate('deadline', '>=', now()->toDateString());
            })
            ->orderBy('sort_order')
            ->latest();
    }
}
