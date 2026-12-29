<?php

namespace App\Models;

use App\Concerns\LogsAdminActivity;
use App\Services\MediaDiskResolver;
use App\Services\MediaStorageService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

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

                $displayPhone = ltrim(trim($phone), '+');
                $digits = preg_replace('/\D+/', '', $displayPhone) ?? '';

                if ($digits === '') {
                    return null;
                }

                if (str_starts_with($digits, '0')) {
                    $digits = '62'.substr($digits, 1);
                    $displayPhone = preg_replace('/^0/', '62', $displayPhone) ?? $digits;
                } elseif (str_starts_with($digits, '8')) {
                    $digits = '62'.$digits;
                    $displayPhone = '62'.$displayPhone;
                }

                return [
                    'label' => $label,
                    'phone' => $displayPhone,
                    'digits' => $digits,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * Get the primary WhatsApp contact from the admin-managed contact list.
     *
     * @param  array<string, string|null>|null  $settings
     * @return array{label: string, phone: string, digits: string}|null
     */
    public static function primaryWhatsAppContact(?array $settings = null): ?array
    {
        try {
            $settings ??= static::allCached();
        } catch (\Throwable) {
            return null;
        }

        return static::contactLines($settings['contact_whatsapp_contacts'] ?? null)[0] ?? null;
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

            return app(MediaStorageService::class)->exists($file, MediaDiskResolver::publicDisk());
        } catch (\Throwable) {
            return false;
        }
    }
}
