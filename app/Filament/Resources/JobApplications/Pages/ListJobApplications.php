<?php

namespace App\Filament\Resources\JobApplications\Pages;

use App\Filament\Resources\JobApplications\JobApplicationResource;
use App\Models\JobApplication;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListJobApplications extends ListRecords
{
    protected static string $resource = JobApplicationResource::class;

    public function getTabs(): array
    {
        $counts = JobApplication::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $total = (int) $counts->sum();

        $tabs = [
            'all' => Tab::make('Semua')
                ->badge($total > 0 ? $total : null),
        ];

        foreach (JobApplication::STATUSES as $key => $label) {
            $count = (int) ($counts[$key] ?? 0);

            $tabs[$key] = Tab::make($label)
                ->modifyQueryUsing(fn (Builder $query): Builder => $query->where('status', $key))
                ->badge($count > 0 ? $count : null)
                ->badgeColor(match ($key) {
                    'baru' => 'warning',
                    'ditinjau' => 'info',
                    'wawancara' => 'primary',
                    'diterima' => 'success',
                    'ditolak' => 'danger',
                });
        }

        return $tabs;
    }
}
