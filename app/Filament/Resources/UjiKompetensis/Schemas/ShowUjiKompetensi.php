<?php

namespace App\Filament\Resources\UjiKompetensis\Schemas;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ShowUjiKompetensi
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns([
                        'sm' => 1,
                        'md' => 2,
                        'lg' => 2,
                    ])
                    ->schema([
                        TextEntry::make('program.nama_program')
                            ->label('Nama Program'),
                        TextEntry::make('kode_uji')
                            ->label('Kode Uji Kompetensi'),
                        TextEntry::make('waktu_uji')
                            ->label('Waktu Uji Kompetensi')
                            ->dateTime('d F Y'),
                        TextEntry::make('status_uji')
                            ->label('Status Uji Kompetensi')
                            ->formatStateUsing(fn(string $state): string => match ($state) {
                                'dibuka' => 'Dibuka',
                                'berjalan' => 'Berjalan',
                                'ditutup' => 'Ditutup',
                            })
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'dibuka' => 'warning',
                                'berjalan' => 'success',
                                'ditutup' => 'danger',
                            }),
                    ]),
                Section::make()
                    ->schema([
                        RepeatableEntry::make('asesors')
                            ->contained(false)
                            ->label('Daftar Asesor Uji Kompetensi')
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label('Nama Asesor'),
                                TextEntry::make('user.email')
                                    ->label('Email Asesor'),
                            ])
                            ->columns([
                                'sm' => 1,
                                'md' => 2,
                                'lg' => 2,
                            ]),
                        RepeatableEntry::make('siswas')
                            ->visible(fn() => auth()->user()->hasRole(['admin', 'super_admin', 'asesor']))
                            ->contained(false)
                            ->label('Daftar Peserta Uji Kompetensi')
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label('Nama Siswa'),
                                TextEntry::make('user.email')
                                    ->label('Email Siswa'),
                            ])
                            ->columns([
                                'sm' => 1,
                                'md' => 2,
                                'lg' => 2,
                            ]),
                    ]),
            ]);
    }
}
