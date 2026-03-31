<?php

namespace App\Filament\Resources\Programs\Schema;

use Filament\Tables\Columns\TextColumn;

class ProgramColumn
{
    public static function configure(): array
    {
        return [
            TextColumn::make('nama_program')
                ->searchable(),
            TextColumn::make('code_program')
                ->searchable()
                ->label('Kode Program'),
            TextColumn::make('nama_program_in_en')
                ->searchable()
                ->label('Nama Program (English)'),
            TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('updated_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ];
    }
}
