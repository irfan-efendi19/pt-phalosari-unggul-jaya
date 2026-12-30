<?php

namespace App\Filament\Resources\Settings\Pages;

use App\Filament\Resources\Settings\Schemas\SettingForm;
use App\Filament\Resources\Settings\SettingResource;
use App\Models\Setting;
use App\Services\MediaDiskResolver;
use App\Services\MediaStorageService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Cache;

class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

    protected ?string $previousCatalogFile = null;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $record = $this->getRecord();
        if (! $record instanceof Setting) {
            return $data;
        }

        $key = $record->key;
        $value = (string) ($data['value'] ?? '');

        if ($key === SettingForm::WHATSAPP_CONTACTS_KEY) {
            $data['whatsapp_contacts'] = collect(Setting::contactLines($value))
                ->map(fn (array $contact): array => [
                    'label' => $contact['label'],
                    'phone' => $contact['phone'],
                ])
                ->all();
        } elseif ($key === SettingForm::SALES_CONTACTS_KEY) {
            $data['sales_contacts'] = collect(Setting::contactLines($value))
                ->map(fn (array $contact): array => [
                    'label' => $contact['label'],
                    'phone' => $contact['phone'],
                ])
                ->all();
        } elseif ($key === SettingForm::ADDRESS_KEY) {
            $data['setting_textarea'] = $value;
        } elseif ($key === SettingForm::CATALOG_PDF_KEY) {
            $data['catalog_file'] = filled($value) ? $value : null;
        } elseif ($key === SettingForm::MAINTENANCE_MODE_KEY) {
            $data['maintenance_mode'] = in_array(strtolower(trim($value)), ['1', 'true', 'on', 'yes'], true);
        } elseif (in_array($key, SettingForm::SIMPLE_KEYS, true)) {
            $data['setting_value'] = $value;
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $record = $this->getRecord();
        if (! $record instanceof Setting) {
            return $data;
        }

        $key = $record->key;

        if ($key === SettingForm::WHATSAPP_CONTACTS_KEY) {
            $rows = is_array($data['whatsapp_contacts'] ?? null) ? $data['whatsapp_contacts'] : [];

            $contacts = collect($rows)
                ->filter(fn ($row): bool => is_array($row) && filled($row['label'] ?? null) && filled($row['phone'] ?? null))
                ->map(fn (array $row): string => trim((string) $row['label']).': '.trim((string) $row['phone']))
                ->implode("\n");

            $data['value'] = collect(Setting::contactLines($contacts))
                ->map(fn (array $contact): string => $contact['label'].': '.$contact['phone'])
                ->implode("\n");

            unset($data['whatsapp_contacts']);
        } elseif ($key === SettingForm::SALES_CONTACTS_KEY) {
            $rows = is_array($data['sales_contacts'] ?? null) ? $data['sales_contacts'] : [];

            $contacts = collect($rows)
                ->filter(fn ($row): bool => is_array($row) && filled($row['label'] ?? null) && filled($row['phone'] ?? null))
                ->map(fn (array $row): string => trim((string) $row['label']).': '.trim((string) $row['phone']))
                ->implode("\n");

            $data['value'] = collect(Setting::contactLines($contacts))
                ->map(fn (array $contact): string => $contact['label'].': '.$contact['phone'])
                ->implode("\n");

            unset($data['sales_contacts']);
        } elseif ($key === SettingForm::ADDRESS_KEY) {
            $data['value'] = $data['setting_textarea'] ?? $data['value'] ?? '';
            unset($data['setting_textarea']);
        } elseif ($key === SettingForm::CATALOG_PDF_KEY) {
            $this->previousCatalogFile = $record->value;
            $data['value'] = $data['catalog_file'] ?? null;
            unset($data['catalog_file']);
        } elseif ($key === SettingForm::MAINTENANCE_MODE_KEY) {
            $data['value'] = ! empty($data['maintenance_mode']) ? '1' : '0';
            unset($data['maintenance_mode']);
        } elseif ($key === 'contact_whatsapp') {
            $digits = preg_replace('/\D+/', '', (string) ($data['setting_value'] ?? $data['value'] ?? '')) ?? '';

            if (str_starts_with($digits, '0')) {
                $digits = '62'.substr($digits, 1);
            } elseif (str_starts_with($digits, '8')) {
                $digits = '62'.$digits;
            }

            $data['value'] = $digits;
            unset($data['setting_value']);
        } elseif (in_array($key, SettingForm::SIMPLE_KEYS, true)) {
            $data['value'] = $data['setting_value'] ?? $data['value'] ?? '';
            unset($data['setting_value']);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $record = $this->getRecord();
        if (! $record instanceof Setting) {
            return;
        }

        if ($record->key === SettingForm::WHATSAPP_CONTACTS_KEY) {
            $firstContact = Setting::contactLines($record->value)[0] ?? null;

            Setting::query()
                ->where('key', 'contact_whatsapp')
                ->update(['value' => $firstContact['digits'] ?? '']);

            Cache::forget('site_settings_map');
        }

        if ($record->key === 'contact_whatsapp') {
            $number = Setting::contactLines('WhatsApp: '.($record->value ?? ''))[0]['phone'] ?? '';

            $contactsSetting = Setting::query()
                ->where('key', SettingForm::WHATSAPP_CONTACTS_KEY)
                ->first();

            $contacts = Setting::contactLines($contactsSetting?->value);

            if ($number === '') {
                if ($contacts !== [] && $contactsSetting) {
                    array_shift($contacts);

                    $contactsSetting->update([
                        'value' => collect($contacts)
                            ->map(fn (array $contact): string => $contact['label'].': '.$contact['phone'])
                            ->implode("\n"),
                    ]);

                    $record->update(['value' => $contacts[0]['digits'] ?? '']);
                }
            } else {
                if ($contacts === []) {
                    $contacts = [['label' => 'WhatsApp Sales', 'phone' => $number]];
                } else {
                    $contacts[0]['phone'] = $number;
                }

                $contactsSetting?->update([
                    'value' => collect($contacts)
                        ->map(fn (array $contact): string => ($contact['label'] ?? 'WhatsApp').': '.$contact['phone'])
                        ->implode("\n"),
                ]);
            }

            Cache::forget('site_settings_map');
        }

        if ($record->key === SettingForm::CATALOG_PDF_KEY) {
            $previous = ltrim((string) $this->previousCatalogFile, '/');
            $current = ltrim((string) $record->value, '/');

            if ($previous !== '' && $previous !== $current) {
                app(MediaStorageService::class)->delete($previous, MediaDiskResolver::publicDisk(), 'public');
            }

            Cache::forget('site_settings_map');
        }
    }
}
