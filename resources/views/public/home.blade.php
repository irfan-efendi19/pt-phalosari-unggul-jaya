@extends('layouts.public')

@section('meta_title', $settings['seo_default_title'] ?? 'PT. Phalosari Unggul Jaya — Supplier Daging Ayam Halal Berkualitas')
@section('meta_description', $settings['seo_default_description'] ?? 'Pemasok daging ayam terstandarisasi: karkas utuh, ayam parting, boneless, MDM, dan produk sampingan.')

@section('content')
    @php
        $waNumber = preg_replace('/\D+/', '', $settings['contact_whatsapp'] ?? '628588888888') ?: '628588888888';
        $primaryWaContact = \App\Models\Setting::contactLines($settings['contact_whatsapp_contacts'] ?? null)[0] ?? null;
        $primaryWaPhone = $primaryWaContact['phone'] ?? $waNumber;
        $primaryWaLabel = $primaryWaContact['label'] ?? 'WhatsApp Sales';
        $contactEmail = filled($settings['contact_email'] ?? null) ? trim((string) $settings['contact_email']) : null;
    @endphp

    {{-- Asymmetric Editorial Studio Hero (PUJ Logo + PIN POST Visual Language) --}}
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-br from-[#EAF6FE] via-[#D5ECFB] to-[#A9D9F7]/55">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-50"></div>
            <div class="puj-hero-blob absolute -left-24 -top-16 h-80 w-80 rounded-full bg-brand-bright/20 blur-3xl"></div>
            <div class="puj-hero-blob-alt absolute bottom-0 right-1/4 h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 lg:py-14">
            <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-10">
                {{-- Left Column: Brand Headline, CTA & Trust Strip --}}
                <div class="lg:col-span-7">
                    <h1 class="text-balance text-3xl font-extrabold uppercase leading-[1.06] tracking-tight text-brand-dark sm:text-4xl lg:text-[3.1rem]" data-aos="fade-up" data-aos-delay="80">
                        Supplier Daging Ayam<br>
                        <span class="puj-hero-highlight mt-1.5 inline-block rounded-xl bg-highlight px-3 py-0.5 text-ink">
                            Halal Berkualitas
                        </span>
                    </h1>

                    <p class="mt-5 max-w-2xl text-pretty text-sm font-medium leading-relaxed text-ink-muted sm:text-base" data-aos="fade-up" data-aos-delay="160">
                        {{ $settings['hero_subtitle'] ?? 'Dari karkas utuh, ayam parting presisi, boneless bersih, hingga MDM standar pabrik—diproses dalam rantai dingin terkendali dan diawasi QAQC ketat.' }}
                    </p>

                    {{-- Primary Action Row --}}
                    <div class="mt-7 flex flex-wrap items-center gap-3" data-aos="fade-up" data-aos-delay="240">
                        <a href="{{ route('contact') }}#form-penawaran"
                           class="puj-action-pill puj-action-pill-solid !px-5 !py-3 !text-sm">
                            <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                            <span>Minta Penawaran</span>
                        </a>
                        <a href="{{ route('products.index') }}"
                           class="puj-action-pill !px-5 !py-3 !text-sm">
                            <span class="puj-action-pill-icon"><i class="fa-solid fa-box-open"></i></span>
                            <span>Jelajahi {{ $categories->sum('products_count') }} SKU Produk</span>
                        </a>
                        @if(\App\Models\Setting::hasCatalogPdf($settings))
                            <button type="button"
                                    @click="catalogModal = true"
                                    class="inline-flex cursor-pointer items-center gap-2 rounded-full px-3.5 py-2.5 text-xs font-extrabold text-brand underline decoration-brand/35 underline-offset-4 transition hover:text-brand-dark hover:decoration-brand sm:text-sm">
                                <i class="fa-regular fa-file-pdf text-crimson"></i>
                                <span>Unduh Katalog PDF</span>
                            </button>
                        @endif
                    </div>

                    {{-- Compact PIN POST Trust & Quick Contact Strip --}}
                    <div class="mt-8 grid gap-3 sm:grid-cols-2" data-aos="fade-up" data-aos-delay="320">
                        <a href="{{ route('certifications') }}"
                           class="puj-glass-pill group flex flex-col p-4 transition duration-200 hover:-translate-y-0.5 hover:border-verified/60 hover:bg-white">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-md bg-highlight px-2 py-0.5 text-xs font-extrabold text-ink">Jaminan Mutu</span>
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-brand transition group-hover:translate-x-0.5">
                                    <span>Lihat Sertifikasi</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </span>
                            </div>

                            <div class="mt-3 flex items-start gap-2.5 rounded-xl border border-brand/15 bg-white/75 px-2.5 py-2">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-soft text-sm text-brand">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-extrabold text-ink">3 Sertifikasi Aktif</p>
                                    <p class="mt-0.5 text-[11px] leading-snug text-ink-muted">
                                        Halal Indonesia · ISO 9001:2015 · NKV RPH-U 3517150-023 &amp; 3517150-010
                                    </p>
                                </div>
                            </div>

                            <div class="mt-auto grid grid-cols-3 gap-1.5 pt-2">
                                <span class="inline-flex items-center justify-center gap-1 rounded-lg border border-verified/20 bg-verified-soft px-1.5 py-1.5 font-mono text-[10px] font-bold text-verified">
                                    <i class="fa-solid fa-certificate text-[9px]"></i> Halal
                                </span>
                                <span class="inline-flex items-center justify-center gap-1 rounded-lg border border-brand/15 bg-brand-soft px-1.5 py-1.5 font-mono text-[10px] font-bold text-brand">
                                    <i class="fa-solid fa-shield-halved text-[9px]"></i> ISO 9001
                                </span>
                                <span class="inline-flex items-center justify-center gap-1 rounded-lg border border-amber-brand/20 bg-amber-soft px-1.5 py-1.5 font-mono text-[10px] font-bold text-amber-deep">
                                    <i class="fa-solid fa-clipboard-check text-[9px]"></i> NKV
                                </span>
                            </div>
                        </a>

                        <div class="puj-glass-pill flex flex-col p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="rounded-md bg-highlight px-2 py-0.5 text-xs font-extrabold text-ink">Kontak Resmi</span>
                                <a href="{{ $settings['social_instagram'] ?? 'https://instagram.com/phalosari.official' }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold text-brand transition hover:text-brand-dark">
                                    <i class="fa-brands fa-instagram text-xs"></i>
                                    <span>@phalosari.official</span>
                                </a>
                            </div>

                            <div class="mt-3 grid flex-1 gap-1.5">
                                <a href="https://wa.me/{{ $waNumber }}"
                                   target="_blank"
                                   rel="noopener"
                                   aria-label="WhatsApp Resmi PT. Phalosari Unggul Jaya"
                                   class="group flex items-center gap-2.5 rounded-xl border border-verified/25 bg-verified-soft/80 px-2.5 py-2 transition duration-200 hover:border-verified/60 hover:bg-verified-soft">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-verified text-sm text-white shadow-sm">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-[10px] font-semibold uppercase tracking-wide text-ink-muted">{{ $primaryWaLabel }}</span>
                                        <span class="block font-mono text-xs font-extrabold tracking-tight text-ink">+{{ $primaryWaPhone }}</span>
                                    </span>
                                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px] text-verified/60 transition group-hover:text-verified"></i>
                                </a>

                                @if($contactEmail !== null)
                                    <a href="mailto:{{ $contactEmail }}"
                                       class="group flex items-center gap-2.5 rounded-xl border border-hairline/80 bg-white/75 px-2.5 py-2 transition duration-200 hover:border-brand-bright/60 hover:bg-white">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-soft text-sm text-brand">
                                            <i class="fa-regular fa-envelope"></i>
                                        </span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-ink-muted">Email Penawaran</span>
                                            <span class="block truncate text-[11px] font-bold text-ink group-hover:text-brand">{{ $contactEmail }}</span>
                                        </span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Commanding Facility Visual Stage --}}
                <div class="lg:col-span-5" data-aos="zoom-in" data-aos-delay="200">
                    <div class="puj-hero-visual relative overflow-hidden rounded-3xl bg-surface ring-4 ring-white shadow-[0_24px_56px_rgba(16,78,124,0.20)]">
                        <div class="relative aspect-square overflow-hidden">
                            <x-public.picture src="images/hero.png"
                                              alt="Proses pemotongan ayam higienis PT. Phalosari Unggul Jaya"
                                              :lazy="false"
                                              class="h-full w-full object-cover" />
                            <div class="absolute inset-0 bg-gradient-to-t from-ink/85 via-ink/15 to-transparent"></div>

                            {{-- Top Floating Status Badge --}}
                            <div class="absolute left-4 right-4 top-4 flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-2 rounded-full bg-white/95 px-3 py-1.5 text-[11px] font-extrabold text-ink shadow-sm backdrop-blur-xs">
                                    <span class="puj-status-dot h-2 w-2 rounded-full bg-verified"></span>
                                    <span>{{ count(config('facilities.items', [])) ?: 8 }} Fasilitas</span>
                                </span>
                                <span class="rounded-full bg-brand/90 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-white backdrop-blur-xs">
                                    Cold-Chain RPA
                                </span>
                            </div>

                            {{-- Bottom Telemetry Overlay --}}
                            <div class="absolute bottom-4 left-4 right-4 rounded-2xl border border-white/20 bg-ink/85 p-4 text-white backdrop-blur-md">
                                <div class="flex items-center justify-between border-b border-white/15 pb-2.5">
                                    <span class="font-mono text-[10px] font-bold uppercase tracking-wider text-highlight">Kapasitas Produksi Terintegrasi</span>
                                    <span class="font-mono text-[10px] text-sky-200">Traceable Batch</span>
                                </div>
                                <div class="mt-3 grid grid-cols-3 gap-2 text-xs">
                                    <div>
                                        <p class="font-mono text-[10px] text-slate-300">Pemotongan</p>
                                        <p class="mt-0.5 font-mono text-[11px] font-extrabold text-white tabular-nums sm:text-xs">{{ $settings['stat_daily_capacity'] ?? '±35.000 Ekor/Hari' }}</p>
                                    </div>
                                    <div>
                                        <p class="font-mono text-[10px] text-slate-300">Fasilitas ABF</p>
                                        <p class="mt-0.5 font-mono font-extrabold text-highlight tabular-nums">{{ $settings['stat_abf_rooms'] ?? 'Tersedia' }}</p>
                                    </div>
                                    <div>
                                        <p class="font-mono text-[10px] text-slate-300">Cold Storage</p>
                                        <p class="mt-0.5 font-mono font-extrabold text-white tabular-nums">{{ $settings['stat_cold_storage'] ?? '±1.000 Ton' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Operational Stats Band --}}
    <section class="border-b border-hairline bg-surface">
        <div class="mx-auto grid max-w-7xl grid-cols-2 divide-x divide-y divide-hairline lg:grid-cols-4 lg:divide-y-0">
            <div data-aos="fade-up" data-aos-delay="0" class="group px-4 py-5 transition duration-200 hover:bg-brand-soft/30 sm:px-7 sm:py-6">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-[11px] text-brand transition group-hover:bg-brand group-hover:text-white"><i class="fa-solid fa-industry"></i></span>
                    <p class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted sm:text-[11px]">Kapasitas Pemotongan</p>
                </div>
                <p class="puj-stat-value mt-3 text-ink">
                    {{ $settings['stat_daily_capacity'] ?? '±35.000 Ekor/Hari' }}
                </p>
                <p class="mt-1 text-[11px] text-ink-muted sm:text-xs">Penyembelihan higienis &amp; tersertifikasi</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="60" class="group px-4 py-5 transition duration-200 hover:bg-brand-soft/30 sm:px-7 sm:py-6">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brand-soft text-[11px] text-brand transition group-hover:bg-brand group-hover:text-white"><i class="fa-solid fa-wind"></i></span>
                    <p class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted sm:text-[11px]">Air Blast Freezer (ABF)</p>
                </div>
                <p class="puj-stat-value mt-3 text-brand">
                    {{ $settings['stat_abf_rooms'] ?? 'Tersedia' }}
                </p>
                <p class="mt-1 text-[11px] text-ink-muted sm:text-xs">Fasilitas pembekuan cepat terintegrasi</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="120" class="group px-4 py-5 transition duration-200 hover:bg-amber-soft/50 sm:px-7 sm:py-6">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-amber-soft text-[11px] text-amber-deep transition group-hover:bg-amber-brand group-hover:text-white"><i class="fa-regular fa-snowflake"></i></span>
                    <p class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted sm:text-[11px]">Gudang Cold Storage</p>
                </div>
                <p class="puj-stat-value mt-3 text-amber-deep">
                    {{ $settings['stat_cold_storage'] ?? '±1.000 Ton' }}
                </p>
                <p class="mt-1 text-[11px] text-ink-muted sm:text-xs">Penyimpanan beku</p>
            </div>
            <div data-aos="fade-up" data-aos-delay="180" class="group px-4 py-5 transition duration-200 hover:bg-verified-soft/60 sm:px-7 sm:py-6">
                <div class="flex items-center gap-2">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-verified-soft text-[11px] text-verified transition group-hover:bg-verified group-hover:text-white"><i class="fa-solid fa-shield-halved"></i></span>
                    <p class="font-mono text-[10px] uppercase tracking-[0.12em] text-ink-muted sm:text-[11px]">Kepatuhan Pangan</p>
                </div>
                <p class="puj-stat-value mt-3 text-verified">
                    Halal Indonesia &amp; NKV
                </p>
                <p class="mt-1 text-[11px] text-ink-muted sm:text-xs">Jaminan Aman, Sehat, Utuh &amp; Halal</p>
            </div>
        </div>
    </section>

    {{-- 8 Categories Showcase --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="flex flex-col items-start justify-between gap-4 pb-6 md:flex-row md:items-end" data-aos="fade-up">
            <div>
                <div class="flex items-center gap-2">
                    <span class="puj-highlight-block text-xs uppercase tracking-wider">Lini Produk Utama</span>
                </div>
                <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    Delapan Kategori Produk Terstandarisasi
                </h2>
            </div>
            <a href="{{ route('products.index') }}" class="puj-action-pill">
                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                <span>Semua {{ $categories->sum('products_count') }} SKU Produk</span>
            </a>
        </div>

        @php
            $leadCategory = $categories->first();
            $otherCategories = $categories->skip(1);
        @endphp

        <div class="mt-4 grid gap-5 lg:grid-cols-12">
            @if($leadCategory)
                <a href="{{ route('products.category', $leadCategory) }}"
                   data-aos="fade-up"
                   class="group relative flex flex-col overflow-hidden rounded-3xl border border-hairline bg-surface shadow-[0_8px_28px_rgba(16,78,124,0.08)] transition duration-300 hover:-translate-y-1 hover:border-brand-bright hover:shadow-[0_18px_40px_rgba(16,78,124,0.14)] lg:col-span-5">
                    @if($leadCategory->image_url)
                        <div class="relative aspect-[16/10] overflow-hidden bg-stone-band lg:aspect-[16/9]">
                            <x-public.picture :src="$leadCategory->image_url"
                                              :alt="$leadCategory->name"
                                              class="h-full w-full object-cover transition duration-700 group-hover:scale-105" />
                            <div class="absolute inset-0 bg-gradient-to-t from-ink/45 via-transparent to-transparent"></div>
                            <div class="absolute left-4 top-4 flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-highlight px-3 py-1 font-mono text-[10px] font-extrabold uppercase tracking-wider text-ink shadow-xs">
                                    Kategori Utama
                                </span>
                                <span class="rounded-full bg-white/90 px-2.5 py-1 font-mono text-[10px] font-bold text-brand backdrop-blur-xs">
                                    {{ $leadCategory->products_count }} SKU
                                </span>
                            </div>
                        </div>
                    @endif
                    <div class="flex flex-1 flex-col p-6">
                        @unless($leadCategory->image_url)
                            <div class="mb-4 flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-highlight px-3 py-1 font-mono text-[10px] font-extrabold uppercase tracking-wider text-ink shadow-xs">
                                    Kategori Utama
                                </span>
                                <span class="rounded-full bg-stone-band px-2.5 py-1 font-mono text-[10px] font-bold text-brand">
                                    {{ $leadCategory->products_count }} SKU
                                </span>
                            </div>
                        @endunless
                        <p class="font-mono text-[11px] font-semibold uppercase tracking-wider text-brand">{{ $leadCategory->subtitle }}</p>
                        <h3 class="mt-1.5 text-2xl font-extrabold text-ink transition group-hover:text-brand">{{ $leadCategory->name }}</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-ink-muted">{{ $leadCategory->description }}</p>

                        <div class="mt-5 grid grid-cols-1 gap-3 rounded-2xl border border-hairline/70 bg-canvas p-3.5 text-xs">
                            <div>
                                <span class="block font-mono text-[10px] uppercase tracking-wider text-ink-muted">Rentang Gramasi</span>
                                <span class="mt-0.5 block font-bold text-ink">{{ $leadCategory->weight_range_summary }}</span>
                            </div>
                        </div>

                        <ul class="mt-5 space-y-2.5 text-xs font-medium text-ink-muted sm:text-[13px]">
                            <li class="flex items-center gap-2.5">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-verified-soft text-[9px] text-verified"><i class="fa-solid fa-check"></i></span>
                                <span>Grading bobot &amp; potongan presisi standar Horeca</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-verified-soft text-[9px] text-verified"><i class="fa-solid fa-check"></i></span>
                                <span>Kemasan food-grade dengan label batch &amp; tanggal produksi</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <span class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-verified-soft text-[9px] text-verified"><i class="fa-solid fa-check"></i></span>
                                <span>Dokumen CoA &amp; sertifikat halal siap untuk audit vendor</span>
                            </li>
                        </ul>

                        <div class="mt-auto flex items-center justify-between gap-3 border-t border-hairline pt-5">
                            <span class="text-sm font-extrabold text-ink">Jelajahi {{ $leadCategory->name }}</span>
                            <span class="puj-action-pill puj-action-pill-solid !py-1.5">
                                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                <span>Lihat SKU</span>
                            </span>
                        </div>
                    </div>
                </a>
            @endif

            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-7">
                @foreach($otherCategories as $category)
                    <a href="{{ route('products.category', $category) }}"
                       data-aos="fade-up"
                       data-aos-delay="{{ $loop->index * 70 }}"
                       class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-hairline bg-surface shadow-[0_6px_22px_rgba(16,78,124,0.06)] transition duration-300 hover:-translate-y-1 hover:border-brand-bright hover:shadow-[0_16px_34px_rgba(16,78,124,0.12)] @if($loop->last && $otherCategories->count() % 2 === 1) sm:col-span-2 @endif">
                        <div>
                            @if($category->image_url)
                                <div class="relative aspect-[16/10] overflow-hidden bg-stone-band">
                                    <x-public.picture :src="$category->image_url"
                                                      :alt="$category->name"
                                                      class="h-full w-full object-cover transition duration-700 group-hover:scale-105" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-ink/30 via-transparent to-transparent"></div>
                                    <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-0.5 font-mono text-[10px] font-bold text-brand shadow-xs backdrop-blur-xs">
                                        {{ $category->products_count }} SKU
                                    </span>
                                </div>
                            @endif
                            <div class="p-5">
                                @unless($category->image_url)
                                    <span class="mb-2 inline-flex rounded-full bg-stone-band px-2.5 py-0.5 font-mono text-[10px] font-bold text-brand">
                                        {{ $category->products_count }} SKU
                                    </span>
                                @endunless
                                <p class="font-mono text-[10px] font-semibold uppercase tracking-wider text-ink-muted">{{ $category->subtitle }}</p>
                                <h3 class="mt-1 text-lg font-extrabold text-ink transition group-hover:text-brand">{{ $category->name }}</h3>
                                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-ink-muted">{{ $category->description }}</p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between border-t border-hairline bg-stone-band/50 px-5 py-3 text-xs">
                            <span class="font-mono text-[11px] font-semibold text-ink">{{ $category->weight_range_summary }}</span>
                            <span class="inline-flex items-center gap-1.5 font-bold text-brand transition group-hover:gap-2.5">
                                <span>Lihat</span>
                                <i class="fa-solid fa-arrow-right text-[10px]"></i>
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas Produksi RPA (PRD.md 01-08) --}}
    <section id="fasilitas-produksi" class="border-y border-hairline bg-gradient-to-b from-stone-band to-canvas">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col items-start justify-between gap-4 pb-8 md:flex-row md:items-end" data-aos="fade-up">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-2.5">
                        <span class="puj-highlight-block text-xs uppercase tracking-wider">Fasilitas Produksi RPA</span>
                    </div>
                    <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                        {{ $facilities['title'] ?? 'Fasilitas RPA PT. Phalosari Unggul Jaya' }}
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-ink-muted sm:text-base">
                        {{ $facilities['subtitle'] ?? 'Fasilitas lengkap dari pemotongan hingga penyimpanan beku.' }}
                    </p>
                </div>
                <a href="{{ route('about') }}#fasilitas-produksi" class="puj-action-pill shrink-0">
                    <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    <span>Detail 8 Fasilitas &amp; Profil</span>
                </a>
            </div>

            <div class="grid items-start gap-6 lg:grid-cols-12">
                {{-- Left: Facility Showcase Visuals & One-Location Highlights --}}
                <div class="space-y-4 lg:col-span-4" data-aos="fade-up">
                    <div class="overflow-hidden rounded-2xl border border-hairline bg-surface shadow-sm">
                        <x-public.picture src="images/facilities/potong.png"
                                          alt="Lini pemotongan, eviscerasi, parting, boneless, marinasi, dan packing PT. Phalosari Unggul Jaya"
                                          class="aspect-[16/10] w-full object-cover" />
                        <div class="flex items-center justify-between border-t border-hairline px-4 py-3 text-xs">
                            <span class="font-bold text-ink">Lini Pemotongan &amp; Proses Higienis</span>
                            <span class="rounded-full bg-brand-soft px-2.5 py-0.5 font-mono text-[11px] font-bold text-brand">±35.000 Ekor/Hari</span>
                        </div>
                    </div>

                    <div class="overflow-hidden rounded-2xl border border-hairline bg-surface shadow-sm">
                        <x-public.picture src="images/facilities/gudang.png"
                                          alt="Fasilitas ABF dan Gudang Cold Storage ±1.000 ton PT. Phalosari Unggul Jaya"
                                          class="aspect-[16/10] w-full object-cover" />
                        <div class="flex items-center justify-between border-t border-hairline px-4 py-3 text-xs">
                            <span class="font-bold text-ink">ABF &amp; Cold Storage</span>
                            <span class="rounded-full bg-verified-soft px-2.5 py-0.5 font-mono text-[11px] font-bold text-verified">±1.000 Ton</span>
                        </div>
                    </div>
                </div>

                {{-- Right: All 8 Production Facilities Grid --}}
                <div class="grid gap-4 sm:grid-cols-2 lg:col-span-8">
                    @foreach(($facilities['items'] ?? []) as $facility)
                        <x-public.facility-card :facility="$facility" :compact="true" :delay="($loop->index % 4) * 60" />
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Produk Unggulan --}}
    @if($featuredProducts->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col items-start justify-between gap-4 pb-6 md:flex-row md:items-end" data-aos="fade-up">
                <div>
                    <span class="puj-highlight-block text-xs uppercase tracking-wider">SKU Paling Banyak Dipesan</span>
                    <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Produk Unggulan</h2>
                </div>
                <a href="{{ route('products.index') }}" class="puj-action-pill">
                    <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    <span>Lihat Katalog Lengkap</span>
                </a>
            </div>

            <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($featuredProducts as $product)
                    <x-public.product-card :product="$product" :delay="($loop->index % 3) * 80" />
                @endforeach
            </div>
        </section>
    @endif

    {{-- Sertifikasi & Standar Mutu --}}
    <section class="border-t border-hairline bg-stone-band">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col items-start justify-between gap-4 pb-6 md:flex-row md:items-end" data-aos="fade-up">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="puj-highlight-block text-xs uppercase tracking-wider">Sertifikasi &amp; Legalitas</span>
                    </div>
                    <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                        Sertifikasi Resmi &amp; Audit Keamanan Pangan
                    </h2>
                </div>
                <a href="{{ route('certifications') }}" class="puj-action-pill">
                    <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    <span>Semua Dokumen Sertifikasi</span>
                </a>
            </div>

            <div class="mt-4 grid gap-5 md:grid-cols-2">
                @foreach($certifications as $certification)
                    <x-public.certification-card :certification="$certification" :delay="($loop->index % 2) * 90" />
                @endforeach
            </div>
        </div>
    </section>

    <x-public.cta-band />
@endsection
