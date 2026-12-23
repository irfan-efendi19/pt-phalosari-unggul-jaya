<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Akun Admin')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(120),
                    TextInput::make('email')
                        ->label('Email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true),
                    Select::make('role')
                        ->label('Peran Akses')
                        ->options(User::ROLES)
                        ->required(),
                    TextInput::make('phone')
                        ->label('Nomor Telepon / WhatsApp'),
                    TextInput::make('password')
                        ->label('Kata Sandi')
                        ->password()
                        ->dehydrateStateUsing(fn ($state): string => Hash::make((string) $state))
                        ->dehydrated(fn ($state): bool => filled($state))
                        ->required(fn (string $operation): bool => $operation === 'create'),
                    Toggle::make('is_active')
                        ->label('Akun Aktif')
                        ->default(true),
                ]),
        ]);
    }
}
