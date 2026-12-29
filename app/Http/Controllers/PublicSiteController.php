<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreJobApplicationRequest;
use App\Http\Requests\StoreQuoteRequest;
use App\Mail\QuoteRequestConfirmationMail;
use App\Mail\QuoteRequestSalesNotificationMail;
use App\Models\Article;
use App\Models\CatalogDownload;
use App\Models\Category;
use App\Models\Certification;
use App\Models\JobApplication;
use App\Models\JobOpening;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\QuoteRequest;
use App\Models\Setting;
use App\Models\User;
use App\Services\MediaDiskResolver;
use App\Services\MediaStorageService;
use App\Services\SimplePdfBuilder;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        $categories = ProductCategory::query()
            ->active()
            ->withCount(['products' => fn ($q) => $q->where('is_published', true)])
            ->get();

        $featuredProducts = Product::query()
            ->published()
            ->with('category')
            ->where('is_featured', true)
            ->limit(6)
            ->get();

        $certifications = Certification::query()
            ->published()
            ->limit(4)
            ->get();

        $latestArticles = Article::query()
            ->visible()
            ->with('category')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('public.home', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'certifications' => $certifications,
            'latestArticles' => $latestArticles,
            'facilities' => config('facilities'),
            'faqs' => config('faq'),
            'settings' => Setting::allCached(),
        ]);
    }

    public function about(): View
    {
        return view('public.about', [
            'certificationsCount' => Certification::query()->published()->count(),
            'categoriesCount' => ProductCategory::query()->active()->count(),
            'facilities' => config('facilities'),
            'settings' => Setting::allCached(),
        ]);
    }

    public function products(Request $request): View
    {
        $categories = ProductCategory::query()
            ->active()
            ->withCount(['products' => fn ($q) => $q->where('is_published', true)])
            ->get();

        $activeCategorySlug = $request->string('kategori')->toString();
        $search = trim($request->string('q')->toString());

        $query = Product::query()->published()->with('category');

        $selectedCategory = null;
        if ($activeCategorySlug !== '') {
            $selectedCategory = $categories->firstWhere('slug', $activeCategorySlug);
            if ($selectedCategory) {
                $query->where('product_category_id', $selectedCategory->id);
            }
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->whereLike('name', "%{$search}%", caseSensitive: false)
                    ->orWhereLike('sku', "%{$search}%", caseSensitive: false)
                    ->orWhereLike('short_description', "%{$search}%", caseSensitive: false);
            });
        }

        $products = $query->get();

        return view('public.products.index', [
            'categories' => $categories,
            'products' => $products,
            'selectedCategory' => $selectedCategory,
            'activeCategorySlug' => $activeCategorySlug,
            'search' => $search,
            'settings' => Setting::allCached(),
        ]);
    }

    public function productCategory(ProductCategory $category, Request $request): View
    {
        abort_unless($category->is_active, 404);

        $request->merge(['kategori' => $category->slug]);

        return $this->products($request);
    }

    public function productShow(Product $product): View
    {
        abort_unless($product->is_published, 404);

        $product->load(['category', 'images']);

        $relatedProducts = Product::query()
            ->published()
            ->with('category')
            ->where('product_category_id', $product->product_category_id)
            ->where('id', '!=', $product->id)
            ->limit(3)
            ->get();

        return view('public.products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'settings' => Setting::allCached(),
        ]);
    }

    public function articles(Request $request, ?Category $selectedCategory = null): View
    {
        $categories = Category::query()
            ->withCount(['articles as visible_articles_count' => fn ($q) => $q->visible()])
            ->orderBy('name')
            ->get();

        $search = trim($request->string('q')->toString());

        $query = Article::query()
            ->visible()
            ->with(['category', 'author'])
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($selectedCategory !== null) {
            $query->where('category_id', $selectedCategory->id);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->whereLike('title', "%{$search}%", caseSensitive: false)
                    ->orWhereLike('excerpt', "%{$search}%", caseSensitive: false);
            });
        }

        $articles = $query->paginate(9)->withQueryString();

        return view('public.articles.index', [
            'articles' => $articles,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
            'totalVisibleArticles' => $categories->sum('visible_articles_count'),
            'settings' => Setting::allCached(),
        ]);
    }

    public function articleCategory(Category $category, Request $request): View
    {
        return $this->articles($request, $category);
    }

    public function articleShow(Article $article): View
    {
        abort_unless($article->isVisible(), 404);

        return $this->renderArticleDetail($article, isPreview: false);
    }

    public function articlePreview(Request $request, Article $article): View
    {
        $user = $request->user();
        abort_unless(
            $user instanceof User && $user->is_active && ($user->isSuperAdmin() || $user->isEditor()),
            403
        );

        return $this->renderArticleDetail($article, isPreview: true);
    }

    private function renderArticleDetail(Article $article, bool $isPreview): View
    {
        $article->load(['category', 'author', 'products.category']);

        $relatedArticles = Article::query()
            ->visible()
            ->with('category')
            ->where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('public.articles.show', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
            'isPreview' => $isPreview,
            'settings' => Setting::allCached(),
        ]);
    }

    public function certifications(): View
    {
        $certifications = Certification::query()->published()->get();

        return view('public.certifications', [
            'certifications' => $certifications,
            'settings' => Setting::allCached(),
        ]);
    }

    public function downloadCatalog(Request $request, SimplePdfBuilder $pdfBuilder): SymfonyResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email:rfc', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
        ]);

        CatalogDownload::query()->create([
            'name' => $validated['name'] ?? null,
            'email' => $validated['email'] ?? null,
            'company' => $validated['company'] ?? null,
            'ip_address' => $request->ip(),
        ]);

        $settings = Setting::allCached();
        $catalogFile = ltrim((string) ($settings['catalog_pdf'] ?? ''), '/');

        if ($catalogFile !== '') {
            if (str_starts_with($catalogFile, 'storage/')) {
                $catalogFile = substr($catalogFile, strlen('storage/'));
            }

            $headers = [
                'Content-Type' => 'application/pdf',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ];

            $downloadResponse = app(MediaStorageService::class)->download(
                objectKey: $catalogFile,
                targetDisk: MediaDiskResolver::publicDisk(),
                downloadName: 'Katalog-Produk-PT-Phalosari-Unggul-Jaya.pdf',
                headers: $headers,
                scope: 'public',
            );

            if ($downloadResponse !== null) {
                return $downloadResponse;
            }
        }

        $categories = ProductCategory::query()
            ->active()
            ->with(['products' => fn ($q) => $q->published()])
            ->get();

        $pages = [];

        $primaryWhatsapp = Setting::primaryWhatsAppContact($settings);
        $whatsappContacts = Setting::contactLines($settings['contact_whatsapp_contacts'] ?? null);

        // Cover & summary page
        $coverLines = [
            '## Profil Singkat Perusahaan',
            'PT. Phalosari Unggul Jaya adalah Rumah Potong Ayam (RPA) modern yang memproduksi daging ayam higienis terkalibrasi untuk kebutuhan Horeca, UMKM kuliner, distributor, dan industri pengolahan pangan.',
            '---',
            '## Standar Mutu & Sertifikasi Resmi',
            '- Halal Indonesia (ID35320000001170220)',
            '- Nomor Kontrol Veteriner (NKV) RPH-U: 3517150-023 dan 3517150-010',
            '- ISO 9001:2015 Sistem Manajemen Mutu',
            '- Rantai Dingin Terkendali: Air Chilling (0-4 C) & Deep Frozen (-18 s.d. -20 C)',
            '---',
            '## Fasilitas Produksi RPA Terintegrasi',
            '- Pemotongan higienis kapasitas +-35.000 ekor/hari, Eviscerasi, Parting, Boneless, Marinasi, Packing',
            '- ABF (Air Blast Freezer): fasilitas pembekuan cepat',
            '- Gudang Cold Storage: penyimpanan beku kapasitas +-1.000 ton',
            '---',
            '## Kontak Sales & Pemesanan',
            'Alamat : '.str_replace(["\r\n", "\r", "\n"], ' | ', $settings['contact_address'] ?? 'Jawa Timur, Indonesia'),
            ...($whatsappContacts === [] && $primaryWhatsapp
                ? ['WhatsApp: +'.$primaryWhatsapp['phone']]
                : []),
            ...collect($whatsappContacts)
                ->map(fn (array $contact): string => '  - '.$contact['label'].': +'.$contact['phone'])
                ->all(),
            ...(filled($settings['contact_email'] ?? null) ? ['Email  : '.$settings['contact_email']] : []),
            '---',
            '## Ringkasan Kategori Produk',
        ];

        foreach ($categories as $category) {
            $coverLines[] = "- {$category->name} ({$category->products->count()} SKU): {$category->weight_range_summary} | {$category->storage_summary}";
        }

        $pages[] = [
            'title' => 'KATALOG PRODUK - PT. PHALOSARI UNGGUL JAYA',
            'subtitle' => 'Rumah Potong Ayam Modern Bersertifikat Halal Indonesia, NKV & ISO 9001:2015 | Edisi '.now()->format('Y'),
            'lines' => $coverLines,
        ];

        foreach ($categories as $category) {
            $lines = [
                '## '.$category->name.' - '.($category->subtitle ?? ''),
                $category->description ?? '',
                '---',
            ];

            foreach ($category->products as $product) {
                $lines[] = '## '.$product->name.($product->sku ? " [{$product->sku}]" : '');
                $lines[] = 'Berat / Unit : '.($product->weight_per_pcs ?? '-');
                $lines[] = 'Kemasan      : '.($product->packaging ?? '-');
                $lines[] = 'Penyimpanan  : '.($product->storage_condition ?? $product->storageTypeLabel());
                $lines[] = 'Masa Simpan  : '.($product->shelf_life ?? '-');
                $lines[] = 'Min. Order   : '.($product->minimum_order ?? '-');
                if (filled($product->short_description)) {
                    $lines[] = 'Keterangan   : '.$product->short_description;
                }
                $lines[] = '---';
            }

            $pages[] = [
                'title' => 'KATEGORI: '.strtoupper($category->name),
                'subtitle' => 'PT. Phalosari Unggul Jaya — Spesifikasi Teknis QAQC',
                'lines' => $lines,
            ];
        }

        $pdfBinary = $pdfBuilder->build($pages);

        return response($pdfBinary, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="Katalog-Produk-PT-Phalosari-Unggul-Jaya.pdf"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    public function careers(Request $request): View
    {
        $department = $request->string('departemen')->toString();

        $departments = JobOpening::query()
            ->published()
            ->pluck('department')
            ->unique()
            ->values();

        $jobsQuery = JobOpening::query()->published();
        if ($department !== '') {
            $jobsQuery->where('department', $department);
        }

        return view('public.careers.index', [
            'jobs' => $jobsQuery->get(),
            'departments' => $departments,
            'activeDepartment' => $department,
            'settings' => Setting::allCached(),
        ]);
    }

    public function careerShow(JobOpening $job): View
    {
        abort_unless($job->is_published, 404);

        return view('public.careers.show', [
            'job' => $job,
            'settings' => Setting::allCached(),
        ]);
    }

    public function applyCareer(StoreJobApplicationRequest $request, JobOpening $job): RedirectResponse
    {
        abort_unless($job->is_published, 404);

        $limiterKey = 'career-apply:'.$request->ip();
        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            return back()
                ->withInput()
                ->withErrors(['cv' => 'Terlalu banyak percobaan pengiriman lamaran. Silakan coba lagi beberapa menit lagi.']);
        }
        RateLimiter::hit($limiterKey, 600);

        $cvFile = $request->file('cv');
        $cvDisk = MediaDiskResolver::cvDisk();
        $realPath = $cvFile->getRealPath();
        $bytes = $realPath !== false && is_file($realPath) ? file_get_contents($realPath) : false;
        $extension = strtolower($cvFile->getClientOriginalExtension() ?: 'pdf');
        $cvPath = 'cvs/'.Str::uuid()->toString().'.'.$extension;
        $mimeType = $cvFile->getMimeType() ?: 'application/octet-stream';

        if (
            $bytes === false
            || ! app(MediaStorageService::class)->storeBytes($bytes, $cvPath, $cvDisk, $mimeType, 'private')
        ) {
            return back()
                ->withInput()
                ->withErrors(['cv' => 'Gagal menyimpan berkas CV. Silakan coba beberapa saat lagi.']);
        }

        $validated = $request->validated();

        JobApplication::query()->create([
            'job_opening_id' => $job->id,
            'applicant_name' => $validated['applicant_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'city' => $validated['city'],
            'education' => $validated['education'],
            'experience_years' => $validated['experience_years'] ?? null,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'cv_path' => (string) $cvPath,
            'status' => 'baru',
            'privacy_agreed_at' => now(),
        ]);

        return redirect()
            ->route('careers.show', $job)
            ->with('career_success', 'Lamaran Anda untuk posisi '.$job->title.' berhasil dikirim. Tim HR kami akan menghubungi kandidat yang sesuai kualifikasi.');
    }

    public function contact(Request $request): View
    {
        $products = Product::query()
            ->published()
            ->with('category')
            ->get();

        $preselectedProduct = $request->string('produk')->toString();

        return view('public.contact', [
            'products' => $products,
            'preselectedProduct' => $preselectedProduct,
            'businessTypes' => QuoteRequest::BUSINESS_TYPES,
            'settings' => Setting::allCached(),
        ]);
    }

    public function storeQuote(StoreQuoteRequest $request): RedirectResponse
    {
        $limiterKey = 'quote-request:'.$request->ip();
        if (RateLimiter::tooManyAttempts($limiterKey, 5)) {
            return back()
                ->withInput()
                ->withErrors(['name' => 'Anda telah mengirim beberapa permintaan dalam waktu singkat. Silakan tunggu beberapa menit atau hubungi tim kami via WhatsApp.']);
        }
        RateLimiter::hit($limiterKey, 600);

        $validated = $request->validated();

        $quote = QuoteRequest::query()->create([
            'name' => $validated['name'],
            'company' => $validated['company'],
            'business_type' => $validated['business_type'],
            'email' => $validated['email'],
            'whatsapp' => $validated['whatsapp'],
            'interested_products' => array_values($validated['interested_products']),
            'monthly_volume' => $validated['monthly_volume'],
            'destination_city' => $validated['destination_city'],
            'notes' => $validated['notes'] ?? null,
            'status' => 'baru',
            'privacy_agreed_at' => now(),
            'ip_address' => $request->ip(),
        ]);

        $salesEmail = Setting::getValue('contact_email', 'sales@phalosari.co.id');
        try {
            Mail::to($quote->email)->queue(new QuoteRequestConfirmationMail($quote));
            if (filled($salesEmail)) {
                Mail::to($salesEmail)->queue(new QuoteRequestSalesNotificationMail($quote));
            }
        } catch (\Throwable) {
            // Do not block lead submission if SMTP is not yet configured in staging/local.
        }

        return redirect()
            ->route('contact')
            ->with('quote_success', [
                'reference_code' => $quote->reference_code,
                'company' => $quote->company,
                'name' => $quote->name,
                'products' => implode(', ', $quote->interested_products),
                'volume' => $quote->monthly_volume,
                'city' => $quote->destination_city,
            ]);
    }

    public function privacy(): View
    {
        return view('public.privacy', [
            'settings' => Setting::allCached(),
        ]);
    }

    public function sitemap(): SymfonyResponse
    {
        $categories = ProductCategory::query()->active()->get();
        $products = Product::query()->published()->get();
        $jobs = JobOpening::query()->published()->get();
        $articleCategories = Category::query()
            ->whereHas('articles', fn ($q) => $q->visible())
            ->orderBy('name')
            ->get();
        $articles = Article::query()
            ->visible()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        $xml = view('public.sitemap', [
            'categories' => $categories,
            'products' => $products,
            'jobs' => $jobs,
            'articleCategories' => $articleCategories,
            'articles' => $articles,
        ])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\nDisallow: /admin\nSitemap: ".url('/sitemap.xml')."\n";

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
