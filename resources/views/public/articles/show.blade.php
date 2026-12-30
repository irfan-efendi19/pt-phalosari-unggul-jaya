@extends('layouts.public')

@section('meta_title', \Illuminate\Support\Str::limit($article->title, 60))
@section('meta_description', \Illuminate\Support\Str::limit($article->excerpt, 160))
@section('og_type', 'article')
@section('og_image', $article->og_image_url)
@section('og_image_alt', $article->display_image_alt)
@section('og_image_type', $article->og_image_mime_type)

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

    if ($article->thumbnail_url) {
        $articleSchema['image'] = [[
            chr(64) . 'type' => 'ImageObject',
            'url' => $article->thumbnail_url,
            'width' => \App\Models\Article::THUMBNAIL_WIDTH,
            'height' => \App\Models\Article::THUMBNAIL_HEIGHT,
        ]];
    }
@endphp
<script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    @php
        $publishedDate = $article->effective_published_at?->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');
        $readingTime = $article->readingTimeMinutes();
        $authorName = $article->author?->name;
        $authorInitial = $authorName ? strtoupper(mb_substr($authorName, 0, 1)) : 'P';
        $shareUrl = route('articles.show', $article);
        $whatsappShareText = $article->title . ' — ' . $shareUrl;
        $waShareHref = 'https://wa.me/?text=' . rawurlencode($whatsappShareText);
        $fbShareHref = 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode($shareUrl);
        $xShareHref = 'https://x.com/intent/tweet?url=' . rawurlencode($shareUrl) . '&text=' . rawurlencode($article->title);
        $linkedinShareHref = 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode($shareUrl);
    @endphp

    {{-- Reading Progress Bar --}}
    <div x-data="{ progress: 0 }"
         @scroll.window="
            const doc = document.documentElement;
            const total = doc.scrollHeight - doc.clientHeight;
            progress = total > 0 ? Math.min(100, Math.max(0, (window.scrollY / total) * 100)) : 0;
         "
         aria-hidden="true"
         class="fixed left-0 right-0 top-0 z-50 h-1 bg-transparent pointer-events-none">
        <div class="h-full bg-gradient-to-r from-brand-bright via-brand to-highlight transition-[width] duration-75"
             :style="'width: ' + progress + '%'"></div>
    </div>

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

    <article class="relative isolate overflow-hidden bg-gradient-to-b from-[#D9F0FC]/80 via-canvas to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-35"></div>
            <div class="absolute -left-24 top-10 h-80 w-80 rounded-full bg-brand-sky/25 blur-3xl"></div>
            <div class="absolute -right-24 top-0 h-80 w-80 rounded-full bg-highlight/15 blur-3xl"></div>
        </div>

        {{-- Header & Breadcrumb --}}
        <div class="mx-auto max-w-4xl px-4 pb-8 pt-8 sm:px-6 lg:px-8 lg:pt-12">
            <nav aria-label="Breadcrumb" class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-ink-muted">
                <a href="{{ route('home') }}" class="rounded-full px-2.5 py-1 transition hover:bg-white/70 hover:text-brand">Beranda</a>
                <i class="fa-solid fa-chevron-right text-[9px] opacity-45"></i>
                <a href="{{ route('articles.index') }}" class="rounded-full px-2.5 py-1 transition hover:bg-white/70 hover:text-brand">Artikel</a>
                @if($article->category)
                    <i class="fa-solid fa-chevron-right text-[9px] opacity-45"></i>
                    <a href="{{ route('articles.category', $article->category) }}" class="rounded-full px-2.5 py-1 font-semibold text-brand transition hover:bg-white/70">{{ $article->category->name }}</a>
                @endif
            </nav>

            <header data-aos="fade-up" class="overflow-hidden rounded-3xl border border-hairline bg-surface shadow-[0_14px_42px_rgba(16,78,124,0.09)]">
                @if($article->image_url)
                    <figure>
                        <div class="relative aspect-video w-full overflow-hidden bg-stone-band sm:aspect-[21/9]">
                            <img src="{{ $article->image_url }}"
                                 alt="{{ $article->display_image_alt }}"
                                 loading="eager"
                                 fetchpriority="high"
                                 decoding="async"
                                 class="h-full w-full object-cover">
                            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/45 via-ink/5 to-transparent"></div>
                            @if($article->category)
                                <a href="{{ route('articles.category', $article->category) }}"
                                   class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand shadow-xs backdrop-blur-xs transition hover:bg-white sm:left-5 sm:top-5">
                                    <i class="fa-solid fa-tag text-[9px]"></i>
                                    {{ $article->category->name }}
                                </a>
                            @endif
                            <span class="absolute bottom-4 right-4 inline-flex items-center gap-1 rounded-full bg-ink/65 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-white backdrop-blur-xs">
                                <i class="fa-regular fa-clock text-[9px]"></i>
                                {{ $readingTime }} mnt
                            </span>
                        </div>
                        @if(filled($article->image_alt))
                            <figcaption class="flex items-center justify-center gap-2 border-t border-hairline bg-stone-band/50 px-4 py-2.5 text-center text-xs text-ink-muted">
                                <i class="fa-regular fa-image text-brand/70"></i>
                                <span>{{ $article->image_alt }}</span>
                            </figcaption>
                        @endif
                    </figure>
                @endif

                <div class="p-6 sm:p-8 lg:p-10">
                    @if(! $article->image_url && $article->category)
                        <a href="{{ route('articles.category', $article->category) }}"
                           class="puj-highlight-block text-[11px] uppercase tracking-[0.14em] transition hover:-translate-y-0.5">
                            {{ $article->category->name }}
                        </a>
                    @endif

                    <h1 class="text-balance text-3xl font-extrabold leading-[1.16] tracking-tight text-ink sm:text-4xl lg:text-[2.6rem]">
                        {{ $article->title }}
                    </h1>

                    @if(filled($article->excerpt))
                        <p class="mt-4 text-pretty text-base leading-relaxed text-ink-muted sm:text-lg">
                            {{ $article->excerpt }}
                        </p>
                    @endif

                    <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2.5 border-t border-hairline pt-5 text-xs">
                        @if($authorName)
                            <span class="inline-flex items-center gap-2 font-bold text-ink">
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-soft font-mono text-xs font-extrabold text-brand ring-1 ring-brand/15">
                                    {{ $authorInitial }}
                                </span>
                                {{ $authorName }}
                            </span>
                        @endif
                        @if($publishedDate)
                            <span class="inline-flex items-center gap-1.5 font-mono font-semibold text-ink-muted">
                                <i class="fa-regular fa-calendar text-brand"></i>
                                <time datetime="{{ $article->effective_published_at?->toAtomString() }}">{{ $publishedDate }}</time>
                            </span>
                        @endif
                        @if(! $article->image_url)
                            <span class="inline-flex items-center gap-1.5 font-mono font-semibold text-ink-muted">
                                <i class="fa-regular fa-clock text-brand"></i>
                                {{ $readingTime }} menit baca
                            </span>
                        @endif
                    </div>
                </div>
            </header>
        </div>

        {{-- Sanitized Article Body --}}
        <div class="mx-auto max-w-4xl px-4 pb-10 sm:px-6 lg:px-8 lg:pb-12">
            <div class="rounded-3xl border border-hairline bg-surface p-6 shadow-[0_14px_38px_rgba(16,78,124,0.06)] sm:p-10 lg:p-12">
                <div class="puj-article-content mx-auto max-w-3xl">
                    {!! $article->sanitized_body !!}
                </div>

                {{-- Share Buttons (icon-only) --}}
                <div class="mx-auto mt-12 flex max-w-3xl flex-wrap items-center justify-between gap-4 border-t border-hairline pt-7"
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
                    <div class="flex items-center gap-3">
                        <span class="font-mono text-xs font-bold uppercase tracking-wider text-ink-muted">Bagikan Artikel</span>
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ $fbShareHref }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Bagikan ke Facebook"
                               title="Bagikan ke Facebook"
                               class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#1877F2] text-sm text-white shadow-xs transition hover:-translate-y-0.5 hover:brightness-95">
                                <i class="fa-brands fa-facebook-f" aria-hidden="true"></i>
                            </a>
                            <a href="{{ $waShareHref }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Bagikan ke WhatsApp"
                               title="Bagikan ke WhatsApp"
                               class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-verified text-base text-white shadow-xs transition hover:-translate-y-0.5 hover:bg-emerald-600">
                                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                            </a>
                            <a href="{{ $xShareHref }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Bagikan ke X"
                               title="Bagikan ke X"
                               class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-ink text-sm text-white shadow-xs transition hover:-translate-y-0.5 hover:bg-ink/85">
                                <i class="fa-brands fa-x-twitter" aria-hidden="true"></i>
                            </a>
                            <a href="{{ $linkedinShareHref }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Bagikan ke LinkedIn"
                               title="Bagikan ke LinkedIn"
                               class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#0A66C2] text-sm text-white shadow-xs transition hover:-translate-y-0.5 hover:brightness-95">
                                <i class="fa-brands fa-linkedin-in" aria-hidden="true"></i>
                            </a>
                            <button type="button"
                                    @click="copyLink()"
                                    :aria-label="copied ? 'Tautan tersalin' : 'Salin tautan'"
                                    :title="copied ? 'Tautan tersalin!' : 'Salin tautan'"
                                    :class="copied ? 'border-verified bg-verified-soft text-verified' : 'border-hairline bg-canvas text-ink hover:border-brand-bright hover:text-brand'"
                                    class="inline-flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border text-sm shadow-xs transition hover:-translate-y-0.5">
                                <i class="fa-solid" :class="copied ? 'fa-check' : 'fa-link'" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand transition hover:text-brand-dark">
                        <i class="fa-solid fa-arrow-left text-[10px]"></i>
                        <span>Semua Artikel</span>
                    </a>
                </div>
            </div>

            {{-- Related Products & Quote CTA --}}
            @if($article->products->isNotEmpty())
                <section class="mt-10 overflow-hidden rounded-3xl border border-brand-bright/30 bg-gradient-to-br from-brand-soft via-surface to-stone-band p-6 shadow-[0_12px_34px_rgba(16,78,124,0.08)] sm:p-8">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <span class="puj-highlight-block text-[11px] uppercase tracking-wider">Produk Terkait</span>
                            <h2 class="mt-3 text-xl font-extrabold tracking-tight text-ink sm:text-2xl">Butuh Pasokan Produk Terkait?</h2>
                            <p class="mt-1 text-xs text-ink-muted sm:text-sm">Klik Minta Penawaran — pesan untuk WhatsApp Customer Service akan terisi otomatis dengan nama produk.</p>
                        </div>
                        <a href="{{ route('products.index') }}" class="shrink-0 text-xs font-bold text-brand hover:text-brand-dark">
                            Lihat semua katalog &rarr;
                        </a>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        @foreach($article->products as $product)
                            <div class="group flex flex-col justify-between gap-4 rounded-2xl border border-hairline bg-surface p-5 shadow-xs transition duration-200 hover:-translate-y-0.5 hover:border-brand-bright/60 hover:shadow-md">
                                <div class="flex items-start gap-3.5">
                                    @if($product->thumbnail_url)
                                        <a href="{{ route('products.show', $product) }}" class="h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-hairline bg-stone-band">
                                            <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                        </a>
                                    @endif
                                    <div class="min-w-0">
                                        @if($product->category)
                                            <span class="rounded-full bg-stone-band px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase tracking-wider text-brand">
                                                {{ $product->category->name }}
                                            </span>
                                        @endif
                                        <h3 class="mt-1.5 text-base font-extrabold leading-snug text-ink">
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
                                </div>
                                @php
                                    $articleWaNumber = \App\Models\Setting::primaryWhatsAppContact($settings ?? null)['digits'] ?? '';
                                    $articleWaText = 'Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta penawaran untuk produk: '.$product->name.'.';
                                @endphp
                                <div class="flex flex-wrap items-center justify-between gap-2 border-t border-hairline/80 pt-3.5">
                                    @if($articleWaNumber !== '')
                                        <a href="https://wa.me/{{ $articleWaNumber }}?text={{ rawurlencode($articleWaText) }}"
                                           target="_blank"
                                           rel="noopener"
                                           class="inline-flex items-center gap-1.5 rounded-full bg-verified px-4 py-2 text-xs font-bold text-white transition hover:bg-emerald-600">
                                            <i class="fa-brands fa-whatsapp text-sm"></i>
                                            <span>Minta Penawaran</span>
                                        </a>
                                    @else
                                        <a href="{{ route('contact', ['produk' => $product->name]) }}"
                                           class="puj-action-pill puj-action-pill-solid !px-4 !py-2 !text-xs">
                                            <span class="puj-action-pill-icon !h-5 !w-5"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span>Minta Penawaran</span>
                                        </a>
                                    @endif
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
        <section class="border-t border-hairline bg-stone-band/65">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-18">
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
