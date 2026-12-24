@php
    // Error pages must stay renderable even when the database or cache is unavailable,
    // so every settings lookup is guarded with a fallback.
    try {
        $siteSettings = \App\Models\Setting::allCached();
    } catch (\Throwable $e) {
        $siteSettings = [];
    }

    $companyName = $siteSettings['company_name'] ?? 'PT. Phalosari Unggul Jaya';
    $contactEmail = filled($siteSettings['contact_email'] ?? null) ? trim((string) $siteSettings['contact_email']) : null;
    $primaryContact = \App\Models\Setting::primaryWhatsAppContact($siteSettings);
    $waNumber = $primaryContact['digits'] ?? '';
    $waLink = $waNumber !== ''
        ? 'https://wa.me/'.$waNumber.'?text='.rawurlencode('Halo Tim Sales '.$companyName.', saya butuh bantuan terkait situs web Anda.')
        : null;
    $quickLinks = [
        ['label' => 'Produk', 'route' => 'products.index'],
        ['label' => 'Sertifikasi', 'route' => 'certifications'],
        ['label' => 'Karir', 'route' => 'careers.index'],
        ['label' => 'Kontak', 'route' => 'contact'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Terjadi Kesalahan') — {{ $companyName }}</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="description" content="@yield('message', 'Terjadi kesalahan saat memproses permintaan Anda.')">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $companyName }}">
    <meta property="og:title" content="@yield('title', 'Terjadi Kesalahan') — {{ $companyName }}">
    <meta property="og:description" content="@yield('message', 'Terjadi kesalahan saat memproses permintaan Anda.')">
    <meta property="og:image" content="{{ asset('images/thumnail.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:type" content="image/jpeg">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('images/thumnail.jpg') }}">

    <link rel="icon" href="{{ asset('images/logo/puj-sm.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=instrument-serif:400,400i|plus-jakarta-sans:400,500,600,700,800|poppins:400,500,600,700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/public.css', 'resources/js/public.js'])
    @endif
</head>
<body class="bg-canvas text-ink antialiased selection:bg-brand selection:text-white">
    <div class="relative isolate flex min-h-dvh flex-col overflow-hidden">
        {{-- Ambient background --}}
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-35"></div>
            <div class="absolute -right-24 -top-32 h-96 w-96 rounded-full bg-brand-sky/30 blur-3xl"></div>
            <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>

        <main class="mx-auto flex w-full max-w-5xl flex-1 items-center px-4 py-10 sm:px-6 sm:py-14">
            <div class="w-full overflow-hidden rounded-3xl border border-hairline bg-surface shadow-[0_20px_50px_rgba(16,78,124,0.10)]">
                <div class="flex flex-col lg:flex-row">
                    {{-- Status panel --}}
                    <div class="relative isolate flex flex-col justify-between gap-6 overflow-hidden bg-gradient-to-br from-[#2B8BCB] via-[#1B72AC] to-[#0E3C61] p-8 text-white sm:p-10 lg:w-[42%]">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
                            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-20"></div>
                            <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-brand-sky/30 blur-3xl"></div>
                            <div class="absolute -bottom-20 -left-16 h-56 w-56 rounded-full bg-highlight/20 blur-3xl"></div>
                        </div>

                        <div class="flex items-center gap-2 font-mono text-[10px] font-bold uppercase tracking-[0.2em] text-sky-100">
                            <i class="fa-solid fa-shield-halved text-highlight"></i>
                            Status HTTP
                        </div>

                        <div>
                            <p class="font-mono text-[clamp(3.5rem,12vw,6rem)] font-extrabold leading-none tracking-tighter tabular-nums">@yield('code', '500')</p>
                            <p class="mt-3 font-mono text-[11px] font-bold uppercase tracking-[0.24em] text-sky-100">@yield('label', 'ERROR')</p>
                            <div class="mt-5 h-1 w-16 rounded-full bg-highlight"></div>
                        </div>

                        <p class="max-w-[22rem] text-xs leading-relaxed text-sky-100/90">
                            <i class="fa-solid fa-circle-info mr-1.5 text-highlight"></i>
                            Permintaan Anda tidak dapat kami selesaikan saat ini. Tim kami siap membantu melalui WhatsApp atau email resmi.
                        </p>
                    </div>

                    {{-- Message panel --}}
                    <div class="flex flex-1 flex-col justify-center p-8 sm:p-10">
                        <span class="puj-highlight-block w-fit text-[11px] uppercase tracking-wider">@yield('eyebrow', 'Kendala Teknis')</span>

                        <h1 class="mt-4 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                            @yield('heading', 'Terjadi kesalahan')
                        </h1>

                        <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                            @yield('message', 'Maaf, terjadi kesalahan saat memproses permintaan Anda. Silakan coba beberapa saat lagi.')
                        </p>

                        <div class="mt-6 flex flex-wrap items-center gap-2.5">
                            <a href="{{ route('home') }}" class="puj-btn puj-btn-primary px-4 py-2.5 text-xs">
                                <i class="fa-solid fa-house"></i>
                                Kembali ke Beranda
                            </a>
                            @yield('actions')
                            <button type="button" onclick="history.back()" class="puj-btn puj-btn-outline px-4 py-2.5 text-xs">
                                <i class="fa-solid fa-arrow-left"></i>
                                Halaman Sebelumnya
                            </button>
                        </div>

                        <div class="mt-8 border-t border-hairline pt-5">
                            <p class="font-mono text-[10px] font-bold uppercase tracking-[0.18em] text-ink-muted">Tautan cepat</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                @foreach ($quickLinks as $link)
                                    <a href="{{ route($link['route']) }}"
                                       class="rounded-full border border-hairline bg-canvas px-3 py-1.5 text-[11px] font-bold text-ink-muted transition hover:border-brand-bright hover:bg-brand-soft hover:text-brand">
                                        {{ $link['label'] }}
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <p class="mt-6 text-xs leading-relaxed text-ink-muted">
                            Butuh bantuan lain?
                            @if($waLink !== null)
                                <a href="{{ $waLink }}" target="_blank" rel="noopener" class="font-bold text-verified underline underline-offset-2">WhatsApp Sales</a>
                            @endif
                            @if($waLink !== null && $contactEmail !== null)
                                ·
                            @endif
                            @if($contactEmail !== null)
                                <a href="mailto:{{ $contactEmail }}" class="font-bold text-brand underline underline-offset-2">{{ $contactEmail }}</a>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </main>

        <footer class="border-t border-hairline/80 py-5">
            <div class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-2 px-4 text-[11px] text-ink-muted sm:flex-row sm:px-6">
                <p>&copy; {{ date('Y') }} {{ $companyName }}. Seluruh hak cipta dilindungi.</p>
                <p class="font-mono uppercase tracking-[0.16em]">RPA Halal · NKV · ISO 9001:2015</p>
            </div>
        </footer>
    </div>
</body>
</html>
