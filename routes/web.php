<?php

use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PublicSiteController::class, 'about'])->name('about');

Route::get('/produk', [PublicSiteController::class, 'products'])->name('products.index');
Route::get('/produk/kategori/{category:slug}', [PublicSiteController::class, 'productCategory'])->name('products.category');
Route::get('/produk/{product:slug}', [PublicSiteController::class, 'productShow'])->name('products.show');

Route::get('/sertifikasi', [PublicSiteController::class, 'certifications'])->name('certifications');
Route::match(['get', 'post'], '/katalog-pdf', [PublicSiteController::class, 'downloadCatalog'])->name('catalog.download');

Route::get('/karir', [PublicSiteController::class, 'careers'])->name('careers.index');
Route::get('/karir/{job:slug}', [PublicSiteController::class, 'careerShow'])->name('careers.show');
Route::post('/karir/{job:slug}/lamar', [PublicSiteController::class, 'applyCareer'])->name('careers.apply');

Route::get('/kontak', [PublicSiteController::class, 'contact'])->name('contact');
Route::post('/kontak/penawaran', [PublicSiteController::class, 'storeQuote'])->name('quotes.store');

Route::get('/kebijakan-privasi', [PublicSiteController::class, 'privacy'])->name('privacy');
Route::get('/sitemap.xml', [PublicSiteController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PublicSiteController::class, 'robots'])->name('robots');

// Fallback for shared hosting (e.g. InfinityFree) where storage:link symlinks are unavailable.
// Apache serves real files under public/storage directly; this only runs when no symlink/file exists.
Route::get('/storage/{path}', function (string $path) {
    $basePath = realpath(storage_path('app/public'));
    if ($basePath === false) {
        abort(404);
    }

    $targetPath = realpath($basePath.DIRECTORY_SEPARATOR.ltrim($path, '/\\'));
    if (
        $targetPath === false
        || ! str_starts_with($targetPath, $basePath.DIRECTORY_SEPARATOR)
        || ! is_file($targetPath)
    ) {
        abort(404);
    }

    return response()->file($targetPath, [
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->where('path', '.*')->name('storage.fallback');

// Keep starter kit dashboard/auth routes for compatibility with existing Fortify tests
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
