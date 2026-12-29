<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\JobApplications\JobApplicationResource;
use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\QuoteRequests\QuoteRequestResource;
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
        $startOfMonth = now()->startOfMonth();

        $newQuotes = QuoteRequest::query()->where('status', 'baru')->count();
        $monthlyQuotes = QuoteRequest::query()->where('created_at', '>=', $startOfMonth)->count();
        $catalogDownloads = CatalogDownload::query()->where('created_at', '>=', $startOfMonth)->count();
        $publishedProducts = Product::query()->where('is_published', true)->count();
        $activeCategories = ProductCategory::query()->where('is_active', true)->count();
        $newApplications = JobApplication::query()->where('status', 'baru')->count();

        $quoteTrend = $this->dailyTrend(QuoteRequest::class);
        $downloadTrend = $this->dailyTrend(CatalogDownload::class);

        $targetProgress = min(100, (int) round(($catalogDownloads / 50) * 100));

        return [
            Stat::make('Lead Penawaran Baru', (string) $newQuotes)
                ->description($monthlyQuotes.' permintaan bulan ini')
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingUp)
                ->icon(Heroicon::OutlinedInboxArrowDown)
                ->chart($quoteTrend)
                ->color('warning')
                ->url(QuoteRequestResource::canViewAny() ? QuoteRequestResource::getUrl('index') : null),

            Stat::make('Unduhan Katalog PDF', (string) $catalogDownloads)
                ->description($targetProgress.'% dari target 50/bulan')
                ->descriptionIcon(Heroicon::OutlinedArrowTrendingUp)
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->chart($downloadTrend)
                ->color('success'),

            Stat::make('Produk Terpublikasi', (string) $publishedProducts)
                ->description($activeCategories.' kategori produk aktif')
                ->descriptionIcon(Heroicon::OutlinedSquares2x2)
                ->icon(Heroicon::OutlinedCube)
                ->color('primary')
                ->url(ProductResource::canViewAny() ? ProductResource::getUrl('index') : null),

            Stat::make('Lamaran Kerja Baru', (string) $newApplications)
                ->description($newApplications > 0 ? 'Menunggu tinjauan HR/QAQC' : 'Tidak ada antrean baru')
                ->descriptionIcon($newApplications > 0 ? Heroicon::OutlinedClock : Heroicon::OutlinedCheckCircle)
                ->icon(Heroicon::OutlinedBriefcase)
                ->color('info')
                ->url(JobApplicationResource::canViewAny() ? JobApplicationResource::getUrl('index') : null),
        ];
    }

    /**
     * Build a lightweight 7-day daily record count array for stat sparklines.
     *
     * @param  class-string<QuoteRequest|CatalogDownload>  $modelClass
     * @return array<int, int>
     */
    protected function dailyTrend(string $modelClass): array
    {
        $days = collect(range(6, 0))
            ->map(fn (int $daysAgo) => now()->subDays($daysAgo)->toDateString());

        $rows = $modelClass::query()
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get(['created_at'])
            ->groupBy(fn ($record): string => $record->created_at?->toDateString() ?? '');

        return $days
            ->map(fn (string $date): int => isset($rows[$date]) ? $rows[$date]->count() : 0)
            ->values()
            ->all();
    }
}
