<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->weight('bold'),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email disalin'),
                TextColumn::make('phone')
                    ->label('Telepon / WA')
                    ->placeholder('-')
                    ->toggleable(),
                TextColumn::make('role')
                    ->label('Peran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'editor' => 'info',
                        'sales' => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => User::ROLES[$state] ?? ucfirst($state)),
                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->emptyStateHeading('Belum ada pengguna admin')
            ->emptyStateDescription('Tambahkan akun admin beserta perannya untuk mengakses panel ini.')
            ->emptyStateIcon(Heroicon::OutlinedUsers);
    }
}
