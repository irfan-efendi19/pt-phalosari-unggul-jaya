@php
    use App\Filament\Resources\Certifications\CertificationResource;
    use App\Filament\Resources\Products\ProductResource;
    use App\Filament\Resources\QuoteRequests\QuoteRequestResource;
    use App\Filament\Resources\Settings\SettingResource;
    use App\Models\User;
    use Filament\Support\Icons\Heroicon;

    $user = filament()->auth()->user();
    $hour = (int) now()->format('H');

    $greeting = match (true) {
        $hour < 11 => 'Selamat pagi',
        $hour < 15 => 'Selamat siang',
        $hour < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };

    $today = now()->locale('id')->translatedFormat('l, j F Y');
    $roleLabel = $user instanceof User ? (User::ROLES[$user->role] ?? 'Administrator') : 'Administrator';
    $firstName = $user?->name ?? 'Admin';

    $actions = [
        [
            'label' => 'Permintaan Penawaran',
            'description' => 'Tinjau lead B2B & follow-up',
            'url' => QuoteRequestResource::getUrl('index'),
            'icon' => Heroicon::OutlinedInboxArrowDown,
            'tone' => 'orange',
        ],
        [
            'label' => 'Produk RPA',
            'description' => 'Kelola katalog & kategori',
            'url' => ProductResource::getUrl('index'),
            'icon' => Heroicon::OutlinedCube,
            'tone' => 'blue',
        ],
        [
            'label' => 'Sertifikasi & Mutu',
            'description' => 'Perbarui sertifikat & mutu',
            'url' => CertificationResource::getUrl('index'),
            'icon' => Heroicon::OutlinedShieldCheck,
            'tone' => 'green',
        ],
        [
            'label' => 'Pengaturan Situs',
            'description' => 'Konten, kontak & statistik',
            'url' => SettingResource::getUrl('index'),
            'icon' => Heroicon::OutlinedCog6Tooth,
            'tone' => 'navy',
        ],
    ];

    $certifications = [
        ['src' => asset('images/sertifikat/halal.png'), 'alt' => 'Halal Indonesia', 'label' => 'Halal'],
        ['src' => asset('images/sertifikat/iso.png'), 'alt' => 'ISO 9001:2015', 'label' => 'ISO 9001'],
        ['src' => asset('images/sertifikat/nkv.png'), 'alt' => 'NKV RPH-U', 'label' => 'NKV'],
    ];
@endphp

<x-filament-panels::page>
    <section class="puj-dash-hero" aria-labelledby="puj-dash-title">
        <div class="puj-dash-hero-copy">
            <span class="puj-dash-eyebrow">
                <span class="puj-dash-eyebrow-dot" aria-hidden="true"></span>
                Portal Admin · {{ $today }}
            </span>

            <h2 class="puj-dash-title" id="puj-dash-title">
                {{ $greeting }}, <span>{{ $firstName }}</span>
            </h2>

            <p class="puj-dash-subtitle">
                Kelola katalog produk RPA, lead penawaran B2B, sertifikasi, dan konten situs publik
                PT. Phalosari Unggul Jaya dari satu panel terintegrasi.
            </p>

            <div class="puj-dash-meta">
                <span class="puj-dash-meta-chip">
                    <span class="puj-dash-meta-label">Peran</span>
                    {{ $roleLabel }}
                </span>
                <span class="puj-dash-meta-chip">
                    <span class="puj-dash-meta-label">Lokasi</span>
                    Jombang, Jawa Timur
                </span>
            </div>
        </div>

        <div class="puj-dash-hero-side">
            <div class="puj-dash-certs-card">
                <span class="puj-dash-certs-title">Standar &amp; Sertifikasi</span>
                <div class="puj-dash-certs">
                    @foreach($certifications as $certification)
                        <span class="puj-dash-cert">
                            <img src="{{ $certification['src'] }}" alt="{{ $certification['alt'] }}">
                            {{ $certification['label'] }}
                        </span>
                    @endforeach
                </div>
                <a class="puj-dash-site-link" href="{{ url('/') }}" target="_blank" rel="noopener">
                    Buka situs publik
                    <x-filament::icon :icon="Heroicon::OutlinedArrowTopRightOnSquare" class="puj-dash-site-icon" />
                </a>
            </div>
        </div>
    </section>

    <section class="puj-dash-actions" aria-label="Akses cepat">
        @foreach($actions as $action)
            <a class="puj-dash-action puj-dash-action--{{ $action['tone'] }}" href="{{ $action['url'] }}">
                <span class="puj-dash-action-icon">
                    <x-filament::icon :icon="$action['icon']" />
                </span>
                <span class="puj-dash-action-body">
                    <strong>{{ $action['label'] }}</strong>
                    <small>{{ $action['description'] }}</small>
                </span>
                <span class="puj-dash-action-arrow" aria-hidden="true">→</span>
            </a>
        @endforeach
    </section>

    <div class="puj-dash-widgets">
        {{ $this->content }}
    </div>
</x-filament-panels::page>
