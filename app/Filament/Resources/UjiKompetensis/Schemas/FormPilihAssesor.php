<?php

namespace App\Filament\Resources\UjiKompetensis\Schemas;

use App\Models\ListAsesorUjikom;
use App\Models\UjiKompetensi;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class FormPilihAssesor
{
    public static function configure(Schema $schema, ?UjiKompetensi $record = null): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Select::make('asesor_id')
                    ->label('Pilih Asesor')
                    ->options(function () use ($record) {
                        $ujiKompetensiId = $record?->id;
                        if (!$ujiKompetensiId) {
                            return [];
                        }

                        $asesors = ListAsesorUjikom::where('uji_kompetensi_id', $ujiKompetensiId)
                            ->with('user')
                            ->get()
                            ->pluck('user.name', 'id');

                        return $asesors;
                    })
                    ->searchable()
                    ->required(),
            ]);
    }
}
