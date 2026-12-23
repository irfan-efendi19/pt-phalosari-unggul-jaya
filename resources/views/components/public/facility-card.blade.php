@props(['facility', 'compact' => false, 'delay' => 0])
@php
    $accentStyles = match ($facility['accent'] ?? 'brand') {
        'amber' => [
            'badge' => 'bg-amber-brand text-white',
            'icon' => 'bg-amber-soft text-amber-deep',
            'metric' => 'bg-amber-soft text-amber-deep',
        ],
        'crimson' => [
            'badge' => 'bg-crimson text-white',
            'icon' => 'bg-crimson-soft text-crimson',
            'metric' => 'bg-crimson-soft text-crimson',
        ],
        'verified' => [
            'badge' => 'bg-verified text-white',
            'icon' => 'bg-verified-soft text-verified',
            'metric' => 'bg-verified-soft text-verified',
        ],
        default => [
            'badge' => 'bg-brand text-white',
            'icon' => 'bg-brand-soft text-brand',
            'metric' => 'bg-brand-soft text-brand',
        ],
    };
@endphp
<article data-aos="fade-up" data-aos-delay="{{ $delay }}" class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-hairline bg-surface {{ $compact ? 'p-4.5' : 'p-6' }} shadow-xs transition duration-300 hover:-translate-y-0.5 hover:border-brand-bright hover:shadow-[0_14px_30px_rgba(16,78,124,0.10)]">
    <span aria-hidden="true" class="pointer-events-none absolute -right-1 -top-3 font-mono {{ $compact ? 'text-5xl' : 'text-6xl' }} font-extrabold text-brand/10 transition duration-300 group-hover:text-brand/20">
        {{ $facility['number'] }}
    </span>

    <div>
        <div class="relative flex items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <span class="inline-flex rounded-full px-2.5 py-0.5 font-mono text-[11px] font-bold {{ $accentStyles['badge'] }}">
                    {{ $facility['number'] }}
                </span>
                <span class="flex h-8 w-8 items-center justify-center rounded-xl text-sm {{ $accentStyles['icon'] }}">
                    <i class="{{ $facility['icon'] }}" aria-hidden="true"></i>
                </span>
            </div>
        </div>

        <h3 class="relative mt-3.5 {{ $compact ? 'text-base' : 'text-lg' }} font-extrabold leading-snug text-ink">
            {{ $facility['name'] }}
        </h3>
        <p class="relative mt-1.5 text-xs leading-relaxed text-ink-muted sm:text-sm">
            {{ $facility['description'] }}
        </p>
    </div>

    <div class="relative mt-4 border-t border-hairline pt-3">
        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 font-mono text-[10px] font-bold uppercase tracking-wider {{ $accentStyles['metric'] }}">
            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
            {{ $facility['metric'] }}
        </span>
    </div>
</article>
