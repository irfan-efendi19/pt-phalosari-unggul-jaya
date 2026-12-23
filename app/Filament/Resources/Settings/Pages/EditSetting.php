<?php

namespace App\Filament\Resources\Settings\Pages;

use App\Filament\Resources\Settings\Schemas\SettingForm;
use App\Filament\Resources\Settings\SettingResource;
use App\Models\Setting;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Cache;

class EditSetting extends EditRecord
{
    protected static string $resource = SettingResource::class;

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
        } elseif ($key === SettingForm::ADDRESS_KEY) {
            $data['setting_textarea'] = $value;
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
            $rows = $data['whatsapp_contacts'] ?? [];

            $data['value'] = collect(is_array($rows) ? $rows : [])
                ->filter(fn ($row): bool => is_array($row) && filled($row['label'] ?? null) && filled($row['phone'] ?? null))
                ->map(fn (array $row): string => trim((string) $row['label']).': '.trim((string) $row['phone']))
                ->implode("\n");

            unset($data['whatsapp_contacts']);
        } elseif ($key === SettingForm::ADDRESS_KEY) {
            $data['value'] = $data['setting_textarea'] ?? $data['value'] ?? '';
            unset($data['setting_textarea']);
        } elseif (in_array($key, SettingForm::SIMPLE_KEYS, true)) {
            $data['value'] = $data['setting_value'] ?? $data['value'] ?? '';
            unset($data['setting_value']);
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $record = $this->getRecord();

        if ($record instanceof Setting && $record->key === SettingForm::WHATSAPP_CONTACTS_KEY) {
            $firstContact = Setting::contactLines($record->value)[0] ?? null;

            if ($firstContact) {
                Setting::query()
                    ->where('key', 'contact_whatsapp')
                    ->update(['value' => $firstContact['digits']]);
            }

            Cache::forget('site_settings_map');
        }
    }
}
