@props([
    'certification',
    'delay' => 0,
    'wide' => false,
    'nkvAnchor' => '#unit-nkv',
])
@php
    $isNkv = \Illuminate\Support\Str::contains(strtolower($certification->title), 'nkv')
        || \Illuminate\Support\Str::contains(strtolower((string) $certification->logo_path), 'nkv');
    $isHalal = \Illuminate\Support\Str::contains(strtolower($certification->title), 'halal');
    $isIso = \Illuminate\Support\Str::contains(strtolower($certification->title), 'iso');
    $hasCertNumber = filled($certification->certificate_number) && trim($certification->certificate_number) !== '-';
    $hasDocument = $certification->hasDocumentFile() && $certification->document_url;

    $isCombinedNkvLogo = $isNkv
        && \Illuminate\Support\Str::endsWith(strtolower((string) $certification->logo_path), 'nkv.png');

    $topAccentClass = match (true) {
        $isNkv => 'from-verified via-emerald-500 to-brand',
        $isHalal => 'from-[#6B2D73] via-verified to-brand',
        $isIso => 'from-brand-dark via-brand to-brand-bright',
        default => 'from-verified via-brand-bright to-brand',
    };

    $nkvUnits = [
        [
            'label' => 'Unit 1',
            'type' => 'RPH-U',
            'number' => 'RPH-U 3517150-023',
            'logo' => 'images/sertifikat/nkv/nkv1.png',
        ],
        [
            'label' => 'Unit 2',
            'type' => 'RPH-U',
            'number' => 'RPH-U 3517150-010',
            'logo' => 'images/sertifikat/nkv/nkv2.png',
        ],
        [
            'label' => 'Gudang Beku',
            'type' => 'Cold Storage',
            'number' => 'CS-3517109-0004',
            'logo' => 'images/sertifikat/nkv/nkv3.png',
        ],
    ];
@endphp
<article data-aos="fade-up"
         data-aos-delay="{{ $delay }}"
         class="group relative flex flex-col justify-between overflow-hidden rounded-3xl border border-hairline bg-surface p-6 shadow-[0_10px_30px_rgba(16,78,124,0.06)] transition duration-300 hover:-translate-y-1 hover:border-brand-bright/70 hover:shadow-[0_20px_44px_rgba(16,78,124,0.12)] sm:p-7 {{ $wide ? 'md:col-span-2' : '' }}">
    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-1.5 bg-gradient-to-r {{ $topAccentClass }}"></div>

    <div>
        {{-- Header: Status + Properly Proportioned Seal --}}
        <div class="flex flex-col gap-4 {{ $isCombinedNkvLogo ? 'md:flex-row md:items-start md:justify-between md:gap-6' : 'sm:flex-row sm:items-start sm:justify-between' }}">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex max-w-full items-center gap-1.5 rounded-full bg-verified-soft px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-verified ring-1 ring-verified/15">
                        <i class="fa-solid fa-circle-check shrink-0 text-[10px]"></i>
                        <span>Terverifikasi Aktif</span>
                    </span>
                    @if($isNkv)
                        <span class="inline-flex max-w-full items-center gap-1.5 rounded-full bg-brand-soft px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand ring-1 ring-brand/15">
                            <i class="fa-solid fa-warehouse shrink-0 text-[9px]"></i>
                            <span>3 Fasilitas Terdaftar</span>
                        </span>
                    @elseif($certification->is_lifetime)
                        <span class="inline-flex max-w-full items-center gap-1.5 rounded-full bg-amber-soft px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-amber-deep ring-1 ring-amber-brand/15">
                            <i class="fa-solid fa-infinity shrink-0 text-[9px]"></i>
                            <span>Berlaku Tetap</span>
                        </span>
                    @endif
                </div>

                <h3 class="mt-4 text-xl font-extrabold leading-snug tracking-tight text-ink sm:text-[1.35rem]">
                    {{ $isNkv ? 'Nomor Kontrol Veteriner (NKV)' : $certification->title }}
                </h3>
                <p class="mt-1.5 flex items-start gap-1.5 text-xs font-semibold leading-relaxed text-brand">
                    <i class="fa-solid fa-building-columns mt-0.5 shrink-0 text-[11px] opacity-80"></i>
                    <span>{{ $certification->issuer }}</span>
                </p>
            </div>

            @if($certification->logo_url)
                @if($isCombinedNkvLogo)
                    <div class="flex w-full items-center justify-center rounded-2xl border border-hairline bg-white px-4 py-3 shadow-xs transition duration-300 group-hover:border-verified/40 md:w-auto md:shrink-0">
                        <x-public.picture :src="$certification->logo_url"
                                          :alt="'Logo NKV Utama ' . $certification->title"
                                          picture-class="flex w-full items-center justify-center"
                                          class="h-14 w-auto max-w-full object-contain sm:h-16 md:max-w-[260px] lg:max-w-[290px]" />
                    </div>
                @else
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-hairline bg-white p-2 shadow-xs transition duration-300 group-hover:scale-[1.03] group-hover:border-brand-bright/40 sm:h-20 sm:w-20 sm:p-2.5">
                        <x-public.picture :src="$certification->logo_url"
                                          :alt="'Logo ' . $certification->title"
                                          picture-class="flex h-full w-full items-center justify-center"
                                          class="h-full w-full object-contain" />
                    </div>
                @endif
            @else
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-soft to-white text-brand ring-1 ring-brand-soft transition duration-300 group-hover:scale-105">
                    <i class="fa-solid fa-award text-2xl"></i>
                </div>
            @endif
        </div>

        @if($certification->description)
            <p class="mt-4 max-w-3xl text-sm leading-relaxed text-ink-muted">
                @if($isNkv)
                    Nomor Kontrol Veteriner (NKV) adalah bukti tertulis pemenuhan persyaratan higiene, sanitasi, dan biosekuriti pada unit usaha produk hewan. Seluruh fasilitas PT. Phalosari Unggul Jaya—mulai dari pemotongan hingga gudang beku—telah terdaftar dan terverifikasi NKV.
                @else
                    {{ $certification->description }}
                @endif
            </p>
        @endif

        @if($isNkv)
            {{-- 3-Unit NKV Breakdown Strip --}}
            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                @foreach($nkvUnits as $unit)
                    <div x-data="{ copied: false }"
                         class="flex items-center gap-3 rounded-2xl border border-hairline bg-canvas p-3.5 transition duration-200 hover:border-verified/40 hover:bg-white hover:shadow-xs sm:flex-col sm:text-center lg:flex-row lg:items-center lg:text-left">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl border border-hairline/80 bg-white p-1.5">
                            <x-public.picture :src="$unit['logo']"
                                              :alt="'Logo NKV ' . $unit['label'] . ' - ' . $unit['number']"
                                              picture-class="flex h-full w-full items-center justify-center"
                                              class="h-full w-full object-contain" />
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5 sm:justify-center lg:justify-start">
                                <span class="text-xs font-extrabold text-ink">{{ $unit['label'] }}</span>
                                <span class="rounded bg-brand-soft px-1.5 py-0.5 font-mono text-[9px] font-bold uppercase text-brand">{{ $unit['type'] }}</span>
                            </div>
                            <button type="button"
                                    @click="const text = {{ \Illuminate\Support\Js::from($unit['number']) }}; if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text); } else { const el = document.createElement('textarea'); el.value = text; document.body.appendChild(el); el.select(); document.execCommand('copy'); document.body.removeChild(el); } copied = true; setTimeout(() => copied = false, 1800);"
                                    title="Salin nomor NKV"
                                    class="mt-1 inline-flex max-w-full cursor-pointer items-center gap-1.5 font-mono text-[11px] font-bold text-ink tabular-nums transition hover:text-verified sm:justify-center lg:justify-start">
                                <span class="break-all">{{ $unit['number'] }}</span>
                                <i class="fa-regular shrink-0 text-[10px]" :class="copied ? 'fa-circle-check text-verified' : 'fa-copy text-ink-muted'"></i>
                            </button>
                            <span x-show="copied" x-cloak class="block font-mono text-[9px] font-semibold text-verified">Tersalin!</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Structured Registration & Validity Panel --}}
        @if(! $isNkv || $hasCertNumber || $certification->valid_until)
            <div class="mt-5 overflow-hidden rounded-2xl border border-hairline bg-canvas/90">
                @if($hasCertNumber)
                    <div x-data="{ copied: false }" class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs">
                        <span class="font-mono text-[10px] font-semibold uppercase tracking-wider text-ink-muted">No. Registrasi</span>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="break-all font-mono text-[13px] font-bold tracking-tight text-ink tabular-nums">{{ $certification->certificate_number }}</span>
                            <button type="button"
                                    @click="const text = {{ \Illuminate\Support\Js::from($certification->certificate_number) }}; if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text); } else { const el = document.createElement('textarea'); el.value = text; document.body.appendChild(el); el.select(); document.execCommand('copy'); document.body.removeChild(el); } copied = true; setTimeout(() => copied = false, 1800);"
                                    class="inline-flex cursor-pointer items-center gap-1 rounded-lg border border-hairline bg-white px-2 py-1 font-mono text-[10px] font-bold text-ink-muted transition hover:border-brand-bright hover:text-brand"
                                    :aria-label="copied ? 'Nomor sertifikat tersalin' : 'Salin nomor sertifikat'">
                                <i class="fa-regular" :class="copied ? 'fa-circle-check text-verified' : 'fa-copy'"></i>
                                <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
                            </button>
                        </div>
                    </div>
                @endif

                <div class="{{ $hasCertNumber ? 'border-t border-hairline' : '' }} flex flex-wrap items-center justify-between gap-2 px-4 py-3 text-xs">
                    <span class="font-mono text-[10px] font-semibold uppercase tracking-wider text-ink-muted">Status &amp; Masa Berlaku</span>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-ink">
                        <i class="fa-regular fa-calendar-check text-xs text-verified"></i>
                        {{ $certification->validityLabel() }}
                    </span>
                </div>
            </div>
        @endif

        @if($certification->scope)
            <p class="mt-4 rounded-xl bg-brand-soft/50 px-3.5 py-2.5 text-xs leading-relaxed text-ink-muted">
                <strong class="font-bold text-ink">Ruang Lingkup:</strong> {{ $certification->scope }}
            </p>
        @endif
    </div>

    {{-- Footer Action Row --}}
    <div class="mt-6 flex flex-col items-start gap-3 border-t border-hairline pt-4 sm:flex-row sm:flex-wrap sm:items-center sm:justify-between">
        @if($hasDocument)
            <a href="{{ $certification->document_url }}"
               target="_blank"
               rel="noopener"
               class="puj-action-pill puj-action-pill-solid w-full justify-center sm:w-auto">
                <span class="puj-action-pill-icon"><i class="fa-solid fa-file-arrow-down"></i></span>
                <span>Unduh Dokumen Resmi (PDF)</span>
            </a>
        @else
            <span class="inline-flex items-center gap-2 text-xs font-medium text-ink-muted">
                <i class="fa-regular fa-file-lines text-brand"></i>
                <span>Salinan dokumen tersedia melalui tim QAQC</span>
            </span>
        @endif

        @if($isNkv)
            <a href="{{ $nkvAnchor }}"
               class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold uppercase tracking-wider text-brand transition hover:text-brand-dark">
                <span>Rincian 3 Unit NKV</span>
                <i class="fa-solid fa-arrow-down text-[10px]"></i>
            </a>
        @elseif(! $hasDocument)
            @php
                $certCardWaNumber = \App\Models\Setting::primaryWhatsAppContact()['digits'] ?? '';
            @endphp
            @if($certCardWaNumber !== '')
                <a href="https://wa.me/{{ $certCardWaNumber }}?text={{ rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta salinan dokumen sertifikasi: '.$certification->title.'.') }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold uppercase tracking-wider text-verified transition hover:text-emerald-700">
                    <i class="fa-brands fa-whatsapp text-xs"></i>
                    <span>Minta Salinan</span>
                </a>
            @else
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-1.5 font-mono text-[11px] font-bold uppercase tracking-wider text-brand transition hover:text-brand-dark">
                    <span>Minta Salinan</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            @endif
        @endif
    </div>
</article>
