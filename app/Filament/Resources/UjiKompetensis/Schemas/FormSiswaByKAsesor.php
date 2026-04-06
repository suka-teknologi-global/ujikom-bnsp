<?php

namespace App\Filament\Resources\UjiKompetensis\Schemas;

use App\Models\ListAsesorUjikom;
use App\Models\ListSiswaUjikom;
use App\Models\UjiKompetensi;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class FormSiswaByKAsesor
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Placeholder::make('total_siswa_ujikom')
                    ->label('Total Siswa di Uji Kompetensi')
                    ->content(fn(UjiKompetensi $record): string => (string) ListSiswaUjikom::query()
                        ->where('uji_kompetensi_id', $record->id)
                        ->count()),
                Repeater::make('assignments')
                    ->reorderable(false)
                    ->label('Penugasan Asesor ke Siswa')
                    ->columns([
                        'sm' => 1,
                        'md' => 1,
                        'lg' => 1,
                    ])
                    ->schema([
                        Select::make('asesor_id')
                            ->label('Pilih Asesor')
                            ->options(fn(UjiKompetensi $record) => ListAsesorUjikom::query()
                                ->where('uji_kompetensi_id', $record->id)
                                ->with('user')
                                ->get()
                                ->mapWithKeys(fn($asesor) => [$asesor->id => $asesor->user->name]))
                            ->searchable()
                            ->optionsLimit(10)
                            ->preload()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->required(),
                        Placeholder::make('jumlah_siswa_asesor')
                            ->label('Jumlah Siswa yang Dinilai')
                            ->content(function ($get): string {
                                $siswaIds = (array) $get('siswa_ids');

                                return (string) count($siswaIds);
                            }),
                        CheckboxList::make('siswa_ids')
                            ->label('Pilih Siswa yang Akan Dinilai Asesor Ini')
                            ->options(fn(UjiKompetensi $record) => ListSiswaUjikom::query()
                                ->where('uji_kompetensi_id', $record->id)
                                ->with('user')
                                ->get()
                                ->mapWithKeys(fn($siswa) => [$siswa->id => $siswa->user->name]))
                            ->live()
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->columns([
                                'sm' => 1,
                                'md' => 2,
                                'lg' => 3,
                            ])
                            ->required(),
                    ]),
            ]);
    }
}
