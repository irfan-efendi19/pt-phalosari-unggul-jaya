<?php

namespace App\Filament\Resources\Certifications\Tables;

use App\Models\Certification;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CertificationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sort_order')
                    ->label('#')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ImageColumn::make('logo_url')
                    ->label('Logo')
                    ->imageHeight(34)
                    ->extraImgAttributes(['class' => 'puj-table-logo']),
                TextColumn::make('title')
                    ->label('Sertifikasi')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn (Certification $record): string => $record->issuer),
                TextColumn::make('certificate_number')
                    ->label('Nomor')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Nomor sertifikat disalin')
                    ->badge()
                    ->color('gray'),
                TextColumn::make('valid_until')
                    ->label('Masa Berlaku')
                    ->badge()
                    ->color(function (Certification $record): string {
                        if ($record->is_lifetime || ! $record->valid_until) {
                            return 'success';
                        }

                        if ($record->valid_until->isPast()) {
                            return 'danger';
                        }

                        if (now()->diffInDays($record->valid_until, false) <= 60) {
                            return 'warning';
                        }

                        return 'success';
                    })
                    ->formatStateUsing(fn (Certification $record): string => $record->validityLabel()),
                IconColumn::make('is_published')
                    ->label('Terbit')
                    ->boolean(),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->reorderRecordsTriggerAction(
                fn (Action $action, bool $isReordering): Action => $action
                    ->button()
                    ->label($isReordering ? 'Selesai Mengurutkan' : 'Atur Urutan'),
            )
            ->description('Klik "Atur Urutan" lalu seret baris untuk mengubah urutan tampil sertifikasi.')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada sertifikasi')
            ->emptyStateDescription('Tambahkan sertifikat mutu resmi seperti Halal, ISO, atau NKV.')
            ->emptyStateIcon(Heroicon::OutlinedShieldCheck);
    }
}
