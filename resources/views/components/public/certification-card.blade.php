@props(['certification', 'delay' => 0])
<article data-aos="fade-up" data-aos-delay="{{ $delay }}" class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-hairline bg-surface p-6 shadow-[0_8px_28px_rgba(16,78,124,0.07)] transition duration-300 hover:-translate-y-1 hover:border-brand-bright hover:shadow-[0_18px_38px_rgba(16,78,124,0.13)]">
    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-verified via-brand-bright to-brand"></div>
    <div>
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="rounded-full bg-verified-soft px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-verified">
                    Terverifikasi Aktif
                </span>
            </div>
            @if($certification->logo_url)
                <div class="flex h-14 w-24 shrink-0 items-center justify-center">
                    <x-public.picture :src="$certification->logo_url"
                                      :alt="'Logo ' . $certification->title"
                                      picture-class="flex h-full w-full items-center justify-center"
                                      class="h-full w-full object-contain" />
                </div>
            @else
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-brand-soft to-white text-brand ring-1 ring-brand-soft transition duration-300 group-hover:scale-105">
                    <i class="fa-solid fa-award text-lg"></i>
                </div>
            @endif
        </div>

        <h3 class="mt-4 text-lg font-extrabold leading-snug text-ink">{{ $certification->title }}</h3>
        <p class="mt-1 flex items-center gap-1.5 text-xs font-semibold text-brand">
            <i class="fa-solid fa-building-columns text-[10px]"></i>
            {{ $certification->issuer }}
        </p>

        @if($certification->description)
            <p class="mt-3 text-xs leading-relaxed text-ink-muted">{{ $certification->description }}</p>
        @endif

        <div class="mt-4 rounded-xl border border-hairline bg-canvas p-3.5">
            @if(filled($certification->certificate_number) && $certification->certificate_number !== '-')
                <div class="flex items-center justify-between gap-2 text-xs">
                    <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">No. Registrasi</span>
                    <span class="font-mono font-bold text-ink tabular-nums">{{ $certification->certificate_number }}</span>
                </div>
            @endif
            <div class="{{ filled($certification->certificate_number) && $certification->certificate_number !== '-' ? 'mt-2 border-t border-hairline pt-2' : '' }} flex items-center justify-between gap-2 text-xs">
                <span class="font-mono text-[10px] uppercase tracking-wider text-ink-muted">Masa Berlaku</span>
                <span class="inline-flex items-center gap-1.5 font-semibold text-ink">
                    <i class="fa-regular fa-calendar-check text-[11px] text-verified"></i>
                    {{ $certification->validityLabel() }}
                </span>
            </div>
        </div>

        @if($certification->scope)
            <p class="mt-3.5 text-xs leading-relaxed text-ink-muted">
                <strong class="text-ink">Ruang Lingkup:</strong> {{ $certification->scope }}
            </p>
        @endif
    </div>

    @if($certification->hasDocumentFile() && $certification->document_url)
        <div class="mt-5 border-t border-hairline pt-4">
            <a href="{{ $certification->document_url }}"
               target="_blank"
               rel="noopener"
               class="puj-action-pill puj-action-pill-solid w-full justify-center sm:w-auto">
                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                <span>Unduh Dokumen Resmi (PDF)</span>
            </a>
        </div>
    @endif
</article>
