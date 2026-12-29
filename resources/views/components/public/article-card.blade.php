@props(['article', 'delay' => 0])
@php
    $thumbnailUrl = $article->thumbnail_url;
    $publishedDate = $article->effective_published_at?->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');
@endphp
<article data-aos="fade-up" data-aos-delay="{{ $delay }}" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-hairline bg-surface shadow-[0_6px_24px_rgba(16,78,124,0.06)] transition duration-300 hover:-translate-y-1 hover:border-brand-bright hover:shadow-[0_18px_38px_rgba(16,78,124,0.14)]">
    <a href="{{ route('articles.show', $article) }}" class="relative block aspect-video w-full overflow-hidden bg-stone-band">
        @if($thumbnailUrl)
            <img src="{{ $thumbnailUrl }}"
                 alt="{{ $article->display_image_alt }}"
                 width="600"
                 height="338"
                 loading="lazy"
                 decoding="async"
                 class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
        @else
            <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-brand-soft via-stone-band to-[#DFF1FC] text-brand">
                <i class="fa-regular fa-newspaper text-3xl opacity-70"></i>
                <span class="mt-2 font-mono text-[10px] font-bold uppercase tracking-widest opacity-80">Artikel &amp; Tips</span>
            </div>
        @endif
        @if($article->category)
            <span class="absolute left-3.5 top-3.5 rounded-full bg-white/95 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand shadow-xs backdrop-blur-xs">
                {{ $article->category->name }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col p-5">
        @if($publishedDate)
            <p class="flex items-center gap-1.5 font-mono text-[11px] font-semibold text-ink-muted">
                <i class="fa-regular fa-calendar text-brand"></i>
                <time datetime="{{ $article->effective_published_at?->toAtomString() }}">{{ $publishedDate }}</time>
            </p>
        @endif

        <h3 class="mt-2.5 line-clamp-2 text-lg font-extrabold leading-snug text-ink transition group-hover:text-brand">
            <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
        </h3>

        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-ink-muted">
            {{ $article->excerpt }}
        </p>

        <div class="mt-auto pt-5">
            <div class="flex items-center justify-between border-t border-hairline pt-4">
                <a href="{{ route('articles.show', $article) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-brand transition hover:text-brand-dark">
                    <span>Baca Selengkapnya</span>
                    <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-0.5"></i>
                </a>
            </div>
        </div>
    </div>
</article>
