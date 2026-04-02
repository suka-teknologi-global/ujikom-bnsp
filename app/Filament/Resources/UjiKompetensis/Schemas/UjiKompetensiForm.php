<?php

namespace App\Filament\Resources\UjiKompetensis\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UjiKompetensiForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('programs.nama_program')
                    ->label('Program')
                    ->relationship('program', 'nama_program')
                    ->required(),
                TextInput::make('skema')
                    ->label('Skema Uji Kompetensi')
                    ->required(),
                TextInput::make('skema_in_en')
                    ->label('Skema Uji Kompetensi (English)')
                    ->required(),
                Hidden::make('kode_uji'),
                DateTimePicker::make('waktu_uji')
                    ->required()
                    ->displayFormat('d F Y')
                    ->native(false),
                Select::make('status_uji')
                    ->label('Status Uji Kompetensi')
                    ->options([
                        'dibuka' => 'Dibuka',
                        'berjalan' => 'Berjalan',
                        'ditutup' => 'Ditutup',
                    ])
                    ->required(),
                Select::make('instansi_id')
                    ->label('Instansi Peserta')
                    ->relationship('instansi', 'nama_instansi')
                    ->searchDebounce(500)
                    ->required(),
                TextInput::make('link_post_test')
                    ->label('Link Post Test')
                    ->url()
                    ->required(),
                TextInput::make('link_jawaban_post_test')
                    ->label('Link Jawaban Post Test')
                    ->url()
                    ->required(),
                FileUpload::make('file_soal_uji')
                    ->label('File Soal Uji Kompetensi')
                    ->disk('public')
                    ->preserveFilenames()
                    ->directory('storage/soal-ujikom')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(10240) // 10 MB
                    ->columnSpanFull()
                    ->required(),
                Repeater::make('asesors')
                    ->columnSpanFull()
                    ->relationship('asesors')
                    ->schema([
                        Select::make('user_id')
                            ->label('Asesor')
                            ->relationship('user', 'name', fn($query) => $query->whereHas('roles', fn($query) => $query->where('name', 'asesor')))
                            ->searchDebounce(500)
                            ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                            ->required(),
                    ])
                    ->columns(1)
                    ->createItemButtonLabel('Tambah Asesor'),
            ]);
    }
}
