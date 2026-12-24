<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property string $key
 * @property string $group
 * @property string $label
 * @property string $type
 * @property string|null $value
 */
class Setting extends Model
{
    use LogsAdminActivity;

    protected $fillable = [
        'key',
        'group',
        'label',
        'type',
        'value',
    ];

    protected static function booted(): void
    {
        static::saved(function (): void {
            Cache::forget('site_settings_map');
        });

        static::deleted(function (): void {
            Cache::forget('site_settings_map');
        });
    }

    /**
     * @return array<string, string|null>
     */
    public static function allCached(): array
    {
        /** @var array<string, string|null> */
        return Cache::remember('site_settings_map', 3600, function (): array {
            return static::query()->pluck('value', 'key')->all();
        });
    }

    /**
     * @return array<int, array{label: string|null, address: string}>
     */
    public static function addressLines(?string $address): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $address) ?: [];

        return collect($lines)
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->map(function (string $line): array {
                if (str_contains($line, ':')) {
                    [$label, $rest] = explode(':', $line, 2);

                    return ['label' => trim($label), 'address' => trim($rest)];
                }

                return ['label' => null, 'address' => $line];
            })
            ->values()
            ->all();
    }

    /**
     * Parse lines in the format "Label: 6281-2345-6789" into WhatsApp contacts.
     *
     * @return array<int, array{label: string, phone: string, digits: string}>
     */
    public static function contactLines(?string $value): array
    {
        $lines = preg_split('/\r\n|\r|\n/', (string) $value) ?: [];

        return collect($lines)
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->map(function (string $line): ?array {
                if (str_contains($line, ':')) {
                    [$label, $phone] = explode(':', $line, 2);
                    $label = trim($label);
                    $phone = trim($phone);
                } else {
                    $label = 'WhatsApp';
                    $phone = $line;
                }

                $digits = preg_replace('/\D+/', '', $phone) ?? '';

                if ($digits === '') {
                    return null;
                }

                return [
                    'label' => $label,
                    'phone' => $phone,
                    'digits' => $digits,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    public static function getValue(string $key, ?string $default = null): ?string
    {
        try {
            $all = static::allCached();

            return $all[$key] ?? $default;
        } catch (\Throwable) {
            return $default;
        }
    }

    /**
     * Determine whether the public site is locked in maintenance mode.
     */
    public static function isMaintenanceMode(): bool
    {
        $value = static::getValue('maintenance_mode', '0');

        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'on', 'yes'], true);
    }

    /**
     * Determine whether an uploaded catalog PDF is available for public download.
     *
     * @param  array<string, string|null>|null  $settings
     */
    public static function hasCatalogPdf(?array $settings = null): bool
    {
        try {
            $settings ??= static::allCached();
            $file = ltrim((string) ($settings['catalog_pdf'] ?? ''), '/');

            if ($file === '') {
                return false;
            }

            if (str_starts_with($file, 'storage/')) {
                $file = substr($file, strlen('storage/'));
            }

            return Storage::disk('public')->exists($file);
        } catch (\Throwable) {
            return false;
        }
    }
}
