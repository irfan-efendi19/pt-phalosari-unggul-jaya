@php
    use App\Filament\Resources\Articles\ArticleResource;
    use App\Filament\Resources\Certifications\CertificationResource;
    use App\Filament\Resources\Products\ProductResource;
    use App\Filament\Resources\QuoteRequests\QuoteRequestResource;
    use App\Filament\Resources\Settings\SettingResource;
    use App\Models\Article;
    use App\Models\Certification;
    use App\Models\Product;
    use App\Models\QuoteRequest;
    use App\Models\Setting;
    use App\Models\User;
    use Filament\Support\Icons\Heroicon;

    $user = filament()->auth()->user();
    $nowWib = now('Asia/Jakarta');
    $hour = (int) $nowWib->format('H');

    $greeting = match (true) {
        $hour < 11 => 'Selamat pagi',
        $hour < 15 => 'Selamat siang',
        $hour < 18 => 'Selamat sore',
        default => 'Selamat malam',
    };

    $today = $nowWib->locale('id')->translatedFormat('l, j F Y');
    $roleLabel = $user instanceof User ? (User::ROLES[$user->role] ?? 'Administrator') : 'Administrator';
    $firstName = $user?->name ?? 'Admin';
    $isMaintenance = Setting::isMaintenanceMode();

    $newQuotesCount = QuoteRequest::query()->where('status', 'baru')->count();
    $publishedProductsCount = Product::query()->where('is_published', true)->count();
    $publishedCertificationsCount = Certification::query()->where('is_published', true)->count();
    $draftArticlesCount = Article::query()->where('status', Article::STATUS_DRAFT)->count();
    $settingsCount = Setting::query()->count();

    $actions = [
        [
            'label' => 'Permintaan Penawaran',
            'description' => 'Tinjau lead & follow-up',
            'badge' => $newQuotesCount > 0 ? $newQuotesCount.' baru' : null,
            'url' => QuoteRequestResource::getUrl('index'),
            'icon' => Heroicon::OutlinedInboxArrowDown,
            'tone' => 'orange',
            'show' => QuoteRequestResource::canViewAny(),
        ],
        [
            'label' => 'Produk RPA',
            'description' => $publishedProductsCount.' produk terbit',
            'badge' => null,
            'url' => ProductResource::getUrl('index'),
            'icon' => Heroicon::OutlinedCube,
            'tone' => 'blue',
            'show' => ProductResource::canViewAny(),
        ],
        [
            'label' => 'Artikel & Tips',
            'description' => $draftArticlesCount > 0 ? $draftArticlesCount.' draf menunggu terbit' : 'Kelola konten edukasi',
            'badge' => $draftArticlesCount > 0 ? $draftArticlesCount.' draf' : null,
            'url' => ArticleResource::getUrl('index'),
            'icon' => Heroicon::OutlinedNewspaper,
            'tone' => 'navy',
            'show' => ArticleResource::canViewAny(),
        ],
        [
            'label' => 'Sertifikasi & Mutu',
            'description' => $publishedCertificationsCount.' sertifikat aktif',
            'badge' => null,
            'url' => CertificationResource::getUrl('index'),
            'icon' => Heroicon::OutlinedShieldCheck,
            'tone' => 'green',
            'show' => CertificationResource::canViewAny(),
        ],
        [
            'label' => 'Pengaturan Situs',
            'description' => $settingsCount.' konfigurasi sistem',
            'badge' => $isMaintenance ? 'Maintenance' : null,
            'url' => SettingResource::getUrl('index'),
            'icon' => Heroicon::OutlinedCog6Tooth,
            'tone' => 'navy',
            'show' => SettingResource::canViewAny(),
        ],
    ];

    $visibleActions = array_values(array_filter($actions, fn (array $action): bool => $action['show']));
    $visibleActions = array_slice($visibleActions, 0, 4);

    $certifications = [
        ['src' => asset('images/sertifikat/halal.png'), 'alt' => 'Halal Indonesia', 'label' => 'Halal'],
        ['src' => asset('images/sertifikat/iso.png'), 'alt' => 'ISO 9001:2015', 'label' => 'ISO 9001'],
        ['src' => asset('images/sertifikat/nkv.png'), 'alt' => 'NKV RPH-U', 'label' => 'NKV'],
    ];
@endphp

<x-filament-panels::page>
    @if ($isMaintenance)
        <div class="puj-dash-alert" role="status">
            <div class="puj-dash-alert-copy">
                <x-filament::icon :icon="Heroicon::OutlinedExclamationTriangle" class="puj-dash-alert-icon" />
                <div>
                    <strong>Mode Pemeliharaan Aktif</strong>
                    <span>Seluruh halaman publik sedang dikunci dan menampilkan halaman 503. Nonaktifkan kembali setelah pemeliharaan selesai.</span>
                </div>
            </div>
            @if (SettingResource::canViewAny())
                <a href="{{ SettingResource::getUrl('index') }}" class="puj-dash-alert-link">
                    Kelola Pengaturan →
                </a>
            @endif
        </div>
    @endif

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
                Kelola katalog produk RPA, lead penawaran, sertifikasi, dan konten situs publik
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
                <span class="puj-dash-meta-chip">
                    <span class="puj-dash-meta-label">Status Situs</span>
                    {{ $isMaintenance ? 'Pemeliharaan' : 'Aktif' }}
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

    @if (count($visibleActions) > 0)
        <section class="puj-dash-actions" style="--puj-action-cols: {{ count($visibleActions) }}" aria-label="Akses cepat">
            @foreach($visibleActions as $action)
                <a class="puj-dash-action puj-dash-action--{{ $action['tone'] }}" href="{{ $action['url'] }}">
                    <span class="puj-dash-action-icon">
                        <x-filament::icon :icon="$action['icon']" />
                    </span>
                    <span class="puj-dash-action-body">
                        <span class="puj-dash-action-title-row">
                            <strong>{{ $action['label'] }}</strong>
                            @if ($action['badge'])
                                <span class="puj-dash-action-badge">{{ $action['badge'] }}</span>
                            @endif
                        </span>
                        <small>{{ $action['description'] }}</small>
                    </span>
                    <span class="puj-dash-action-arrow" aria-hidden="true">→</span>
                </a>
            @endforeach
        </section>
    @endif

    <div class="puj-dash-widgets">
        {{ $this->content }}
    </div>
</x-filament-panels::page>
