<?php

use App\Http\Controllers\PublicMediaController;
use App\Http\Controllers\PublicSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicSiteController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PublicSiteController::class, 'about'])->name('about');

Route::get('/produk', [PublicSiteController::class, 'products'])->name('products.index');
Route::permanentRedirect('/produk/kategori/karkas-broiler', '/produk/kategori/karkas');
Route::permanentRedirect('/produk/kategori/ayam-utuh', '/produk/kategori/karkas');
Route::permanentRedirect('/produk/kategori/boneless-dada', '/produk/kategori/boneless');
Route::permanentRedirect('/produk/kategori/boneless-paha', '/produk/kategori/boneless');
Route::permanentRedirect('/produk/kategori/boneless-ceker-premium', '/produk/kategori/boneless');
Route::permanentRedirect('/produk/kategori/produk-boneless', '/produk/kategori/boneless');
Route::permanentRedirect('/produk/kategori/produk-parting', '/produk/kategori/parting');
Route::permanentRedirect('/produk/kategori/produk-sampingan', '/produk/kategori/sampingan');
Route::get('/produk/kategori/{category:slug}', [PublicSiteController::class, 'productCategory'])->name('products.category');
Route::get('/produk/{product:slug}', [PublicSiteController::class, 'productShow'])->name('products.show');

Route::get('/artikel', [PublicSiteController::class, 'articles'])->name('articles.index');
Route::get('/artikel/kategori/{category:slug}', [PublicSiteController::class, 'articleCategory'])->name('articles.category');
Route::get('/artikel/{article:slug}', [PublicSiteController::class, 'articleShow'])->name('articles.show');
Route::middleware('auth')->get('/artikel-pratinjau/{article}', [PublicSiteController::class, 'articlePreview'])->name('articles.preview');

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

// Proxy media publik dari RustFS (S3) atau disk lokal 'public' dengan whitelist prefix publik.
Route::get('/storage/{path}', PublicMediaController::class)
    ->where('path', '.*')
    ->name('storage.fallback');

// Keep starter kit dashboard/auth routes for compatibility with existing Fortify tests
Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
