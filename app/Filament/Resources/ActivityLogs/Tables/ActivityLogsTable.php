<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use App\Models\ActivityLog;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu (WIB)')
                    ->dateTime('d M Y H:i:s', 'Asia/Jakarta')
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label('Admin')
                    ->default('Sistem')
                    ->searchable()
                    ->weight('semibold'),
                TextColumn::make('action')
                    ->label('Aksi')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'created' => 'Dibuat',
                        'updated' => 'Diperbarui',
                        'deleted' => 'Dihapus',
                        'exported' => 'Ekspor Data',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'info',
                        'deleted' => 'danger',
                        'exported' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('description')
                    ->label('Aktivitas')
                    ->searchable()
                    ->wrap()
                    ->description(fn (ActivityLog $record): ?string => filled($record->subject_label) ? $record->subject_label : null),
                TextColumn::make('ip_address')
                    ->label('IP')
                    ->copyable()
                    ->copyMessage('Alamat IP disalin')
                    ->placeholder('-')
                    ->fontFamily('mono')
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('action')
                    ->label('Jenis Aksi')
                    ->options([
                        'created' => 'Dibuat',
                        'updated' => 'Diperbarui',
                        'deleted' => 'Dihapus',
                        'exported' => 'Ekspor Data',
                    ]),
            ])
            ->emptyStateHeading('Belum ada log aktivitas')
            ->emptyStateDescription('Semua perubahan data oleh admin akan tercatat otomatis di sini.')
            ->emptyStateIcon(Heroicon::OutlinedClipboardDocumentList);
    }
}
