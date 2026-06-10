<?php

namespace App\Filament\Resources\Certificates\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;

class CertificateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Sertifikat')
                    ->required(),

                TextInput::make('issuing_organization')
                    ->label('Organisasi Penerbit')
                    ->placeholder('Contoh: Dicoding, Udemy, Google')
                    ->required(),

                DatePicker::make('issue_date')
                    ->label('Tanggal Terbit')
                    ->required(),

                TextInput::make('credential_url')
                    ->label('URL Kredensial / Link Verifikasi')
                    ->url()
                    ->placeholder('https://...'),

                FileUpload::make('image_path')
                    ->label('Foto / Scan Sertifikat')
                    ->image()
                    ->directory('certificates')
                    ->required(),
            ]);
    }
}