<?php

namespace App\Filament\Resources\Certifications\Schemas;

use App\Filament\Support\OptimizedFileUpload;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CertificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Detail Sertifikat Resmi')
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Nama Sertifikasi')
                        ->required()
                        ->maxLength(180),
                    TextInput::make('issuer')
                        ->label('Lembaga Penerbit')
                        ->required()
                        ->maxLength(180),
                    TextInput::make('certificate_number')
                        ->label('Nomor Sertifikat')
                        ->required()
                        ->maxLength(120),
                    TextInput::make('sort_order')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0),
                    DatePicker::make('issued_at')
                        ->label('Tanggal Terbit'),
                    DatePicker::make('valid_until')
                        ->label('Berlaku Hingga'),
                    Toggle::make('is_lifetime')
                        ->label('Berlaku Tetap (Seumur Hidup / Selama Sesuai Standar)')
                        ->default(false),
                    Toggle::make('is_published')
                        ->label('Tampilkan di Halaman Publik')
                        ->default(true),
                    Textarea::make('scope')
                        ->label('Ruang Lingkup Sertifikasi')
                        ->rows(2)
                        ->columnSpanFull(),
                    Textarea::make('description')
                        ->label('Penjelasan Tambahan')
                        ->rows(3)
                        ->columnSpanFull(),
                    OptimizedFileUpload::configureImage(
                        FileUpload::make('logo_path')
                            ->label('Logo Lembaga (Opsional)'),
                        directory: 'certifications/logos',
                    ),
                    OptimizedFileUpload::configureDocumentOrImage(
                        FileUpload::make('document_path')
                            ->label('Dokumen Sertifikat (PDF / Gambar)'),
                        directory: 'certifications/documents',
                        documentMimes: ['application/pdf'],
                    ),
                ]),
        ]);
    }
}
