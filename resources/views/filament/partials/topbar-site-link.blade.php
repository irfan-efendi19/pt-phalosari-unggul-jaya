@php
    use App\Models\Setting;
    use Filament\Support\Icons\Heroicon;

    $isMaintenance = Setting::isMaintenanceMode();
@endphp

<div class="puj-topbar-actions">
    @if ($isMaintenance)
        <span class="puj-topbar-status puj-topbar-status--maintenance" title="Situs publik sedang dalam mode pemeliharaan">
            <span class="puj-topbar-status-dot" aria-hidden="true"></span>
            <span class="puj-topbar-status-label">Maintenance</span>
        </span>
    @endif

    <a
        href="{{ url('/') }}"
        target="_blank"
        rel="noopener"
        class="puj-topbar-site-btn"
        title="Buka situs publik di tab baru"
    >
        <x-filament::icon :icon="Heroicon::OutlinedArrowTopRightOnSquare" class="puj-topbar-site-icon" />
        <span>Lihat Situs</span>
    </a>
</div>
