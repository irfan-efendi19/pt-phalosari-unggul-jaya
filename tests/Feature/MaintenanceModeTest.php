<?php

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

function setMaintenanceMode(bool $active): void
{
    Setting::query()
        ->where('key', 'maintenance_mode')
        ->firstOrFail()
        ->update(['value' => $active ? '1' : '0']);
}

test('public site is accessible when maintenance mode is off', function (): void {
    setMaintenanceMode(false);

    $this->get(route('home'))->assertOk();
    $this->get(route('contact'))->assertOk();
});

test('maintenance mode locks all public pages and form submissions', function (): void {
    setMaintenanceMode(true);

    expect(Setting::isMaintenanceMode())->toBeTrue();

    $this->get(route('home'))
        ->assertStatus(503)
        ->assertSee('Situs sedang dalam pemeliharaan')
        ->assertDontSee('Symfony\\Component');

    $this->get(route('products.index'))->assertStatus(503);
    $this->get(route('about'))->assertStatus(503);
    $this->get(route('contact'))->assertStatus(503);
    $this->get(route('careers.index'))->assertStatus(503);
    $this->get(route('sitemap'))->assertStatus(503);

    $this->post(route('quotes.store'), [])->assertStatus(503);
    $this->post(route('catalog.download'), [])->assertStatus(503);
});

test('admin panel and health check remain reachable during maintenance mode', function (): void {
    setMaintenanceMode(true);

    $this->get('/up')->assertOk();
    $this->get('/admin/login')->assertOk();
    $this->get('/admin')->assertRedirect('/admin/login');

    $admin = User::query()->create([
        'name' => 'Admin Pengujian',
        'email' => 'admin-maint@phalosari.test',
        'password' => 'password',
        'role' => 'super_admin',
        'is_active' => true,
    ]);

    $this->actingAs($admin)->get('/admin')->assertOk();
});

test('disabling maintenance mode restores public access', function (): void {
    setMaintenanceMode(true);
    $this->get(route('home'))->assertStatus(503);

    setMaintenanceMode(false);

    expect(Setting::isMaintenanceMode())->toBeFalse();
    $this->get(route('home'))->assertOk();
});
