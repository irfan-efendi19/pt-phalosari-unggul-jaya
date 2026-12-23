<?php

use Illuminate\Support\Facades\Route;

test('unknown urls render the custom 404 page', function (): void {
    $this->get('/halaman-yang-tidak-ada')
        ->assertNotFound()
        ->assertSee('Halaman yang Anda cari tidak tersedia')
        ->assertSee('Kembali ke Beranda')
        ->assertSee('noindex');
});

test('custom error pages render for common status codes', function (int $code, string $heading): void {
    config(['app.debug' => false]);

    Route::get('/_test-error-'.$code, fn () => abort($code));

    $this->get('/_test-error-'.$code)
        ->assertStatus($code)
        ->assertSee($heading)
        ->assertSee('Kembali ke Beranda')
        ->assertSee('Status HTTP');
})->with([
    '401' => [401, 'Silakan masuk terlebih dahulu'],
    '403' => [403, 'Anda tidak memiliki akses ke halaman ini'],
    '419' => [419, 'Sesi Anda telah berakhir'],
    '429' => [429, 'Terlalu banyak permintaan dalam waktu singkat'],
    '500' => [500, 'Terjadi kesalahan pada server kami'],
    '503' => [503, 'Situs sedang dalam pemeliharaan'],
]);
