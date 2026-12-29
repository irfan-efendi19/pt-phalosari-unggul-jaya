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
            ->recordUrl(fn (QuoteRequest $record): ?string => QuoteRequestResource::canEdit($record)
                ? QuoteRequestResource::getUrl('edit', ['record' => $record])
                : null)
            ->columns([
                TextColumn::make('reference_code')
                    ->label('Kode RFQ')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Kode RFQ disalin')
                    ->weight('bold'),
                TextColumn::make('company')
                    ->label('Perusahaan & PIC')
                    ->description(fn (QuoteRequest $record): string => $record->name.' · '.$record->business_type),
                TextColumn::make('monthly_volume')
                    ->label('Estimasi Volume')
                    ->placeholder('-'),
                TextColumn::make('destination_city')
                    ->label('Kota Tujuan')
                    ->placeholder('-'),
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
                    ->since()
                    ->tooltip(fn (QuoteRequest $record): ?string => $record->created_at?->timezone('Asia/Jakarta')->format('d M Y H:i') ? $record->created_at->timezone('Asia/Jakarta')->format('d M Y H:i').' WIB' : null),
            ])
            ->headerActions([
                Action::make('viewAll')
                    ->label('Lihat semua')
                    ->icon(Heroicon::OutlinedArrowRight)
                    ->iconPosition('after')
                    ->url(QuoteRequestResource::getUrl('index'))
                    ->color('gray'),
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('Chat WA')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->color('success')
                    ->url(fn (QuoteRequest $record): string => 'https://wa.me/'.preg_replace('/^0/', '62', preg_replace('/\D+/', '', $record->whatsapp) ?? '').'?text='.rawurlencode("Halo {$record->name} dari {$record->company}, kami dari tim Sales PT. Phalosari Unggul Jaya menindaklanjuti permintaan penawaran {$record->reference_code}."))
                    ->openUrlInNewTab(),
            ])
            ->emptyStateHeading('Belum ada permintaan penawaran')
            ->emptyStateDescription('Permintaan penawaran dari situs publik akan muncul di sini.')
            ->emptyStateIcon(Heroicon::OutlinedInboxArrowDown)
            ->paginated(false);
    }
}
