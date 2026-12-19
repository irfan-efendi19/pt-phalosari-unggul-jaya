@extends('layouts.public')

@section('meta_title', 'Kebijakan Privasi (UU PDP) — PT. Phalosari Unggul Jaya')
@section('meta_description', 'Kebijakan Privasi dan perlindungan data pribadi pelanggan B2B serta pelamar kerja di PT. Phalosari Unggul Jaya sesuai UU PDP.')

@section('content')
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#DFF1FC] via-[#D9F0FC] to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-40"></div>
        </div>
        <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14" data-aos="fade-up">
            <div class="flex items-center gap-2.5">
                <span class="puj-highlight-block text-xs uppercase tracking-wider">Kepatuhan Privasi Data</span>
            </div>
            <h1 class="mt-3 text-balance text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Kebijakan Privasi &amp; Perlindungan Data Pribadi</h1>
            <p class="mt-2 font-mono text-xs text-ink-muted">Mengacu pada Undang-Undang Nomor 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP)</p>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <div data-aos="fade-up" class="space-y-8 rounded-3xl border border-hairline bg-surface p-6 text-sm leading-relaxed text-ink-muted shadow-[0_10px_30px_rgba(16,78,124,0.07)] sm:p-8">
            <div class="flex gap-4">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-soft font-mono text-xs font-bold text-brand">01</span>
                <div>
                    <h2 class="text-base font-extrabold text-ink">Data yang Kami Kumpulkan</h2>
                    <p class="mt-1.5">Kami mengumpulkan data identitas kontak bisnis (nama, nama perusahaan, email, nomor WhatsApp, kota tujuan pengiriman) melalui formulir permintaan penawaran, unduhan katalog, serta data lamaran kerja (nama, kontak, pendidikan, dan berkas CV) melalui halaman Karir.</p>
                </div>
            </div>
            <div class="flex gap-4 border-t border-hairline pt-8">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-soft font-mono text-xs font-bold text-amber-deep">02</span>
                <div>
                    <h2 class="text-base font-extrabold text-ink">Tujuan Pemrosesan Data</h2>
                    <p class="mt-1.5">Data digunakan secara terbatas untuk menindaklanjuti permintaan penawaran harga B2B, pengiriman dokumen spesifikasi produk, komunikasi kemitraan, serta proses seleksi rekrutmen karyawan internal PT. Phalosari Unggul Jaya.</p>
                </div>
            </div>
            <div class="flex gap-4 border-t border-hairline pt-8">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-verified-soft font-mono text-xs font-bold text-verified">03</span>
                <div>
                    <h2 class="text-base font-extrabold text-ink">Kerahasiaan &amp; Retensi</h2>
                    <p class="mt-1.5">Kami tidak memperjualbelikan atau membagikan data Anda kepada pihak ketiga di luar kebutuhan operasional komunikasi resmi. Anda berhak meminta pembaruan atau penghapusan data pribadi dengan menghubungi kami di <a href="mailto:{{ $settings['contact_email'] ?? 'sales@phalosari.co.id' }}" class="font-bold text-brand underline underline-offset-2">{{ $settings['contact_email'] ?? 'sales@phalosari.co.id' }}</a>.</p>
                </div>
            </div>
        </div>

        <div data-aos="fade-up" class="mt-6 flex flex-col items-start justify-between gap-4 rounded-2xl border border-hairline bg-stone-band p-5 sm:flex-row sm:items-center">
            <div class="flex items-start gap-3 text-xs text-ink-muted">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-surface text-brand ring-1 ring-hairline"><i class="fa-regular fa-envelope"></i></span>
                <div>
                    <p class="text-sm font-extrabold text-ink">Pertanyaan seputar data pribadi?</p>
                    <p class="mt-0.5">Hubungi tim kami untuk permintaan akses, koreksi, atau penghapusan data.</p>
                </div>
            </div>
            <a href="{{ route('contact') }}" class="puj-action-pill shrink-0">
                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                <span>Hubungi Kami</span>
            </a>
        </div>
    </section>
@endsection
