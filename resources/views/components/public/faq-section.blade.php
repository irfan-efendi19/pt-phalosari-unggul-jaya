@props([
    'faqs' => config('faq'),
    'settings' => null,
])

@php
    $faqItems = $faqs['items'] ?? [];
    $waContacts = \App\Models\Setting::contactLines(($settings['contact_whatsapp_contacts'] ?? null) ?? \App\Models\Setting::getValue('contact_whatsapp_contacts'));
    $waNumber = $waContacts[0]['digits'] ?? '';
    $faqSchema = [
        chr(64) . 'context' => 'https://schema.org',
        chr(64) . 'type' => 'FAQPage',
        'mainEntity' => collect($faqItems)->map(fn (array $item): array => [
            chr(64) . 'type' => 'Question',
            'name' => $item['question'],
            'acceptedAnswer' => [
                chr(64) . 'type' => 'Answer',
                'text' => $item['answer'],
            ],
        ])->values()->all(),
    ];
@endphp

@if(!empty($faqItems))
    @push('schema')
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endpush

    <section id="faq" class="border-t border-hairline bg-canvas" aria-labelledby="faq-heading">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- Left Column: Intro & Quick Help Card --}}
                <div class="lg:sticky lg:top-28 lg:col-span-5" data-aos="fade-up">
                    <div class="flex items-center gap-2.5">
                        <span class="puj-highlight-block text-xs uppercase tracking-wider">{{ $faqs['eyebrow'] ?? 'Pertanyaan Umum' }}</span>
                    </div>
                    <h2 id="faq-heading" class="mt-3 text-balance text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                        {{ $faqs['title'] ?? 'Tanya Jawab Seputar Pasokan & Layanan' }}
                    </h2>
                    <p class="mt-3 max-w-md text-pretty text-sm leading-relaxed text-ink-muted sm:text-base">
                        {{ $faqs['subtitle'] ?? 'Informasi singkat mengenai produk, sertifikasi resmi, rantai dingin, serta prosedur pemesanan di PT. Phalosari Unggul Jaya.' }}
                    </p>

                    <div class="mt-7 rounded-2xl border border-hairline bg-surface p-5 shadow-[0_8px_24px_rgba(16,78,124,0.06)]">
                        <div class="flex items-start gap-3.5">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-soft text-brand">
                                <i class="fa-regular fa-comments text-base"></i>
                            </span>
                            <div class="min-w-0">
                                <h3 class="text-sm font-extrabold text-ink">Masih ada pertanyaan lain?</h3>
                                <p class="mt-1 text-xs leading-relaxed text-ink-muted">
                                    Tim Sales &amp; QAQC kami siap membantu menjawab kebutuhan tonase, spesifikasi potongan, maupun dokumen audit vendor Anda.
                                </p>
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap items-center gap-2.5">
                            <a href="{{ route('contact') }}#form-penawaran" class="puj-action-pill puj-action-pill-solid">
                                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                <span>Tanya Tim Sales</span>
                            </a>
                            @if($waNumber !== '')
                                <a href="https://wa.me/{{ $waNumber }}?text={{ rawurlencode('Halo Tim Customer Service PT. Phalosari Unggul Jaya, saya ingin bertanya mengenai pasokan produk daging ayam.') }}"
                                   target="_blank"
                                   rel="noopener"
                                   class="inline-flex items-center gap-2 rounded-full border border-hairline bg-verified-soft px-4 py-2 text-xs font-bold text-verified transition hover:bg-verified hover:text-white">
                                    <i class="fa-brands fa-whatsapp text-sm"></i>
                                    <span>Chat WhatsApp</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Right Column: Accessible Accordion List --}}
                <div class="space-y-3 lg:col-span-7" x-data="{ openIndex: 0 }" data-aos="fade-up" data-aos-delay="80">
                    @foreach($faqItems as $index => $item)
                        <div class="overflow-hidden rounded-2xl border bg-surface transition duration-200"
                             :class="openIndex === {{ $index }} ? 'border-brand-bright/70 shadow-[0_10px_28px_rgba(16,78,124,0.09)]' : 'border-hairline shadow-[0_4px_14px_rgba(16,78,124,0.04)] hover:border-brand-sky'">
                            <h3>
                                <button type="button"
                                        id="faq-trigger-{{ $index }}"
                                        aria-controls="faq-panel-{{ $index }}"
                                        :aria-expanded="(openIndex === {{ $index }}).toString()"
                                        @click="openIndex = openIndex === {{ $index }} ? null : {{ $index }}"
                                        class="flex w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-left sm:px-6 sm:py-5">
                                    <span class="flex items-start gap-3 sm:items-center">
                                        <span class="mt-0.5 font-mono text-xs font-bold tabular-nums sm:mt-0"
                                              :class="openIndex === {{ $index }} ? 'text-brand' : 'text-ink-muted/70'">
                                            {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span class="text-sm font-extrabold leading-snug text-ink sm:text-[15px]">
                                            {{ $item['question'] }}
                                        </span>
                                    </span>
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full transition duration-200"
                                          :class="openIndex === {{ $index }} ? 'rotate-180 bg-brand text-white' : 'bg-stone-band text-brand'">
                                        <i class="fa-solid fa-chevron-down text-[11px]"></i>
                                    </span>
                                </button>
                            </h3>
                            <div id="faq-panel-{{ $index }}"
                                 role="region"
                                 aria-labelledby="faq-trigger-{{ $index }}"
                                 x-show="openIndex === {{ $index }}"
                                 @if($index !== 0) x-cloak @endif
                                 x-transition:enter="transition duration-200 ease-out"
                                 x-transition:enter-start="opacity-0 -translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition duration-150 ease-in"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="border-t border-hairline/70 px-5 pb-5 pt-4 sm:px-6">
                                <p class="pl-7 text-sm leading-relaxed text-ink-muted sm:pl-8">
                                    {{ $item['answer'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
