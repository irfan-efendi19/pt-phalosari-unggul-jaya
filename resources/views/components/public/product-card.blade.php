@props(['product', 'delay' => 0])
@php
    $specs = $product->specifications ?? [];
    $subgroup = $specs['Subkategori'] ?? null;
    $weightLabel = isset($specs['Pilihan Berat Kemasan'])
        ? 'Pilihan Kemasan'
        : (isset($specs['Berat Kemasan']) ? 'Berat Kemasan' : 'Kisaran Berat');
    $weightValue = $product->weight_per_pcs
        ?? $specs['Pilihan Berat Kemasan']
        ?? $specs['Berat Kemasan']
        ?? $specs['Kisaran Berat']
        ?? null;

    if (!empty($specs['Ukuran'])) {
        $metaLabel = 'Ukuran';
        $metaValue = $specs['Ukuran'];
    } elseif (!empty($specs['Bentuk Produk'])) {
        $metaLabel = 'Bentuk Produk';
        $metaValue = $specs['Bentuk Produk'];
    } elseif (!empty($product->minimum_order)) {
        $metaLabel = 'Min. Order';
        $metaValue = $product->minimum_order;
    } elseif (!empty($subgroup)) {
        $metaLabel = 'Subkategori';
        $metaValue = $subgroup;
    } else {
        $metaLabel = 'Kategori';
        $metaValue = $product->category?->name ?? '-';
    }
@endphp
<article data-aos="fade-up" data-aos-delay="{{ $delay }}" class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-hairline bg-surface shadow-[0_6px_24px_rgba(16,78,124,0.06)] transition duration-300 hover:-translate-y-1 hover:border-brand-bright hover:shadow-[0_18px_38px_rgba(16,78,124,0.14)]">
    <div>
        @if($product->thumbnail_url)
            <a href="{{ route('products.show', $product) }}" class="relative block aspect-[4/3] overflow-hidden bg-stone-band">
                <x-public.picture :src="$product->thumbnail_url"
                                  :alt="$product->name"
                                  class="h-full w-full object-cover transition duration-700 group-hover:scale-105" />
                <div class="absolute left-3.5 top-3.5 flex flex-wrap items-center gap-1.5">
                    <span class="rounded-full bg-white/95 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand shadow-xs backdrop-blur-xs">
                        {{ $product->category?->name }}
                    </span>
                    @if($product->is_featured)
                        <span class="rounded-full bg-highlight px-3 py-1 font-mono text-[10px] font-extrabold uppercase tracking-wider text-ink shadow-xs">
                            <i class="fa-solid fa-star mr-1 text-amber-deep"></i>Unggulan
                        </span>
                    @endif
                </div>
            </a>
        @endif

        <div class="p-5">
            <div class="flex flex-wrap items-center justify-between gap-2">
                @if($product->sku)
                    <span class="rounded-full bg-stone-band px-2.5 py-0.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-ink-muted">
                        {{ $product->sku }}
                    </span>
                @elseif($subgroup)
                    <span class="rounded-full bg-stone-band px-2.5 py-0.5 font-mono text-[10px] font-semibold text-ink-muted">
                        {{ $subgroup }}
                    </span>
                @else
                    <span class="rounded-full bg-stone-band px-2.5 py-0.5 font-mono text-[10px] font-semibold text-ink-muted">
                        {{ $product->category?->name }}
                    </span>
                @endif
                @if($product->storage_condition)
                    <span class="inline-flex items-center gap-1 rounded-full bg-brand-soft px-2.5 py-0.5 font-mono text-[10px] font-bold text-brand">
                        <i class="fa-regular fa-snowflake"></i>
                        {{ $product->storageTypeLabel() }}
                    </span>
                @endif
            </div>

            <h3 class="mt-3 line-clamp-2 text-lg font-extrabold leading-snug text-ink transition group-hover:text-brand">
                <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
            </h3>

            @if($product->short_description)
                <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-ink-muted">
                    {{ $product->short_description }}
                </p>
            @endif

            <dl class="mt-4 grid {{ $weightValue ? 'grid-cols-2' : 'grid-cols-1' }} gap-2.5 rounded-xl bg-canvas p-3 text-xs">
                @if($weightValue)
                    <div>
                        <dt class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">{{ $weightLabel }}</dt>
                        <dd class="mt-0.5 font-bold text-ink tabular-nums">{{ $weightValue }}</dd>
                    </div>
                @endif
                <div>
                    <dt class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">{{ $metaLabel }}</dt>
                    <dd class="mt-0.5 font-bold text-ink">{{ $metaValue }}</dd>
                </div>
            </dl>
        </div>
    </div>

@php
    $cardWaNumber = \App\Models\Setting::primaryWhatsAppContact()['digits'] ?? '';
    $cardWaText = 'Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta penawaran untuk produk: '.$product->name.'.';
@endphp
    <div class="flex items-center justify-between gap-2 border-t border-hairline bg-stone-band/50 px-5 py-3.5">
        <a href="{{ route('products.show', $product) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand hover:text-brand-dark">
            <span>Spesifikasi</span>
            <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-0.5"></i>
        </a>
        @if($cardWaNumber !== '')
            <a href="https://wa.me/{{ $cardWaNumber }}?text={{ rawurlencode($cardWaText) }}"
               target="_blank"
               rel="noopener"
               class="inline-flex items-center gap-1.5 rounded-full bg-verified px-3.5 py-1.5 text-xs font-bold text-white transition hover:bg-emerald-600">
                <i class="fa-brands fa-whatsapp text-sm"></i>
                <span>Hubungi CS</span>
            </a>
        @else
            <a href="{{ route('contact', ['produk' => $product->name]) }}"
               class="puj-action-pill !px-3 !py-1.5 !text-xs">
                <span class="puj-action-pill-icon !h-5 !w-5"><i class="fa-solid fa-arrow-right"></i></span>
                <span>Kontak</span>
            </a>
        @endif
    </div>
</article>
