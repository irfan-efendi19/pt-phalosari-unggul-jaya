<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Builder;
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
 * @property int $sort_order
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
        'benefits',
        'deadline',
        'is_published',
        'sort_order',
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
        static::saving(function (self $job): void {
            if (blank($job->slug)) {
                $job->slug = Str::slug($job->title);
            }
        });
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
