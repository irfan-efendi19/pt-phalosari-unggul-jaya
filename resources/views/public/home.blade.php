@extends('layouts.public')

@section('meta_title', $settings['seo_default_title'] ?? 'PT. Phalosari Unggul Jaya - Sehat · Higienis · Halal')
@section('meta_description', $settings['seo_default_description'] ?? 'Pemasok daging ayam terstandarisasi: karkas utuh, ayam parting, boneless, MDM, dan produk sampingan.')

@section('content')
    {{-- Asymmetric Editorial Studio Hero (PUJ Brand + Multi-Stage RPA Showcase) --}}
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-br from-[#F2F9FE] via-[#DCF0FC] to-[#B5DEF8]/70">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-45"></div>
            <div class="puj-hero-blob absolute -left-24 -top-20 h-80 w-80 rounded-full bg-brand-bright/20 blur-3xl"></div>
            <div class="puj-hero-blob-alt absolute bottom-0 right-[12%] h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
            <div class="absolute right-0 top-1/2 h-[28rem] w-[28rem] -translate-y-1/2 rounded-full bg-white/55 blur-3xl"></div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8 lg:py-14">
            <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-10 xl:gap-12">
                {{-- Left Column: Eyebrow, Brand Headline, CTAs & Official Trust Proof --}}
                <div class="lg:col-span-6">
                    <div class="inline-flex max-w-full items-center gap-2 rounded-full border border-white/90 bg-white/85 px-3 py-1.5 text-[11px] font-bold text-brand-dark shadow-[0_6px_18px_rgba(16,78,124,0.08)] backdrop-blur-sm">
                        <span class="puj-status-dot h-2 w-2 shrink-0 rounded-full bg-verified"></span>
                        <span class="truncate font-mono text-[10px] uppercase tracking-[0.12em] sm:text-[11px]">RPA Modern · Jombang · Sejak 2008</span>
                    </div>

                    <h1 class="mt-4 text-balance text-[clamp(2rem,8.5vw,2.6rem)] font-extrabold uppercase leading-[1.06] tracking-[-0.03em] text-brand-dark sm:mt-5 sm:text-5xl lg:text-[3.15rem] xl:text-[3.4rem]"><span class="block">Supplier Daging </span><span class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-2"><span>Ayam </span><span class="puj-flip-stage inline-grid place-items-center rounded-xl bg-highlight px-3.5 py-0.5 text-ink sm:rounded-2xl sm:px-4" role="text" aria-label="Sehat, Higienis, Halal"><span class="puj-flip-word" aria-hidden="true">Sehat </span><span class="puj-flip-word" aria-hidden="true">Higienis </span><span class="puj-flip-word" aria-hidden="true">Halal</span></span></span></h1>

                    <p class="mt-4 max-w-xl text-pretty text-[15px] font-medium leading-relaxed text-ink-muted sm:mt-5 sm:text-base lg:text-[17px]">
                        {{ $settings['hero_subtitle'] ?? 'Dari karkas utuh, ayam parting presisi, boneless bersih, hingga MDM standar pabrik—diproses dalam rantai dingin terkendali dan diawasi QAQC ketat.' }}
                    </p>

                    @php
                        $heroWaNumber = \App\Models\Setting::primaryWhatsAppContact($settings)['digits'] ?? '';
                    @endphp
                    {{-- Primary Action Row --}}
                    <div class="mt-6 grid gap-2.5 sm:mt-7 sm:flex sm:flex-wrap sm:items-center sm:gap-3">
                        @if($heroWaNumber !== '')
                            <a href="https://wa.me/{{ $heroWaNumber }}?text={{ rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta penawaran harga produk daging ayam.') }}"
                               target="_blank"
                               rel="noopener"
                               class="inline-flex w-full items-center justify-center gap-2.5 rounded-full bg-verified px-5 py-3.5 text-sm font-extrabold text-white shadow-[0_10px_24px_rgba(16,185,129,0.28)] transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-600 sm:w-auto sm:py-3">
                                <i class="fa-brands fa-whatsapp text-lg"></i>
                                <span>Chat WhatsApp CS</span>
                            </a>
                        @else
                            <a href="{{ route('contact') }}"
                               class="puj-action-pill puj-action-pill-solid w-full justify-center !px-5 !py-3.5 !text-sm sm:w-auto sm:!py-3">
                                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                <span>Hubungi Kami</span>
                            </a>
                        @endif
                        <a href="{{ route('products.index') }}"
                           class="puj-action-pill w-full justify-center !px-5 !py-3.5 !text-sm sm:w-auto sm:!py-3">
                            <span class="puj-action-pill-icon"><i class="fa-solid fa-box-open"></i></span>
                            <span>Jelajahi {{ $categories->sum('products_count') }} SKU Produk</span>
                        </a>
                        @if(\App\Models\Setting::hasCatalogPdf($settings))
                            <button type="button"
                                    @click="catalogModal = true"
                                    class="inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-full px-3.5 py-2.5 text-xs font-extrabold text-brand underline decoration-brand/35 underline-offset-4 transition hover:text-brand-dark hover:decoration-brand sm:w-auto sm:text-sm">
                                <i class="fa-regular fa-file-pdf text-crimson"></i>
                                <span>Unduh Katalog PDF</span>
                            </button>
                        @endif
                    </div>

                    {{-- Official Certifications & B2B Assurance Strip --}}
                    <div class="mt-7 flex flex-col items-start gap-3.5 border-t border-brand/15 pt-5 sm:flex-row sm:flex-wrap sm:items-center sm:gap-x-5 sm:gap-y-3">
                        <a href="{{ route('certifications') }}"
                           class="group inline-flex max-w-full items-center gap-3 rounded-2xl border border-white/95 bg-white/90 px-3.5 py-2 shadow-[0_8px_22px_rgba(16,78,124,0.08)] backdrop-blur-sm transition duration-200 hover:-translate-y-0.5 hover:bg-white hover:shadow-[0_12px_26px_rgba(16,78,124,0.14)]"
                           aria-label="Lihat Sertifikasi Resmi Halal Indonesia, NKV, dan ISO 9001:2015">
                            <div class="flex items-center gap-2.5">
                                <x-public.picture src="images/sertifikat/halal.png" alt="Halal Indonesia" :lazy="false" picture-class="flex h-7 shrink-0 items-center" class="h-7 w-auto object-contain" />
                                <span class="h-5 w-px bg-hairline"></span>
                                <x-public.picture src="images/sertifikat/nkv.png" alt="NKV RPH-U" :lazy="false" picture-class="flex h-6 shrink-0 items-center" class="h-6 w-auto object-contain" />
                                <span class="h-5 w-px bg-hairline"></span>
                                <x-public.picture src="images/sertifikat/iso.png" alt="ISO 9001:2015" :lazy="false" picture-class="flex h-7 shrink-0 items-center" class="h-7 w-auto object-contain" />
                            </div>
                            <span class="hidden items-center gap-1 border-l border-hairline pl-3 font-mono text-[10px] font-bold uppercase tracking-wider text-brand transition group-hover:text-brand-dark sm:inline-flex">
                                <span>Legalitas</span>
                                <i class="fa-solid fa-arrow-right text-[9px] transition-transform group-hover:translate-x-0.5"></i>
                            </span>
                        </a>

                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs font-semibold text-ink-muted">
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-truck-fast text-brand"></i>
                                <span>Armada Berpendingin</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-file-shield text-verified"></i>
                                <span>CoA &amp; Traceable Batch</span>
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Multi-Stage RPA Bento Showcase (No Duplicate KPIs) --}}
                <div class="relative lg:col-span-6">
                    <div class="grid grid-cols-12 gap-3 sm:h-[380px] sm:grid-rows-2 sm:gap-3.5 lg:h-[420px]">
                        {{-- Primary Stage: Hygienic Cutting & Parting --}}
                        <figure class="puj-hero-card group relative col-span-12 aspect-[5/4] overflow-hidden rounded-3xl bg-surface ring-3 ring-white shadow-[0_22px_50px_rgba(16,78,124,0.18)] sm:col-span-7 sm:row-span-2 sm:aspect-auto sm:h-full">
                            <x-public.picture src="images/hero.png"
                                              alt="Proses pemotongan ayam higienis PT. Phalosari Unggul Jaya"
                                              :lazy="false"
                                              picture-class="block h-full w-full"
                                              class="h-full w-full object-cover object-[28%_18%] transition duration-700 group-hover:scale-[1.04]" />
                            <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-ink/75 via-ink/10 to-transparent"></div>

                            <div class="absolute left-3 top-3 sm:left-4 sm:top-4">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand-dark shadow-sm backdrop-blur-xs">
                                    <span class="h-1.5 w-1.5 rounded-full bg-verified"></span>
                                    <span>Cold-Chain RPA</span>
                                </span>
                            </div>

                            <figcaption class="absolute bottom-3 left-3 right-3 text-white sm:bottom-4 sm:left-4 sm:right-4">
                                <span class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-highlight">01 · Lini Pemotongan</span>
                                <p class="mt-0.5 text-sm font-extrabold leading-snug sm:text-base">Proses Higienis &amp; Terkalibrasi</p>
                            </figcaption>
                        </figure>

                        {{-- Secondary Stage 1: Food-Grade Branded Packaging --}}
                        <figure class="puj-hero-card group relative col-span-6 aspect-[4/3] overflow-hidden rounded-2xl bg-surface ring-3 ring-white shadow-[0_14px_34px_rgba(16,78,124,0.14)] sm:col-span-5 sm:aspect-auto sm:h-full sm:rounded-3xl">
                            <x-public.picture src="images/logo/pack.png"
                                              alt="Pengemasan produk ayam food-grade merek DIVA PT. Phalosari Unggul Jaya"
                                              :lazy="false"
                                              picture-class="block h-full w-full"
                                              class="h-full w-full object-cover object-[50%_40%] transition duration-700 group-hover:scale-[1.05]" />
                            <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/10 to-transparent"></div>
                            <figcaption class="absolute bottom-2.5 left-2.5 right-2.5 text-white sm:bottom-3 sm:left-3.5 sm:right-3.5">
                                <span class="font-mono text-[9px] font-bold uppercase tracking-[0.12em] text-highlight sm:text-[10px]">02 · Packing</span>
                                <p class="text-xs font-bold leading-tight sm:text-[13px]">Kemasan Food-Grade</p>
                            </figcaption>
                        </figure>

                        {{-- Secondary Stage 2: Deep-Freeze Cold Storage --}}
                        <figure class="puj-hero-card group relative col-span-6 aspect-[4/3] overflow-hidden rounded-2xl bg-surface ring-3 ring-white shadow-[0_14px_34px_rgba(16,78,124,0.14)] sm:col-span-5 sm:aspect-auto sm:h-full sm:rounded-3xl">
                            <x-public.picture src="images/facilities/gudang.png"
                                              alt="Gudang cold storage beku PT. Phalosari Unggul Jaya"
                                              :lazy="false"
                                              picture-class="block h-full w-full"
                                              class="h-full w-full object-cover object-center transition duration-700 group-hover:scale-[1.05]" />
                            <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-ink/80 via-ink/10 to-transparent"></div>
                            <figcaption class="absolute bottom-2.5 left-2.5 right-2.5 text-white sm:bottom-3 sm:left-3.5 sm:right-3.5">
                                <span class="font-mono text-[9px] font-bold uppercase tracking-[0.12em] text-brand-sky sm:text-[10px]">03 · Cold Storage</span>
                                <p class="text-xs font-bold leading-tight sm:text-[13px]">Beku −18°C s.d. −20°C</p>
                            </figcaption>
                        </figure>
                    </div>

                    {{-- Quick-jump badge to full 8 facilities section --}}
                    <div class="mt-3 flex justify-end sm:absolute sm:-bottom-4 sm:right-4 sm:mt-0">
                        <a href="#fasilitas-produksi"
                           class="group inline-flex items-center gap-2 rounded-full border border-white bg-white/95 px-3.5 py-2 text-[11px] font-extrabold text-ink shadow-[0_10px_28px_rgba(16,78,124,0.18)] backdrop-blur-sm transition duration-200 hover:-translate-y-0.5 hover:text-brand">
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-soft text-[10px] text-brand transition group-hover:bg-brand group-hover:text-white">
                                <i class="fa-solid fa-layer-group"></i>
                            </span>
                            <span>{{ count(config('facilities.items', [])) ?: 8 }} Fasilitas Terintegrasi</span>
                            <i class="fa-solid fa-arrow-down text-[9px] text-brand transition-transform group-hover:translate-y-0.5"></i>
                        </a>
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

    {{-- Product Categories Showcase --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="flex flex-col items-start justify-between gap-4 pb-6 md:flex-row md:items-end" data-aos="fade-up">
            <div>
                <div class="flex items-center gap-2">
                    <span class="puj-highlight-block text-xs uppercase tracking-wider">Lini Produk Utama</span>
                </div>
                <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    {{ $categories->count() }} Kategori Produk Terstandarisasi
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

    <x-public.company-profile-video />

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
                    @php
                        $isNkvCard = \Illuminate\Support\Str::contains(strtolower($certification->title), 'nkv')
                            || \Illuminate\Support\Str::contains(strtolower((string) $certification->logo_path), 'nkv');
                        $isWide = $isNkvCard || ($loop->last && $loop->count % 2 === 1);
                    @endphp
                    <x-public.certification-card
                        :certification="$certification"
                        :delay="($loop->index % 2) * 90"
                        :wide="$isWide"
                        :nkv-anchor="route('certifications') . '#unit-nkv'" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Artikel & Tips Terbaru --}}
    @if($latestArticles->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="flex flex-col items-start justify-between gap-4 pb-6 md:flex-row md:items-end" data-aos="fade-up">
                <div>
                    <span class="puj-highlight-block text-xs uppercase tracking-wider">Artikel &amp; Tips</span>
                    <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                        Wawasan &amp; Berita Terbaru
                    </h2>
                </div>
                <a href="{{ route('articles.index') }}" class="puj-action-pill">
                    <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    <span>Semua Artikel</span>
                </a>
            </div>

            <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($latestArticles as $article)
                    <x-public.article-card :article="$article" :delay="$loop->index * 80" />
                @endforeach
            </div>
        </section>
    @endif

    <x-public.faq-section :faqs="$faqs" :settings="$settings" />

    <x-public.cta-band />
@endsection
