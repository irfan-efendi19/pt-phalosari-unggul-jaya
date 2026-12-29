@extends('layouts.public')

@section('meta_title', $article->title . ' — PT. Phalosari Unggul Jaya')
@section('meta_description', $article->excerpt)
@section('og_type', 'article')
@section('og_image', $article->image_url ?: ($article->thumbnail_url ?: asset('images/og-image.jpg')))
@section('og_image_alt', $article->display_image_alt)
@section('og_image_type', $article->image_url ? $article->ogImageMimeType() : 'image/jpeg')

@if($isPreview)
    @push('head')
        <meta name="robots" content="noindex, nofollow">
    @endpush
@endif

@push('schema')
@php
    $articleSchema = [
        chr(64) . 'context' => 'https://schema.org',
        chr(64) . 'type' => 'Article',
        'headline' => $article->title,
        'description' => $article->excerpt,
        'datePublished' => $article->effective_published_at?->toAtomString(),
        'dateModified' => ($article->updated_at ?? $article->effective_published_at)?->toAtomString(),
        'mainEntityOfPage' => [
            chr(64) . 'type' => 'WebPage',
            chr(64) . 'id' => route('articles.show', $article),
        ],
        'author' => [
            chr(64) . 'type' => 'Person',
            'name' => $article->author?->name ?? 'PT. Phalosari Unggul Jaya',
        ],
        'publisher' => [
            chr(64) . 'type' => 'Organization',
            'name' => 'PT. Phalosari Unggul Jaya',
            'logo' => [
                chr(64) . 'type' => 'ImageObject',
                'url' => asset('images/logo/puj.png'),
            ],
        ],
    ];

    if ($article->image_url) {
        $articleSchema['image'] = [$article->image_url];
    }
@endphp
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $publishedDate = $article->effective_published_at?->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');
        $shareUrl = route('articles.show', $article);
        $whatsappShareText = $article->title . ' — ' . $shareUrl;
        $waShareHref = 'https://wa.me/?text=' . rawurlencode($whatsappShareText);
        $fbShareHref = 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($shareUrl);
    @endphp

    @if($isPreview)
        <div class="border-b border-amber-brand/30 bg-amber-soft text-amber-deep">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-2.5 text-xs font-bold sm:px-6 lg:px-8">
                <span class="inline-flex items-center gap-2">
                    <i class="fa-solid fa-eye"></i>
                    Mode Pratinjau Admin — Status: {{ $article->statusLabel() }}
                    @if($article->published_at)
                        ({{ $article->published_at->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB)
                    @endif
                </span>
                <a href="{{ \App\Filament\Resources\Articles\ArticleResource::getUrl('edit', ['record' => $article]) }}" class="underline underline-offset-2 hover:text-ink">
                    Kembali ke Editor
                </a>
            </div>
        </div>
    @endif

    <article class="relative isolate overflow-hidden bg-gradient-to-b from-[#DFF1FC]/60 via-canvas to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-30"></div>
        </div>

        <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8 lg:py-12">
            {{-- Breadcrumb --}}
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="transition hover:text-brand">Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] opacity-50"></i>
                <a href="{{ route('articles.index') }}" class="transition hover:text-brand">Artikel</a>
                @if($article->category)
                    <i class="fa-solid fa-chevron-right text-[9px] opacity-50"></i>
                    <a href="{{ route('articles.category', $article->category) }}" class="transition hover:text-brand">{{ $article->category->name }}</a>
                @endif
            </nav>

            {{-- Article Header --}}
            <header>
                @if($article->category)
                    <a href="{{ route('articles.category', $article->category) }}"
                       class="inline-flex items-center rounded-full bg-brand px-3.5 py-1 font-mono text-[11px] font-bold uppercase tracking-wider text-white transition hover:bg-brand-dark">
                        {{ $article->category->name }}
                    </a>
                @endif

                <h1 class="mt-4 text-balance text-2xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl">
                    {{ $article->title }}
                </h1>

                <p class="mt-3 text-pretty text-base leading-relaxed text-ink-muted sm:text-lg">
                    {{ $article->excerpt }}
                </p>

                <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 border-y border-hairline py-3.5 text-xs text-ink-muted">
                    @if($article->author)
                        <span class="inline-flex items-center gap-1.5 font-semibold text-ink">
                            <i class="fa-regular fa-user text-brand"></i>
                            {{ $article->author->name }}
                        </span>
                    @endif
                    @if($publishedDate)
                        <span class="inline-flex items-center gap-1.5 font-mono">
                            <i class="fa-regular fa-calendar text-brand"></i>
                            <time datetime="{{ $article->effective_published_at?->toAtomString() }}">{{ $publishedDate }}</time>
                        </span>
                    @endif
                </div>
            </header>

            {{-- Main Hero Image (uses full image_path per PRD) --}}
            @if($article->image_url)
                <figure class="mt-8 overflow-hidden rounded-3xl border border-hairline bg-surface shadow-[0_12px_34px_rgba(16,78,124,0.08)]">
                    <img src="{{ $article->image_url }}"
                         alt="{{ $article->display_image_alt }}"
                         class="max-h-[34rem] w-full object-cover">
                    @if(filled($article->image_alt))
                        <figcaption class="border-t border-hairline bg-stone-band/50 px-5 py-2.5 text-xs text-ink-muted">
                            {{ $article->image_alt }}
                        </figcaption>
                    @endif
                </figure>
            @endif

            {{-- Sanitized Article Body --}}
            <div class="mt-8 rounded-3xl border border-hairline bg-surface p-6 shadow-xs sm:p-8 lg:p-10">
                <div class="puj-article-content">
                    {!! $article->sanitized_body !!}
                </div>

                {{-- Share Buttons --}}
                <div class="mt-10 flex flex-wrap items-center justify-between gap-4 border-t border-hairline pt-6"
                     x-data="{
                        copied: false,
                        copyLink() {
                            const url = {{ \Illuminate\Support\Js::from($shareUrl) }};
                            if (navigator.clipboard && window.isSecureContext) {
                                navigator.clipboard.writeText(url).then(() => {
                                    this.copied = true;
                                    setTimeout(() => this.copied = false, 2500);
                                });
                            } else {
                                const input = document.createElement('input');
                                input.value = url;
                                document.body.appendChild(input);
                                input.select();
                                document.execCommand('copy');
                                document.body.removeChild(input);
                                this.copied = true;
                                setTimeout(() => this.copied = false, 2500);
                            }
                        }
                     }">
                    <span class="font-mono text-xs font-bold uppercase tracking-wider text-ink-muted">Bagikan Artikel</span>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="{{ $waShareHref }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 rounded-full bg-verified px-4 py-2 text-xs font-bold text-white transition hover:bg-emerald-600">
                            <i class="fa-brands fa-whatsapp text-sm"></i>
                            <span>WhatsApp</span>
                        </a>
                        <a href="{{ $fbShareHref }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 rounded-full bg-[#1877F2] px-4 py-2 text-xs font-bold text-white transition hover:brightness-95">
                            <i class="fa-brands fa-facebook-f text-xs"></i>
                            <span>Facebook</span>
                        </a>
                        <button type="button"
                                @click="copyLink()"
                                class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-hairline bg-canvas px-4 py-2 text-xs font-bold text-ink transition hover:border-brand-bright hover:text-brand">
                            <i class="fa-solid" :class="copied ? 'fa-check text-verified' : 'fa-link'"></i>
                            <span x-text="copied ? 'Tautan Tersalin!' : 'Salin Tautan'">Salin Tautan</span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Related Products & Quote CTA --}}
            @if($article->products->isNotEmpty())
                <section class="mt-10 rounded-3xl border border-brand-bright/30 bg-gradient-to-br from-brand-soft via-surface to-stone-band p-6 shadow-xs sm:p-8">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <span class="puj-highlight-block text-[11px] uppercase tracking-wider">Produk Terkait</span>
                            <h2 class="mt-2.5 text-xl font-extrabold text-ink sm:text-2xl">Butuh Pasokan Produk Terkait?</h2>
                        </div>
                        <a href="{{ route('products.index') }}" class="text-xs font-bold text-brand hover:text-brand-dark">
                            Lihat semua katalog &rarr;
                        </a>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        @foreach($article->products as $product)
                            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-hairline bg-surface p-4 shadow-xs">
                                <div>
                                    @if($product->category)
                                        <span class="rounded-full bg-stone-band px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase tracking-wider text-brand">
                                            {{ $product->category->name }}
                                        </span>
                                    @endif
                                    <h3 class="mt-2 text-base font-extrabold text-ink">
                                        <a href="{{ route('products.show', $product) }}" class="transition hover:text-brand">
                                            {{ $product->name }}
                                        </a>
                                    </h3>
                                    @if($product->short_description)
                                        <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-ink-muted">
                                            {{ $product->short_description }}
                                        </p>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-2 pt-2">
                                    <a href="{{ route('contact', ['produk' => $product->name]) }}#form-penawaran"
                                       class="puj-action-pill puj-action-pill-solid !px-4 !py-2 !text-xs">
                                        <span class="puj-action-pill-icon !h-5 !w-5"><i class="fa-solid fa-arrow-right"></i></span>
                                        <span>Minta Penawaran</span>
                                    </a>
                                    <a href="{{ route('products.show', $product) }}" class="text-xs font-bold text-brand hover:text-brand-dark">
                                        Spesifikasi
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>

    {{-- Related Articles (max 3 in same category) --}}
    @if($relatedArticles->isNotEmpty())
        <section class="border-t border-hairline bg-stone-band/60">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
                <div class="flex flex-col items-start justify-between gap-4 pb-6 md:flex-row md:items-end">
                    <div>
                        <span class="puj-highlight-block text-xs uppercase tracking-wider">Bacaan Lainnya</span>
                        <h2 class="mt-3 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Artikel Terkait</h2>
                    </div>
                    <a href="{{ $article->category ? route('articles.category', $article->category) : route('articles.index') }}" class="puj-action-pill">
                        <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                        <span>Lihat Kategori Ini</span>
                    </a>
                </div>

                <div class="mt-4 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($relatedArticles as $related)
                        <x-public.article-card :article="$related" :delay="$loop->index * 70" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-public.cta-band />
@endsection
