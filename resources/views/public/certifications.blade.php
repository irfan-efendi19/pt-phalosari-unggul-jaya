@extends('layouts.public')

@section('meta_title', 'Sertifikasi Halal, NKV, ISO 9001 | Phalosari Unggul Jaya')
@section('meta_description', 'Daftar sertifikasi resmi PT. Phalosari Unggul Jaya: Halal Indonesia, ISO 9001:2015, dan Nomor Kontrol Veteriner (NKV) untuk Unit 1, Unit 2, dan Gudang Beku.')

@php
    $certWaNumber = \App\Models\Setting::primaryWhatsAppContact($settings ?? null)['digits'] ?? '';
    $addressLines = collect(\App\Models\Setting::addressLines($settings['contact_address'] ?? null));
    $findAddress = function (array $keywords, string $fallback) use ($addressLines): string {
        $match = $addressLines->first(function (array $line) use ($keywords): bool {
            $label = strtolower((string) ($line['label'] ?? ''));

            foreach ($keywords as $keyword) {
                if (str_contains($label, $keyword)) {
                    return true;
                }
            }

            return false;
        });

        return $match['address'] ?? $fallback;
    };

    $nkvFacilities = [
        [
            'unit' => 'Unit 1',
            'category' => 'RPH-U',
            'category_label' => 'Rumah Potong Hewan Unggas',
            'number' => 'RPH-U 3517150-023',
            'logo' => 'images/sertifikat/nkv/nkv1.png',
            'address' => $findAddress(['unit 1'], 'Jln. Sumojoyo Prawiro no.11, Ngledok, Mojokrapak, Kec. Tembelang, Kab. Jombang, Jawa Timur 61452'),
            'badge_class' => 'bg-brand-soft text-brand ring-brand/15',
            'icon' => 'fa-industry',
        ],
        [
            'unit' => 'Unit 2',
            'category' => 'RPH-U',
            'category_label' => 'Rumah Potong Hewan Unggas',
            'number' => 'RPH-U 3517150-010',
            'logo' => 'images/sertifikat/nkv/nkv2.png',
            'address' => $findAddress(['unit 2'], 'Jln. Mojokrapak 1A, Ngledok, Mojokrapak, Kec. Tembelang, Kab. Jombang, Jawa Timur 61452'),
            'badge_class' => 'bg-brand-soft text-brand ring-brand/15',
            'icon' => 'fa-industry',
        ],
        [
            'unit' => 'Gudang Beku',
            'category' => 'Cold Storage',
            'category_label' => 'Gudang Penyimpanan Beku',
            'number' => 'CS-3517109-0004',
            'logo' => 'images/sertifikat/nkv/nkv3.png',
            'address' => $findAddress(['gudang', 'beku', 'cold'], 'Plosogeneng, Kec. Jombang, Kab. Jombang, Jawa Timur 61419'),
            'badge_class' => 'bg-cold-soft text-cold ring-cold/15',
            'icon' => 'fa-snowflake',
        ],
    ];

    $rphRegistrations = [
        [
            'government' => 'PEMERINTAH REPUBLIK INDONESIA',
            'category' => 'PB-UMKU',
            'category_label' => 'Perizinan Berusaha Untuk Menunjang Kegiatan Usaha',
            'title' => 'Registrasi Produk Hewan',
            'pb_umku' => '812021319027400050007',
            'reg_number' => 'PHD351704052400258',
            'logo' => 'images/sertifikat/usaha/rph1.png',
        ],
        [
            'government' => 'PEMERINTAH REPUBLIK INDONESIA',
            'category' => 'PB-UMKU',
            'category_label' => 'Perizinan Berusaha Untuk Menunjang Kegiatan Usaha',
            'title' => 'Registrasi Produk Hewan',
            'pb_umku' => '812021319027400050008',
            'reg_number' => 'PHD351705052400183',
            'logo' => 'images/sertifikat/usaha/rph2.png',
        ],
    ];
@endphp

@section('content')
    <div x-data="{ preview: null }" @keydown.escape.window="preview = null">
        {{-- Hero Section --}}
        <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-br from-[#F2F9FE] via-[#DCF0FC] to-[#C2E4F9]/75">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
                <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-45"></div>
                <div class="absolute -left-20 top-0 h-72 w-72 rounded-full bg-verified/12 blur-3xl"></div>
                <div class="absolute -right-16 -top-8 h-80 w-80 rounded-full bg-highlight/20 blur-3xl"></div>
            </div>

            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                    {{-- Left Column --}}
                    <div class="lg:col-span-6" data-aos="fade-up">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/90 bg-white/85 px-3 py-1.5 shadow-[0_6px_18px_rgba(16,78,124,0.08)] backdrop-blur-sm">
                            <span class="puj-status-dot h-2 w-2 rounded-full bg-verified"></span>
                            <span class="font-mono text-[10px] font-bold uppercase tracking-[0.12em] text-brand-dark sm:text-[11px]">Jaminan Mutu &amp; Legalitas Resmi</span>
                        </div>

                        <h1 class="mt-4 text-balance text-3xl font-extrabold tracking-tight text-ink sm:text-4xl lg:text-[2.65rem] lg:leading-[1.12]">
                            Kepatuhan Pangan Terverifikasi untuk
                            <span class="puj-highlight-block mt-1 inline-block text-ink">Audit Vendor</span>
                            Anda
                        </h1>

                        <p class="mt-4 max-w-xl text-pretty text-base leading-relaxed text-ink-muted">
                            Setiap produk kami diproses sesuai standar halal, mutu, dan keamanan pangan—diaudit secara berkala. Kami Tersertifikasi BPJPH dengan Sistem Jaminan Halal aktif, memastikan proses penyembelihan hingga penanganan produk sesuai syariat Islam. Standar manajemen mutu internasional ISO 9001:2015 menjaga konsistensi alur produksi, dokumentasi, dan peningkatan kualitas berkelanjutan. Nomor sertifikat NKV RPH-U tercantum di deskripsi sebagai bukti pemenuhan higiene, sanitasi, dan biosekuriti fasilitas Rumah Potong Hewan Unggas yang terverifikasi.
                        </p>

                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            <a href="#daftar-sertifikasi" class="puj-action-pill puj-action-pill-solid !px-5 !py-3 !text-sm">
                                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-down"></i></span>
                                <span>Lihat Dokumen Resmi</span>
                            </a>
                            <a href="#unit-nkv" class="puj-action-pill !px-5 !py-3 !text-sm">
                                <span class="puj-action-pill-icon"><i class="fa-solid fa-shield-halved"></i></span>
                                <span>Rincian 3 Unit NKV</span>
                            </a>
                        </div>

                        <div class="mt-7 grid grid-cols-3 gap-3 border-t border-brand/15 pt-5">
                            <div>
                                <p class="font-mono text-2xl font-extrabold text-brand tabular-nums">{{ $certifications->count() }}</p>
                                <p class="mt-0.5 text-[11px] font-semibold text-ink-muted sm:text-xs">Standar Resmi</p>
                            </div>
                            <div>
                                <p class="font-mono text-2xl font-extrabold text-verified tabular-nums">3</p>
                                <p class="mt-0.5 text-[11px] font-semibold text-ink-muted sm:text-xs">Unit NKV Aktif</p>
                            </div>
                            <div>
                                <p class="font-mono text-2xl font-extrabold text-amber-deep tabular-nums">100%</p>
                                <p class="mt-0.5 text-[11px] font-semibold text-ink-muted sm:text-xs">Siap Audit B2B</p>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column: Official Seal Showcase Card --}}
                    <div class="lg:col-span-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="relative overflow-hidden rounded-3xl border border-white/95 bg-white/90 p-5 shadow-[0_22px_50px_rgba(16,78,124,0.12)] backdrop-blur-md sm:p-6">
                            <div aria-hidden="true" class="puj-dot-grid pointer-events-none absolute inset-0 opacity-20"></div>

                            <div class="relative">
                                <div class="flex items-center justify-between gap-2 pb-4">
                                    <span class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-brand">Segel Sertifikasi Utama</span>
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-verified-soft px-2.5 py-0.5 font-mono text-[10px] font-bold uppercase tracking-wider text-verified">
                                        <i class="fa-solid fa-circle-check text-[9px]"></i>
                                        Aktif
                                    </span>
                                </div>

                                {{-- Top Row: Halal & ISO --}}
                                <div class="grid grid-cols-2 gap-3.5">
                                    <a href="#daftar-sertifikasi" class="group flex flex-col items-center justify-center rounded-2xl border border-hairline bg-white p-4 text-center transition duration-200 hover:-translate-y-0.5 hover:border-brand-bright/50 hover:shadow-md">
                                        <div class="flex h-20 w-full items-center justify-center">
                                            <x-public.picture src="images/sertifikat/halal.png"
                                                              alt="Logo Halal Indonesia"
                                                              :lazy="false"
                                                              picture-class="flex h-full items-center justify-center"
                                                              class="h-full w-auto object-contain transition duration-300 group-hover:scale-105" />
                                        </div>
                                        <p class="mt-3 text-xs font-extrabold text-ink">Halal Indonesia</p>
                                        <p class="mt-0.5 font-mono text-[10px] text-ink-muted">Tersertifikasi BPJPH · Berlaku Tetap · No. ID35320000001170220</p>
                                    </a>

                                    <a href="#daftar-sertifikasi" class="group flex flex-col items-center justify-center rounded-2xl border border-hairline bg-white p-4 text-center transition duration-200 hover:-translate-y-0.5 hover:border-brand-bright/50 hover:shadow-md">
                                        @php
                                            $isoCert = $certifications->first(fn ($cert) => \Illuminate\Support\Str::contains(strtolower($cert->title), 'iso'));
                                            $isoNumber = $isoCert && filled($isoCert->certificate_number) && trim($isoCert->certificate_number) !== '-'
                                                ? $isoCert->certificate_number
                                                : null;
                                        @endphp
                                        <div class="flex h-20 w-full items-center justify-center">
                                            <x-public.picture src="images/sertifikat/iso.png"
                                                              alt="Logo ISO 9001:2015"
                                                              :lazy="false"
                                                              picture-class="flex h-full items-center justify-center"
                                                              class="h-full w-auto object-contain transition duration-300 group-hover:scale-105" />
                                        </div>
                                        <p class="mt-3 text-xs font-extrabold text-ink">ISO 9001:2015</p>
                                        <p class="mt-0.5 break-words font-mono text-[10px] leading-snug text-ink-muted">{{ $isoNumber ? 'No. ' . $isoNumber : 'Standar manajemen mutu internasional' }}</p>
                                    </a>
                                </div>

                                {{-- Bottom Row: Combined Main NKV Logo (nkv.png) at Full Aspect Ratio --}}
                                <button type="button"
                                        @click="preview = { src: '{{ asset('images/sertifikat/nkv.png') }}', title: 'Logo NKV Utama (3 Fasilitas Terdaftar)', subtitle: 'RPH-U 3517150-023 · RPH-U 3517150-010 · CS-3517109-0004' }"
                                        class="group mt-3.5 block w-full cursor-pointer rounded-2xl border border-hairline bg-white p-3.5 text-center transition duration-200 hover:-translate-y-0.5 hover:border-verified/50 hover:shadow-md sm:p-4">
                                    <div class="flex w-full items-center justify-center py-1">
                                        <x-public.picture src="images/sertifikat/nkv.png"
                                                          alt="Logo NKV Bersama — Unit 1, Unit 2, dan Gudang Beku"
                                                          :lazy="false"
                                                          picture-class="flex w-full items-center justify-center"
                                                          class="h-14 w-auto max-w-full object-contain transition duration-300 group-hover:scale-[1.02] sm:h-20" />
                                    </div>
                                    <div class="mt-3 flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
                                        <span class="text-xs font-extrabold text-ink">Nomor Kontrol Veteriner (NKV)</span>
                                        <span class="inline-flex items-center gap-1 rounded-full bg-verified-soft px-2 py-0.5 font-mono text-[9px] font-bold uppercase tracking-wider text-verified">
                                            <i class="fa-solid fa-magnifying-glass-plus text-[8px]"></i>
                                            Perbesar
                                        </span>
                                    </div>
                                    <p class="mt-1 font-mono text-[10px] text-ink-muted">Unit 1 · Unit 2 · Gudang Beku</p>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Daftar Sertifikasi Resmi --}}
        <section id="daftar-sertifikasi" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="flex flex-col items-start justify-between gap-4 pb-8 md:flex-row md:items-end" data-aos="fade-up">
                <div>
                    <span class="puj-highlight-block text-xs uppercase tracking-wider">Dokumen Legalitas</span>
                    <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                        Sertifikasi &amp; Standar Mutu Aktif
                    </h2>
                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-muted">
                        Klik tombol salin pada nomor registrasi untuk memudahkan pengisian dokumen registrasi vendor atau audit internal Anda.
                    </p>
                </div>
                @if($certWaNumber !== '')
                    <a href="https://wa.me/{{ $certWaNumber }}?text={{ rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta dokumen audit sertifikasi lengkap.') }}"
                       target="_blank"
                       rel="noopener"
                       class="puj-action-pill">
                        <span class="puj-action-pill-icon !bg-verified !text-white"><i class="fa-brands fa-whatsapp"></i></span>
                        <span>Minta Dokumen Audit Lengkap</span>
                    </a>
                @else
                    <a href="{{ route('contact') }}" class="puj-action-pill">
                        <span class="puj-action-pill-icon"><i class="fa-solid fa-file-shield"></i></span>
                        <span>Minta Dokumen Audit Lengkap</span>
                    </a>
                @endif
            </div>

            <div class="grid gap-6 md:grid-cols-2">
                @foreach($certifications as $certification)
                    @php
                        $isNkvCard = \Illuminate\Support\Str::contains(strtolower($certification->title), 'nkv')
                            || \Illuminate\Support\Str::contains(strtolower((string) $certification->logo_path), 'nkv');
                        $isWide = $isNkvCard || ($loop->last && $loop->count % 2 === 1);
                    @endphp
                    <x-public.certification-card
                        :certification="$certification"
                        :delay="($loop->index % 2) * 80"
                        :wide="$isWide"
                        nkv-anchor="#unit-nkv" />
                @endforeach
            </div>
        </section>

        {{-- Dedicated 3-Unit NKV Showcase (nkv1, nkv2, nkv3) --}}
        <section id="unit-nkv" class="border-y border-hairline bg-stone-band">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
                <div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-end" data-aos="fade-up">
                    <div class="max-w-2xl">
                        <span class="puj-highlight-block text-xs uppercase tracking-wider">Nomor Kontrol Veteriner</span>
                        <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                            3 Fasilitas Terdaftar NKV di Jombang
                        </h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-ink-muted sm:text-base">
                            Masing-masing fasilitas produksi dan penyimpanan beku memiliki nomor registrasi serta logo NKV resmi terpisah guna memastikan ketertelusuran penuh dari hulu ke hilir.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2 text-[11px] font-semibold text-ink-muted">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-hairline bg-white px-3 py-1.5">
                            <span class="h-2 w-2 rounded-full bg-brand"></span>
                            RPH-U: Rumah Potong Hewan Unggas
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-hairline bg-white px-3 py-1.5">
                            <span class="h-2 w-2 rounded-full bg-cold"></span>
                            CS: Cold Storage
                        </span>
                    </div>
                </div>

                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach($nkvFacilities as $facility)
                        <article data-aos="fade-up"
                                 data-aos-delay="{{ $loop->index * 80 }}"
                                 x-data="{ copied: false }"
                                 class="group flex flex-col justify-between overflow-hidden rounded-3xl border border-hairline bg-surface p-6 shadow-[0_10px_28px_rgba(16,78,124,0.06)] transition duration-300 hover:-translate-y-1 hover:border-verified/60 hover:shadow-[0_18px_40px_rgba(16,78,124,0.12)]">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider ring-1 {{ $facility['badge_class'] }}">
                                        <i class="fa-solid {{ $facility['icon'] }} text-[9px]"></i>
                                        {{ $facility['category'] }}
                                    </span>
                                    <span class="inline-flex items-center gap-1 font-mono text-[10px] font-bold uppercase tracking-wider text-verified">
                                        <span class="h-1.5 w-1.5 rounded-full bg-verified"></span>
                                        Aktif
                                    </span>
                                </div>

                                {{-- Individual Crisp NKV Seal (nkv1 / nkv2 / nkv3) --}}
                                <button type="button"
                                        @click="preview = { src: {{ \Illuminate\Support\Js::from(asset($facility['logo'])) }}, title: {{ \Illuminate\Support\Js::from('NKV ' . $facility['unit'] . ' — ' . $facility['category_label']) }}, subtitle: {{ \Illuminate\Support\Js::from($facility['number']) }} }"
                                        class="relative mt-5 flex w-full cursor-pointer items-center justify-center rounded-2xl border border-hairline bg-gradient-to-b from-white to-canvas p-6 transition duration-300 group-hover:border-verified/35"
                                        aria-label="Perbesar logo NKV {{ $facility['unit'] }}">
                                    <x-public.picture :src="$facility['logo']"
                                                      :alt="'Logo NKV ' . $facility['unit'] . ' - ' . $facility['number']"
                                                      picture-class="flex items-center justify-center"
                                                      class="h-36 w-36 object-contain transition duration-300 group-hover:scale-105 sm:h-40 sm:w-40" />
                                    <span class="absolute bottom-2.5 right-2.5 flex h-7 w-7 items-center justify-center rounded-full bg-white text-ink-muted opacity-80 shadow-xs ring-1 ring-hairline transition group-hover:opacity-100 group-hover:text-brand">
                                        <i class="fa-solid fa-magnifying-glass-plus text-[11px]"></i>
                                    </span>
                                </button>

                                <div class="mt-5">
                                    <h3 class="text-lg font-extrabold tracking-tight text-ink">{{ $facility['unit'] }}</h3>
                                    <p class="mt-0.5 text-xs font-semibold text-brand">{{ $facility['category_label'] }}</p>

                                    <p class="mt-3 flex items-start gap-2 text-xs leading-relaxed text-ink-muted">
                                        <i class="fa-solid fa-location-dot mt-0.5 shrink-0 text-amber-brand"></i>
                                        <span>{{ $facility['address'] }}</span>
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-hairline bg-canvas px-3.5 py-2.5">
                                <span class="break-all font-mono text-xs font-extrabold tracking-tight text-ink tabular-nums">{{ $facility['number'] }}</span>
                                <button type="button"
                                        @click="const text = {{ \Illuminate\Support\Js::from($facility['number']) }}; if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text); } else { const el = document.createElement('textarea'); el.value = text; document.body.appendChild(el); el.select(); document.execCommand('copy'); document.body.removeChild(el); } copied = true; setTimeout(() => copied = false, 1800);"
                                        class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-hairline bg-white px-2.5 py-1 font-mono text-[10px] font-bold text-ink-muted transition hover:border-verified/60 hover:text-verified">
                                    <i class="fa-regular" :class="copied ? 'fa-circle-check text-verified' : 'fa-copy'"></i>
                                    <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Dedicated PB-UMKU: Registrasi Produk Hewan Section --}}
        <section id="registrasi-produk-hewan" class="border-b border-hairline bg-canvas">
            <div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
                <div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-end" data-aos="fade-up">
                    <div class="max-w-2xl">
                        <span class="puj-highlight-block text-xs uppercase tracking-wider">PERIZINAN BERUSAHA UNTUK MENUNJANG KEGIATAN USAHA</span>
                        <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                            Registrasi Produk Hewan (PB-UMKU)
                        </h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-ink-muted sm:text-base">
                            Perizinan Berusaha Untuk Menunjang Kegiatan Usaha resmi untuk registrasi produk hewan. Pindai atau klik kode QR untuk memperbesar pratinjau.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2 text-[11px] font-semibold text-ink-muted">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-hairline bg-white px-3 py-1.5">
                            <span class="h-2 w-2 rounded-full bg-[#A64595]"></span>
                            {{ count($rphRegistrations) }} Registrasi Aktif
                        </span>
                    </div>
                </div>

                <div class="mt-8 grid gap-6 lg:grid-cols-2">
                    @foreach($rphRegistrations as $item)
                        <article data-aos="fade-up"
                                 data-aos-delay="{{ $loop->index * 80 }}"
                                 class="group flex flex-col overflow-hidden rounded-3xl border border-hairline bg-surface p-6 shadow-[0_10px_28px_rgba(16,78,124,0.06)] transition duration-300 hover:-translate-y-1 hover:border-[#A64595]/50 hover:shadow-[0_18px_40px_rgba(16,78,124,0.12)] sm:p-7">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F7ECF5] px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-[#8A2F7A] ring-1 ring-[#8A2F7A]/20">
                                    <i class="fa-solid fa-qrcode text-[9px]"></i>
                                    {{ $item['category'] }}
                                </span>
                                <span class="inline-flex items-center gap-1 font-mono text-[10px] font-bold uppercase tracking-wider text-verified">
                                    <span class="h-1.5 w-1.5 rounded-full bg-verified"></span>
                                    Aktif
                                </span>
                            </div>

                            <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-start">
                                {{-- QR Code Preview Button --}}
                                <button type="button"
                                        @click="preview = { src: {{ \Illuminate\Support\Js::from(asset($item['logo'])) }}, title: {{ \Illuminate\Support\Js::from($item['title'] . ' — ' . $item['category']) }}, subtitle: {{ \Illuminate\Support\Js::from('PB-UMKU: ' . $item['pb_umku'] . ' · No. Registrasi: ' . $item['reg_number']) }} }"
                                        class="relative flex w-full shrink-0 cursor-pointer items-center justify-center rounded-2xl border border-hairline bg-white p-4 transition duration-300 group-hover:border-[#A64595]/40 sm:h-40 sm:w-40 sm:p-3"
                                        aria-label="Perbesar QR Registrasi Produk Hewan {{ $item['pb_umku'] }}">
                                    <x-public.picture :src="$item['logo']"
                                                      :alt="'QR Registrasi Produk Hewan PB-UMKU ' . $item['pb_umku'] . ' - ' . $item['reg_number']"
                                                      picture-class="flex items-center justify-center"
                                                      class="h-36 w-36 object-contain transition duration-300 group-hover:scale-105 sm:h-full sm:w-full" />
                                    <span class="absolute bottom-2 right-2 flex h-7 w-7 items-center justify-center rounded-full bg-white text-ink-muted opacity-85 shadow-xs ring-1 ring-hairline transition group-hover:opacity-100 group-hover:text-[#8A2F7A]">
                                        <i class="fa-solid fa-magnifying-glass-plus text-[11px]"></i>
                                    </span>
                                </button>

                                {{-- Official Details --}}
                                <div class="min-w-0 flex-1">
                                    <p class="font-mono text-[10px] font-bold uppercase tracking-[0.12em] text-brand">
                                        {{ $item['government'] }}
                                    </p>
                                    <h3 class="mt-1.5 text-lg font-extrabold leading-snug tracking-tight text-ink">
                                        {{ $item['title'] }}
                                    </h3>
                                    <p class="mt-1 text-xs font-semibold leading-relaxed text-ink-muted">
                                        {{ $item['category_label'] }}
                                    </p>

                                    <div class="mt-4 overflow-hidden rounded-xl border border-hairline bg-canvas">
                                        {{-- PB-UMKU Row --}}
                                        <div x-data="{ copied: false }" class="flex flex-wrap items-center justify-between gap-2 px-3.5 py-2.5">
                                            <div class="min-w-0">
                                                <span class="block font-mono text-[9px] font-semibold uppercase tracking-wider text-ink-muted">PB-UMKU</span>
                                                <span class="mt-0.5 block break-all font-mono text-xs font-extrabold tracking-tight text-ink tabular-nums">{{ $item['pb_umku'] }}</span>
                                            </div>
                                            <button type="button"
                                                    @click="const text = {{ \Illuminate\Support\Js::from($item['pb_umku']) }}; if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text); } else { const el = document.createElement('textarea'); el.value = text; document.body.appendChild(el); el.select(); document.execCommand('copy'); document.body.removeChild(el); } copied = true; setTimeout(() => copied = false, 1800);"
                                                    class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-hairline bg-white px-2.5 py-1 font-mono text-[10px] font-bold text-ink-muted transition hover:border-verified/60 hover:text-verified">
                                                <i class="fa-regular" :class="copied ? 'fa-circle-check text-verified' : 'fa-copy'"></i>
                                                <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
                                            </button>
                                        </div>

                                        {{-- Nomor Registrasi Row --}}
                                        <div x-data="{ copied: false }" class="flex flex-wrap items-center justify-between gap-2 border-t border-hairline px-3.5 py-2.5">
                                            <div class="min-w-0">
                                                <span class="block font-mono text-[9px] font-semibold uppercase tracking-wider text-ink-muted">No. Registrasi</span>
                                                <span class="mt-0.5 block break-all font-mono text-xs font-extrabold tracking-tight text-ink tabular-nums">{{ $item['reg_number'] }}</span>
                                            </div>
                                            <button type="button"
                                                    @click="const text = {{ \Illuminate\Support\Js::from($item['reg_number']) }}; if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(text); } else { const el = document.createElement('textarea'); el.value = text; document.body.appendChild(el); el.select(); document.execCommand('copy'); document.body.removeChild(el); } copied = true; setTimeout(() => copied = false, 1800);"
                                                    class="inline-flex shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-hairline bg-white px-2.5 py-1 font-mono text-[10px] font-bold text-ink-muted transition hover:border-verified/60 hover:text-verified">
                                                <i class="fa-regular" :class="copied ? 'fa-circle-check text-verified' : 'fa-copy'"></i>
                                                <span x-text="copied ? 'Tersalin' : 'Salin'">Salin</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Audit CTA --}}
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div data-aos="fade-up" class="flex flex-col gap-5 rounded-3xl border border-brand-bright/25 bg-surface p-6 shadow-[0_10px_28px_rgba(16,78,124,0.06)] sm:p-7 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
                    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-soft text-brand ring-1 ring-brand/15">
                        <i class="fa-solid fa-microscope text-lg"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-verified-soft px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-verified ring-1 ring-verified/15">
                                <i class="fa-regular fa-calendar-check text-[10px]"></i>
                                1 Bulan Sekali
                            </span>
                            <span class="inline-flex items-center rounded-full bg-brand-soft px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand ring-1 ring-brand/15">
                                Parameter SNI
                            </span>
                        </div>
                        <h3 class="mt-2.5 text-base font-extrabold tracking-tight text-ink sm:text-lg">
                            Pengujian Laboratorium Rutin
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm leading-relaxed text-ink-muted">
                            Laporan Hasil Uji Mikrobiologi, AI, dengan parameter sesuai SNI 1 bulan sekali.
                        </p>
                    </div>
                </div>
                <div class="shrink-0">
                    @if($certWaNumber !== '')
                        <a href="https://wa.me/{{ $certWaNumber }}?text={{ rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta salinan laporan hasil uji laboratorium rutin.') }}"
                           target="_blank"
                           rel="noopener"
                           class="puj-action-pill w-full justify-center sm:w-auto">
                            <span class="puj-action-pill-icon !bg-verified !text-white"><i class="fa-brands fa-whatsapp"></i></span>
                            <span>Minta Laporan Uji</span>
                        </a>
                    @else
                        <a href="{{ route('contact') }}"
                           class="puj-action-pill w-full justify-center sm:w-auto">
                            <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                            <span>Minta Laporan Uji</span>
                        </a>
                    @endif
                </div>
            </div>

            <div data-aos="fade-up" class="relative mt-6 overflow-hidden rounded-3xl border border-hairline bg-gradient-to-br from-brand-soft via-white to-stone-band p-7 shadow-[0_12px_32px_rgba(16,78,124,0.06)] sm:p-9">
                <div aria-hidden="true" class="puj-dot-grid puj-mask-fade-center pointer-events-none absolute inset-0 opacity-30"></div>
                <div class="relative grid items-center gap-6 lg:grid-cols-12">
                    <div class="lg:col-span-8">
                        <span class="puj-highlight-block text-xs uppercase tracking-wider">Verifikasi QAQC &amp; Audit Mitra</span>
                        <h2 class="mt-3 text-balance text-xl font-extrabold text-ink sm:text-2xl">
                            Butuh Kunjungan Audit Pabrik (Plant Visit) atau Dokumen CoA Batch?
                        </h2>
                        <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-muted">
                            Untuk kebutuhan registrasi vendor hotel, jaringan restoran, dan pabrik pengolahan pangan, tim QAQC kami siap menyediakan salinan dokumen resmi serta jadwal inspeksi fasilitas sesuai perjanjian.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 lg:col-span-4 lg:justify-end">
                        @if($certWaNumber !== '')
                            <a href="https://wa.me/{{ $certWaNumber }}?text={{ rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin menjadwalkan konsultasi QAQC / kunjungan audit pabrik (plant visit).') }}"
                               target="_blank"
                               rel="noopener"
                               class="inline-flex items-center gap-2.5 rounded-full bg-verified px-5 py-3.5 text-sm font-extrabold text-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-600">
                                <i class="fa-brands fa-whatsapp text-lg"></i>
                                <span>Jadwalkan via WhatsApp</span>
                            </a>
                        @else
                            <a href="{{ route('contact') }}" class="puj-action-pill puj-action-pill-solid !px-5 !py-3.5 !text-sm">
                                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                <span>Jadwalkan Konsultasi QAQC</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- NKV Logo Lightbox Preview Modal --}}
        <div x-show="preview !== null"
             x-cloak
             x-transition.opacity.duration.200ms
             role="dialog"
             aria-modal="true"
             :aria-label="preview?.title || 'Pratinjau logo sertifikat'"
             @click="preview = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-ink/75 p-4 backdrop-blur-sm">
            <div @click.stop
                 x-show="preview !== null"
                 x-transition:enter="transition duration-200 ease-out"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="w-full max-w-lg overflow-hidden rounded-3xl border border-white/60 bg-surface p-6 text-center shadow-2xl">
                <div class="flex items-start justify-between gap-4 text-left">
                    <div>
                        <h3 class="text-base font-extrabold text-ink" x-text="preview?.title"></h3>
                        <p class="mt-0.5 font-mono text-xs font-semibold text-verified" x-text="preview?.subtitle"></p>
                    </div>
                    <button type="button"
                            @click="preview = null"
                            aria-label="Tutup pratinjau"
                            class="flex h-8 w-8 shrink-0 cursor-pointer items-center justify-center rounded-full border border-hairline bg-canvas text-ink-muted transition hover:border-brand hover:text-brand">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="mt-5 flex items-center justify-center rounded-2xl border border-hairline bg-white p-6">
                    <img :src="preview?.src" :alt="preview?.title" class="max-h-72 w-auto max-w-full object-contain">
                </div>
            </div>
        </div>
    </div>

    <x-public.cta-band />
@endsection
