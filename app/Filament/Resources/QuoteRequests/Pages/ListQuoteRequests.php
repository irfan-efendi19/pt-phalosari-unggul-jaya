<?php

namespace App\Filament\Resources\QuoteRequests\Pages;

use App\Filament\Resources\QuoteRequests\QuoteRequestResource;
use App\Models\QuoteRequest;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListQuoteRequests extends ListRecords
{
    protected static string $resource = QuoteRequestResource::class;

    public function getTabs(): array
    {
        $counts = QuoteRequest::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = (int) $counts->sum();

        $tabs = [
            'all' => Tab::make('Semua')
                ->badge($total > 0 ? $total : null),
        ];

        foreach (QuoteRequest::STATUSES as $key => $label) {
            $count = (int) ($counts[$key] ?? 0);

            $tabs[$key] = Tab::make($label)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', $key))
                ->badge($count > 0 ? $count : null)
                ->badgeColor(match ($key) {
                    'baru' => 'warning',
                    'dihubungi' => 'info',
                    'negosiasi' => 'primary',
                    'selesai' => 'success',
                    'batal' => 'danger',
                });
        }

        return $tabs;
    }
}
