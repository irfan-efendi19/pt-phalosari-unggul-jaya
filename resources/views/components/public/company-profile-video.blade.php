@props([
    'videoId' => 'crXbkPTZdbY',
])

@php
    $videoUrl = 'https://www.youtube.com/watch?v=' . $videoId;
    $embedUrl = 'https://www.youtube-nocookie.com/embed/' . $videoId . '?autoplay=1&rel=0&modestbranding=1';
@endphp

<section id="video-company-profile"
         aria-labelledby="video-company-profile-heading"
         x-data="{
             playing: false,
             thumbSrc: 'https://i.ytimg.com/vi/{{ $videoId }}/maxresdefault.jpg',
             fallbackStep: 0,
             useFallback() {
                 if (this.fallbackStep === 0) {
                     this.fallbackStep = 1;
                     this.thumbSrc = 'https://i.ytimg.com/vi/{{ $videoId }}/hqdefault.jpg';
                 } else if (this.fallbackStep === 1) {
                     this.fallbackStep = 2;
                     this.thumbSrc = '{{ asset('images/facilities/potong.png') }}';
                 }
             }
         }"
         class="relative isolate overflow-hidden bg-gradient-to-br from-[#0E3C61] via-[#104E7C] to-[#1A71AD] text-white">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 overflow-hidden">
        <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-20"></div>
        <div class="absolute -left-24 top-1/2 h-80 w-80 -translate-y-1/2 rounded-full bg-brand-sky/20 blur-3xl"></div>
        <div class="absolute -right-20 -top-20 h-72 w-72 rounded-full bg-highlight/15 blur-3xl"></div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
            {{-- Left Column: Context & Actions --}}
            <div class="lg:col-span-5" data-aos="fade-up">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="puj-highlight-block text-xs uppercase tracking-wider">Video Company Profile</span>
                </div>

                <h2 id="video-company-profile-heading" class="mt-4 text-balance text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Kenali Lebih Dekat PT. Phalosari Unggul Jaya
                </h2>

                <p class="mt-3 text-pretty text-sm leading-relaxed text-sky-100/90 sm:text-base">
                    Saksikan profil perusahaan, komitmen mutu, serta fasilitas pengolahan modern kami di Jombang yang dirancang untuk menjaga kesegaran dan keamanan pangan unggas.
                </p>

                <ul class="mt-6 space-y-3 text-xs font-medium text-sky-50 sm:text-sm">
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/15 text-[10px] text-highlight ring-1 ring-white/20">
                            <i class="fa-solid fa-shield-halved"></i>
                        </span>
                        <span>Proses penyembelihan &amp; produksi bersertifikasi Halal, NKV, dan ISO 9001:2015</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/15 text-[10px] text-highlight ring-1 ring-white/20">
                            <i class="fa-regular fa-snowflake"></i>
                        </span>
                        <span>Rantai dingin terintegrasi dengan Air Blast Freezer &amp; gudang cold storage</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-white/15 text-[10px] text-highlight ring-1 ring-white/20">
                            <i class="fa-solid fa-location-dot"></i>
                        </span>
                        <span>Berlokasi di Jombang, Jawa Timur melayani Horeca, distributor &amp; industri</span>
                    </li>
                </ul>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <button type="button"
                            x-show="!playing"
                            @click="playing = true"
                            class="inline-flex cursor-pointer items-center gap-2.5 rounded-full bg-highlight px-5 py-3 text-sm font-extrabold text-ink shadow-[0_10px_24px_rgba(255,225,27,0.28)] transition duration-200 hover:-translate-y-0.5 hover:bg-yellow-300">
                        <i class="fa-solid fa-play text-xs"></i>
                        <span>Putar Video</span>
                    </button>
                    <a href="{{ $videoUrl }}"
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center gap-2 rounded-full border border-white/30 bg-white/10 px-5 py-3 text-sm font-bold text-white backdrop-blur-xs transition duration-200 hover:-translate-y-0.5 hover:bg-white/20">
                        <i class="fa-brands fa-youtube text-base text-red-400"></i>
                        <span>Tonton di YouTube</span>
                    </a>
                </div>
            </div>

            {{-- Right Column: 16:9 Privacy-Enhanced YouTube Facade Player --}}
            <div class="lg:col-span-7" data-aos="fade-up" data-aos-delay="90">
                <div class="relative aspect-video overflow-hidden rounded-3xl bg-[#082741] ring-4 ring-white/20 shadow-[0_28px_60px_rgba(4,20,36,0.42)]">
                    <button type="button"
                            x-show="!playing"
                            @click="playing = true"
                            aria-label="Putar video Company Profile PT. Phalosari Unggul Jaya"
                            class="group relative block h-full w-full cursor-pointer text-left focus:outline-none">
                        <img :src="thumbSrc"
                             src="https://i.ytimg.com/vi/{{ $videoId }}/hqdefault.jpg"
                             alt="Thumbnail Video Company Profile PT. Phalosari Unggul Jaya"
                             loading="lazy"
                             x-on:load="if ($event.target.naturalWidth <= 120 && fallbackStep === 0) useFallback()"
                             x-on:error="useFallback()"
                             class="h-full w-full object-cover transition duration-700 group-hover:scale-105">

                        <div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#082741]/85 via-[#082741]/25 to-[#082741]/20 transition duration-300 group-hover:from-[#082741]/75"></div>

                        <span aria-hidden="true" class="absolute inset-0 flex items-center justify-center">
                            <span class="relative flex h-16 w-16 items-center justify-center rounded-full bg-crimson text-white shadow-[0_14px_34px_rgba(215,31,35,0.5)] ring-4 ring-white/40 transition duration-300 group-hover:scale-110 group-hover:ring-white/70 sm:h-20 sm:w-20">
                                <i class="fa-solid fa-play translate-x-0.5 text-xl sm:text-2xl"></i>
                            </span>
                        </span>

                        <div class="absolute bottom-3.5 left-4 right-4 text-white sm:bottom-5 sm:left-6 sm:right-6">
                            <span class="font-mono text-[10px] font-bold uppercase tracking-[0.14em] text-highlight">Profil Resmi Perusahaan</span>
                            <p class="mt-0.5 text-sm font-extrabold leading-snug sm:text-lg">Company Profile PT. Phalosari Unggul Jaya</p>
                        </div>
                    </button>

                    <template x-if="playing">
                        <iframe class="h-full w-full border-0"
                                src="{{ $embedUrl }}"
                                title="Video Company Profile PT. Phalosari Unggul Jaya"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen></iframe>
                    </template>
                </div>
            </div>
        </div>
    </div>
</section>
