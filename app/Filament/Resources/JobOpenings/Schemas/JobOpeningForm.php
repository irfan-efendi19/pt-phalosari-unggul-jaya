<?php

namespace App\Filament\Resources\JobOpenings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class JobOpeningForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Lowongan Pekerjaan')
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Posisi / Jabatan')
                        ->required()
                        ->maxLength(160)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, callable $set) => filled($state) ? $set('slug', Str::slug((string) $state)) : null),
                    TextInput::make('slug')
                        ->label('Slug URL')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(180),
                    TextInput::make('department')
                        ->label('Departemen')
                        ->required()
                        ->placeholder('cth: QAQC & Keamanan Pangan'),
                    TextInput::make('location')
                        ->label('Lokasi Penempatan')
                        ->required()
                        ->placeholder('cth: Plant Produksi — Jawa Timur'),
                    Select::make('employment_type')
                        ->label('Status Kepegawaian')
                        ->options([
                            'Penuh Waktu' => 'Penuh Waktu',
                            'Kontrak' => 'Kontrak',
                            'Magang' => 'Magang',
                        ])
                        ->default('Penuh Waktu')
                        ->required(),
                    TextInput::make('experience_level')
                        ->label('Pengalaman Minimal')
                        ->placeholder('cth: Minimal 1 tahun di industri pangan'),
                    DatePicker::make('deadline')
                        ->label('Batas Akhir Lamaran'),
                    TextInput::make('sort_order')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0),
                    Textarea::make('description')
                        ->label('Deskripsi Pekerjaan')
                        ->rows(4)
                        ->required()
                        ->columnSpanFull(),
                    Textarea::make('requirements')
                        ->label('Kualifikasi & Persyaratan')
                        ->rows(5)
                        ->required()
                        ->columnSpanFull(),
                    Textarea::make('benefits')
                        ->label('Fasilitas & Tunjangan')
                        ->rows(3)
                        ->columnSpanFull(),
                    Toggle::make('is_published')
                        ->label('Aktif Dibuka')
                        ->default(true),
                ]),
        ]);
    }
}
