<?php

namespace App\Filament\Resources\UjiKompetensis\Schemas;


use Filament\Forms\Components\Placeholder;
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
                            Placeholder::make('rentang_nilai')
                                ->label('Ketentuan Nilai')
                                ->content(new HtmlString('<ul class="list-disc pl-5 text-sm text-gray-600">
                                    <li>Nilai sikap <b>Kurang dari</b>  75 otomatis Belum Kompeten.</li>
                                    <li>Nilai akhir <b>Lebih dari sama dengan</b> 91: Sangat Kompeten.</li>
                                    <li>Nilai akhir <b>Lebih dari sama dengan</b> 75: Kompeten.</li>
                                    <li>Nilai akhir <b>Lebih dari sama dengan</b> 61: Cukup Kompeten.</li>
                                    <li>Nilai akhir <b>Kurang dari</b> 61: Belum Kompeten.</li>
                                </ul>'))
                                ->columnSpanFull(),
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
                                ->maxValue(100),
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
                    ->startOnStep(1)
                    ->columnSpanFull()
                    ->submitAction(new HtmlString('
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-primary-600 border border-transparent rounded-md font-semibold text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 transition-colors duration-200">
                            Simpan Nilai
                        </button>
                    ')),
            ]);
    }
}
