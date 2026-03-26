<?php

namespace App\Filament\Resources\Instansis\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FormEditInstansi
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns([
                'sm' => 1,
                'md' => 2,
                'lg' => 2,
            ])
            ->components([
                TextInput::make('nama_instansi')
                    ->required(),
                TextInput::make('alamat'),
                TextInput::make('email')
                    ->label('Email address')
                    ->disabled()
                    ->email(),
                TextInput::make('no_telepon')
                    ->tel(),
                TextInput::make('pimpinan')
                    ->label('Nama Pimpinan'),
                FileUpload::make('profile_instansi')
                    ->label('Profile Instansi')
                    ->disk('public')
                    ->image()
                    ->visibility('public')
                    ->preserveFilenames()
                    ->automaticallyResizeImagesToWidth(400)
                    ->automaticallyResizeImagesToHeight(400)
                    ->directory('profile-instansi')
                    ->maxSize(1024)
                    ->acceptedFileTypes(['image/*']),
            ]);
    }
}
