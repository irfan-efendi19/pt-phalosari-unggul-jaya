@extends('layouts.public')

@section('meta_title', 'Sertifikasi & Standar Mutu — Halal, NKV, ISO | PT. Phalosari Unggul Jaya')
@section('meta_description', 'Daftar sertifikasi resmi PT. Phalosari Unggul Jaya: Halal Indonesia, Nomor Kontrol Veteriner (NKV) RPH-U, dan ISO 9001:2015 beserta dokumen resmi.')

@section('content')
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#DFF1FC] via-[#D9F0FC] to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-40"></div>
            <div class="absolute -left-16 top-4 h-72 w-72 rounded-full bg-verified/10 blur-3xl"></div>
            <div class="absolute -right-16 top-0 h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14" data-aos="fade-up">
            <div class="flex items-center gap-2.5">
                <span class="puj-highlight-block text-xl sm:text-2xl">Jaminan Mutu</span>
            </div>
            <h1 class="mt-4 max-w-3xl text-balance text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                Kepatuhan Pangan Terverifikasi untuk Audit Vendor Anda
            </h1>
            <p class="mt-4 max-w-3xl text-pretty text-base leading-relaxed text-ink-muted">
                Setiap produk kami diproses sesuai standar halal, mutu, dan keamanan pangan—diaudit secara berkala. Kami Tersertifikasi BPJPH dengan Sistem Jaminan Halal aktif, memastikan proses penyembelihan hingga penanganan produk sesuai syariat Islam. Standar manajemen mutu internasional ISO 9001:2015 menjaga konsistensi alur produksi, dokumentasi, dan peningkatan kualitas berkelanjutan. Nomor sertifikat NKV RPH-U tercantum di deskripsi sebagai bukti pemenuhan higiene, sanitasi, dan biosekuriti fasilitas Rumah Potong Hewan Unggas yang terverifikasi.
            </p>

            <div class="mt-8 grid gap-3 sm:grid-cols-3">
                @foreach([
                    ['images/sertifikat/halal.png', 'Halal Indonesia', 'Tersertifikasi BPJPH dengan Sistem Jaminan Halal aktif, memastikan proses penyembelihan hingga penanganan produk sesuai syariat Islam. No. ID35320000001170220, Lembaga: BPJPH Kementerian Agama RI'],
                    ['images/sertifikat/nkv.png', 'NKV RPH-U', '3517150-023 & 3517150-010'],
                    ['images/sertifikat/iso.png', 'ISO 9001:2015', 'Standar manajemen mutu internasional yang menjaga konsistensi alur produksi, dokumentasi, dan peningkatan kualitas berkelanjutan. No. -, Lembaga: Lembaga Sertifikasi Internasional Terakreditasi'],
                ] as [$logo, $title, $desc])
                    <div class="flex items-start gap-3 rounded-2xl border border-white/80 bg-white/75 p-4 shadow-xs backdrop-blur-sm">
                        <span class="flex h-12 w-14 shrink-0 items-center justify-center rounded-xl bg-white p-1.5 ring-1 ring-hairline">
                            <x-public.picture :src="$logo"
                                              :alt="'Logo ' . $title"
                                              picture-class="flex h-full w-full items-center justify-center"
                                              class="h-full w-full object-contain" />
                        </span>
                        <div>
                            <p class="text-sm font-extrabold leading-tight text-ink">{{ $title }}</p>
                            <p class="mt-1 text-[11px] leading-relaxed text-ink-muted">{{ $desc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid gap-6 md:grid-cols-2">
            @foreach($certifications as $certification)
                <x-public.certification-card :certification="$certification" :delay="($loop->index % 2) * 80" />
            @endforeach
        </div>

        <div data-aos="fade-up" class="relative mt-12 overflow-hidden rounded-3xl border border-hairline bg-stone-band p-7 sm:p-8">
            <div aria-hidden="true" class="puj-dot-grid puj-mask-fade-center pointer-events-none absolute inset-0 opacity-30"></div>
            <div class="relative grid items-center gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <span class="puj-highlight-block text-xs uppercase tracking-wider">Verifikasi QAQC &amp; Audit Mitra</span>
                    <h2 class="mt-3 text-balance text-xl font-extrabold text-ink sm:text-2xl">Butuh Kunjungan Audit Pabrik (Plant Visit) atau Dokumen CoA Batch?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-muted">
                        Untuk kebutuhan registrasi vendor hotel, jaringan restoran, dan pabrik pengolahan pangan, tim QAQC kami siap menyediakan dokumen pendukung tambahan serta jadwal inspeksi fasilitas sesuai perjanjian.
                    </p>
                </div>
                <div class="flex lg:col-span-4 lg:justify-end">
                    <a href="{{ route('contact') }}#form-penawaran" class="puj-action-pill puj-action-pill-solid !px-5 !py-3.5 !text-sm">
                        <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                        <span>Jadwalkan Konsultasi QAQC</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <x-public.cta-band />
@endsection
