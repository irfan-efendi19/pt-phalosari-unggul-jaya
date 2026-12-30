<section class="relative isolate overflow-hidden bg-gradient-to-br from-[#2B8BCB] via-[#1B72AC] to-[#0E3C61] text-white">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
        <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-20"></div>
        <div class="absolute -right-20 -top-24 h-80 w-80 rounded-full bg-brand-sky/30 blur-3xl"></div>
        <div class="absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
    </div>
    <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-8 px-4 py-14 sm:px-6 lg:flex-row lg:items-center lg:px-8 lg:py-16">
        <div class="max-w-2xl" data-aos="fade-up">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="puj-highlight-block text-xs uppercase tracking-wider">Kemitraan Pasokan</span>
            </div>
            <h2 class="mt-4 text-balance text-2xl font-extrabold tracking-tight sm:text-3xl">
                Butuh Jadwal Pengiriman Rutin atau Spesifikasi Potongan Kustom?
            </h2>
            <p class="mt-3 max-w-xl text-pretty text-sm leading-relaxed text-sky-100 sm:text-base">
                Diskusikan kebutuhan tonase bulanan, gramasi per potong, dan sistem kemasan dapur atau pabrik Anda bersama tim Sales kami.
            </p>
            <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 font-mono text-[11px] font-semibold uppercase tracking-wider text-sky-100/90">
                <span class="inline-flex items-center gap-2"><i class="fa-solid fa-bolt text-highlight"></i>Respons 1×24 jam</span>
                <span class="inline-flex items-center gap-2"><i class="fa-solid fa-truck-fast text-highlight"></i>Armada berpendingin</span>
                <span class="inline-flex items-center gap-2"><i class="fa-solid fa-file-shield text-highlight"></i>CoA &amp; halal batch</span>
            </div>
        </div>
        @php
            $ctaWaNumber = \App\Models\Setting::primaryWhatsAppContact($settings ?? null)['digits'] ?? '';
        @endphp
        <div class="flex flex-wrap items-center gap-3.5" data-aos="fade-up" data-aos-delay="100">
            @if($ctaWaNumber !== '')
                <a href="https://wa.me/{{ $ctaWaNumber }}?text={{ rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin berkonsultasi mengenai pasokan dan jadwal pengiriman rutin.') }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex items-center gap-2.5 rounded-full bg-verified px-5 py-3.5 text-sm font-extrabold text-white shadow-[0_10px_24px_rgba(16,185,129,0.3)] transition duration-200 hover:-translate-y-0.5 hover:bg-emerald-600">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    <span>Chat WhatsApp CS</span>
                </a>
            @else
                <a href="{{ route('contact') }}" class="puj-action-pill !px-5 !py-3.5 !text-sm">
                    <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                    <span>Hubungi Kami</span>
                </a>
            @endif
            @if(\App\Models\Setting::hasCatalogPdf($settings ?? null))
                <button type="button"
                        @click="catalogModal = true"
                        class="inline-flex cursor-pointer items-center gap-2 rounded-full border border-white/35 bg-white/10 px-5 py-3.5 text-sm font-bold text-white backdrop-blur-xs transition duration-200 hover:-translate-y-0.5 hover:bg-white/20">
                    <i class="fa-regular fa-file-pdf text-highlight"></i>
                    <span>Unduh Katalog PDF</span>
                </button>
            @endif
        </div>
    </div>
</section>
