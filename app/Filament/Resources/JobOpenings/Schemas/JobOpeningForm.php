<?php

namespace App\Filament\Resources\JobOpenings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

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
                        ->maxLength(160),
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
                    Textarea::make('description')
                        ->label('Deskripsi Pekerjaan')
                        ->rows(4)
                        ->required()
                        ->columnSpanFull(),
                    Repeater::make('requirements_points')
                        ->label('Kualifikasi & Persyaratan')
                        ->helperText('Tambahkan setiap kualifikasi sebagai poin terpisah.')
                        ->simple(
                            TextInput::make('point')
                                ->placeholder('cth: Pendidikan minimal S1 Teknologi Pangan')
                                ->required(),
                        )
                        ->addActionLabel('Tambah poin')
                        ->reorderable()
                        ->minItems(1)
                        ->required()
                        ->columnSpanFull(),
                    Repeater::make('benefits_points')
                        ->label('Fasilitas & Tunjangan')
                        ->helperText('Tambahkan setiap fasilitas atau tunjangan sebagai poin terpisah (opsional).')
                        ->simple(
                            TextInput::make('point')
                                ->placeholder('cth: BPJS Kesehatan & Ketenagakerjaan')
                                ->required(),
                        )
                        ->addActionLabel('Tambah poin')
                        ->reorderable()
                        ->defaultItems(0)
                        ->columnSpanFull(),
                    Toggle::make('is_published')
                        ->label('Aktif Dibuka')
                        ->default(true),
                ]),
        ]);
    }
}
