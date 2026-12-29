<?php

namespace App\Filament\Resources\JobApplications\Tables;

use App\Models\JobApplication;
use App\Services\MediaDiskResolver;
use App\Services\MediaStorageService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class JobApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('applicant_name')
                    ->label('Nama Pelamar')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn (JobApplication $record): string => $record->email),
                TextColumn::make('phone')
                    ->label('WhatsApp / HP')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->iconColor('success')
                    ->url(fn (JobApplication $record): ?string => $record->whatsappUrl())
                    ->openUrlInNewTab()
                    ->searchable(),
                TextColumn::make('jobOpening.title')
                    ->label('Lowongan')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('city')
                    ->label('Domisili')
                    ->placeholder('-'),
                TextColumn::make('education')
                    ->label('Pendidikan')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'baru' => 'warning',
                        'ditinjau' => 'info',
                        'wawancara' => 'primary',
                        'diterima' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => JobApplication::STATUSES[$state] ?? ucfirst($state)),
                TextColumn::make('created_at')
                    ->label('Dikirim (WIB)')
                    ->dateTime('d M Y H:i', 'Asia/Jakarta')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(JobApplication::STATUSES),
                SelectFilter::make('job_opening_id')
                    ->label('Lowongan')
                    ->relationship('jobOpening', 'title'),
            ])
            ->recordActions([
                Action::make('whatsapp')
                    ->label('Chat WA')
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn (JobApplication $record): ?string => $record->whatsappUrl())
                    ->openUrlInNewTab(),
                Action::make('downloadCv')
                    ->label('Unduh CV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->action(function (JobApplication $record) {
                        return app(MediaStorageService::class)->download(
                            objectKey: $record->cv_path,
                            targetDisk: MediaDiskResolver::cvDisk(),
                            downloadName: basename($record->cv_path),
                            scope: 'private',
                        );
                    }),
                EditAction::make()
                    ->label('Tinjau'),
            ])
            ->emptyStateHeading('Belum ada pelamar')
            ->emptyStateDescription('Lamaran kerja yang dikirim melalui halaman karier publik akan muncul di sini.')
            ->emptyStateIcon(Heroicon::OutlinedUserGroup);
    }
}
