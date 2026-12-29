@extends('layouts.public')

@section('meta_title', $selectedCategory
    ? $selectedCategory->name . ' — Artikel & Tips | PT. Phalosari Unggul Jaya'
    : 'Artikel & Tips — PT. Phalosari Unggul Jaya')
@section('meta_description', $selectedCategory
    ? 'Kumpulan artikel dan tips kategori ' . $selectedCategory->name . ' dari PT. Phalosari Unggul Jaya untuk Horeca, katering, UMKM, distributor, dan pabrik olahan.'
    : 'Baca artikel, panduan produk, penyimpanan rantai dingin, keamanan pangan & halal, ide menu, dan berita perusahaan dari PT. Phalosari Unggul Jaya.')

@section('content')
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#DFF1FC] via-[#D9F0FC] to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-40"></div>
            <div class="absolute -right-16 top-0 h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" data-aos="fade-up">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="puj-highlight-block text-xl sm:text-2xl">Artikel &amp; Tips</span>
                @if($selectedCategory)
                    <span class="rounded-full bg-white/90 px-3 py-1 font-mono text-xs font-bold text-brand shadow-xs">
                        {{ $selectedCategory->name }}
                    </span>
                @endif
            </div>
            <h1 class="mt-4 max-w-3xl text-balance text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                {{ $selectedCategory ? $selectedCategory->name : 'Wawasan, Panduan & Berita Seputar Daging Ayam' }}
            </h1>
            <p class="mt-3 max-w-2xl text-pretty text-base leading-relaxed text-ink-muted">
                Referensi praktis untuk pelaku Horeca, katering, UMKM kuliner, distributor, dan pabrik olahan pangan.
            </p>

            {{-- Search & Category Filter --}}
            <div class="mt-8 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('articles.index', $search !== '' ? ['q' => $search] : []) }}"
                       class="rounded-full px-4 py-2 text-xs font-bold transition {{ $selectedCategory === null ? 'bg-brand text-white shadow-sm' : 'border border-hairline bg-surface text-ink-muted hover:border-brand-bright hover:text-brand' }}">
                        Semua <span class="ml-1 font-mono opacity-80">({{ $totalVisibleArticles }})</span>
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('articles.category', array_merge(['category' => $category], $search !== '' ? ['q' => $search] : [])) }}"
                           class="rounded-full px-4 py-2 text-xs font-bold transition {{ $selectedCategory?->id === $category->id ? 'bg-brand text-white shadow-sm' : 'border border-hairline bg-surface text-ink-muted hover:border-brand-bright hover:text-brand' }}">
                            {{ $category->name }} <span class="ml-1 font-mono opacity-80">({{ $category->visible_articles_count }})</span>
                        </a>
                    @endforeach
                </div>

                <form method="GET"
                      action="{{ $selectedCategory ? route('articles.category', $selectedCategory) : route('articles.index') }}"
                      class="flex w-full max-w-md items-center gap-2"
                      role="search">
                    <label for="article-search" class="sr-only">Cari artikel</label>
                    <div class="relative flex-1">
                        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-ink-muted"></i>
                        <input id="article-search"
                               name="q"
                               type="search"
                               value="{{ $search }}"
                               placeholder="Cari judul atau ringkasan..."
                               class="puj-input !rounded-full !pl-9 !pr-4">
                    </div>
                    <button type="submit" class="puj-btn puj-btn-primary shrink-0 !px-5 !py-2.5 !text-xs">
                        Cari
                    </button>
                </form>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        @if($search !== '')
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-hairline bg-surface px-5 py-3.5 text-sm">
                <p class="text-ink-muted">
                    Menampilkan hasil pencarian untuk <strong class="text-ink">"{{ $search }}"</strong>
                    <span class="font-mono text-xs">({{ $articles->total() }} artikel)</span>
                </p>
                <a href="{{ $selectedCategory ? route('articles.category', $selectedCategory) : route('articles.index') }}"
                   class="text-xs font-bold text-brand hover:text-brand-dark">
                    Hapus pencarian
                </a>
            </div>
        @endif

        @if($articles->isEmpty())
            <div class="mx-auto max-w-lg rounded-3xl border border-hairline bg-surface p-10 text-center shadow-xs">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-2xl text-brand">
                    <i class="fa-regular fa-newspaper"></i>
                </div>
                <h2 class="mt-4 text-xl font-extrabold text-ink">Belum Ada Artikel yang Ditemukan</h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-muted">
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
                        Lihat Semua Artikel
                    </a>
                @endif
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($articles as $article)
                    <x-public.article-card :article="$article" :delay="($loop->index % 3) * 70" />
                @endforeach
            </div>

            @if($articles->hasPages())
                <nav aria-label="Navigasi halaman artikel" class="mt-10 flex items-center justify-center">
                    {{ $articles->links() }}
                </nav>
            @endif
        @endif
    </section>

    <x-public.cta-band />
@endsection
