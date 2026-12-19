<?php

namespace App\Filament\Resources\QuoteRequests\Schemas;

use App\Models\QuoteRequest;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QuoteRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Data Calon Pembeli B2B')
                ->columns(2)
                ->schema([
                    TextInput::make('reference_code')->label('Kode Referensi')->disabled(),
                    TextInput::make('company')->label('Nama Perusahaan / Usaha')->disabled(),
                    TextInput::make('name')->label('Nama PIC')->disabled(),
                    TextInput::make('business_type')->label('Jenis Usaha')->disabled(),
                    TextInput::make('email')->label('Email')->disabled(),
                    TextInput::make('whatsapp')->label('Nomor WhatsApp')->disabled(),
                    TextInput::make('monthly_volume')->label('Perkiraan Volume / Bulan')->disabled(),
                    TextInput::make('destination_city')->label('Kota Tujuan Pengiriman')->disabled(),
                    TagsInput::make('interested_products')
                        ->label('Produk Diminati')
                        ->disabled()
                        ->columnSpanFull(),
                    Textarea::make('notes')
                        ->label('Catatan Calon Pembeli')
                        ->rows(3)
                        ->disabled()
                        ->columnSpanFull(),
                ]),

            Section::make('Tindak Lanjut Tim Sales')
                ->columns(2)
                ->schema([
                    Select::make('status')
                        ->label('Status Lead')
                        ->options(QuoteRequest::STATUSES)
                        ->required(),
                    Select::make('assigned_to')
                        ->label('PIC Sales')
                        ->relationship('assignee', 'name')
                        ->searchable()
                        ->preload(),
                    Textarea::make('admin_notes')
                        ->label('Catatan Internal Sales')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
