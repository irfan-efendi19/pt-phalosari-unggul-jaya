@extends('layouts.public')

@section('meta_title', \Illuminate\Support\Str::limit(
    $product->meta_title ?: $product->name . ' — Spesifikasi Produk | PT. Phalosari Unggul Jaya',
    60
))
@section('meta_description', \Illuminate\Support\Str::limit(
    (string) ($product->meta_description
        ?: $product->short_description
        ?: strip_tags((string) $product->description)),
    160
))
@section('og_type', 'product')
@section('og_image', $product->og_image_url)
@section('og_image_alt', $product->name)
@section('og_image_type', $product->og_image_mime_type)
@section('wa_message', 'Halo Tim Sales PT. Phalosari Unggul Jaya, saya tertarik dengan produk ' . $product->name . ($product->sku ? ' (' . $product->sku . ')' : '') . '. Mohon info harga & ketersediaannya.')

@push('schema')
@php
    $productSchema = [
        chr(64) . 'context' => 'https://schema.org',
        chr(64) . 'type' => 'Product',
        'name' => $product->name,
        'sku' => $product->sku,
        'category' => $product->category?->name,
        'description' => $product->short_description ?: strip_tags((string) $product->description),
        'brand' => [
            chr(64) . 'type' => 'Brand',
            'name' => 'PT. Phalosari Unggul Jaya',
        ],
    ];

    if ($product->og_image_url) {
        $productSchema['image'] = [
            chr(64) . 'type' => 'ImageObject',
            'url' => $product->og_image_url,
            'width' => \App\Models\Product::OG_IMAGE_WIDTH,
            'height' => \App\Models\Product::OG_IMAGE_HEIGHT,
        ];
    }

    if ($product->slug) {
        $productSchema['url'] = route('products.show', $product);
    }
@endphp
<script type="application/ld+json">{!! json_encode($productSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $gallery = collect();

        if ($product->thumbnail_url) {
            $gallery->push([
                'src' => $product->thumbnail_url,
                'url' => $product->thumbnail_url,
                'alt' => $product->name,
            ]);
        }

        foreach ($product->images as $img) {
            if (! $img->url) {
                continue;
            }

            $gallery->push([
                'src' => $img->path,
                'url' => $img->url,
                'alt' => $img->alt_text ?: $product->name,
            ]);
        }
        $primaryContact = \App\Models\Setting::primaryWhatsAppContact($settings);
        $waNumber = $primaryContact['digits'] ?? '';
        $waText = 'Halo Tim Sales PT. Phalosari Unggul Jaya, saya ingin meminta penawaran untuk produk: ' . $product->name . ($product->sku ? ' [' . $product->sku . ']' : '');
    @endphp

    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#DFF1FC]/70 to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-35"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="transition hover:text-brand">Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] opacity-50"></i>
                <a href="{{ route('products.index') }}" class="transition hover:text-brand">Produk</a>
                @if($product->category)
                    <i class="fa-solid fa-chevron-right text-[9px] opacity-50"></i>
                    <a href="{{ route('products.category', $product->category) }}" class="transition hover:text-brand">{{ $product->category->name }}</a>
                @endif
                <i class="fa-solid fa-chevron-right text-[9px] opacity-50"></i>
                <span class="font-bold text-ink">{{ $product->name }}</span>
            </nav>

            <div class="grid gap-10 lg:grid-cols-12" @if($gallery->isNotEmpty()) x-data="{ activeImage: '{{ $gallery->first()['url'] }}' }" @endif>
                {{-- Left Gallery --}}
                @if($gallery->isNotEmpty())
                <div class="lg:col-span-5" data-aos="fade-up">
                    <div class="overflow-hidden rounded-3xl border border-hairline bg-surface shadow-[0_12px_34px_rgba(16,78,124,0.10)]">
                        <div class="relative aspect-[4/3] overflow-hidden bg-stone-band">
                            <img :src="activeImage" alt="{{ $product->name }}" loading="eager" fetchpriority="high" decoding="async" class="h-full w-full object-cover transition duration-500">
                            <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand shadow-xs backdrop-blur-xs">
                                <i class="fa-solid fa-camera-retro text-[10px]"></i>
                                Foto Produk
                            </span>
                        </div>
                        @if($gallery->count() > 1)
                            <div class="grid grid-cols-4 gap-2 border-t border-hairline p-3">
                                @foreach($gallery as $item)
                                    <button type="button"
                                            @click="activeImage = '{{ $item['url'] }}'"
                                            :class="activeImage === '{{ $item['url'] }}' ? 'ring-2 ring-brand ring-offset-2' : 'opacity-70 hover:opacity-100'"
                                            class="aspect-square cursor-pointer overflow-hidden rounded-xl border border-hairline bg-stone-band transition"
                                            aria-label="Lihat foto {{ $loop->iteration }}">
                                        <img src="{{ $item['url'] }}" alt="{{ $item['alt'] }}" loading="lazy" decoding="async" class="h-full w-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div class="puj-glass-pill mt-4 p-4 text-xs text-ink-muted">
                        <div class="flex items-center gap-2 font-bold text-ink">
                            <span>Jaminan Mutu Halal Indonesia, NKV &amp; ISO 9001:2015</span>
                        </div>
                        <p class="mt-2 leading-relaxed">
                            Certificate of Analysis (CoA) &amp; salinan sertifikat halal batch tersedia sesuai permintaan tim procurement / QAQC mitra.
                        </p>
                    </div>
                </div>
                @endif

                {{-- Right Product Specs --}}
                <div class="{{ $gallery->isNotEmpty() ? 'lg:col-span-7' : 'lg:col-span-12' }}" data-aos="fade-up" data-aos-delay="90">
                    <div class="flex flex-wrap items-center gap-2">
                        @if($product->category)
                            <a href="{{ route('products.category', $product->category) }}" class="rounded-full bg-brand px-3 py-1 font-mono text-[11px] font-bold uppercase tracking-wider text-white transition hover:bg-brand-dark">
                                {{ $product->category->name }}
                            </a>
                        @endif
                        @if($product->sku)
                            <span class="rounded-full border border-hairline bg-surface px-3 py-1 font-mono text-[11px] font-semibold text-ink-muted">
                                SKU: {{ $product->sku }}
                            </span>
                        @endif
                        @if($product->storage_condition)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-highlight px-3 py-1 font-mono text-[11px] font-bold text-ink">
                                <i class="fa-regular fa-snowflake"></i>
                                {{ $product->storageTypeLabel() }}
                            </span>
                        @endif
                    </div>

                    <h1 class="mt-4 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl lg:text-4xl">
                        {{ $product->name }}
                    </h1>

                    @if($product->short_description)
                        <p class="mt-3 text-pretty text-base leading-relaxed text-ink-muted">
                            {{ $product->short_description }}
                        </p>
                    @endif

                    {{-- Primary Technical Specification Table (PRD F-04) --}}
                    <div class="mt-6 overflow-hidden rounded-2xl border border-hairline bg-surface shadow-xs">
                        <div class="flex items-center justify-between gap-3 border-b border-hairline bg-stone-band px-5 py-3.5">
                            <h2 class="font-mono text-xs font-extrabold uppercase tracking-[0.14em] text-ink">
                                Spesifikasi Standar QAQC
                            </h2>
                            <span class="inline-flex items-center gap-1.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-ink-muted">
                                <span class="h-2 w-2 rounded-full bg-verified"></span>
                                Terkontrol
                            </span>
                        </div>
                        <dl class="divide-y divide-hairline text-sm">
                            @php
                                $specRows = collect($product->specifications ?? []);
                                $hasSpecWeight = $specRows->has('Kisaran Berat') || $specRows->has('Berat Kemasan') || $specRows->has('Pilihan Berat Kemasan');
                            @endphp
                            @if($product->weight_per_pcs && !$hasSpecWeight)
                                <div class="grid grid-cols-1 gap-1 px-5 py-3.5 transition hover:bg-canvas/60 sm:grid-cols-3">
                                    <dt class="font-medium text-ink-muted">Berat per Pcs / Unit</dt>
                                    <dd class="font-mono font-bold text-ink tabular-nums sm:col-span-2">{{ $product->weight_per_pcs }}</dd>
                                </div>
                            @endif
                            @if($product->packaging && !$hasSpecWeight)
                                <div class="grid grid-cols-1 gap-1 px-5 py-3.5 transition hover:bg-canvas/60 sm:grid-cols-3">
                                    <dt class="font-medium text-ink-muted">Kemasan Standar</dt>
                                    <dd class="font-semibold text-ink sm:col-span-2">{{ $product->packaging }}</dd>
                                </div>
                            @endif
                            @if($product->storage_condition)
                                <div class="grid grid-cols-1 gap-1 px-5 py-3.5 transition hover:bg-canvas/60 sm:grid-cols-3">
                                    <dt class="font-medium text-ink-muted">Penyimpanan</dt>
                                    <dd class="font-semibold text-ink sm:col-span-2">{{ $product->storage_condition }}</dd>
                                </div>
                            @endif
                            @if($product->shelf_life)
                                <div class="grid grid-cols-1 gap-1 px-5 py-3.5 transition hover:bg-canvas/60 sm:grid-cols-3">
                                    <dt class="font-medium text-ink-muted">Masa Simpan</dt>
                                    <dd class="font-semibold text-ink sm:col-span-2">{{ $product->shelf_life }}</dd>
                                </div>
                            @endif
                            @if($product->minimum_order)
                                <div class="grid grid-cols-1 gap-1 px-5 py-3.5 transition hover:bg-canvas/60 sm:grid-cols-3">
                                    <dt class="font-medium text-ink-muted">Minimum Order (MOQ)</dt>
                                    <dd class="font-mono font-bold text-ink tabular-nums sm:col-span-2">{{ $product->minimum_order }}</dd>
                                </div>
                            @endif
                            @if(!empty($product->specifications))
                                @foreach($product->specifications as $specKey => $specVal)
                                    <div class="grid grid-cols-1 gap-1 px-5 py-3.5 transition hover:bg-canvas/60 sm:grid-cols-3">
                                        <dt class="font-medium text-ink-muted">{{ $specKey }}</dt>
                                        <dd class="font-semibold text-ink sm:col-span-2">{{ $specVal }}</dd>
                                    </div>
                                @endforeach
                            @endif
                        </dl>
                    </div>

                    @if($product->description)
                        <div class="mt-6 rounded-2xl border border-hairline bg-surface p-5 text-sm leading-relaxed text-ink-muted">
                            <h3 class="mb-2 font-extrabold text-ink">Deskripsi Proses &amp; Penanganan</h3>
                            <div class="prose prose-sm max-w-none text-ink-muted">
                                {!! $product->description !!}
                            </div>
                        </div>
                    @endif

                    @if(!empty($product->applications))
                        <div class="mt-6">
                            <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-ink-muted">Rekomendasi Aplikasi Bisnis</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                @foreach($product->applications as $app)
                                    <span class="rounded-full border border-hairline bg-surface px-3.5 py-1 text-xs font-bold text-ink">{{ $app }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- CTA Actions --}}
                    <div class="mt-8 border-t border-hairline pt-6">
                        <div class="flex flex-wrap items-center gap-3">
                            @if($waNumber !== '')
                                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode($waText) }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="puj-btn puj-btn-wa !px-6 !py-3.5 !text-sm">
                                    <i class="fa-brands fa-whatsapp text-lg"></i>
                                    <span>Minta Penawaran via WhatsApp</span>
                                </a>
                            @endif
                            <a href="{{ route('contact', ['produk' => $product->name]) }}"
                               class="puj-action-pill !px-5 !py-3.5 !text-sm">
                                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                <span>Halaman Kontak</span>
                            </a>
                        </div>
                        <div class="mt-5 grid gap-2.5 text-[11px] font-semibold text-ink-muted sm:grid-cols-3">
                            <span class="inline-flex items-center gap-2 rounded-xl bg-surface px-3 py-2 ring-1 ring-hairline">
                                <i class="fa-solid fa-certificate text-brand"></i>CoA per batch
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-xl bg-surface px-3 py-2 ring-1 ring-hairline">
                                <i class="fa-solid fa-truck-fast text-amber-brand"></i>Kirim armada dingin
                            </span>
                            <span class="inline-flex items-center gap-2 rounded-xl bg-surface px-3 py-2 ring-1 ring-hairline">
                                <i class="fa-solid fa-headset text-verified"></i>Sales responsif
                            </span>
                        </div>

                        {{-- Share Buttons (icon-only) --}}
                        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-hairline pt-5">
                            <x-public.share-buttons
                                :url="route('products.show', $product)"
                                :title="$product->name"
                                label="Bagikan Produk"
                            />

                            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand transition hover:text-brand-dark">
                                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                                <span>Semua Produk</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end" data-aos="fade-up">
                <div>
                    <span class="puj-highlight-block text-xs uppercase tracking-wider">Lengkapi Kebutuhan</span>
                    <h2 class="mt-3 text-xl font-extrabold tracking-tight text-ink sm:text-2xl">Produk Terkait Lainnya</h2>
                </div>
                <a href="{{ route('products.index') }}" class="puj-action-pill">
                    <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    <span>Lihat Semua Produk</span>
                </a>
            </div>
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($relatedProducts as $related)
                    <x-public.product-card :product="$related" :delay="($loop->index % 3) * 70" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
