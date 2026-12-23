<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\QuoteRequests\QuoteRequestResource;
use App\Models\QuoteRequest;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestQuoteRequestsWidget extends TableWidget
{
    protected static ?string $heading = 'Permintaan Penawaran Terbaru';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(QuoteRequest::query()->latest()->limit(5))
            ->columns([
                TextColumn::make('reference_code')
                    ->label('Kode RFQ')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('company')
                    ->label('Perusahaan')
                    ->description(fn (QuoteRequest $record): string => $record->name.' · '.$record->business_type),
                TextColumn::make('monthly_volume')
                    ->label('Estimasi Volume'),
                TextColumn::make('destination_city')
                    ->label('Kota Tujuan'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'baru' => 'warning',
                        'dihubungi' => 'info',
                        'negosiasi' => 'primary',
                        'selesai' => 'success',
                        'batal' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => QuoteRequest::STATUSES[$state] ?? ucfirst($state)),
                TextColumn::make('created_at')
                    ->label('Masuk')
                    ->since(),
            ])
            ->headerActions([
                Action::make('viewAll')
                    ->label('Lihat semua')
                    ->icon(Heroicon::OutlinedArrowRight)
                    ->iconPosition('after')
                    ->url(QuoteRequestResource::getUrl('index'))
                    ->color('gray'),
            ])
            ->emptyStateHeading('Belum ada permintaan penawaran')
            ->emptyStateDescription('Permintaan penawaran dari situs publik akan muncul di sini.')
            ->emptyStateIcon(Heroicon::OutlinedInboxArrowDown)
            ->paginated(false);
    }
}
