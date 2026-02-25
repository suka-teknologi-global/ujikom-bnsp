<?php

namespace App\Filament\Resources\UjiKompetensis\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FormPenilaianSiswaByAsesor
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('pengetahuan')
                    ->label('Nilai Pengetahuan')
                    ->numeric()
                    ->required(),
                TextInput::make('skill')
                    ->label('Nilai Skill')
                    ->numeric()
                    ->required(),
                TextInput::make('sikap')
                    ->label('Nilai Sikap')
                    ->numeric()
                    ->required(),
            ])->columns([
                'sm' => 1,
                'md' => 2,
                'lg' => 3,
            ]);
    }
}
