@php
    $companyName = filament()->getBrandName();
    $certifications = [
        ['src' => asset('images/sertifikat/halal.png'), 'alt' => 'Halal Indonesia', 'label' => 'Halal'],
        ['src' => asset('images/sertifikat/iso.png'), 'alt' => 'ISO 9001:2015', 'label' => 'ISO 9001'],
        ['src' => asset('images/sertifikat/nkv.png'), 'alt' => 'NKV RPH-U', 'label' => 'NKV'],
    ];
@endphp

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    html:has(.puj-login),
    html:has(.puj-login) body {
        background: #eef5fb;
    }

    .puj-login {
        min-height: 100dvh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 28px 20px;
        background:
            radial-gradient(circle at 12% 8%, rgba(43, 139, 203, 0.14), transparent 34%),
            radial-gradient(circle at 88% 92%, rgba(227, 119, 22, 0.10), transparent 32%),
            #eef5fb;
        color: #0f172a;
        font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
    }

    .puj-login *,
    .puj-login *::before,
    .puj-login *::after {
        box-sizing: border-box;
    }

    .puj-login-shell {
        width: 100%;
        max-width: 1060px;
        min-height: 650px;
        display: grid;
        grid-template-columns: 1.04fr 1fr;
        overflow: hidden;
        border: 1px solid rgba(148, 163, 184, 0.28);
        border-radius: 30px;
        background: #fff;
        box-shadow:
            0 32px 70px -28px rgba(14, 60, 97, 0.42),
            0 8px 24px rgba(15, 23, 42, 0.05);
    }

    .puj-login-brand {
        position: relative;
        isolation: isolate;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 32px;
        padding: 42px;
        overflow: hidden;
        color: #fff;
        background:
            linear-gradient(158deg, rgba(9, 41, 68, 0.965) 0%, rgba(8, 38, 63, 0.94) 46%, rgba(5, 28, 47, 0.975) 100%),
            url('{{ asset('images/hero.png') }}') center / cover no-repeat;
    }

    .puj-login-brand::before {
        content: '';
        position: absolute;
        inset: 0;
        z-index: -1;
        background-image: radial-gradient(rgba(255, 255, 255, 0.16) 1px, transparent 1px);
        background-size: 18px 18px;
        opacity: 0.28;
    }

    .puj-login-brand::after {
        content: '';
        position: absolute;
        right: -110px;
        top: 34%;
        z-index: -1;
        width: 300px;
        height: 300px;
        border: 1px solid rgba(125, 211, 252, 0.24);
        border-radius: 50%;
        box-shadow:
            0 0 0 42px rgba(125, 211, 252, 0.06),
            0 0 0 84px rgba(125, 211, 252, 0.035);
    }

    .puj-login-brand-head {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .puj-login-brand-head img {
        height: 42px;
        width: auto;
        object-fit: contain;
    }

    .puj-login-brand-head strong {
        display: block;
        font-size: 14px;
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -0.01em;
    }

    .puj-login-brand-head span {
        display: block;
        margin-top: 3px;
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.18em;
        text-transform: uppercase;
        color: #8fd0f5;
    }

    .puj-login-brand-copy {
        margin-top: auto;
    }

    .puj-login-brand-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.09);
        color: #bfe6fb;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.14em;
        text-transform: uppercase;
    }

    .puj-login-brand-eyebrow::before {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #f5c518;
        box-shadow: 0 0 0 3px rgba(245, 197, 24, 0.18);
    }

    .puj-login-brand-copy h2 {
        margin: 18px 0 0;
        max-width: 390px;
        font-size: 35px;
        font-weight: 800;
        line-height: 1.12;
        letter-spacing: -0.035em;
        color: #fff;
    }

    .puj-login-brand-copy h2 em {
        font-style: normal;
        color: #ffd84d;
    }

    .puj-login-brand-copy p {
        margin: 16px 0 0;
        max-width: 360px;
        font-size: 13px;
        line-height: 1.7;
        color: rgba(224, 242, 254, 0.82);
    }

    .puj-login-brand-list {
        display: grid;
        gap: 10px;
        margin: 24px 0 0;
        padding: 0;
        list-style: none;
    }

    .puj-login-brand-list li {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 12px;
        font-weight: 600;
        color: rgba(240, 249, 255, 0.92);
    }

    .puj-login-brand-list i {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 21px;
        height: 21px;
        flex: 0 0 21px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.14);
        color: #9ee6b8;
        font-size: 9px;
    }

    .puj-login-certs {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 28px;
    }

    .puj-login-cert {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 7px 10px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.96);
        color: #0e3c61;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.02em;
        box-shadow: 0 4px 14px rgba(2, 20, 34, 0.18);
    }

    .puj-login-cert img {
        width: auto;
        height: 21px;
        max-width: 34px;
        object-fit: contain;
    }

    .puj-login-brand-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding-top: 18px;
        border-top: 1px solid rgba(255, 255, 255, 0.13);
        font-size: 10.5px;
        color: rgba(186, 230, 253, 0.72);
    }

    .puj-login-brand-foot a {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #fff;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.15s ease;
    }

    .puj-login-brand-foot a:hover {
        color: #ffd84d;
    }

    .puj-login-main {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 48px;
        background: #fff;
    }

    .puj-login-card {
        width: 100%;
        max-width: 372px;
    }

    .puj-login-mobile-brand {
        display: none;
        align-items: center;
        gap: 11px;
        margin-bottom: 28px;
    }

    .puj-login-mobile-brand img {
        height: 38px;
        width: auto;
        object-fit: contain;
    }

    .puj-login-mobile-brand strong {
        display: block;
        font-size: 12.5px;
        font-weight: 800;
        line-height: 1.2;
        color: #0f172a;
    }

    .puj-login-mobile-brand span {
        display: block;
        margin-top: 2px;
        font-size: 8.5px;
        font-weight: 700;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: #2b8bcb;
    }

    .puj-login-eyebrow {
        display: block;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 0.17em;
        text-transform: uppercase;
        color: #2b8bcb;
    }

    .puj-login-title {
        margin: 10px 0 0;
        font-size: 29px;
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -0.035em;
        color: #0f172a;
    }

    .puj-login-subtitle {
        margin: 10px 0 0;
        font-size: 12.5px;
        line-height: 1.65;
        color: #64748b;
    }

    .puj-login-form {
        margin-top: 26px;
    }

    .puj-login-form .fi-sc-form,
    .puj-login-form .fi-sc-form > .fi-grid,
    .puj-login-form .fi-fo-text-input {
        width: 100%;
    }

    .puj-login-form .fi-sc-has-gap {
        gap: 15px;
    }

    .puj-login-form .fi-fo-field {
        gap: 7px;
    }

    .puj-login-form .fi-fo-field-label-content {
        font-size: 11.5px;
        font-weight: 700;
        color: #334155;
        letter-spacing: 0.01em;
    }

    .puj-login-form .fi-fo-field-label-required-mark {
        color: #d71f23;
        margin-left: 2px;
    }

    .puj-login-form .fi-input-wrp {
        border: 1px solid #dbe3ec;
        border-radius: 12px;
        background: #f8fafc;
        box-shadow: none;
        transition: border-color 0.16s ease, box-shadow 0.16s ease, background-color 0.16s ease;
    }

    .puj-login-form .fi-input-wrp:focus-within {
        border-color: #2b8bcb;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(43, 139, 203, 0.13);
    }

    .puj-login-form .fi-input {
        width: 100%;
        padding: 11px 13px;
        border: 0;
        background: transparent;
        color: #0f172a;
        font-size: 13px;
        line-height: 1.4;
        box-shadow: none;
    }

    .puj-login-form .fi-input::placeholder {
        color: #94a3b8;
    }

    .puj-login-form .fi-input-wrp-suffix,
    .puj-login-form .fi-input-wrp-prefix {
        color: #64748b;
    }

    .puj-login-form .fi-checkbox-input {
        width: 15px;
        height: 15px;
        border-radius: 4px;
        accent-color: #2b8bcb;
    }

    .puj-login-form .fi-fo-field-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
    }

    .puj-login-form .fi-sc-actions {
        margin-top: 5px;
    }

    .puj-login-form .fi-btn {
        width: 100%;
        padding: 12px 18px;
        border: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, #2b8bcb 0%, #1d6fa6 100%) !important;
        color: #fff !important;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.01em;
        box-shadow: 0 12px 24px -8px rgba(43, 139, 203, 0.55);
        transition: transform 0.16s ease, box-shadow 0.16s ease, filter 0.16s ease;
    }

    .puj-login-form .fi-btn:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
        box-shadow: 0 16px 28px -8px rgba(43, 139, 203, 0.62);
    }

    .puj-login-form .fi-btn:active {
        transform: translateY(0);
    }

    .puj-login-form .fi-fo-field-wrp-error-message,
    .puj-login-form .fi-fo-field-wrp-error-list {
        margin-top: 5px;
        color: #d71f23;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.45;
    }

    .puj-login-help {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-top: 24px;
        padding: 13px 14px;
        border: 1px solid #e7eef5;
        border-radius: 12px;
        background: #f8fbfe;
        font-size: 11px;
        color: #64748b;
    }

    .puj-login-help a {
        color: #1d6fa6;
        font-weight: 700;
        text-decoration: none;
    }

    .puj-login-help a:hover {
        text-decoration: underline;
    }

    .puj-login-legal {
        margin-top: 18px;
        text-align: center;
        font-size: 10px;
        line-height: 1.6;
        color: #94a3b8;
    }

    @media (max-width: 900px) {
        .puj-login-shell {
            grid-template-columns: 1fr;
            max-width: 460px;
            min-height: 0;
            border-radius: 24px;
        }

        .puj-login-brand {
            display: none;
        }

        .puj-login-main {
            padding: 36px 28px;
        }

        .puj-login-mobile-brand {
            display: flex;
        }
    }

    @media (max-width: 420px) {
        .puj-login {
            padding: 14px 12px;
        }

        .puj-login-main {
            padding: 28px 20px;
        }

        .puj-login-title {
            font-size: 25px;
        }
    }
</style>
@endpush

<div class="puj-login">
    <div class="puj-login-shell">
        <aside class="puj-login-brand" aria-label="Informasi portal admin">
            <div class="puj-login-brand-head">
                <img src="{{ asset('images/logo/logo-white.png') }}" alt="Logo {{ $companyName }}">
                <div>
                    <strong>{{ $companyName }}</strong>
                    <span>Sehat · Higienis · Halal</span>
                </div>
            </div>

            <div class="puj-login-brand-copy">
                <span class="puj-login-brand-eyebrow">Portal Admin</span>
                <h2>Kelola operasional RPA dalam <em>satu tempat.</em></h2>
                <p>Pantau katalog produk, permintaan penawaran, sertifikasi, dan konten situs dari panel administrasi yang terintegrasi.</p>

                <ul class="puj-login-brand-list">
                    <li><i aria-hidden="true">✓</i> Katalog produk &amp; kategori</li>
                    <li><i aria-hidden="true">✓</i> Permintaan penawaran &amp; lead</li>
                    <li><i aria-hidden="true">✓</i> Sertifikasi, konten &amp; pengaturan situs</li>
                </ul>

                <div class="puj-login-certs" aria-label="Sertifikasi perusahaan">
                    @foreach($certifications as $certification)
                        <span class="puj-login-cert">
                            <img src="{{ $certification['src'] }}" alt="{{ $certification['alt'] }}">
                            {{ $certification['label'] }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="puj-login-brand-foot">
                <span>© {{ date('Y') }} {{ $companyName }}</span>
                <a href="{{ url('/') }}">Kembali ke situs <span aria-hidden="true">→</span></a>
            </div>
        </aside>

        <main class="puj-login-main">
            <div class="puj-login-card">
                <div class="puj-login-mobile-brand">
                    <img src="{{ asset('images/logo/puj-sm.png') }}" alt="Logo {{ $companyName }}">
                    <div>
                        <strong>{{ $companyName }}</strong>
                        <span>Portal Admin</span>
                    </div>
                </div>

                <span class="puj-login-eyebrow">Portal Admin</span>
                <h1 class="puj-login-title">{{ $this->getHeading() }}</h1>
                <p class="puj-login-subtitle">{{ $this->getSubheading() }}</p>

                <div class="puj-login-form">
                    {{ $this->content }}
                </div>

                @php
                    $contactEmailValue = \App\Models\Setting::getValue('contact_email');
                    $contactEmail = filled($contactEmailValue) ? trim($contactEmailValue) : null;
                @endphp
                @if($contactEmail !== null)
                    <div class="puj-login-help">
                        <span>Butuh bantuan akses?</span>
                        <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                    </div>
                @endif

                <p class="puj-login-legal">
                    © {{ date('Y') }} {{ $companyName }} · Akses terbatas untuk staf berwenang.
                </p>
            </div>
        </main>
    </div>
</div>

@push('scripts')
    <script>
        document.documentElement.classList.remove('dark');
    </script>
@endpush
