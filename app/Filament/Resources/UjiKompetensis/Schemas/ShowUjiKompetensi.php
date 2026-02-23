<?php

namespace App\Filament\Resources\UjiKompetensis\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ShowUjiKompetensi
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('program.nama_program')
                    ->label('Nama Program'),
                TextEntry::make('kode_uji')
                    ->label('Kode Uji Kompetensi'),
                TextEntry::make('waktu_uji')
                    ->label('Waktu Uji Kompetensi')
                    ->dateTime('d F Y'),
                TextEntry::make('status_uji')
                    ->label('Status Uji Kompetensi'),
            ]);
    }
}
