@php
    $siteSettings = $settings ?? \App\Models\Setting::allCached();
    $companyName = $siteSettings['company_name'] ?? 'PT. Phalosari Unggul Jaya';
    $contactEmail = filled($siteSettings['contact_email'] ?? null) ? trim((string) $siteSettings['contact_email']) : null;
    $defaultTitle = $siteSettings['seo_default_title'] ?? 'PT. Phalosari Unggul Jaya - Sehat · Higienis · Halal';
    $defaultDesc = $siteSettings['seo_default_description'] ?? 'Supplier daging ayam terpercaya: karkas utuh, ayam parting, boneless, MDM, dan produk sampingan.';
    $footerContacts = \App\Models\Setting::contactLines($siteSettings['contact_whatsapp_contacts'] ?? null);
    $primaryContact = $footerContacts[0] ?? null;
    $waNumber = $primaryContact['digits'] ?? '';
    $navCategories = \App\Models\ProductCategory::query()
        ->active()
        ->withCount(['products' => fn ($q) => $q->where('is_published', true)])
        ->get();
    $footerLocations = \App\Models\Setting::addressLines($siteSettings['contact_address'] ?? "Unit 1: Jln. Sumojoyo Prawiro no.11, Ngledok, Mojokrapak, Kec. Tembelang, Kabupaten Jombang, Jawa Timur 61452\nUnit 2: Jln. Mojokrapal 1A, Ngledok, Mojokrapak, Kec. Tembelang, Kabupaten Jombang, Jawa Timur 61452\nGudang Pabrik: Plosogeneng, Kec. Jombang, Kabupaten Jombang, Jawa Timur 61419");
    $hasCatalogPdf = \App\Models\Setting::hasCatalogPdf($siteSettings);
    $waDefaultText = trim($__env->yieldContent('wa_message', 'Halo Tim Customer Service PT. Phalosari Unggul Jaya, kami ingin berkonsultasi mengenai pasokan produk daging ayam.'));
    $jakartaNow = now('Asia/Jakarta');
    $isSalesOnline = $jakartaNow->dayOfWeekIso >= 1
        && $jakartaNow->dayOfWeekIso <= 6
        && $jakartaNow->hour >= 7
        && $jakartaNow->hour < 16;
    $orgSchema = [
        chr(64) . 'context' => 'https://schema.org',
        chr(64) . 'type' => 'Organization',
        'name' => $companyName,
        'url' => url('/'),
        'logo' => asset('images/logo/puj.png'),
        'address' => [
            chr(64) . 'type' => 'PostalAddress',
            'streetAddress' => str_replace(["\r\n", "\r", "\n"], ', ', $siteSettings['contact_address'] ?? 'Jawa Timur, Indonesia'),
            'addressCountry' => 'ID',
        ],
    ];
    if ($contactEmail !== null) {
        $orgSchema['email'] = $contactEmail;
    }
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-WL5S7NML"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    <meta charset="utf-8">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('meta_title', $defaultTitle)</title>
    <meta name="description" content="@yield('meta_description', $defaultDesc)">
    <meta name="theme-color" content="#104E7C">
    <meta name="google-site-verification" content="3H3kt7RSE-HfQyjrUAvsdryPAPBnjRbkqDrgVWsac24" />

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $companyName }}">
    <meta property="og:title" content="@yield('meta_title', $defaultTitle)">
    <meta property="og:description" content="@yield('meta_description', $defaultDesc)">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:image:secure_url" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="@yield('og_image_type', 'image/jpeg')">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'PT. Phalosari Unggul Jaya - Rumah Potong Ayam Halal, NKV & ISO 9001:2015')">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@phalosari">
    <meta name="twitter:title" content="@yield('meta_title', $defaultTitle)">
    <meta name="twitter:description" content="@yield('meta_description', $defaultDesc)">
    <meta name="twitter:image" content="@yield('og_image', asset('images/og-image.jpg'))">
    <meta name="twitter:image:alt" content="@yield('og_image_alt', 'PT. Phalosari Unggul Jaya - Rumah Potong Ayam Halal, NKV & ISO 9001:2015')">
    @stack('head')

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon-32x32.png') }}" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=instrument-serif:400,400i|plus-jakarta-sans:400,500,600,700,800|poppins:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/public.css', 'resources/js/public.js'])

    <script type="application/ld+json">{!! json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')
</head>
<body class="bg-canvas text-ink antialiased selection:bg-brand selection:text-white"
      x-data="{ mobileMenu: false, catalogModal: false, scrolled: false }"
      @keydown.escape.window="mobileMenu = false; catalogModal = false">
    {{-- Top Compliance & Brand Strip inspired by PIN POST header --}}
    <div class="border-b border-brand-bright/20 bg-gradient-to-r from-[#104E7C] via-[#1A71AD] to-[#2B8BCB] text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <div class="flex min-w-0 flex-1 items-center gap-2.5 overflow-hidden">
                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-white/15 px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase tracking-wider text-highlight backdrop-blur-xs">
                    <i class="fa-solid fa-circle-check text-emerald-300"></i>
                    HALAL · ISO 9001 · NKV
                </span>
                @if(!empty($siteSettings['announcement_banner']))
                    <span class="hidden min-w-0 truncate text-sky-50 lg:inline">{{ $siteSettings['announcement_banner'] }}</span>
                    <div class="puj-marquee relative min-w-0 flex-1 overflow-hidden lg:hidden" aria-label="Pengumuman">
                        <div class="puj-marquee-track flex w-max items-center whitespace-nowrap text-sky-50">
                            <span class="pr-10">{{ $siteSettings['announcement_banner'] }}</span>
                            <span class="pr-10" aria-hidden="true">{{ $siteSettings['announcement_banner'] }}</span>
                        </div>
                    </div>
                @endif
            </div>
            @if($contactEmail !== null)
                <div class="hidden shrink-0 items-center gap-5 font-mono text-[11px] text-sky-50 sm:flex">
                    <a href="mailto:{{ $contactEmail }}" class="transition hover:text-highlight">
                        <i class="fa-regular fa-envelope mr-1.5"></i>{{ $contactEmail }}
                    </a>
                </div>
            @endif
        </div>
    </div>

    {{-- Sticky Frosted-White Navbar --}}
    <header @scroll.window="scrolled = window.scrollY > 8"
            :class="scrolled ? 'shadow-[0_10px_30px_rgba(16,78,124,0.12)]' : 'shadow-[0_4px_20px_rgba(16,78,124,0.06)]'"
            class="sticky top-0 z-40 border-b border-hairline/90 bg-white/92 backdrop-blur-md transition-shadow duration-300">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="group flex min-w-0 flex-1 items-center gap-2.5 rounded-xl focus:outline-none lg:flex-none">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center sm:h-12 sm:w-12">
                    <x-public.picture src="images/logo/puj-sm.png"
                                      alt="Logo {{ $companyName }}"
                                      :lazy="false"
                                      picture-class="flex h-full w-full items-center justify-center"
                                      class="h-full w-full object-contain" />
                </div>
                <div class="min-w-0 leading-tight">
                    <span class="block truncate whitespace-nowrap text-[13px] font-extrabold tracking-tight text-ink sm:text-base">{{ $companyName }}</span>
                    <span class="block truncate font-mono text-[9px] font-semibold uppercase tracking-[0.12em] text-brand sm:text-[10px]">Sehat · Higienis · Halal</span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <nav class="hidden items-center gap-0.5 xl:flex" aria-label="Navigasi Utama">
                <a href="{{ route('home') }}" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('home') ? 'bg-brand-soft text-brand' : 'text-ink-muted hover:bg-stone-band hover:text-ink' }}">
                    Beranda
                </a>
                <a href="{{ route('about') }}" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('about') ? 'bg-brand-soft text-brand' : 'text-ink-muted hover:bg-stone-band hover:text-ink' }}">
                    Tentang Kami
                </a>

                <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false">
                    <a href="{{ route('products.index') }}"
                       @focus="open = true"
                       class="inline-flex items-center gap-1.5 rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('products.*') ? 'bg-brand-soft text-brand' : 'text-ink-muted hover:bg-stone-band hover:text-ink' }}">
                        <span>Produk</span>
                        <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200" :class="{ 'rotate-180': open }"></i>
                    </a>
                    <div x-show="open" x-cloak x-transition.opacity.duration.150ms
                         class="absolute left-0 top-full w-72 pt-2">
                        <div class="rounded-2xl border border-hairline bg-surface p-2 shadow-xl shadow-brand-dark/10">
                            <a href="{{ route('products.index') }}" class="mb-1 flex items-center justify-between rounded-xl px-3.5 py-2.5 text-xs font-bold uppercase tracking-wider text-brand hover:bg-brand-soft">
                                <span>Semua Produk</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </a>
                            <div class="my-1 border-t border-hairline"></div>
                            @foreach($navCategories as $navCat)
                                <a href="{{ route('products.category', $navCat) }}" class="block rounded-xl px-3.5 py-2 transition hover:bg-stone-band">
                                    <span class="block text-sm font-bold text-ink">{{ $navCat->name }}</span>
                                    <span class="block text-xs text-ink-muted">{{ collect([$navCat->weight_range_summary, $navCat->storage_summary])->filter()->implode(' · ') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ route('certifications') }}" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('certifications') ? 'bg-brand-soft text-brand' : 'text-ink-muted hover:bg-stone-band hover:text-ink' }}">
                    Sertifikasi
                </a>
                <a href="{{ route('articles.index') }}" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('articles.*') ? 'bg-brand-soft text-brand' : 'text-ink-muted hover:bg-stone-band hover:text-ink' }}">
                    Artikel
                </a>
                <a href="{{ route('careers.index') }}" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('careers.*') ? 'bg-brand-soft text-brand' : 'text-ink-muted hover:bg-stone-band hover:text-ink' }}">
                    Karir
                </a>
                <a href="{{ route('contact') }}" class="rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('contact') ? 'bg-brand-soft text-brand' : 'text-ink-muted hover:bg-stone-band hover:text-ink' }}">
                    Kontak
                </a>
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                @if($hasCatalogPdf)
                    <button type="button"
                            @click="catalogModal = true"
                            class="hidden items-center gap-2 rounded-full border border-hairline bg-surface px-3.5 py-2 text-xs font-bold text-ink transition hover:-translate-y-0.5 hover:border-brand-bright hover:text-brand xl:inline-flex">
                        <i class="fa-regular fa-file-pdf text-crimson"></i>
                        <span>Katalog PDF</span>
                    </button>
                @endif
                @if($waNumber !== '')
                    <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta penawaran harga produk.') }}"
                       target="_blank"
                       rel="noopener"
                       class="hidden items-center gap-2 rounded-full bg-verified px-4 py-2 text-xs font-extrabold text-white shadow-xs transition hover:-translate-y-0.5 hover:bg-emerald-600 sm:inline-flex">
                        <i class="fa-brands fa-whatsapp text-sm"></i>
                        <span>WhatsApp CS</span>
                    </a>
                @else
                    <a href="{{ route('contact') }}"
                       class="puj-action-pill puj-action-pill-solid hidden !px-3.5 !py-2 sm:inline-flex">
                        <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                        <span>Hubungi Kami</span>
                    </a>
                @endif
                <button type="button"
                        @click="mobileMenu = !mobileMenu"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-hairline bg-surface text-ink transition hover:border-brand-bright hover:text-brand xl:hidden"
                        :aria-expanded="mobileMenu.toString()"
                        aria-controls="mobile-navigation"
                        aria-label="Buka menu navigasi">
                    <i class="fa-solid" :class="mobileMenu ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div id="mobile-navigation"
             x-show="mobileMenu"
             x-cloak
             x-transition.origin.top.duration.200ms
             class="max-h-[calc(100vh-4.5rem)] overflow-y-auto border-t border-hairline bg-surface px-4 py-4 xl:hidden">
            <nav class="space-y-1" aria-label="Navigasi Mobile">
                <a href="{{ route('home') }}" @click="mobileMenu = false" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-bold transition {{ request()->routeIs('home') ? 'bg-brand-soft text-brand' : 'text-ink hover:bg-stone-band' }}">
                    <span>Beranda</span>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-40"></i>
                </a>
                <a href="{{ route('about') }}" @click="mobileMenu = false" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-bold transition {{ request()->routeIs('about') ? 'bg-brand-soft text-brand' : 'text-ink hover:bg-stone-band' }}">
                    <span>Tentang Kami</span>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-40"></i>
                </a>
                <div class="rounded-xl {{ request()->routeIs('products.*') ? 'bg-brand-soft/60' : '' }}">
                    <a href="{{ route('products.index') }}" @click="mobileMenu = false" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-bold {{ request()->routeIs('products.*') ? 'text-brand' : 'text-ink' }}">
                        <span>Semua Produk</span>
                        <span class="rounded-full bg-white px-2 py-0.5 font-mono text-[10px] font-bold text-brand">{{ $navCategories->sum('products_count') }} SKU</span>
                    </a>
                    <div class="grid grid-cols-2 gap-1 px-3 pb-3 pt-1">
                        @foreach($navCategories as $navCat)
                            <a href="{{ route('products.category', $navCat) }}" @click="mobileMenu = false" class="rounded-lg border border-hairline bg-surface px-3 py-1.5 text-xs font-semibold text-ink-muted transition hover:border-brand-bright hover:text-brand">{{ $navCat->name }}</a>
                        @endforeach
                    </div>
                </div>
                <a href="{{ route('certifications') }}" @click="mobileMenu = false" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-bold transition {{ request()->routeIs('certifications') ? 'bg-brand-soft text-brand' : 'text-ink hover:bg-stone-band' }}">
                    <span>Sertifikasi</span>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-40"></i>
                </a>
                <a href="{{ route('articles.index') }}" @click="mobileMenu = false" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-bold transition {{ request()->routeIs('articles.*') ? 'bg-brand-soft text-brand' : 'text-ink hover:bg-stone-band' }}">
                    <span>Artikel</span>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-40"></i>
                </a>
                <a href="{{ route('careers.index') }}" @click="mobileMenu = false" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-bold transition {{ request()->routeIs('careers.*') ? 'bg-brand-soft text-brand' : 'text-ink hover:bg-stone-band' }}">
                    <span>Karir</span>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-40"></i>
                </a>
                <a href="{{ route('contact') }}" @click="mobileMenu = false" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-bold transition {{ request()->routeIs('contact') ? 'bg-brand-soft text-brand' : 'text-ink hover:bg-stone-band' }}">
                    <span>Kontak</span>
                    <i class="fa-solid fa-chevron-right text-[10px] opacity-40"></i>
                </a>
            </nav>

            <div class="mt-4 grid gap-2.5 border-t border-hairline pt-4">
                @if($waNumber !== '')
                    <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta penawaran harga produk.') }}"
                       target="_blank"
                       rel="noopener"
                       @click="mobileMenu = false"
                       class="flex w-full items-center justify-center gap-2 rounded-full bg-verified px-4 py-3 text-sm font-extrabold text-white transition hover:bg-emerald-600 sm:hidden">
                        <i class="fa-brands fa-whatsapp text-base"></i>
                        <span>Chat WhatsApp CS</span>
                    </a>
                @else
                    <a href="{{ route('contact') }}" @click="mobileMenu = false"
                       class="puj-action-pill puj-action-pill-solid w-full justify-center !py-3 sm:hidden">
                        <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                        <span>Hubungi Kami</span>
                    </a>
                @endif
                @if($hasCatalogPdf)
                    <button type="button" @click="mobileMenu = false; catalogModal = true"
                            class="flex w-full items-center justify-center gap-2 rounded-full border border-hairline bg-surface px-4 py-2.5 text-sm font-bold text-ink transition hover:border-brand-bright hover:text-brand">
                        <i class="fa-regular fa-file-pdf text-crimson"></i>
                        <span>Unduh Katalog Produk PDF</span>
                    </button>
                @endif
                <div class="grid {{ $waNumber !== '' && $contactEmail !== null ? 'grid-cols-2' : 'grid-cols-1' }} gap-2.5">
                    @if($waNumber !== '')
                        <a href="https://wa.me/{{ $waNumber }}" target="_blank" rel="noopener"
                           class="inline-flex items-center justify-center gap-2 rounded-full bg-verified-soft px-3 py-2 text-xs font-bold text-verified transition hover:bg-verified hover:text-white">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>WhatsApp</span>
                        </a>
                    @endif
                    @if($contactEmail !== null)
                        <a href="mailto:{{ $contactEmail }}"
                           class="inline-flex items-center justify-center gap-2 rounded-full bg-brand-soft px-3 py-2 text-xs font-bold text-brand transition hover:bg-brand hover:text-white">
                            <i class="fa-regular fa-envelope"></i>
                            <span>Email Sales</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    {{-- Main Page Content --}}
    <main class="overflow-x-clip">
        @yield('content')
    </main>

    {{-- Footer matching PIN POST deep cerulean bottom band --}}
    <footer id="site-footer" class="relative overflow-hidden bg-gradient-to-b from-[#0E3C61] to-[#082741] text-white">
        <div aria-hidden="true" class="puj-dot-grid puj-mask-fade-bottom pointer-events-none absolute inset-0 opacity-10"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-12">
                <div class="lg:col-span-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-12 w-14 shrink-0 items-center justify-center">
                            <x-public.picture src="images/logo/logo-white.png"
                                              alt="Logo {{ $companyName }}"
                                              picture-class="flex h-full w-full items-center justify-center"
                                              class="h-full w-full object-contain" />
                        </div>
                        <div>
                            <p class="text-base font-extrabold text-white">{{ $companyName }}</p>
                            <p class="font-mono text-[11px] uppercase tracking-wider text-brand-sky">Sehat · Higienis · Halal</p>
                        </div>
                    </div>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-sky-100/85">
                        {{ $siteSettings['company_tagline'] ?? 'Rumah Potong Ayam Modern Bersertifikat Halal Indonesia, NKV & ISO 9001:2015' }}. Mitra pasokan protein unggas terstandarisasi untuk Horeca, UMKM, distributor, dan industri pangan.
                    </p>
                    <div class="mt-5 flex flex-wrap items-center gap-2.5">
                        <span class="rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-sky-100">
                            Follow:
                        </span>
                        @if(!empty($siteSettings['social_instagram']))
                            <a href="{{ $siteSettings['social_instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-amber-brand">
                                <i class="fa-brands fa-instagram"></i>
                            </a>
                        @endif
                        @if(!empty($siteSettings['social_linkedin']))
                            <a href="{{ $siteSettings['social_linkedin'] }}" target="_blank" rel="noopener" aria-label="LinkedIn" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-brand-bright">
                                <i class="fa-brands fa-linkedin-in"></i>
                            </a>
                        @endif
                        @if(!empty($siteSettings['social_facebook']))
                            <a href="{{ $siteSettings['social_facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-brand-bright">
                                <i class="fa-brands fa-facebook-f"></i>
                            </a>
                        @endif
                        @if(!empty($siteSettings['social_tiktok']))
                            <a href="{{ $siteSettings['social_tiktok'] }}" target="_blank" rel="noopener" aria-label="TikTok" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-ink">
                                <i class="fa-brands fa-tiktok"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="font-mono text-xs font-bold uppercase tracking-widest text-highlight">Navigasi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-sky-100/85">
                        <li><a href="{{ route('home') }}" class="transition hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('about') }}" class="transition hover:text-white">Tentang Kami</a></li>
                        <li><a href="{{ route('products.index') }}" class="transition hover:text-white">Katalog Produk</a></li>
                        <li><a href="{{ route('certifications') }}" class="transition hover:text-white">Sertifikasi Mutu</a></li>
                        <li><a href="{{ route('articles.index') }}" class="transition hover:text-white">Artikel</a></li>
                        <li><a href="{{ route('careers.index') }}" class="transition hover:text-white">Karir</a></li>
                        <li><a href="{{ route('contact') }}" class="transition hover:text-white">Kontak</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-3">
                    <h3 class="font-mono text-xs font-bold uppercase tracking-widest text-highlight">Kategori Produk</h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-sky-100/85">
                        @foreach($navCategories as $navCat)
                            <li>
                                <a href="{{ route('products.category', $navCat) }}" class="flex items-center justify-between transition hover:text-white">
                                    <span>{{ $navCat->name }}</span>
                                    <span class="font-mono text-[11px] text-sky-300/80">{{ $navCat->weight_range_summary }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    @if($hasCatalogPdf)
                        <button type="button" @click="catalogModal = true" class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-2 text-xs font-bold text-white transition hover:bg-white/25">
                            <i class="fa-regular fa-file-pdf text-highlight"></i>
                            <span>Unduh Katalog PDF</span>
                        </button>
                    @endif
                </div>

                <div class="lg:col-span-3">
                    <h3 class="font-mono text-xs font-bold uppercase tracking-widest text-highlight">Kontak Resmi</h3>
                    <ul class="mt-4 space-y-3 text-sm text-sky-100/85">
                        <li class="flex items-start gap-2.5">
                            <i class="fa-solid fa-location-dot mt-1 text-highlight"></i>
                            <div class="space-y-2 text-xs leading-relaxed text-sky-100/85">
                                @foreach($footerLocations as $location)
                                    <p>
                                        @if($location['label'])
                                            <span class="font-bold text-white">{{ $location['label'] }}:</span>
                                        @endif
                                        {{ $location['address'] }}
                                    </p>
                                @endforeach
                            </div>
                        </li>
                        @foreach($footerContacts as $contact)
                            <li class="flex items-start gap-2.5">
                                <i class="fa-brands fa-whatsapp mt-0.5 text-emerald-300"></i>
                                <div class="min-w-0">
                                    <a href="https://wa.me/{{ $contact['digits'] }}" target="_blank" rel="noopener" class="block font-semibold hover:text-white">+{{ $contact['phone'] }}</a>
                                    <span class="block text-xs text-sky-200/80">{{ $contact['label'] }}</span>
                                </div>
                            </li>
                        @endforeach
                        @if($contactEmail !== null)
                            <li class="flex items-center gap-2.5">
                                <i class="fa-regular fa-envelope text-brand-sky"></i>
                                <a href="mailto:{{ $contactEmail }}" class="transition hover:text-white">{{ $contactEmail }}</a>
                            </li>
                        @endif
                        <li class="flex items-start gap-2.5">
                            <i class="fa-regular fa-clock mt-1 text-sky-300"></i>
                            <span class="text-xs leading-relaxed text-sky-200/80">{{ $siteSettings['contact_hours'] ?? 'Senin - Sabtu, 07.00 - 16.00 WIB' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/15 pt-6 text-xs text-sky-200/80 sm:flex-row sm:items-center">
                <p>&copy; {{ date('Y') }} {{ $companyName }}. Seluruh hak cipta dilindungi.</p>
                <div class="flex items-center gap-6">
                    <a href="{{ route('privacy') }}" class="transition hover:text-white">Kebijakan Privasi (UU PDP)</a>
                    <a href="{{ route('sitemap') }}" class="transition hover:text-white">Sitemap</a>
                    <a href="{{ url('/admin') }}" class="transition hover:text-white">Portal Admin</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Floating WhatsApp Pill Button (PRD F-09) --}}
    @if($waNumber !== '')
        <a id="puj-chat-widget"
           href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waDefaultText) }}"
           target="_blank"
           rel="noopener"
           aria-label="Konsultasi Customer Service via WhatsApp"
           class="puj-chat-widget group fixed bottom-5 right-4 z-40 inline-flex items-center gap-2.5 rounded-full bg-surface/95 p-1.5 shadow-[0_14px_36px_rgba(13,30,45,0.22)] ring-1 ring-hairline backdrop-blur-md transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_18px_42px_rgba(26,113,173,0.26)] focus:outline-none sm:right-5 sm:gap-3 sm:pr-4">
            <span aria-hidden="true" class="absolute -inset-1 -z-10 rounded-full bg-verified/30 opacity-0 blur-lg transition duration-300 group-hover:opacity-100"></span>
            <span class="relative flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-white shadow-[0_6px_16px_rgba(34,168,58,0.35)] {{ $isSalesOnline ? 'bg-gradient-to-br from-emerald-500 to-verified' : 'bg-gradient-to-br from-slate-400 to-slate-600' }}">
                <i class="fa-brands fa-whatsapp text-2xl"></i>
                <span class="absolute -right-0.5 -top-0.5 flex h-3 w-3">
                    @if($isSalesOnline)
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-verified opacity-60"></span>
                    @endif
                    <span class="relative inline-flex h-3 w-3 rounded-full ring-2 ring-white {{ $isSalesOnline ? 'bg-verified' : 'bg-amber-brand' }}"></span>
                </span>
            </span>
            <span class="hidden flex-col pr-0.5 leading-tight sm:flex">
                <span class="font-mono text-[9px] font-bold uppercase tracking-[0.14em] {{ $isSalesOnline ? 'text-verified' : 'text-amber-deep' }}">{{ $isSalesOnline ? 'Online' : 'Offline' }}</span>
                <span class="text-sm font-extrabold text-ink transition group-hover:text-brand">Chat Customer Service</span>
            </span>
        </a>
    @endif

    {{-- Modal Unduh Katalog PDF (PRD F-06) --}}
    @if($hasCatalogPdf)
    <div x-show="catalogModal"
         x-cloak
         x-transition.opacity.duration.200ms
         role="dialog"
         aria-modal="true"
         aria-labelledby="catalog-modal-title"
         @keydown.escape.window="catalogModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-ink/70 p-4 backdrop-blur-sm">
        <div x-show="catalogModal"
             x-transition:enter="transition duration-200 ease-out"
             x-transition:enter-start="opacity-0 translate-y-2 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             @click.outside="catalogModal = false"
             class="w-full max-w-md overflow-hidden rounded-3xl border border-white/60 bg-surface shadow-2xl">
            <div class="relative overflow-hidden bg-gradient-to-br from-brand-bright via-brand to-brand-dark px-6 py-5 text-white">
                <div aria-hidden="true" class="puj-dot-grid pointer-events-none absolute inset-0 opacity-15"></div>
                <div class="relative flex items-start justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-lg text-highlight ring-1 ring-white/25 backdrop-blur-xs">
                            <i class="fa-regular fa-file-pdf"></i>
                        </span>
                        <div>
                            <span class="font-mono text-[10px] font-bold uppercase tracking-[0.16em] text-brand-sky">Dokumen Spesifikasi</span>
                            <h2 id="catalog-modal-title" class="text-lg font-extrabold leading-tight">Unduh Katalog Produk PDF</h2>
                        </div>
                    </div>
                    <button type="button" @click="catalogModal = false" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15 text-white transition hover:bg-white/25" aria-label="Tutup modal">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <p class="text-sm leading-relaxed text-ink-muted">
                    Berisi daftar lengkap SKU Karkas, Boneless, Parting, MDM, dan Sampingan.
                </p>
                <form method="POST" action="{{ route('catalog.download') }}" @submit="setTimeout(() => catalogModal = false, 800)" class="mt-5 space-y-3.5">
                    @csrf
                    <div>
                        <label for="cat-name" class="puj-label">Nama Lengkap <span class="font-normal text-ink-muted">(Opsional)</span></label>
                        <input id="cat-name" name="name" type="text" placeholder="cth: Budi Santoso" class="puj-input mt-1.5">
                    </div>
                    <div>
                        <label for="cat-company" class="puj-label">Perusahaan / Usaha <span class="font-normal text-ink-muted">(Opsional)</span></label>
                        <input id="cat-company" name="company" type="text" placeholder="cth: CV Boga Nusantara" class="puj-input mt-1.5">
                    </div>
                    <div>
                        <label for="cat-email" class="puj-label">Email Bisnis <span class="font-normal text-ink-muted">(Opsional)</span></label>
                        <input id="cat-email" name="email" type="email" placeholder="nama@perusahaan.co.id" class="puj-input mt-1.5">
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                        <a href="{{ route('catalog.download') }}" @click="setTimeout(() => catalogModal = false, 500)" class="text-xs font-bold text-brand underline decoration-brand/30 underline-offset-4 transition hover:text-brand-dark hover:decoration-brand">
                            Unduh langsung tanpa isi data
                        </a>
                        <button type="submit" class="puj-btn puj-btn-primary !px-5 !py-2.5 !text-xs">
                            <i class="fa-solid fa-download"></i>
                            <span>Unduh PDF</span>
                        </button>
                    </div>
                    <p class="flex items-start gap-1.5 border-t border-hairline pt-3 text-[11px] leading-relaxed text-ink-muted">
                        <i class="fa-solid fa-lock mt-0.5 text-brand"></i>
                        <span>Data hanya digunakan untuk keperluan penawaran sesuai <a href="{{ route('privacy') }}" class="font-bold text-brand underline underline-offset-2">Kebijakan Privasi</a>.</span>
                    </p>
                </form>
            </div>
        </div>
    </div>
    @endif
</body>
</html>
