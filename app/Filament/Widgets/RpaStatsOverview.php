<?php

namespace App\Filament\Widgets;

use App\Models\CatalogDownload;
use App\Models\JobApplication;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\QuoteRequest;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RpaStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $newQuotes = QuoteRequest::query()->where('status', 'baru')->count();
        $monthlyQuotes = QuoteRequest::query()->where('created_at', '>=', now()->startOfMonth())->count();
        $catalogDownloads = CatalogDownload::query()->where('created_at', '>=', now()->startOfMonth())->count();
        $publishedProducts = Product::query()->where('is_published', true)->count();
        $newApplications = JobApplication::query()->where('status', 'baru')->count();

        return [
            Stat::make('Lead Penawaran Baru', (string) $newQuotes)
                ->description($monthlyQuotes.' permintaan bulan ini')
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingUp)
                ->icon(Heroicon::OutlinedInboxArrowDown)
                ->color('warning'),
            Stat::make('Unduhan Katalog PDF', (string) $catalogDownloads)
                ->description('Target metrik: ≥ 50/bulan')
                ->descriptionIcon(Heroicon::OutlinedDocumentArrowDown)
                ->icon(Heroicon::OutlinedArrowTrendingUp)
                ->color('success'),
            Stat::make('Produk Terpublikasi', (string) $publishedProducts)
                ->description(ProductCategory::query()->where('is_active', true)->count().' kategori produk sesuai katalog')
                ->descriptionIcon(Heroicon::OutlinedCube)
                ->icon(Heroicon::OutlinedCube)
                ->color('primary'),
            Stat::make('Lamaran Kerja Baru', (string) $newApplications)
                ->description('Menunggu tinjauan HR/QAQC')
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->icon(Heroicon::OutlinedBriefcase)
                ->color('info'),
        ];
    }
}
