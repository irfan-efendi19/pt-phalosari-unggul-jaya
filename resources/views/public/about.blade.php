@extends('layouts.public')

@section('meta_title', 'Tentang Kami — Profil & Fasilitas RPA | PT. Phalosari Unggul Jaya')
@section('meta_description', 'Mengenal PT. Phalosari Unggul Jaya: profil perusahaan, visi misi, fasilitas Rumah Potong Ayam modern, dan alur proses rantai dingin berstandar ISO 9001:2015 & NKV.')

@section('content')
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#DFF1FC] via-[#D9F0FC] to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-40"></div>
            <div class="absolute -right-16 top-0 h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14" data-aos="fade-up">
            <div class="flex items-center gap-2.5">
                <span class="puj-highlight-block text-xs uppercase tracking-wider">Tentang Perusahaan</span>
            </div>
            <h1 class="mt-3 max-w-3xl text-balance text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                Mitra Rumah Potong Ayam Terintegrasi dengan Disiplin Rantai Dingin &amp; Jaminan Halal
            </h1>
            <p class="mt-4 max-w-3xl text-pretty text-base leading-relaxed text-ink-muted">
                PT. Phalosari Unggul Jaya berfokus pada penyediaan protein ayam broiler berkualitas industri untuk segmen B2B—mulai dari jaringan restoran cepat saji, katering korporasi, hotel, UMKM kuliner, distributor daerah, hingga pabrik pengolahan sosis dan nugget.
            </p>
        </div>
    </section>

    {{-- Profil & Fasilitas Split --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            <div class="space-y-5 lg:col-span-6" data-aos="fade-up">
                <span class="font-mono text-[11px] font-bold uppercase tracking-[0.16em] text-brand">Profil Perusahaan</span>
                <h2 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Profil &amp; Komitmen Pasokan</h2>
                <p class="text-sm leading-relaxed text-ink-muted sm:text-base">
                    Dalam industri kuliner dan manufaktur pangan, fluktuasi ukuran potongan, kontaminasi silang, dan rantai dingin yang terputus langsung berdampak pada rendemen dan biaya produksi mitra. Karena itu kami merancang fasilitas RPA berbasis alur satu arah (<em>one-way flow</em>) yang memisahkan zona kotor (penerimaan dan pencabutan bulu) dari zona bersih (eviserasi, pendinginan, pemotongan, dan pengemasan).
                </p>
                <p class="text-sm leading-relaxed text-ink-muted sm:text-base">
                    Didukung oleh tim Juru Sembelih Halal (JULEHA) tersertifikasi, dokter hewan pengawas NKV, serta analis laboratorium QAQC internal, setiap pengiriman dilengkapi kejelasan batch produksi dan standar suhu terverifikasi.
                </p>

                <div class="grid grid-cols-3 gap-3 rounded-2xl border border-hairline bg-surface p-4 shadow-xs sm:gap-4 sm:p-5">
                    <div>
                        <p class="font-mono text-2xl font-extrabold text-brand">{{ $categoriesCount }}</p>
                        <p class="mt-1 text-[11px] leading-snug text-ink-muted sm:text-xs">Lini Kategori Produk</p>
                    </div>
                    <div>
                        <p class="font-mono text-2xl font-extrabold text-amber-deep">{{ $certificationsCount }}</p>
                        <p class="mt-1 text-[11px] leading-snug text-ink-muted sm:text-xs">Sertifikasi Aktif</p>
                    </div>
                    <div>
                        <p class="font-mono text-2xl font-extrabold text-verified">100%</p>
                        <p class="mt-1 text-[11px] leading-snug text-ink-muted sm:text-xs">Halal &amp; Traceable</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:col-span-6" data-aos="fade-up" data-aos-delay="100">
                <div class="flex flex-col overflow-hidden rounded-2xl border border-hairline bg-surface shadow-[0_8px_24px_rgba(16,78,124,0.07)] transition duration-300 hover:-translate-y-0.5 hover:border-brand-bright hover:shadow-[0_14px_32px_rgba(16,78,124,0.12)]">
                    <div class="relative min-h-52 flex-1 overflow-hidden bg-stone-band">
                        <x-public.picture src="images/logo/pack.png" alt="Ruang proses &amp; packing berpendingin PT. Phalosari Unggul Jaya" class="absolute inset-0 h-full w-full object-cover transition duration-700 hover:scale-105" />
                        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand shadow-xs">Ruang Proses</span>
                    </div>
                    <div class="p-4 text-xs">
                        <p class="flex items-center gap-2 font-bold text-ink">
                            <i class="fa-solid fa-temperature-half text-brand"></i>
                            Ruang Proses &amp; Packing Berpendingin
                        </p>
                        <p class="mt-1 leading-relaxed text-ink-muted">Suhu ruangan dijaga maksimal 8–10°C dengan APD lengkap.</p>
                    </div>
                </div>
                <div class="flex flex-col overflow-hidden rounded-2xl border border-hairline bg-surface shadow-[0_8px_24px_rgba(16,78,124,0.07)] transition duration-300 hover:-translate-y-0.5 hover:border-brand-bright hover:shadow-[0_14px_32px_rgba(16,78,124,0.12)]">
                    <div class="relative min-h-52 flex-1 overflow-hidden bg-stone-band">
                        <x-public.picture src="images/facilities/gudang.png" alt="Gudang cold storage ±1.000 ton PT. Phalosari Unggul Jaya" class="absolute inset-0 h-full w-full object-cover transition duration-700 hover:scale-105" />
                        <span class="absolute left-3 top-3 rounded-full bg-white/95 px-2.5 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-brand shadow-xs">Cold Storage</span>
                    </div>
                    <div class="p-4 text-xs">
                        <p class="flex items-center gap-2 font-bold text-ink">
                            <i class="fa-regular fa-snowflake text-brand"></i>
                            Air Blast Freezer (ABF) &amp; Gudang Cold Storage
                        </p>
                        <p class="mt-1 leading-relaxed text-ink-muted">Pembekuan cepat ABF &amp; penyimpanan beku berkapasitas ±1.000 ton.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi & Misi --}}
    <section class="border-y border-hairline bg-stone-band">
        <div class="mx-auto grid max-w-7xl gap-6 px-4 py-14 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div data-aos="fade-up" class="relative overflow-hidden rounded-2xl border border-hairline bg-surface p-7 shadow-xs sm:p-8">
                <i aria-hidden="true" class="fa-solid fa-quote-left pointer-events-none absolute right-6 top-6 text-4xl text-brand-soft"></i>
                <span class="puj-highlight-block text-xs uppercase tracking-wider">Visi Perusahaan</span>
                <h2 class="relative mt-4 font-serif text-2xl italic leading-snug text-ink sm:text-3xl">
                    “Menjadi perusahaan terdepan dalam penyediaan bahan makanan yang ASUH (Aman, Sehat, Utuh, dan Halal) dan bermutu tinggi.”
                </h2>
            </div>

            <div data-aos="fade-up" data-aos-delay="100" class="rounded-2xl border border-hairline bg-surface p-7 shadow-xs sm:p-8">
                <span class="puj-highlight-block text-xs uppercase tracking-wider">Misi Operasional</span>
                <ul class="mt-5 space-y-3.5 text-sm leading-relaxed text-ink-muted">
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand font-mono text-[11px] font-bold text-white">01</span>
                        <span>Mengelola peternakan closed house sendiri untuk menjaga mutu ayam dari hulu.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-brand font-mono text-[11px] font-bold text-white">02</span>
                        <span>Memproses ayam secara higienis di RPA bersertifikat Halal dan ber-NKV.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-verified font-mono text-[11px] font-bold text-white">03</span>
                        <span>Menjaga pasokan dan rantai dingin melalui cold storage dan ABF.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-crimson font-mono text-[11px] font-bold text-white">04</span>
                        <span>Melayani pelanggan dengan produk yang konsisten dan tepat waktu.</span>
                    </li>
                </ul>
            </div>
        </div>
    </section>

    {{-- Fasilitas Produksi Lengkap (PRD.md 01-08) --}}
    <section id="fasilitas-produksi" class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-end" data-aos="fade-up">
            <div class="max-w-2xl">
                <div class="flex items-center gap-2.5">
                    <span class="puj-highlight-block text-xs uppercase tracking-wider">Fasilitas Produksi RPA</span>
                </div>
                <h2 class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                    {{ $facilities['title'] ?? 'Fasilitas RPA PT. Phalosari Unggul Jaya' }}
                </h2>
                <p class="mt-2.5 text-sm leading-relaxed text-ink-muted sm:text-base">
                    {{ $facilities['subtitle'] ?? 'Fasilitas lengkap dari pemotongan hingga penyimpanan beku, dalam satu lokasi.' }}
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5 text-xs">
                <span class="rounded-full border border-hairline bg-surface px-3.5 py-2 font-mono font-bold text-brand shadow-xs">±35.000 Ekor/Hari</span>
                <span class="rounded-full border border-hairline bg-surface px-3.5 py-2 font-mono font-bold text-verified shadow-xs">Cold Storage ±1.000 Ton</span>
            </div>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach(($facilities['items'] ?? []) as $facility)
                <x-public.facility-card :facility="$facility" :delay="($loop->index % 4) * 60" />
            @endforeach
        </div>

        {{-- Ringkasan Matriks Fasilitas (Audit-Ready Table) --}}
        <div data-aos="fade-up" class="mt-10 overflow-hidden rounded-2xl border border-hairline bg-surface shadow-xs">
            <div class="border-b border-hairline bg-stone-band px-6 py-4">
                <h3 class="font-mono text-xs font-extrabold uppercase tracking-[0.14em] text-ink">
                    Ringkasan Kapasitas &amp; Alur Fasilitas Dalam Satu Lokasi
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-hairline bg-canvas text-xs uppercase tracking-wider text-ink-muted">
                        <tr>
                            <th class="px-6 py-3.5 font-mono">No</th>
                            <th class="px-6 py-3.5">Fasilitas</th>
                            <th class="px-6 py-3.5">Keterangan</th>
                            <th class="px-6 py-3.5 text-right">Standar / Kapasitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-hairline">
                        @foreach(($facilities['items'] ?? []) as $facility)
                            <tr class="transition hover:bg-canvas/70">
                                <td class="px-6 py-3.5 font-mono text-xs font-bold text-brand">{{ $facility['number'] }}</td>
                                <td class="px-6 py-3.5 font-bold text-ink">{{ $facility['name'] }}</td>
                                <td class="px-6 py-3.5 text-ink-muted">{{ $facility['description'] }}</td>
                                <td class="px-6 py-3.5 text-right font-mono text-xs font-bold text-ink">{{ $facility['metric'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <x-public.cta-band />
@endsection
