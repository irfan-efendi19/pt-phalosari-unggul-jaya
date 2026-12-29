<?php

namespace App\Providers\Filament;

use App\Filament\Auth\Login;
use App\Filament\Pages\Dashboard;
use App\Filament\Widgets\LatestQuoteRequestsWidget;
use App\Filament\Widgets\RpaStatsOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)
            ->brandName('PT. Phalosari Unggul Jaya')
            ->brandLogo(asset('images/logo/puj-sm.png'))
            ->brandLogoHeight('2.25rem')
            ->favicon(asset('favicon-32x32.png'))
            ->font('Plus Jakarta Sans')
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth(Width::Full)
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])
            ->globalSearchFieldSuffix(fn (): string => 'Ctrl+K')
            ->colors([
                'primary' => Color::hex('#2B8BCB'),
                'warning' => Color::hex('#E37716'),
                'danger' => Color::hex('#D71F23'),
                'success' => Color::hex('#16A34A'),
                'info' => Color::hex('#0284C7'),
                'gray' => Color::Slate,
            ])
            ->navigationGroups([
                NavigationGroup::make('Katalog & Produk'),
                NavigationGroup::make('Artikel & Tips'),
                NavigationGroup::make('Penjualan & Lead'),
                NavigationGroup::make('Kredibilitas & SDM'),
                NavigationGroup::make('Pengaturan Sistem'),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                RpaStatsOverview::class,
                LatestQuoteRequestsWidget::class,
            ])
            ->renderHook(
                PanelsRenderHook::STYLES_AFTER,
                function (): string {
                    if (request()->routeIs('filament.admin.auth.*')) {
                        return '';
                    }

                    return '<link rel="stylesheet" href="'.e(asset('css/admin-theme.css')).'?v='.e((string) @filemtime(public_path('css/admin-theme.css'))).'">';
                },
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_LOGO_AFTER,
                fn (): string => view('filament.partials.topbar-brand')->render(),
            )
            ->renderHook(
                PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                fn (): string => view('filament.partials.topbar-site-link')->render(),
            )
            ->renderHook(
                PanelsRenderHook::FOOTER,
                fn (): string => view('filament.partials.footer')->render(),
            )
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
