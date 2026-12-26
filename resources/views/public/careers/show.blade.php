@extends('layouts.public')

@section('meta_title', $job->title . ' — Karir | PT. Phalosari Unggul Jaya')
@section('meta_description', 'Lowongan ' . $job->title . ' (' . $job->department . ') di PT. Phalosari Unggul Jaya — ' . $job->location)

@section('content')
    <section class="relative isolate overflow-hidden border-b border-hairline bg-gradient-to-b from-[#DFF1FC] via-[#D9F0FC] to-canvas">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="puj-dot-grid puj-mask-fade-center absolute inset-0 opacity-40"></div>
            <div class="absolute -right-16 top-0 h-72 w-72 rounded-full bg-highlight/20 blur-3xl"></div>
        </div>
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" data-aos="fade-up">
            <a href="{{ route('careers.index') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-3.5 py-1.5 text-xs font-bold text-brand shadow-xs ring-1 ring-hairline transition hover:-translate-y-0.5 hover:text-brand-dark">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Kembali ke Daftar Lowongan</span>
            </a>

            <div class="mt-5 flex flex-wrap items-center gap-2.5 text-xs">
                <span class="rounded-full bg-brand px-3 py-1 font-mono font-bold text-white">{{ $job->department }}</span>
                <span class="rounded-full border border-hairline bg-surface px-3 py-1 font-mono text-ink-muted">{{ $job->employment_type }}</span>
                <span class="rounded-full border border-hairline bg-surface px-3 py-1 font-mono text-ink-muted">
                    <i class="fa-solid fa-location-dot mr-1 text-crimson"></i>{{ $job->location }}
                </span>
                @if($job->experience_level)
                    <span class="rounded-full border border-hairline bg-surface px-3 py-1 font-mono text-ink-muted">
                        <i class="fa-solid fa-chart-line mr-1 text-brand"></i>{{ $job->experience_level }}
                    </span>
                @endif
                @if($job->deadline)
                    <span class="rounded-full bg-amber-soft px-3 py-1 font-mono font-semibold text-amber-deep">
                        <i class="fa-regular fa-calendar mr-1"></i>Batas Lamaran: {{ $job->deadline->translatedFormat('d M Y') }}
                    </span>
                @endif
            </div>

            <h1 class="mt-4 text-balance text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">{{ $job->title }}</h1>
            <p class="mt-3 max-w-2xl text-pretty text-sm leading-relaxed text-ink-muted sm:text-base">
                Bergabunglah bersama tim PT. Phalosari Unggul Jaya dan ikut membangun standar pasokan protein halal berkualitas industri.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-12">
            {{-- Job Details --}}
            <div class="space-y-6 lg:col-span-7" data-aos="fade-up">
                <div class="rounded-3xl border border-hairline bg-surface p-6 shadow-[0_10px_30px_rgba(16,78,124,0.07)] sm:p-8">
                    <div class="border-b border-hairline pb-4">
                        <span class="puj-highlight-block text-[11px] uppercase tracking-wider">Deskripsi Pekerjaan</span>
                        <div class="mt-3 whitespace-pre-line text-sm leading-relaxed text-ink-muted">{{ $job->description }}</div>
                    </div>

                    <div class="mt-6">
                        <h2 class="flex items-center gap-2.5 text-lg font-extrabold text-ink">
                            <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-brand-soft text-xs text-brand"><i class="fa-solid fa-list-check"></i></span>
                            Kualifikasi &amp; Persyaratan
                        </h2>
                        <ul class="mt-3 list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-ink-muted">
                            @foreach($job->requirements_points as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>

                    @if($job->benefits)
                        <div class="mt-6 border-t border-hairline pt-6">
                            <h2 class="flex items-center gap-2.5 text-lg font-extrabold text-ink">
                                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-verified-soft text-xs text-verified"><i class="fa-solid fa-gift"></i></span>
                                Fasilitas &amp; Benefit
                            </h2>
                            <ul class="mt-3 list-disc space-y-1.5 pl-5 text-sm leading-relaxed text-ink-muted">
                                @foreach($job->benefits_points as $point)
                                    <li>{{ $point }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Application Form --}}
            <div class="lg:col-span-5" data-aos="fade-up" data-aos-delay="90">
                <div class="rounded-3xl border border-hairline bg-surface p-6 shadow-[0_12px_34px_rgba(16,78,124,0.09)] sm:p-8">
                    <span class="puj-highlight-block text-[11px] uppercase tracking-wider">Formulir Lamaran</span>
                    <h2 class="mt-2 text-xl font-extrabold text-ink">Kirim Lamaran &amp; CV</h2>
                    <p class="mt-1.5 text-xs leading-relaxed text-ink-muted">Lengkapi data berikut. Tim HR akan menghubungi kandidat terpilih melalui email atau WhatsApp.</p>

                    @if(session('career_success'))
                        <div class="puj-alert-success mt-5">
                            <p class="flex items-center gap-2 font-bold text-verified"><i class="fa-solid fa-circle-check"></i>Lamaran Terkirim</p>
                            <p class="mt-1 text-sm">{{ session('career_success') }}</p>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="puj-alert-error mt-5">
                            <p class="flex items-center gap-2 font-bold"><i class="fa-solid fa-circle-exclamation"></i> Periksa kembali data lamaran Anda:</p>
                            <ul class="mt-1.5 list-disc space-y-1 pl-5">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('careers.apply', $job) }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                        @csrf
                        <div class="hidden" aria-hidden="true">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <div>
                            <label for="applicant_name" class="puj-label">Nama Lengkap <span class="text-crimson">*</span></label>
                            <input id="applicant_name" name="applicant_name" type="text" required value="{{ old('applicant_name') }}" class="puj-input mt-1.5">
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="email" class="puj-label">Email <span class="text-crimson">*</span></label>
                                <input id="email" name="email" type="email" required value="{{ old('email') }}" class="puj-input mt-1.5">
                            </div>
                            <div>
                                <label for="phone" class="puj-label">Nomor WhatsApp / HP <span class="text-crimson">*</span></label>
                                <input id="phone" name="phone" type="text" required value="{{ old('phone') }}" placeholder="0812..." class="puj-input mt-1.5">
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="city" class="puj-label">Kota Domisili <span class="text-crimson">*</span></label>
                                <input id="city" name="city" type="text" required value="{{ old('city') }}" class="puj-input mt-1.5">
                            </div>
                            <div>
                                <label for="education" class="puj-label">Pendidikan Terakhir <span class="text-crimson">*</span></label>
                                <input id="education" name="education" type="text" required value="{{ old('education') }}" placeholder="cth: S1 Teknologi Pangan" class="puj-input mt-1.5">
                            </div>
                        </div>

                        <div>
                            <label for="experience_years" class="puj-label">Pengalaman Kerja Relevan</label>
                            <input id="experience_years" name="experience_years" type="text" value="{{ old('experience_years') }}" placeholder="cth: 2 tahun di RPA / Fresh Graduate" class="puj-input mt-1.5">
                        </div>

                        <div>
                            <label for="cv" class="puj-label">Unggah CV <span class="font-normal text-ink-muted">(PDF / DOC / DOCX, Maks. 5 MB)</span> <span class="text-crimson">*</span></label>
                            <input id="cv" name="cv" type="file" required accept=".pdf,.doc,.docx"
                                   class="mt-1.5 block w-full cursor-pointer rounded-xl border border-dashed border-brand-sky/80 bg-brand-soft/40 px-3.5 py-3 text-xs text-ink-muted transition hover:border-brand hover:bg-brand-soft file:mr-3 file:cursor-pointer file:rounded-full file:border-0 file:bg-brand file:px-3.5 file:py-1.5 file:text-xs file:font-bold file:text-white hover:file:bg-brand-dark">
                        </div>

                        <div>
                            <label for="cover_letter" class="puj-label">Catatan Singkat</label>
                            <textarea id="cover_letter" name="cover_letter" rows="3" placeholder="Ceritakan singkat kesiapan dan keahlian Anda..." class="puj-input puj-textarea mt-1.5">{{ old('cover_letter') }}</textarea>
                        </div>

                        <label class="flex items-start gap-2.5 text-xs leading-relaxed text-ink-muted">
                            <input type="checkbox" name="privacy_agreed" value="1" required @checked(old('privacy_agreed')) class="puj-checkbox">
                            <span>Saya menyetujui pemrosesan data pribadi dan dokumen CV untuk keperluan rekrutmen sesuai <a href="{{ route('privacy') }}" target="_blank" class="font-bold text-brand underline underline-offset-2">Kebijakan Privasi (UU PDP)</a>.</span>
                        </label>

                        <button type="submit" class="puj-btn puj-btn-primary w-full !py-3.5">
                            <span>Kirim Lamaran Sekarang</span>
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
