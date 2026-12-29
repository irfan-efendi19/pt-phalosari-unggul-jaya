@extends('layouts.public')

@section('meta_title', $selectedCategory
    ? $selectedCategory->name . ' — Artikel & Tips | PT. Phalosari Unggul Jaya'
    : 'Artikel & Tips — PT. Phalosari Unggul Jaya')
@section('meta_description', $selectedCategory
    ? 'Kumpulan artikel dan tips kategori ' . $selectedCategory->name . ' dari PT. Phalosari Unggul Jaya untuk Horeca, katering, UMKM, distributor, dan pabrik olahan.'
    : 'Baca artikel, panduan produk, penyimpanan rantai dingin, keamanan pangan & halal, ide menu, dan berita perusahaan dari PT. Phalosari Unggul Jaya.')

@section('content')
    @php
        $useEditorialLayout = $articles->onFirstPage() && $search === '' && $selectedCategory === null && $articles->count() >= 4;
        $featuredArticle = $useEditorialLayout ? $articles->first() : null;
        $highlightPair = $useEditorialLayout ? $articles->slice(1, 2) : collect();
        $gridArticles = $useEditorialLayout ? $articles->slice(3) : $articles->getCollection();
    @endphp

    {{-- Hero Header --}}
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#D5ECFC] via-[#E4F4FE] to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-45"></div>
            <div class="absolute -left-20 top-6 h-72 w-72 rounded-full bg-brand-sky/30 blur-3xl"></div>
            <div class="absolute -right-16 -top-8 h-80 w-80 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>

        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16" data-aos="fade-up">
            <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="puj-highlight-block text-sm uppercase tracking-wider sm:text-base">Artikel &amp; Tips</span>
                        @if($selectedCategory)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-white/90 px-3 py-1 font-mono text-xs font-bold text-brand shadow-xs ring-1 ring-brand/15">
                                <i class="fa-solid fa-tag text-[10px]"></i>
                                {{ $selectedCategory->name }}
                            </span>
                        @endif
                    </div>
                    <h1 class="mt-4 text-balance text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl lg:text-[2.65rem]">
                        {{ $selectedCategory ? $selectedCategory->name : 'Wawasan, Panduan & Berita Seputar Daging Ayam' }}
                    </h1>
                    <p class="mt-3.5 text-pretty text-base leading-relaxed text-ink-muted">
                        Referensi praktis untuk pelaku Horeca, katering, UMKM kuliner, distributor, dan pabrik olahan pangan.
                    </p>
                </div>

                {{-- Glass Search Bar --}}
                <form method="GET"
                      action="{{ $selectedCategory ? route('articles.category', $selectedCategory) : route('articles.index') }}"
                      class="w-full max-w-md lg:shrink-0"
                      role="search">
                    <label for="article-search" class="sr-only">Cari artikel</label>
                    <div class="flex items-center gap-2 rounded-full border border-white/90 bg-white/90 p-1.5 shadow-[0_12px_30px_rgba(16,78,124,0.12)] backdrop-blur-md">
                        <div class="relative flex-1">
                            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-brand"></i>
                            <input id="article-search"
                                   name="q"
                                   type="search"
                                   value="{{ $search }}"
                                   placeholder="Cari judul atau ringkasan artikel..."
                                   class="w-full rounded-full bg-transparent py-2 pl-9 pr-3 text-sm text-ink placeholder:text-ink-muted/65 focus:outline-none">
                        </div>
                        <button type="submit" class="puj-btn puj-btn-primary shrink-0 !px-5 !py-2 !text-xs">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            {{-- Category Filter Pills --}}
            <nav aria-label="Filter kategori artikel" class="-mx-5 -mb-7 mt-6 flex items-center gap-2 overflow-x-auto px-5 pb-8 pt-3">
                <a href="{{ route('articles.index', $search !== '' ? ['q' => $search] : []) }}"
                   class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-4 py-2 text-xs font-bold transition {{ $selectedCategory === null ? 'bg-gradient-to-r from-brand-bright to-brand text-white shadow-[0_8px_18px_rgba(26,113,173,0.28)]' : 'border border-hairline bg-surface/90 text-ink-muted hover:border-brand-bright hover:text-brand' }}">
                    <span>Semua</span>
                    <span class="rounded-full px-1.5 py-0.5 font-mono text-[10px] {{ $selectedCategory === null ? 'bg-white/20 text-white' : 'bg-stone-band text-brand' }}">
                        {{ $totalVisibleArticles }}
                    </span>
                </a>
                @foreach($categories as $category)
                    @php $isActive = $selectedCategory?->id === $category->id; @endphp
                    <a href="{{ route('articles.category', array_merge(['category' => $category], $search !== '' ? ['q' => $search] : [])) }}"
                       class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-4 py-2 text-xs font-bold transition {{ $isActive ? 'bg-gradient-to-r from-brand-bright to-brand text-white shadow-[0_8px_18px_rgba(26,113,173,0.28)]' : 'border border-hairline bg-surface/90 text-ink-muted hover:border-brand-bright hover:text-brand' }}">
                        <span>{{ $category->name }}</span>
                        <span class="rounded-full px-1.5 py-0.5 font-mono text-[10px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-stone-band text-brand' }}">
                            {{ $category->visible_articles_count }}
                        </span>
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        @if($search !== '')
            <div class="mb-8 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-hairline bg-surface px-5 py-3.5 text-sm shadow-xs">
                <p class="text-ink-muted">
                    Menampilkan hasil pencarian untuk <strong class="text-ink">"{{ $search }}"</strong>
                    <span class="ml-1 rounded-full bg-brand-soft px-2 py-0.5 font-mono text-[11px] font-bold text-brand">{{ $articles->total() }} artikel</span>
                </p>
                <a href="{{ $selectedCategory ? route('articles.category', $selectedCategory) : route('articles.index') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-bold text-brand transition hover:text-brand-dark">
                    <i class="fa-solid fa-xmark text-[11px]"></i>
                    Hapus pencarian
                </a>
            </div>
        @endif

        @if($articles->isEmpty())
            <div class="mx-auto max-w-lg rounded-3xl border border-hairline bg-surface p-10 text-center shadow-[0_12px_34px_rgba(16,78,124,0.06)]">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-soft to-stone-band text-3xl text-brand ring-1 ring-brand/10">
                    <i class="fa-regular fa-newspaper"></i>
                </div>
                <h2 class="mt-5 text-xl font-extrabold text-ink">Belum Ada Artikel yang Ditemukan</h2>
                <p class="mt-2.5 text-sm leading-relaxed text-ink-muted">
                    @if($search !== '')
                        Tidak ada artikel yang cocok dengan kata kunci "{{ $search }}". Coba gunakan kata kunci lain atau lihat semua artikel.
                    @elseif($selectedCategory)
                        Belum ada artikel yang diterbitkan pada kategori {{ $selectedCategory->name }}.
                    @else
                        Artikel dan tips terbaru sedang dipersiapkan oleh tim kami. Silakan kunjungi kembali nanti.
                    @endif
                </p>
                @if($search !== '' || $selectedCategory)
                    <a href="{{ route('articles.index') }}" class="puj-btn puj-btn-primary mt-6 !px-6 !py-2.5 !text-xs">
                        <i class="fa-solid fa-arrow-left text-[11px]"></i>
                        Lihat Semua Artikel
                    </a>
                @endif
            </div>
        @else
            <div class="space-y-8">
                @if($featuredArticle)
                    <x-public.article-card :article="$featuredArticle" :featured="true" />
                @endif

                @if($highlightPair->isNotEmpty())
                    <div class="grid gap-6 md:grid-cols-2">
                        @foreach($highlightPair as $pairArticle)
                            <x-public.article-card :article="$pairArticle" :delay="$loop->index * 80" />
                        @endforeach
                    </div>
                @endif

                @if($gridArticles->isNotEmpty())
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($gridArticles as $article)
                            <x-public.article-card :article="$article" :delay="($loop->index % 3) * 70" />
                        @endforeach
                    </div>
                @endif
            </div>

            @if($articles->hasPages())
                <nav aria-label="Navigasi halaman artikel" class="mt-12 flex items-center justify-center">
                    {{ $articles->links() }}
                </nav>
            @endif
        @endif
    </section>

    <x-public.cta-band />
@endsection
