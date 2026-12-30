@extends('layouts.public')

@php
    $waContacts = \App\Models\Setting::contactLines($settings['contact_whatsapp_contacts'] ?? null);
    $salesContacts = \App\Models\Setting::contactLines($settings['contact_sales_contacts'] ?? null);
    $hasWaContacts = $waContacts !== [];
    $locations = \App\Models\Setting::addressLines($settings['contact_address'] ?? "Unit 1: Jln. Sumojoyo Prawiro no.11, Ngledok, Mojokrapak, Kec. Tembelang, Kabupaten Jombang, Jawa Timur 61452\nUnit 2: Jln. Mojokrapal 1A, Ngledok, Mojokrapak, Kec. Tembelang, Kabupaten Jombang, Jawa Timur 61452\nGudang Pabrik: Plosogeneng, Kec. Jombang, Kabupaten Jombang, Jawa Timur 61419");
    $contactHours = trim((string) ($settings['contact_hours'] ?? 'Senin – Sabtu, 07.00 – 16.00 WIB'));
    $waMessage = $preselectedProduct !== ''
        ? "Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin meminta penawaran untuk produk: {$preselectedProduct}."
        : 'Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin berkonsultasi mengenai harga, stok, dan pemesanan produk daging ayam.';
@endphp

@section('meta_title', $hasWaContacts ? 'Kontak & WhatsApp Customer Service — PT. Phalosari Unggul Jaya' : 'Kontak Resmi — PT. Phalosari Unggul Jaya')
@section('meta_description', $hasWaContacts ? 'Hubungi WhatsApp Customer Service PT. Phalosari Unggul Jaya untuk penawaran harga karkas, ayam parting, boneless, dan MDM.' : 'Hubungi PT. Phalosari Unggul Jaya untuk informasi produk karkas, ayam parting, boneless, dan MDM.')

@section('content')

    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#DFF1FC] via-[#D9F0FC] to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-40"></div>
            <div class="absolute -right-16 top-0 h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" data-aos="fade-up">
            <div class="flex items-center gap-2.5">
                <span class="puj-highlight-block text-xl sm:text-2xl">Kontak Resmi</span>
            </div>
            <h1 class="mt-4 max-w-3xl text-balance text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                Hubungi Customer Service &amp; Konsultasi Pasokan
            </h1>
            <p class="mt-3 max-w-2xl text-pretty text-base leading-relaxed text-ink-muted">
                Tanpa perlu mengisi formulir panjang. Langsung hubungi tim Customer Service kami untuk cek harga terbaru, stok produk, sampel, dan jadwal pengiriman rantai dingin.
            </p>
            <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-muted">
                <span class="inline-flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-verified-soft text-[9px] text-verified"><i class="fa-solid fa-check"></i></span>Tanpa formulir ribet</span>
                <span class="inline-flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-verified-soft text-[9px] text-verified"><i class="fa-solid fa-check"></i></span>Respons cepat jam kerja</span>
                <span class="inline-flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-verified-soft text-[9px] text-verified"><i class="fa-solid fa-check"></i></span>Konsultasi gratis</span>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" id="hubungi-cs">
        <div class="grid gap-10 lg:grid-cols-12">
            {{-- Left Column: WhatsApp Customer Service & Kontak Sales --}}
            <div class="space-y-6 lg:col-span-7" data-aos="fade-up">
                @if($waContacts !== [])
                    <div class="rounded-3xl border border-hairline bg-surface p-6 shadow-[0_12px_34px_rgba(16,78,124,0.08)] sm:p-8">
                        <div class="border-b border-hairline pb-5">
                            <span class="puj-highlight-block text-[11px] uppercase tracking-wider">Customer Service</span>
                            <h2 class="mt-2 text-2xl font-extrabold text-ink">WhatsApp Customer Service</h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">
                                Klik tombol di bawah untuk langsung terhubung ke tim kami. Cukup sebutkan jenis produk, perkiraan kebutuhan, dan kota tujuan pengiriman.
                            </p>
                        </div>

                        @if($preselectedProduct !== '')
                            <div class="mt-5 flex items-center gap-3 rounded-2xl border border-brand-bright/30 bg-brand-soft px-4 py-3 text-sm text-ink">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-brand text-xs text-white">
                                    <i class="fa-solid fa-box-open"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-brand">Produk Dipilih</p>
                                    <p class="truncate font-extrabold text-ink">{{ $preselectedProduct }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="mt-6 space-y-3.5">
                            @foreach($waContacts as $index => $contact)
                                @php
                                    $waHref = 'https://wa.me/'.$contact['digits'].'?text='.rawurlencode($waMessage);
                                @endphp
                                @if($index === 0)
                                    <a href="{{ $waHref }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="group flex flex-col gap-4 rounded-2xl bg-verified p-5 text-white shadow-[0_10px_28px_rgba(16,185,129,0.28)] transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-600 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/20 text-3xl text-white backdrop-blur-xs">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold text-emerald-50">{{ $contact['label'] }}</p>
                                                <p class="font-mono text-lg font-extrabold tracking-tight text-white sm:text-xl">+{{ $contact['phone'] }}</p>
                                            </div>
                                        </div>
                                        <span class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-extrabold text-verified transition group-hover:bg-emerald-50">
                                            <span>Chat Sekarang</span>
                                            <i class="fa-solid fa-arrow-right text-xs transition-transform duration-200 group-hover:translate-x-0.5"></i>
                                        </span>
                                    </a>
                                @else
                                    <a href="{{ $waHref }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="group flex items-center justify-between gap-4 rounded-2xl border border-hairline bg-canvas p-4 transition duration-200 hover:-translate-y-0.5 hover:border-verified hover:bg-verified-soft/40">
                                        <div class="flex items-center gap-3.5 min-w-0">
                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-verified text-xl text-white">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-xs font-semibold text-ink-muted">{{ $contact['label'] }}</p>
                                                <p class="font-mono text-sm font-extrabold tracking-tight text-ink sm:text-base">+{{ $contact['phone'] }}</p>
                                            </div>
                                        </div>
                                        <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-verified-soft px-3.5 py-1.5 text-xs font-bold text-verified transition group-hover:bg-verified group-hover:text-white">
                                            <span>Chat</span>
                                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                                        </span>
                                    </a>
                                @endif
                            @endforeach
                        </div>

                        <div class="mt-7 rounded-2xl border border-hairline bg-canvas p-5">
                            <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-brand">Cara Mudah Minta Penawaran</p>
                            <ol class="mt-3.5 grid gap-3 sm:grid-cols-3">
                                <li class="flex items-start gap-2.5 sm:flex-col sm:gap-2">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand text-[11px] font-bold text-white">1</span>
                                    <p class="text-xs leading-relaxed text-ink-muted"><strong class="text-ink">Klik tombol WhatsApp</strong> untuk membuka ruang chat resmi kami.</p>
                                </li>
                                <li class="flex items-start gap-2.5 sm:flex-col sm:gap-2">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand text-[11px] font-bold text-white">2</span>
                                    <p class="text-xs leading-relaxed text-ink-muted"><strong class="text-ink">Sampaikan kebutuhan</strong> seperti produk, estimasi tonase, dan kota tujuan.</p>
                                </li>
                                <li class="flex items-start gap-2.5 sm:flex-col sm:gap-2">
                                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand text-[11px] font-bold text-white">3</span>
                                    <p class="text-xs leading-relaxed text-ink-muted"><strong class="text-ink">Terima penawaran</strong> harga, opsi sampel, dan jadwal kirim.</p>
                                </li>
                            </ol>
                        </div>

                        @if($contactHours !== '')
                            <p class="mt-5 flex items-center gap-2 text-xs text-ink-muted">
                                <i class="fa-regular fa-clock text-brand"></i>
                                <span>Jam layanan: <strong class="text-ink">{{ $contactHours }}</strong></span>
                            </p>
                        @endif
                    </div>
                @else
                    <div class="rounded-3xl border border-hairline bg-surface p-6 shadow-[0_12px_34px_rgba(16,78,124,0.08)] sm:p-8">
                        <div class="border-b border-hairline pb-5">
                            <span class="puj-highlight-block text-[11px] uppercase tracking-wider">Hubungi Kami</span>
                            <h2 class="mt-2 text-2xl font-extrabold text-ink">Layanan Pelanggan</h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">
                                Untuk pertanyaan harga, ketersediaan produk, dan kemitraan pasokan, silakan hubungi tim kami melalui kontak resmi yang tersedia.
                            </p>
                        </div>

                        @if($preselectedProduct !== '')
                            <div class="mt-5 flex items-center gap-3 rounded-2xl border border-brand-bright/30 bg-brand-soft px-4 py-3 text-sm text-ink">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-brand text-xs text-white">
                                    <i class="fa-solid fa-box-open"></i>
                                </span>
                                <div class="min-w-0">
                                    <p class="font-mono text-[10px] font-bold uppercase tracking-wider text-brand">Produk Dipilih</p>
                                    <p class="truncate font-extrabold text-ink">{{ $preselectedProduct }}</p>
                                </div>
                            </div>
                        @endif

                        @if(filled($settings['contact_email'] ?? null))
                            <a href="mailto:{{ $settings['contact_email'] }}?subject={{ rawurlencode($preselectedProduct !== '' ? 'Permintaan Penawaran: '.$preselectedProduct : 'Permintaan Penawaran Produk') }}"
                               class="mt-6 flex items-center justify-between gap-4 rounded-2xl bg-brand p-5 text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-brand-dark">
                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-white/15 text-xl text-white">
                                        <i class="fa-regular fa-envelope"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-sky-100">Email Resmi</p>
                                        <p class="truncate text-base font-extrabold text-white">{{ $settings['contact_email'] }}</p>
                                    </div>
                                </div>
                                <i class="fa-solid fa-arrow-right shrink-0"></i>
                            </a>
                        @endif

                        @if($contactHours !== '')
                            <p class="mt-5 flex items-center gap-2 text-xs text-ink-muted">
                                <i class="fa-regular fa-clock text-brand"></i>
                                <span>Jam layanan: <strong class="text-ink">{{ $contactHours }}</strong></span>
                            </p>
                        @endif
                    </div>
                @endif

                @if($salesContacts !== [])
                    <div class="rounded-3xl border border-hairline bg-surface p-6 shadow-[0_12px_34px_rgba(16,78,124,0.08)] sm:p-8" id="kontak-sales">
                        <div class="border-b border-hairline pb-5">
                            <span class="puj-highlight-block text-[11px] uppercase tracking-wider">Tim Sales</span>
                            <h2 class="mt-2 text-2xl font-extrabold text-ink">Kontak Sales</h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">
                                Hubungi tim Sales kami sesuai wilayah Anda untuk diskusi harga, jadwal pengiriman, maupun kerja sama pasokan rutin.
                            </p>
                        </div>

                        <div class="mt-6 grid gap-3.5 sm:grid-cols-2">
                            @foreach($salesContacts as $sales)
                                @php
                                    $parts = array_map('trim', explode(' - ', $sales['label'], 2));
                                    $salesName = $parts[0] !== '' ? $parts[0] : $sales['label'];
                                    $salesArea = $parts[1] ?? null;
                                    $salesMessage = $preselectedProduct !== ''
                                        ? "Halo {$salesName} (Sales PT. Phalosari Unggul Jaya), saya ingin meminta penawaran untuk produk: {$preselectedProduct}."
                                        : "Halo {$salesName} (Sales PT. Phalosari Unggul Jaya), saya ingin berkonsultasi mengenai harga, stok, dan pemesanan produk daging ayam.";
                                    $salesHref = 'https://wa.me/'.$sales['digits'].'?text='.rawurlencode($salesMessage);
                                @endphp
                                <a href="{{ $salesHref }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="group flex flex-col justify-between gap-3 rounded-2xl border border-hairline bg-canvas p-4 transition duration-200 hover:-translate-y-0.5 hover:border-verified hover:bg-verified-soft/40">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-verified text-xl text-white">
                                                <i class="fa-brands fa-whatsapp"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-extrabold text-ink">{{ $salesName }}</p>
                                                <p class="font-mono text-xs font-bold tracking-tight text-ink-muted">+{{ $sales['phone'] }}</p>
                                            </div>
                                        </div>
                                        @if($salesArea)
                                            <span class="shrink-0 rounded-full bg-brand-soft px-2.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">{{ $salesArea }}</span>
                                        @endif
                                    </div>
                                    <div class="flex items-center justify-between border-t border-hairline/70 pt-2.5 text-xs font-bold text-verified">
                                        <span>Chat via WhatsApp</span>
                                        <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-0.5"></i>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right Column: Official Email, Locations & Map --}}
            <div class="space-y-6 lg:col-span-5" data-aos="fade-up" data-aos-delay="90">
                <div class="rounded-3xl border border-hairline bg-gradient-to-b from-[#DFF1FC] to-stone-band p-6 shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <span class="puj-highlight-block text-lg">Informasi &amp; Lokasi</span>
                    </div>

                    <div class="mt-5 space-y-3">
                        @if(filled($settings['contact_email'] ?? null))
                            <a href="mailto:{{ $settings['contact_email'] }}" class="puj-glass-pill flex items-center gap-3.5 p-3.5 transition duration-200 hover:-translate-y-0.5 hover:border-brand-bright">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand text-lg text-white">
                                    <i class="fa-regular fa-envelope"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[11px] font-semibold text-ink-muted">Email Penawaran Resmi</p>
                                    <p class="truncate text-sm font-extrabold text-ink">{{ $settings['contact_email'] }}</p>
                                </div>
                            </a>
                        @endif

                        <div class="puj-glass-pill p-4">
                            <div class="flex items-start gap-3.5">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-amber-brand text-lg text-white">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[11px] font-semibold text-ink-muted">Lokasi Pabrik, Unit &amp; Gudang</p>
                                    <div class="mt-2 divide-y divide-hairline/80">
                                        @foreach($locations as $location)
                                            <div class="py-2 first:pt-0 last:pb-0">
                                                @if($location['label'])
                                                    <span class="inline-flex items-center rounded-md bg-brand-soft px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider text-brand">{{ $location['label'] }}</span>
                                                @endif
                                                <p class="mt-1 text-xs font-semibold leading-relaxed text-ink">{{ $location['address'] }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Interactive Map Embed --}}
                <div class="overflow-hidden rounded-3xl border border-hairline bg-surface shadow-xs">
                    <div class="flex items-center justify-between gap-2 border-b border-hairline px-5 py-3.5">
                        <h3 class="font-mono text-xs font-extrabold uppercase tracking-wider text-ink">Peta Lokasi Pabrik</h3>
                        <span class="inline-flex items-center gap-1.5 font-mono text-[10px] font-semibold uppercase tracking-wider text-ink-muted">
                            <i class="fa-solid fa-location-dot text-crimson"></i>Jombang, Jatim
                        </span>
                    </div>
                    <iframe src="{{ $settings['maps_embed_url'] ?? 'https://www.google.com/maps?q=PT.%20Phalosari%20Unggul%20Jaya%2C%20Ngledok%2C%20Mojokrapak%2C%20Tembelang%2C%20Jombang&z=14&output=embed' }}"
                            title="Peta Lokasi Pabrik PT. Phalosari Unggul Jaya di Google Maps"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen
                            class="h-80 w-full border-0"></iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
