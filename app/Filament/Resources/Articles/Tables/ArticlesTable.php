<?php

namespace App\Filament\Resources\Articles\Tables;

use App\Models\Article;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail_url')
                    ->label('Thumbnail')
                    ->imageWidth(96)
                    ->imageHeight(54)
                    ->defaultImageUrl(asset('images/facilities/potong.png'))
                    ->extraImgAttributes(['class' => 'puj-table-thumb']),
                TextColumn::make('title')
                    ->label('Judul Artikel')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap()
                    ->description(fn (Article $record): string => $record->slug),
                TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (Article $record): string => $record->statusLabel())
                    ->color(fn (Article $record): string => $record->statusColor()),
                TextColumn::make('is_thumbnail_manual')
                    ->label('Sumber Thumbnail')
                    ->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Manual' : 'Otomatis')
                    ->color(fn (bool $state): string => $state ? 'warning' : 'gray')
                    ->toggleable(),
                TextColumn::make('published_at')
                    ->label('Terbit (WIB)')
                    ->dateTime('d M Y H:i', 'Asia/Jakarta')
                    ->placeholder('-')
                    ->sortable(),
                TextColumn::make('author.name')
                    ->label('Penulis')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('published_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(Article::STATUSES),
                SelectFilter::make('category_id')
                    ->label('Kategori')
                    ->relationship('category', 'name'),
                TrashedFilter::make()->label('Sampah (Soft Delete)'),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label('Pratinjau')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->url(fn (Article $record): string => route('articles.preview', $record))
                    ->openUrlInNewTab()
                    ->hidden(fn (Article $record): bool => $record->trashed()),
                Action::make('publish')
                    ->label('Terbitkan')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Article $record): bool => ! $record->trashed() && $record->status !== Article::STATUS_PUBLISHED)
                    ->action(function (Article $record): void {
                        $record->update([
                            'status' => Article::STATUS_PUBLISHED,
                            'published_at' => now(),
                        ]);

                        Notification::make()
                            ->success()
                            ->title('Artikel diterbitkan')
                            ->body("\"{$record->title}\" kini tayang di halaman publik.")
                            ->send();
                    }),
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada artikel')
            ->emptyStateDescription('Mulai tulis artikel & tips seputar produk RPA untuk mengedukasi pelanggan.')
            ->emptyStateIcon(Heroicon::OutlinedNewspaper);
    }
}
