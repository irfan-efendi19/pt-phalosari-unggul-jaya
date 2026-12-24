<?php

use App\Filament\Resources\Settings\Pages\EditSetting;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

test('admin can upload a custom catalog pdf and the public download uses it', function (): void {
    $this->seed(DatabaseSeeder::class);
    Storage::fake('public');

    $admin = User::query()->where('role', 'super_admin')->firstOrFail();
    $this->actingAs($admin);

    $setting = Setting::query()->where('key', 'catalog_pdf')->firstOrFail();
    $firstPdfContent = "%PDF-1.4\n% custom catalog\n%%EOF\n";
    $firstPdf = UploadedFile::fake()->createWithContent('katalog-2026.pdf', $firstPdfContent);

    Livewire::test(EditSetting::class, ['record' => $setting->getRouteKey()])
        ->fillForm([
            'catalog_file' => $firstPdf,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $setting->refresh();

    expect($setting->value)->not->toBeNull()
        ->and($setting->value)->toEndWith('.pdf');
    Storage::disk('public')->assertExists($setting->value);

    $response = $this->get(route('catalog.download'));

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/pdf');

    expect($response->baseResponse)
        ->toBeInstanceOf(BinaryFileResponse::class)
        ->and($response->baseResponse->getFile()->getContent())
        ->toBe($firstPdfContent);

    $oldPath = $setting->value;
    $secondPdf = UploadedFile::fake()->createWithContent('katalog-baru.pdf', "%PDF-1.4\n% updated catalog\n%%EOF\n");

    Livewire::test(EditSetting::class, ['record' => $setting->getRouteKey()])
        ->set('data.catalog_file', [])
        ->fillForm([
            'catalog_file' => $secondPdf,
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    $setting->refresh();

    expect($setting->value)->not->toBe($oldPath);
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($setting->value);
});
