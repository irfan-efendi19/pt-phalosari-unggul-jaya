@props(['article', 'delay' => 0, 'featured' => false])
@php
    $thumbnailUrl = $article->thumbnail_url;
    $publishedDate = $article->effective_published_at?->copy()->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y');
    $readingTime = $article->readingTimeMinutes();
    $authorName = $article->relationLoaded('author') ? $article->author?->name : null;
    $authorInitial = $authorName ? strtoupper(mb_substr($authorName, 0, 1)) : null;
@endphp

@if($featured)
    <article data-aos="fade-up" data-aos-delay="{{ $delay }}" class="group relative grid overflow-hidden rounded-3xl border border-hairline bg-surface shadow-[0_14px_42px_rgba(16,78,124,0.09)] transition duration-300 hover:-translate-y-1 hover:border-brand-bright/70 hover:shadow-[0_22px_52px_rgba(16,78,124,0.16)] lg:grid-cols-12">
        <a href="{{ route('articles.show', $article) }}" class="relative block aspect-video w-full overflow-hidden bg-stone-band lg:col-span-7 lg:aspect-auto lg:min-h-[22rem]">
            @if($thumbnailUrl)
                <img src="{{ $thumbnailUrl }}"
                     alt="{{ $article->display_image_alt }}"
                     width="1200"
                     height="630"
                     loading="lazy"
                     decoding="async"
                     class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
            @else
                <div class="flex h-full min-h-[16rem] w-full flex-col items-center justify-center bg-gradient-to-br from-brand-soft via-stone-band to-[#CFE8FA] text-brand">
                    <i class="fa-regular fa-newspaper text-5xl opacity-60"></i>
                    <span class="mt-3 font-mono text-xs font-bold uppercase tracking-[0.2em] opacity-75">Artikel &amp; Tips</span>
                </div>
            @endif
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/35 via-transparent to-transparent"></div>
            <div class="absolute left-4 top-4 flex flex-wrap items-center gap-2 sm:left-5 sm:top-5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-highlight px-3 py-1 font-mono text-[10px] font-extrabold uppercase tracking-wider text-ink shadow-xs">
                    <i class="fa-solid fa-star text-[9px] text-amber-deep"></i>
                    Terbaru
                </span>
                @if($article->category)
                    <span class="rounded-full bg-white/95 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand shadow-xs backdrop-blur-xs">
                        {{ $article->category->name }}
                    </span>
                @endif
            </div>
        </a>

        <div class="flex flex-col justify-between p-6 sm:p-8 lg:col-span-5 lg:p-9">
            <div>
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 font-mono text-[11px] font-semibold text-ink-muted">
                    @if($publishedDate)
                        <span class="inline-flex items-center gap-1.5">
                            <i class="fa-regular fa-calendar text-brand"></i>
                            <time datetime="{{ $article->effective_published_at?->toAtomString() }}">{{ $publishedDate }}</time>
                        </span>
                    @endif
                    <span class="inline-flex items-center gap-1.5">
                        <i class="fa-regular fa-clock text-brand"></i>
                        {{ $readingTime }} menit baca
                    </span>
                </div>

                <h2 class="mt-4 text-balance text-2xl font-extrabold leading-tight tracking-tight text-ink transition group-hover:text-brand sm:text-[1.75rem]">
                    <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                </h2>

                <p class="mt-3.5 text-pretty text-sm leading-relaxed text-ink-muted sm:text-[15px]">
                    {{ $article->excerpt }}
                </p>
            </div>

            <div class="mt-7 flex flex-wrap items-center justify-between gap-4 border-t border-hairline pt-5">
                @if($authorName)
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-soft font-mono text-xs font-extrabold text-brand ring-1 ring-brand/15">
                            {{ $authorInitial }}
                        </span>
                        <span class="text-xs font-bold text-ink">{{ $authorName }}</span>
                    </div>
                @endif
                <a href="{{ route('articles.show', $article) }}" class="puj-action-pill puj-action-pill-solid !px-4 !py-2 !text-xs">
                    <span class="puj-action-pill-icon !h-5 !w-5"><i class="fa-solid fa-arrow-right"></i></span>
                    <span>Baca Selengkapnya</span>
                </a>
            </div>
        </div>
    </article>
@else
    <article data-aos="fade-up" data-aos-delay="{{ $delay }}" class="group relative flex h-full flex-col overflow-hidden rounded-3xl border border-hairline bg-surface shadow-[0_8px_28px_rgba(16,78,124,0.06)] transition duration-300 hover:-translate-y-1 hover:border-brand-bright/70 hover:shadow-[0_20px_42px_rgba(16,78,124,0.14)]">
        <a href="{{ route('articles.show', $article) }}" class="relative block aspect-video w-full overflow-hidden bg-stone-band">
            @if($thumbnailUrl)
                <img src="{{ $thumbnailUrl }}"
                     alt="{{ $article->display_image_alt }}"
                     width="1200"
                     height="630"
                     loading="lazy"
                     decoding="async"
                     class="h-full w-full object-cover transition duration-700 group-hover:scale-105">
            @else
                <div class="flex h-full w-full flex-col items-center justify-center bg-gradient-to-br from-brand-soft via-stone-band to-[#CFE8FA] text-brand">
                    <i class="fa-regular fa-newspaper text-3xl opacity-60"></i>
                    <span class="mt-2 font-mono text-[10px] font-bold uppercase tracking-[0.18em] opacity-75">Artikel &amp; Tips</span>
                </div>
            @endif
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/30 via-transparent to-transparent opacity-80 transition duration-300 group-hover:opacity-100"></div>
            @if($article->category)
                <span class="absolute left-3.5 top-3.5 rounded-full bg-white/95 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand shadow-xs backdrop-blur-xs">
                    {{ $article->category->name }}
                </span>
            @endif
            <span class="absolute bottom-3 right-3 inline-flex items-center gap-1 rounded-full bg-ink/65 px-2.5 py-0.5 font-mono text-[10px] font-semibold text-white backdrop-blur-xs">
                <i class="fa-regular fa-clock text-[9px]"></i>
                {{ $readingTime }} mnt
            </span>
        </a>

        <div class="flex flex-1 flex-col p-5 sm:p-6">
            @if($publishedDate)
                <p class="flex items-center gap-1.5 font-mono text-[11px] font-semibold text-ink-muted">
                    <i class="fa-regular fa-calendar text-brand"></i>
                    <time datetime="{{ $article->effective_published_at?->toAtomString() }}">{{ $publishedDate }}</time>
                </p>
            @endif

            <h3 class="mt-2.5 line-clamp-2 text-lg font-extrabold leading-snug tracking-tight text-ink transition group-hover:text-brand">
                <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
            </h3>

            <p class="mt-2.5 line-clamp-3 text-sm leading-relaxed text-ink-muted">
                {{ $article->excerpt }}
            </p>

            <div class="mt-auto pt-5">
                <div class="flex items-center justify-between gap-3 border-t border-hairline pt-4">
                    @if($authorName)
                        <span class="inline-flex min-w-0 items-center gap-2 text-xs font-semibold text-ink-muted">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-soft font-mono text-[10px] font-extrabold text-brand">
                                {{ $authorInitial }}
                            </span>
                            <span class="truncate">{{ $authorName }}</span>
                        </span>
                    @endif
                    <a href="{{ route('articles.show', $article) }}" class="inline-flex shrink-0 items-center gap-1.5 text-xs font-bold text-brand transition hover:text-brand-dark">
                        <span>Baca Selengkapnya</span>
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-brand-soft text-[9px] text-brand transition group-hover:translate-x-0.5 group-hover:bg-brand group-hover:text-white">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </article>
@endif
