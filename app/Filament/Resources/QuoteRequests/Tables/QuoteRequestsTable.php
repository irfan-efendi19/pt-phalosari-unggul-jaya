<?php

namespace App\Filament\Resources\QuoteRequests\Tables;

use App\Models\ActivityLog;
use App\Models\QuoteRequest;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class QuoteRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference_code')
                    ->label('Kode RFQ')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Kode RFQ disalin')
                    ->weight('bold'),
                TextColumn::make('company')
                    ->label('Perusahaan & PIC')
                    ->searchable()
                    ->description(fn (QuoteRequest $record): string => $record->name.' · '.$record->whatsapp),
                TextColumn::make('business_type')
                    ->label('Jenis Usaha')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('monthly_volume')
                    ->label('Volume/Bln')
                    ->placeholder('-'),
                TextColumn::make('destination_city')
                    ->label('Kota')
                    ->placeholder('-'),
                TextColumn::make('assignee.name')
                    ->label('PIC Sales')
                    ->placeholder('Belum ditugaskan')
                    ->toggleable(isToggledHiddenByDefault: true),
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
                    ->label('Masuk (WIB)')
                    ->dateTime('d M Y H:i', 'Asia/Jakarta')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Lead')
                    ->options(QuoteRequest::STATUSES),
            ])
            ->headerActions([
                Action::make('exportCsv')
                    ->label('Ekspor CSV Lead')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function (): StreamedResponse {
                        ActivityLog::query()->create([
                            'user_id' => Auth::id(),
                            'action' => 'exported',
                            'subject_type' => QuoteRequest::class,
                            'subject_label' => 'CSV Lead Permintaan Penawaran',
                            'description' => 'Mengekspor seluruh data lead permintaan penawaran ke format CSV',
                            'ip_address' => request()->ip(),
                        ]);

                        $filename = 'lead-penawaran-phalosari-'.now()->format('Ymd-His').'.csv';

                        return response()->streamDownload(function (): void {
                            $handle = fopen('php://output', 'w');
                            if ($handle === false) {
                                return;
                            }

                            fwrite($handle, "\xEF\xBB\xBF");
                            fputcsv($handle, [
                                'Kode RFQ',
                                'Tanggal',
                                'Nama PIC',
                                'Perusahaan',
                                'Jenis Usaha',
                                'Email',
                                'WhatsApp',
                                'Produk Diminati',
                                'Volume Bulanan',
                                'Kota Tujuan',
                                'Status',
                                'Catatan',
                            ]);

                            QuoteRequest::query()
                                ->orderByDesc('created_at')
                                ->chunk(200, function ($rows) use ($handle): void {
                                    foreach ($rows as $row) {
                                        fputcsv($handle, [
                                            $row->reference_code,
                                            $row->created_at?->format('Y-m-d H:i:s'),
                                            $row->name,
                                            $row->company,
                                            $row->business_type,
                                            $row->email,
                                            $row->whatsapp,
                                            implode('; ', $row->interested_products ?? []),
                                            $row->monthly_volume,
                                            $row->destination_city,
                                            QuoteRequest::STATUSES[$row->status] ?? $row->status,
                                            $row->notes,
                                        ]);
                                    }
                                });

                            fclose($handle);
                        }, $filename, [
                            'Content-Type' => 'text/csv; charset=UTF-8',
                        ]);
                    }),
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('Chat WA')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn (QuoteRequest $record): string => 'https://wa.me/'.preg_replace('/^0/', '62', preg_replace('/\D+/', '', $record->whatsapp) ?? '').'?text='.rawurlencode("Halo {$record->name} dari {$record->company}, kami dari tim Sales PT. Phalosari Unggul Jaya menindaklanjuti permintaan penawaran {$record->reference_code}."))
                    ->openUrlInNewTab(),
                EditAction::make()
                    ->label('Tindak Lanjut'),
            ])
            ->emptyStateHeading('Belum ada permintaan penawaran')
            ->emptyStateDescription('Permintaan penawaran baru dari formulir situs publik akan muncul di sini.')
            ->emptyStateIcon(Heroicon::OutlinedInboxArrowDown);
    }
}
