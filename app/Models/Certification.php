<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use App\Services\MediaDiskResolver;
use App\Services\MediaStorageService;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * @property int $id
 * @property string $title
 * @property string $issuer
 * @property string $certificate_number
 * @property CarbonInterface|null $issued_at
 * @property CarbonInterface|null $valid_until
 * @property bool $is_lifetime
 * @property string|null $scope
 * @property string|null $description
 * @property string|null $logo_path
 * @property string|null $document_path
 * @property int|null $sort_order
 * @property bool $is_published
 */
class Certification extends Model
{
    use LogsAdminActivity;

    protected $fillable = [
        'title',
        'issuer',
        'certificate_number',
        'issued_at',
        'valid_until',
        'is_lifetime',
        'scope',
        'description',
        'logo_path',
        'document_path',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'valid_until' => 'date',
            'is_lifetime' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (self $certification): void {
            if ($certification->sort_order === null) {
                $certification->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });
    }

    /**
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function getLogoUrlAttribute(): ?string
    {
        if (blank($this->logo_path)) {
            return null;
        }

        if (Str::startsWith($this->logo_path, ['http://', 'https://', '/'])) {
            return $this->logo_path;
        }

        if (file_exists(public_path($this->logo_path))) {
            return asset($this->logo_path);
        }

        return asset('storage/'.ltrim($this->logo_path, '/'));
    }

    public function getDocumentUrlAttribute(): ?string
    {
        if (blank($this->document_path)) {
            return null;
        }

        if (Str::startsWith($this->document_path, ['http://', 'https://', '/'])) {
            return $this->document_path;
        }

        if (Str::startsWith($this->document_path, 'documents/')) {
            return asset($this->document_path);
        }

        return asset('storage/'.$this->document_path);
    }

    public function hasDocumentFile(): bool
    {
        if (blank($this->document_path)) {
            return false;
        }

        if (Str::startsWith($this->document_path, ['http://', 'https://'])) {
            return true;
        }

        $path = ltrim($this->document_path, '/');

        if (Str::startsWith($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        try {
            if (app(MediaStorageService::class)->exists($path, MediaDiskResolver::publicDisk())) {
                return true;
            }
        } catch (\Throwable) {
            // Fall through to check the public directory directly.
        }

        return file_exists(public_path($path));
    }

    public function validityLabel(): string
    {
        if ($this->is_lifetime) {
            return 'Berlaku Tetap (Selama Produk/Proses Sesuai Standar)';
        }

        if ($this->issued_at && $this->valid_until) {
            return $this->formatDateId($this->issued_at).' – '.$this->formatDateId($this->valid_until);
        }

        if ($this->valid_until) {
            return 'Berlaku s.d. '.$this->formatDateId($this->valid_until);
        }

        return 'Aktif';
    }

    private function formatDateId(CarbonInterface $date): string
    {
        $localized = $date->toMutable();
        $localized->locale('id');

        return $localized->translatedFormat('d F Y');
    }
}
