<?php

namespace App\Filament\Resources\UjiKompetensis\Schemas;


use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;

class FormPenilaianSiswaByAsesor
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('input')
                        ->label('Input Nilai')
                        ->icon('heroicon-o-pencil-square')
                        ->schema([
                            TextInput::make('pengetahuan')
                                ->label('Nilai Pengetahuan')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->required(),
                            TextInput::make('skill')
                                ->label('Nilai Skill')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->required(),
                            TextInput::make('sikap')
                                ->label('Nilai Sikap')
                                ->numeric()
                                ->minValue(0)
                                ->maxValue(100)
                                ->required(),
                        ])
                        ->columns(3),

                    Step::make('konfirmasi')
                        ->label('Konfirmasi')
                        ->icon('heroicon-o-check-badge')
                        ->schema([
                            TextInput::make('pengetahuan')
                                ->label('Nilai Pengetahuan')
                                ->disabled()
                                ->numeric(),
                            TextInput::make('skill')
                                ->label('Nilai Skill')
                                ->disabled()
                                ->numeric(),
                            TextInput::make('sikap')
                                ->label('Nilai Sikap')
                                ->disabled()
                                ->numeric(),
                        ]),
                ])
                    ->columnSpanFull()
                    ->submitAction(new HtmlString('
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors duration-200">
                            Simpan Nilai
                        </button>
                    ')),
            ]);
    }
}
