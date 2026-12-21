@extends('layouts.public')

@section('meta_title', 'Kontak & Permintaan Penawaran B2B — PT. Phalosari Unggul Jaya')
@section('meta_description', 'Hubungi tim Sales B2B PT. Phalosari Unggul Jaya atau ajukan permintaan penawaran harga karkas, ayam parting, boneless, dan MDM untuk usaha Anda.')

@section('content')
    @php
        $waNumber = preg_replace('/\D+/', '', $settings['contact_whatsapp'] ?? '628588888888') ?: '628588888888';
        $waContacts = \App\Models\Setting::contactLines($settings['contact_whatsapp_contacts'] ?? null);
        if ($waContacts === []) {
            $waContacts = [['label' => 'WhatsApp Customer Service B2B', 'phone' => $waNumber, 'digits' => $waNumber]];
        }
        $selectedProducts = old('interested_products', $preselectedProduct !== '' ? [$preselectedProduct] : []);
        $locations = \App\Models\Setting::addressLines($settings['contact_address'] ?? "Unit 1: Ngledok, Mojokrapak, Kec. Tembelang, Kabupaten Jombang, Jawa Timur 61452\nUnit 2: Jln. Mojokrapal 1A, Ngledok, Mojokrapak, Kec. Tembelang, Kabupaten Jombang, Jawa Timur 61452\nGudang Pabrik: Plosogeneng, Kec. Jombang, Kabupaten Jombang, Jawa Timur 61419");
    @endphp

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
                Ajukan Permintaan Penawaran &amp; Konsultasi Pasokan
            </h1>
            <p class="mt-3 max-w-2xl text-pretty text-base leading-relaxed text-ink-muted">
                Isi formulir spesifikasi kebutuhan di bawah ini. Tim Sales B2B kami akan mengirimkan penawaran harga kontrak dan informasi jadwal pengiriman rantai dingin dalam 1×24 jam hari kerja.
            </p>
            <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 font-mono text-[11px] font-semibold uppercase tracking-wider text-ink-muted">
                <span class="inline-flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-verified-soft text-[9px] text-verified"><i class="fa-solid fa-check"></i></span>Tanpa biaya konsultasi</span>
                <span class="inline-flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-verified-soft text-[9px] text-verified"><i class="fa-solid fa-check"></i></span>Respons 1×24 jam</span>
                <span class="inline-flex items-center gap-2"><span class="flex h-5 w-5 items-center justify-center rounded-full bg-verified-soft text-[9px] text-verified"><i class="fa-solid fa-check"></i></span>Data terlindungi UU PDP</span>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8" id="form-penawaran">
        <div class="grid gap-10 lg:grid-cols-12">
            {{-- Left Column: Form Permintaan Penawaran (PRD 5.2) --}}
            <div class="lg:col-span-7" data-aos="fade-up">
                <div class="rounded-3xl border border-hairline bg-surface p-6 shadow-[0_12px_34px_rgba(16,78,124,0.08)] sm:p-8">
                    <div class="border-b border-hairline pb-5">
                        <span class="puj-highlight-block text-[11px] uppercase tracking-wider">Formulir Resmi RFQ</span>
                        <h2 class="mt-2 text-2xl font-extrabold text-ink">Formulir Permintaan Penawaran</h2>
                        <p class="mt-1.5 text-xs text-ink-muted">Kolom bertanda <span class="font-bold text-crimson">*</span> wajib diisi agar tim sales dapat menyiapkan penawaran akurat.</p>
                    </div>

                    @if(session('quote_success'))
                        @php $qs = session('quote_success'); @endphp
                        <div class="puj-alert-success mt-6">
                            <div class="flex items-center gap-2 font-bold text-verified">
                                <i class="fa-solid fa-circle-check text-lg"></i>
                                <span>Permintaan Penawaran Berhasil Dikirim</span>
                            </div>
                            <p class="mt-2 leading-relaxed">
                                Terima kasih Bapak/Ibu <strong>{{ $qs['name'] }}</strong> ({{ $qs['company'] }}). Permintaan Anda tercatat dengan kode referensi:
                                <span class="rounded-full bg-white px-2.5 py-0.5 font-mono font-bold text-brand">{{ $qs['reference_code'] }}</span>
                            </p>
                            <p class="mt-2 text-xs text-ink-muted">
                                Email konfirmasi telah dikirim ke alamat Anda. Untuk percepatan diskusi sampel atau jadwal kirim, Anda juga dapat meneruskan kode RFQ ke WhatsApp Sales kami:
                            </p>
                            <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode("Halo Sales PT. Phalosari Unggul Jaya, saya baru mengirim permintaan penawaran {$qs['reference_code']} untuk {$qs['company']} ({$qs['products']}, estimasi {$qs['volume']}, tujuan {$qs['city']}).") }}"
                               target="_blank"
                               rel="noopener"
                               class="mt-3 inline-flex items-center gap-2 rounded-full bg-verified px-4 py-2 text-xs font-bold text-white transition hover:bg-emerald-600">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span>Teruskan ke WhatsApp Sales</span>
                            </a>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="puj-alert-error mt-6">
                            <p class="flex items-center gap-2 font-bold"><i class="fa-solid fa-circle-exclamation"></i> Mohon lengkapi data berikut:</p>
                            <ul class="mt-1.5 list-disc space-y-1 pl-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('quotes.store') }}" class="mt-6 space-y-7">
                        @csrf
                        <div class="hidden" aria-hidden="true">
                            <label for="website">Website</label>
                            <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        {{-- Step 1 --}}
                        <div>
                            <p class="flex items-center gap-2.5 text-sm font-extrabold text-ink">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand text-[11px] font-bold text-white">1</span>
                                Informasi Perusahaan
                            </p>
                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="name" class="puj-label">Nama Lengkap PIC <span class="text-crimson">*</span></label>
                                    <input id="name" name="name" type="text" required value="{{ old('name') }}" placeholder="cth: Budi Santoso" class="puj-input mt-1.5">
                                </div>
                                <div>
                                    <label for="company" class="puj-label">Nama Perusahaan / Usaha <span class="text-crimson">*</span></label>
                                    <input id="company" name="company" type="text" required value="{{ old('company') }}" placeholder="cth: CV Boga Nusantara" class="puj-input mt-1.5">
                                </div>
                                <div>
                                    <label for="business_type" class="puj-label">Jenis Usaha <span class="text-crimson">*</span></label>
                                    <select id="business_type" name="business_type" required class="puj-input mt-1.5">
                                        <option value="">-- Pilih Jenis Usaha --</option>
                                        @foreach($businessTypes as $val => $label)
                                            <option value="{{ $val }}" @selected(old('business_type') === $val)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="destination_city" class="puj-label">Kota Tujuan Pengiriman <span class="text-crimson">*</span></label>
                                    <input id="destination_city" name="destination_city" type="text" required value="{{ old('destination_city') }}" placeholder="cth: Surabaya / Jakarta" class="puj-input mt-1.5">
                                </div>
                            </div>
                        </div>

                        {{-- Step 2 --}}
                        <div class="border-t border-hairline pt-6">
                            <p class="flex items-center gap-2.5 text-sm font-extrabold text-ink">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand text-[11px] font-bold text-white">2</span>
                                Kontak &amp; Estimasi Volume
                            </p>
                            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="email" class="puj-label">Email Bisnis <span class="text-crimson">*</span></label>
                                    <input id="email" name="email" type="email" required value="{{ old('email') }}" placeholder="purchasing@perusahaan.co.id" class="puj-input mt-1.5">
                                </div>
                                <div>
                                    <label for="whatsapp" class="puj-label">Nomor WhatsApp Aktif <span class="text-crimson">*</span></label>
                                    <input id="whatsapp" name="whatsapp" type="text" required value="{{ old('whatsapp') }}" placeholder="081234567890" class="puj-input mt-1.5">
                                </div>
                                <div class="sm:col-span-2">
                                    <label for="monthly_volume" class="puj-label">Perkiraan Volume Kebutuhan per Bulan <span class="text-crimson">*</span></label>
                                    <select id="monthly_volume" name="monthly_volume" required class="puj-input mt-1.5">
                                        <option value="">-- Pilih Estimasi Volume --</option>
                                        @foreach(['100 – 500 kg / bulan', '500 kg – 1 Ton / bulan', '1 – 3 Ton / bulan', '3 – 10 Ton / bulan', '> 10 Ton / bulan'] as $vol)
                                            <option value="{{ $vol }}" @selected(old('monthly_volume') === $vol)>{{ $vol }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Step 3 --}}
                        <div class="border-t border-hairline pt-6">
                            <p class="flex items-center gap-2.5 text-sm font-extrabold text-ink">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand text-[11px] font-bold text-white">3</span>
                                Kebutuhan Produk &amp; Catatan
                            </p>
                            <div class="mt-4">
                                <span class="puj-label">Produk yang Diminati <span class="font-semibold text-ink-muted">(bisa pilih lebih dari satu)</span> <span class="text-crimson">*</span></span>
                                <div class="mt-2.5 grid max-h-96 gap-1.5 overflow-y-auto rounded-2xl border border-hairline bg-canvas p-2.5 sm:grid-cols-2">
                                    @foreach($products as $product)
                                        <label class="puj-check-card">
                                            <input type="checkbox"
                                                   name="interested_products[]"
                                                   value="{{ $product->name }}"
                                                   @checked(in_array($product->name, $selectedProducts, true))
                                                   class="puj-checkbox">
                                            <span class="min-w-0">
                                                <strong class="block text-xs font-bold leading-snug text-ink">{{ $product->name }}</strong>
                                                <span class="mt-0.5 block font-mono text-[10px] text-ink-muted">{{ collect([$product->category?->name, $product->weight_per_pcs])->filter()->implode(' · ') }}</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-4">
                                <label for="notes" class="puj-label">Catatan Spesifikasi / Jadwal Kirim</label>
                                <textarea id="notes" name="notes" rows="3" placeholder="cth: Butuh kondisi chilled untuk kirim setiap Senin & Kamis pagi, atau butuh uji sampel..." class="puj-input puj-textarea mt-1.5">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <label class="flex items-start gap-2.5 text-xs leading-relaxed text-ink-muted">
                            <input type="checkbox" name="privacy_agreed" value="1" required @checked(old('privacy_agreed')) class="puj-checkbox">
                            <span>Saya menyetujui penyimpanan dan pemrosesan data kontak perusahaan saya untuk keperluan penawaran bisnis sesuai <a href="{{ route('privacy') }}" target="_blank" class="font-bold text-brand underline underline-offset-2">Kebijakan Privasi (UU PDP)</a>.</span>
                        </label>

                        <div class="border-t border-hairline pt-5">
                            <button type="submit" class="puj-btn puj-btn-primary w-full !py-3.5">
                                <span>Kirim Permintaan Penawaran</span>
                                <i class="fa-solid fa-paper-plane text-xs"></i>
                            </button>
                            <p class="mt-3 text-center text-[11px] text-ink-muted">
                                <i class="fa-solid fa-lock mr-1 text-brand"></i>
                                Data Anda hanya digunakan untuk keperluan penawaran B2B resmi.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Right Column: PIN POST Frosted Pill Contact Cards & Map --}}
            <div class="space-y-6 lg:col-span-5" data-aos="fade-up" data-aos-delay="90">
                <div class="rounded-3xl border border-hairline bg-gradient-to-b from-[#DFF1FC] to-stone-band p-6 shadow-xs">
                    <div class="flex items-center gap-2.5">
                        <span class="puj-highlight-block text-lg">Kontak Resmi</span>
                    </div>

                    <div class="mt-5 space-y-3">
                        @foreach($waContacts as $contact)
                            <a href="https://wa.me/{{ $contact['digits'] }}" target="_blank" rel="noopener" class="puj-glass-pill flex items-center gap-3.5 p-3.5 transition duration-200 hover:-translate-y-0.5 hover:border-verified">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-verified text-xl text-white">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="text-[11px] font-semibold text-ink-muted">{{ $contact['label'] }}</p>
                                    <p class="font-mono text-sm font-extrabold tracking-tight text-ink sm:text-base">+{{ $contact['phone'] }}</p>
                                </div>
                            </a>
                        @endforeach

                        <a href="mailto:{{ $settings['contact_email'] ?? 'sales@phalosari.co.id' }}" class="puj-glass-pill flex items-center gap-3.5 p-3.5 transition duration-200 hover:-translate-y-0.5 hover:border-brand-bright">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand text-lg text-white">
                                <i class="fa-regular fa-envelope"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold text-ink-muted">Email Penawaran Resmi</p>
                                <p class="truncate text-sm font-extrabold text-ink">{{ $settings['contact_email'] ?? 'sales@phalosari.co.id' }}</p>
                            </div>
                        </a>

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

                        <div class="puj-glass-pill flex items-start gap-3.5 p-3.5">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-crimson text-lg text-white">
                                <i class="fa-regular fa-clock"></i>
                            </div>
                            <div>
                                <p class="text-[11px] font-semibold text-ink-muted">Telepon &amp; Jam Operasional</p>
                                <p class="font-mono text-xs font-bold text-ink">{{ $settings['contact_phone'] ?? '(0321) 884-2100' }}</p>
                                <p class="mt-0.5 text-xs text-ink-muted">{{ $settings['contact_hours'] ?? 'Senin - Sabtu, 07.00 - 16.00 WIB' }}</p>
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
