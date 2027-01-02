@php
    $currentPage = $paginator->currentPage();
    $lastPage = max(1, $paginator->lastPage());
    $startItem = $paginator->firstItem() ?? 0;
    $endItem = $paginator->lastItem() ?? 0;
    $totalItems = $paginator->total();

    $visiblePages = [];
    foreach (range(1, $lastPage) as $pageNumber) {
        if ($pageNumber === 1 || $pageNumber === $lastPage || abs($pageNumber - $currentPage) <= 1) {
            $visiblePages[] = $pageNumber;
        }
    }

    $pageElements = [];
    $previousNumber = 0;
    foreach ($visiblePages as $pageNumber) {
        if ($previousNumber !== 0 && $pageNumber - $previousNumber > 1) {
            $pageElements[] = 'ellipsis';
        }
        $pageElements[] = $pageNumber;
        $previousNumber = $pageNumber;
    }
@endphp

<nav id="pagination-artikel" aria-label="Navigasi halaman artikel" class="mt-12 scroll-mt-24">
    <div class="flex flex-col items-center justify-between gap-4 rounded-2xl border border-hairline bg-surface px-4 py-4 shadow-[0_12px_34px_rgba(16,78,124,0.06)] sm:flex-row sm:px-6">
        <p class="text-center text-xs text-ink-muted sm:text-left sm:text-sm">
            Menampilkan
            <strong class="font-bold text-ink">{{ $startItem }}–{{ $endItem }}</strong>
            dari
            <strong class="font-bold text-ink">{{ $totalItems }}</strong>
            artikel
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            @if ($paginator->onFirstPage())
                <span aria-disabled="true" aria-label="Halaman sebelumnya"
                      class="inline-flex h-10 cursor-not-allowed items-center gap-1.5 rounded-xl border border-hairline bg-canvas px-3 text-xs font-bold text-ink-muted/45">
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"
                   class="inline-flex h-10 items-center gap-1.5 rounded-xl border border-hairline bg-surface px-3 text-xs font-bold text-ink-muted transition duration-200 hover:border-brand-bright hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-bright">
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                    <span class="hidden sm:inline">Sebelumnya</span>
                </a>
            @endif

            <span class="mx-0.5 hidden h-6 w-px bg-hairline sm:block" aria-hidden="true"></span>

            @foreach ($pageElements as $element)
                @if ($element === 'ellipsis')
                    <span aria-hidden="true" class="inline-flex h-10 w-7 items-center justify-center text-xs font-bold text-ink-muted/60">
                        <i class="fa-solid fa-ellipsis"></i>
                    </span>
                @elseif ($element === $currentPage)
                    <span aria-current="page" aria-label="Halaman {{ $element }}"
                          class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-r from-brand-bright to-brand font-mono text-xs font-extrabold text-white shadow-[0_8px_18px_rgba(26,113,173,0.28)]">
                        {{ $element }}
                    </span>
                @else
                    <a href="{{ $paginator->url($element) }}" aria-label="Halaman {{ $element }}"
                       class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-hairline bg-surface font-mono text-xs font-bold text-ink-muted transition duration-200 hover:border-brand-bright hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-bright">
                        {{ $element }}
                    </a>
                @endif
            @endforeach

            <span class="mx-0.5 hidden h-6 w-px bg-hairline sm:block" aria-hidden="true"></span>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"
                   class="inline-flex h-10 items-center gap-1.5 rounded-xl bg-gradient-to-r from-brand-bright to-brand px-3 text-xs font-bold text-white shadow-[0_8px_18px_rgba(26,113,173,0.28)] transition duration-200 hover:-translate-y-0.5 hover:shadow-[0_12px_24px_rgba(26,113,173,0.34)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-bright">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </a>
            @else
                <span aria-disabled="true" aria-label="Halaman berikutnya"
                      class="inline-flex h-10 cursor-not-allowed items-center gap-1.5 rounded-xl border border-hairline bg-canvas px-3 text-xs font-bold text-ink-muted/45">
                    <span class="hidden sm:inline">Berikutnya</span>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </span>
            @endif
        </div>
    </div>
</nav>
