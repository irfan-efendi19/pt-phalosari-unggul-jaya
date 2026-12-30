<?php

use App\Filament\Resources\Settings\Pages\EditSetting;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Livewire\Livewire;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

test('footer and contact page render admin-managed WhatsApp contacts', function (): void {
    Setting::query()->where('key', 'contact_whatsapp_contacts')->firstOrFail()
        ->update(['value' => "CS Utama: 0812-3456-7890\nGudang: 62811-2222-3333"]);
    Setting::query()->where('key', 'contact_whatsapp')->firstOrFail()
        ->update(['value' => '6281234567890']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('https://wa.me/6281234567890', false)
        ->assertSee('+62812-3456-7890')
        ->assertSee('CS Utama')
        ->assertSee('+62811-2222-3333')
        ->assertSee('Gudang')
        ->assertDontSee('+6285-8888-8888');

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('+62812-3456-7890')
        ->assertSee('CS Utama')
        ->assertSee('+62811-2222-3333')
        ->assertSee('Gudang')
        ->assertDontSee('+6285-8888-8888');
});

test('footer and contact page hide WhatsApp contact when the contact list is empty', function (): void {
    Setting::query()->where('key', 'contact_whatsapp_contacts')->firstOrFail()
        ->update(['value' => '']);
    Setting::query()->where('key', 'contact_whatsapp')->firstOrFail()
        ->update(['value' => '62812-0000-1111']);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('https://wa.me/6281200001111', false)
        ->assertDontSee('+62812-0000-1111')
        ->assertDontSee('WhatsApp Sales')
        ->assertDontSee('+6285-8888-8888');

    $this->get(route('contact'))
        ->assertOk()
        ->assertDontSee('https://wa.me/6281200001111', false)
        ->assertDontSee('WhatsApp Customer Service')
        ->assertDontSee('+62812-0000-1111')
        ->assertDontSee('+6285-8888-8888');
});

test('admin can update WhatsApp contacts and the primary number stays in sync', function (): void {
    $admin = User::query()->where('role', 'super_admin')->firstOrFail();
    $this->actingAs($admin);

    $setting = Setting::query()->where('key', 'contact_whatsapp_contacts')->firstOrFail();

    Livewire::test(EditSetting::class, ['record' => $setting->getRouteKey()])
        ->fillForm([
            'whatsapp_contacts' => [
                ['label' => 'Sales Baru', 'phone' => '0813-1111-2222'],
                ['label' => 'CS Cadangan', 'phone' => '+62814-3333-4444'],
            ],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $setting->refresh();

    expect($setting->value)->toBe("Sales Baru: 62813-1111-2222\nCS Cadangan: 62814-3333-4444")
        ->and(Setting::query()->where('key', 'contact_whatsapp')->value('value'))->toBe('6281311112222');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('+62813-1111-2222')
        ->assertSee('Sales Baru')
        ->assertSee('+62814-3333-4444')
        ->assertSee('CS Cadangan')
        ->assertDontSee('+6285-8888-8888');
});

test('updating the primary WhatsApp number also updates the first contact in the list', function (): void {
    $admin = User::query()->where('role', 'super_admin')->firstOrFail();
    $this->actingAs($admin);

    $setting = Setting::query()->where('key', 'contact_whatsapp')->firstOrFail();

    Livewire::test(EditSetting::class, ['record' => $setting->getRouteKey()])
        ->fillForm([
            'setting_value' => '0815-5555-6666',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($setting->fresh()->value)->toBe('6281555556666')
        ->and(Setting::query()->where('key', 'contact_whatsapp_contacts')->value('value'))
        ->toBe('CS PT. Phalosari Unggul Jaya: 6281555556666');

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('+6281555556666')
        ->assertSee('CS PT. Phalosari Unggul Jaya')
        ->assertDontSee('+6285-8888-8888');
});

test('admin can clear the WhatsApp contact list to hide WhatsApp on the public site', function (): void {
    $admin = User::query()->where('role', 'super_admin')->firstOrFail();
    $this->actingAs($admin);

    $setting = Setting::query()->where('key', 'contact_whatsapp_contacts')->firstOrFail();
    Setting::query()->where('key', 'contact_sales_contacts')->firstOrFail()
        ->update(['value' => '']);

    Livewire::test(EditSetting::class, ['record' => $setting->getRouteKey()])
        ->fillForm([
            'whatsapp_contacts' => [],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($setting->fresh()->value)->toBe('')
        ->and(Setting::query()->where('key', 'contact_whatsapp')->value('value'))->toBe('');

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('https://wa.me/', false)
        ->assertDontSee('+6285-8888-8888');

    $this->get(route('contact'))
        ->assertOk()
        ->assertDontSee('https://wa.me/', false)
        ->assertDontSee('+6285-8888-8888');
});

test('contact page renders sales contacts independently and admin can edit them', function (): void {
    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Kontak Sales')
        ->assertSee('Pak Azman')
        ->assertSee('Surabaya')
        ->assertSee('+62813-3046-3217')
        ->assertSee('https://wa.me/6281330463217', false)
        ->assertSee('Pak Rio')
        ->assertSee('+62821-3141-8833')
        ->assertSee('https://wa.me/6282131418833', false)
        ->assertSee('Pak Yudi')
        ->assertSee('Krian')
        ->assertSee('+62813-5990-4377')
        ->assertSee('https://wa.me/6281359904377', false);

    $admin = User::query()->where('role', 'super_admin')->firstOrFail();
    $this->actingAs($admin);

    $setting = Setting::query()->where('key', 'contact_sales_contacts')->firstOrFail();

    Livewire::test(EditSetting::class, ['record' => $setting->getRouteKey()])
        ->fillForm([
            'sales_contacts' => [
                ['label' => 'Pak Budi - Sidoarjo', 'phone' => '0812-9999-0000'],
            ],
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($setting->fresh()->value)->toBe('Pak Budi - Sidoarjo: 62812-9999-0000');

    $this->get(route('contact'))
        ->assertOk()
        ->assertSee('Pak Budi')
        ->assertSee('Sidoarjo')
        ->assertSee('+62812-9999-0000')
        ->assertDontSee('Pak Azman');
});

test('admin can clear the primary WhatsApp number to remove the contact', function (): void {
    $admin = User::query()->where('role', 'super_admin')->firstOrFail();
    $this->actingAs($admin);

    $setting = Setting::query()->where('key', 'contact_whatsapp')->firstOrFail();

    Livewire::test(EditSetting::class, ['record' => $setting->getRouteKey()])
        ->fillForm([
            'setting_value' => '',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($setting->fresh()->value)->toBe('')
        ->and(Setting::query()->where('key', 'contact_whatsapp_contacts')->value('value'))->toBe('');

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('https://wa.me/', false)
        ->assertDontSee('+6285-8888-8888');
});
