<?php

namespace App\Filament\Resources\Programs\Schema;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CreateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nama_program')
                    ->required(),
                TextInput::make('code_program')
                    ->required()
                    ->label('Kode Program'),
                TextInput::make('nama_program_in_en')
                    ->required()
                    ->label('Nama Program (English)'),
            ]);
    }
}
