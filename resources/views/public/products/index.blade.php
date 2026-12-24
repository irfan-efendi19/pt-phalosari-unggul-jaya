@extends('layouts.public')

@section('meta_title', $selectedCategory ? ($selectedCategory->meta_title ?: $selectedCategory->name . ' — Katalog Produk | PT. Phalosari Unggul Jaya') : 'Katalog Produk Daging Ayam — PT. Phalosari Unggul Jaya')
@section('meta_description', $selectedCategory ? ($selectedCategory->meta_description ?: $selectedCategory->description) : 'Daftar produk PT. Phalosari Unggul Jaya: Karkas Broiler, Ayam Utuh, Boneless Dada, Boneless Paha, Boneless Ceker Premium, Produk Parting, MDM, dan Produk Sampingan.')

@section('content')
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#DFF1FC] via-[#D9F0FC] to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-40"></div>
            <div class="absolute -right-20 top-0 h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
            <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end" data-aos="fade-up">
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="puj-highlight-block text-xs uppercase tracking-wider">Katalog Produk</span>
                    </div>
                    <h1 class="mt-3 text-balance text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                        {{ $selectedCategory ? $selectedCategory->name : 'Semua Produk Rumah Potong Ayam' }}
                    </h1>
                    <p class="mt-3 max-w-2xl text-pretty text-sm leading-relaxed text-ink-muted sm:text-base">
                        {{ $selectedCategory ? $selectedCategory->description : 'Pilih kategori, kondisi penyimpanan, atau cari SKU untuk meninjau spesifikasi berat per unit, kemasan, dan standar rantai dingin kami.' }}
                    </p>
                </div>
                @if(\App\Models\Setting::hasCatalogPdf($settings))
                    <button type="button" @click="catalogModal = true" class="puj-action-pill shrink-0 self-start md:self-auto">
                        <span class="puj-action-pill-icon"><i class="fa-regular fa-file-pdf"></i></span>
                        <span>Unduh Katalog PDF</span>
                    </button>
                @endif
            </div>

            {{-- Frosted Filter & Search Bar --}}
            <form method="GET" action="{{ route('products.index') }}" data-aos="fade-up" data-aos-delay="80" class="puj-glass-pill mt-8 p-4 sm:p-5">
                <div class="grid gap-3 md:grid-cols-12">
                    <div class="md:col-span-5">
                        <label for="q" class="sr-only">Cari nama produk atau SKU</label>
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-ink-muted"></i>
                            <input id="q" name="q" type="search" value="{{ $search }}"
                                   placeholder="Cari produk atau kode SKU..."
                                   class="puj-input !pl-9">
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <label for="kategori" class="sr-only">Filter Kategori</label>
                        <select id="kategori" name="kategori" class="puj-input">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" @selected($activeCategorySlug === $category->slug)>
                                    {{ $category->name }} ({{ $category->products_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="suhu" class="sr-only">Kondisi Suhu</label>
                        <select id="suhu" name="suhu" class="puj-input">
                            <option value="">Semua Suhu</option>
                            <option value="chilled" @selected($activeStorage === 'chilled')>Fresh (0–4°C)</option>
                            <option value="frozen" @selected($activeStorage === 'frozen')>Frozen (-18°C)</option>
                        </select>
                    </div>

                    <div class="flex gap-2 md:col-span-2">
                        <button type="submit" class="puj-btn puj-btn-primary flex-1 !rounded-xl !px-4 !py-2.5">
                            Terapkan
                        </button>
                        @if($activeCategorySlug !== '' || $activeStorage !== '' || $search !== '')
                            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-xl border border-hairline bg-surface px-3 py-2.5 text-xs font-semibold text-ink-muted transition hover:border-brand-bright hover:text-ink" title="Reset Filter" aria-label="Reset filter">
                                <i class="fa-solid fa-rotate-left"></i>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Quick Category Pills --}}
                <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-hairline pt-4">
                    <span class="font-mono text-[11px] uppercase tracking-wider text-ink-muted">Kategori:</span>
                    <a href="{{ route('products.index') }}"
                       class="rounded-full px-3.5 py-1.5 text-xs font-bold transition {{ $activeCategorySlug === '' ? 'bg-brand text-white shadow-xs' : 'border border-hairline bg-surface text-ink hover:border-brand-bright hover:text-brand' }}">
                        Semua
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('products.category', $category) }}"
                           class="rounded-full px-3.5 py-1.5 text-xs font-bold transition {{ $activeCategorySlug === $category->slug ? 'bg-brand text-white shadow-xs' : 'border border-hairline bg-surface text-ink hover:border-brand-bright hover:text-brand' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </form>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex flex-wrap items-center gap-2 text-xs text-ink-muted">
                <span class="inline-flex items-center gap-2 rounded-full border border-hairline bg-surface px-3 py-1.5 shadow-xs">
                    <i class="fa-solid fa-box-open text-brand"></i>
                    Menampilkan <strong class="font-mono text-ink">{{ $products->count() }}</strong> produk
                </span>
                @if($search !== '')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-soft px-3 py-1.5 font-semibold text-brand">
                        <i class="fa-solid fa-magnifying-glass text-[10px]"></i> "{{ $search }}"
                    </span>
                @endif
                @if($activeStorage !== '')
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-soft px-3 py-1.5 font-semibold text-brand">
                        <i class="fa-regular fa-snowflake text-[10px]"></i> {{ $activeStorage === 'chilled' ? 'Fresh 0–4°C' : 'Frozen -18°C' }}
                    </span>
                @endif
            </div>
            <span class="text-xs text-ink-muted">Harga kontrak disesuaikan volume &amp; lokasi pengiriman</span>
        </div>

        @if($products->isEmpty())
            <div data-aos="fade-up" class="rounded-3xl border border-hairline bg-surface p-10 text-center shadow-xs sm:p-14">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-xl text-brand">
                    <i class="fa-regular fa-folder-open"></i>
                </span>
                <h2 class="mt-4 text-lg font-extrabold text-ink">Produk tidak ditemukan</h2>
                <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-ink-muted">Coba ubah kata kunci pencarian atau reset filter kategori dan suhu simpan.</p>
                <a href="{{ route('products.index') }}" class="puj-btn puj-btn-primary mt-6 !py-2.5 !text-xs">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Tampilkan Semua Produk</span>
                </a>
            </div>
        @else
            @php
                $groupedByCategory = $products->groupBy('product_category_id');
            @endphp
            <div class="space-y-12">
                @foreach($groupedByCategory as $categoryProducts)
                    @php
                        $groupCategory = $categoryProducts->first()?->category;
                        $hasSubgroups = $categoryProducts->contains(fn ($p) => !empty($p->specifications['Subkategori']));
                    @endphp
                    <div>
                        @if(!$selectedCategory && $groupCategory)
                            <div class="mb-6 flex flex-col gap-2 border-b border-hairline pb-4 sm:flex-row sm:items-end sm:justify-between" data-aos="fade-up">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <h2 class="text-xl font-extrabold tracking-tight text-ink sm:text-2xl">
                                            {{ $groupCategory->name }}
                                        </h2>
                                        <span class="rounded-full bg-brand-soft px-2.5 py-0.5 font-mono text-[11px] font-bold text-brand">
                                            {{ $categoryProducts->count() }} produk
                                        </span>
                                    </div>
                                    @if($groupCategory->description)
                                        <p class="mt-1.5 max-w-3xl text-sm leading-relaxed text-ink-muted">
                                            {{ $groupCategory->description }}
                                        </p>
                                    @endif
                                </div>
                                <a href="{{ route('products.category', $groupCategory) }}" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-bold text-brand transition hover:text-brand-dark">
                                    <span>Lihat kategori</span>
                                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                </a>
                            </div>
                        @endif

                        @if($hasSubgroups)
                            @php
                                $subgroups = $categoryProducts->groupBy(fn ($p) => $p->specifications['Subkategori'] ?? 'Lainnya');
                            @endphp
                            <div class="space-y-8">
                                @foreach($subgroups as $subgroupName => $subgroupItems)
                                    <div>
                                        <div class="mb-4 flex items-center gap-2.5" data-aos="fade-up">
                                            <span class="h-5 w-1 rounded-full bg-brand"></span>
                                            <h3 class="text-base font-extrabold text-ink sm:text-lg">{{ $subgroupName }}</h3>
                                            <span class="rounded-full bg-stone-band px-2 py-0.5 font-mono text-[10px] font-bold text-ink-muted">
                                                {{ $subgroupItems->count() }}
                                            </span>
                                        </div>
                                        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                            @foreach($subgroupItems as $product)
                                                <x-public.product-card :product="$product" :delay="($loop->index % 3) * 70" />
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach($categoryProducts as $product)
                                    <x-public.product-card :product="$product" :delay="($loop->index % 3) * 70" />
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <x-public.cta-band />
@endsection
