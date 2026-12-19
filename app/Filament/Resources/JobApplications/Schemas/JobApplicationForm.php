<?php

namespace App\Filament\Resources\JobApplications\Schemas;

use App\Models\JobApplication;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JobApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Profil Pelamar')
                ->columns(2)
                ->schema([
                    Select::make('job_opening_id')
                        ->label('Posisi Dilamar')
                        ->relationship('jobOpening', 'title')
                        ->disabled(),
                    TextInput::make('applicant_name')->label('Nama Pelamar')->disabled(),
                    TextInput::make('email')->label('Email')->disabled(),
                    TextInput::make('phone')->label('Nomor WhatsApp / HP')->disabled(),
                    TextInput::make('city')->label('Kota Domisili')->disabled(),
                    TextInput::make('education')->label('Pendidikan Terakhir')->disabled(),
                    TextInput::make('experience_years')->label('Pengalaman')->disabled(),
                    TextInput::make('cv_path')->label('File CV')->disabled(),
                    Textarea::make('cover_letter')->label('Ringkasan / Catatan Pelamar')->rows(4)->disabled()->columnSpanFull(),
                ]),
            Section::make('Tindak Lanjut HR')
                ->columns(1)
                ->schema([
                    Select::make('status')
                        ->label('Status Seleksi')
                        ->options(JobApplication::STATUSES)
                        ->required(),
                    Textarea::make('notes')
                        ->label('Catatan HR / Pewawancara')
                        ->rows(3),
                ]),
        ]);
    }
}
