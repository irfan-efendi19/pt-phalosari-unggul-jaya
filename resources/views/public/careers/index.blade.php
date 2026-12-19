@extends('layouts.public')

@section('meta_title', 'Karir & Lowongan Kerja — PT. Phalosari Unggul Jaya')
@section('meta_description', 'Bergabung bersama tim profesional Rumah Potong Ayam modern PT. Phalosari Unggul Jaya di bidang QAQC, Cold Chain, Teknik Refrigerasi, dan Sales B2B.')

@section('content')
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#DFF1FC] via-[#D9F0FC] to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-40"></div>
            <div class="absolute -right-16 top-0 h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14" data-aos="fade-up">
            <div class="flex items-center gap-2.5">
                <span class="puj-highlight-block text-xs uppercase tracking-wider">Karir &amp; Talenta</span>
            </div>
            <h1 class="mt-3 max-w-3xl text-balance text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">
                Bangun Karier di Industri Pangan &amp; Rantai Dingin Modern
            </h1>
            <p class="mt-4 max-w-2xl text-pretty text-base leading-relaxed text-ink-muted">
                Kami membuka kesempatan bagi kandidat berintegritas di bidang keamanan pangan (QAQC/Halal), logistik cold storage, teknik pendingin, dan kemitraan B2B.
            </p>

            <div class="mt-7 flex flex-wrap items-center gap-2">
                @if($departments->isNotEmpty())
                    <span class="mr-1 font-mono text-[11px] uppercase tracking-wider text-ink-muted">Departemen:</span>
                    <a href="{{ route('careers.index') }}"
                       class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ $activeDepartment === '' ? 'bg-brand text-white shadow-xs' : 'border border-hairline bg-surface text-ink hover:border-brand-bright hover:text-brand' }}">
                        Semua Departemen
                    </a>
                    @foreach($departments as $dept)
                        <a href="{{ route('careers.index', ['departemen' => $dept]) }}"
                           class="rounded-full px-4 py-1.5 text-xs font-bold transition {{ $activeDepartment === $dept ? 'bg-brand text-white shadow-xs' : 'border border-hairline bg-surface text-ink hover:border-brand-bright hover:text-brand' }}">
                            {{ $dept }}
                        </a>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-14">
        @if($jobs->isEmpty())
            <div class="rounded-3xl border border-hairline bg-surface p-10 text-center shadow-xs sm:p-14">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-soft text-xl text-brand">
                    <i class="fa-solid fa-briefcase"></i>
                </span>
                <h2 class="mt-4 text-lg font-extrabold text-ink">Belum ada lowongan aktif pada departemen ini</h2>
                <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-ink-muted">Silakan periksa kembali seluruh departemen atau kirimkan profil Anda ke tim HR kami melalui email.</p>
                <a href="{{ route('careers.index') }}" class="puj-btn puj-btn-primary mt-6 !py-2.5 !text-xs">
                    <i class="fa-solid fa-rotate-left"></i>
                    <span>Lihat Semua Departemen</span>
                </a>
            </div>
        @else
            <div class="mb-6 flex items-center justify-between gap-3">
                <p class="text-xs text-ink-muted">Menampilkan <strong class="font-mono text-ink">{{ $jobs->count() }}</strong> lowongan aktif</p>
                <p class="hidden font-mono text-[11px] uppercase tracking-wider text-ink-muted sm:inline">Rekrutmen transparan · Tanpa biaya</p>
            </div>

            <div class="space-y-4">
                @foreach($jobs as $job)
                    <article data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 60 }}" class="group relative flex flex-col justify-between gap-6 overflow-hidden rounded-2xl border border-hairline bg-surface p-6 shadow-[0_6px_22px_rgba(16,78,124,0.06)] transition duration-300 hover:-translate-y-0.5 hover:border-brand-bright hover:shadow-[0_16px_34px_rgba(16,78,124,0.12)] md:flex-row md:items-center">
                        <span aria-hidden="true" class="absolute inset-y-0 left-0 w-1 bg-gradient-to-b from-brand-bright to-brand opacity-0 transition duration-300 group-hover:opacity-100"></span>
                        <div class="max-w-2xl">
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="rounded-full bg-brand-soft px-3 py-1 font-mono text-[11px] font-bold text-brand">
                                    <i class="fa-solid fa-briefcase mr-1 text-[10px]"></i>{{ $job->department }}
                                </span>
                                <span class="inline-flex items-center gap-1 font-mono text-ink-muted">
                                    <i class="fa-solid fa-location-dot text-[11px] text-crimson"></i>{{ $job->location }}
                                </span>
                                <span class="inline-flex items-center gap-1 font-mono text-ink-muted">
                                    <i class="fa-regular fa-clock text-[11px]"></i>{{ $job->employment_type }}
                                </span>
                                @if($job->experience_level)
                                    <span class="inline-flex items-center gap-1 font-mono text-ink-muted">
                                        <i class="fa-solid fa-chart-line text-[11px] text-brand"></i>{{ $job->experience_level }}
                                    </span>
                                @endif
                            </div>
                            <h2 class="mt-3 text-xl font-extrabold text-ink">
                                <a href="{{ route('careers.show', $job) }}" class="transition group-hover:text-brand">{{ $job->title }}</a>
                            </h2>
                            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-ink-muted">{{ $job->description }}</p>
                        </div>

                        <div class="flex shrink-0 flex-col items-start gap-2.5 md:items-end">
                            @if($job->deadline)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-soft px-3 py-1 font-mono text-[11px] font-semibold text-amber-deep">
                                    <i class="fa-regular fa-calendar text-[10px]"></i>
                                    Batas: {{ $job->deadline->translatedFormat('d M Y') }}
                                </span>
                            @endif
                            <a href="{{ route('careers.show', $job) }}" class="puj-action-pill">
                                <span class="puj-action-pill-icon"><i class="fa-solid fa-arrow-right"></i></span>
                                <span>Detail &amp; Lamar</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        <div data-aos="fade-up" class="mt-10 flex flex-col items-start justify-between gap-4 rounded-2xl border border-hairline bg-stone-band p-6 sm:flex-row sm:items-center">
            <div class="flex items-start gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface text-brand ring-1 ring-hairline">
                    <i class="fa-regular fa-envelope"></i>
                </span>
                <div>
                    <p class="text-sm font-extrabold text-ink">Tidak menemukan posisi yang sesuai?</p>
                    <p class="mt-1 text-xs leading-relaxed text-ink-muted">Kirimkan CV dan profil Anda ke tim HR kami untuk peluang di masa mendatang.</p>
                </div>
            </div>
            <a href="mailto:{{ $settings['contact_email'] ?? 'sales@phalosari.co.id' }}?subject=Lamaran%20Kerja%20PT.%20Phalosari%20Unggul%20Jaya" class="puj-action-pill shrink-0">
                <span class="puj-action-pill-icon"><i class="fa-regular fa-paper-plane"></i></span>
                <span>Kirim Profil Anda</span>
            </a>
        </div>
    </section>
@endsection
