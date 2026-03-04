<?php

namespace App\Filament\Resources\Instansis\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class InstansiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_instansi')
                    ->required(),
                TextInput::make('pimpinan'),
                TextInput::make('alamat'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('no_telepon')
                    ->tel(),
                TextInput::make('profile_instansi'),
            ]);
    }
}
