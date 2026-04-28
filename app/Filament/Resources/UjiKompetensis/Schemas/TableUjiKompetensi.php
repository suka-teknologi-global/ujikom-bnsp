<?php

namespace App\Filament\Resources\UjiKompetensis\Schemas;

use Filament\Tables\Columns\TextColumn;

class TableUjiKompetensi
{
    public static function configure(): array
    {
        return [
            TextColumn::make('program.nama_program')
                ->label('Nama Program')
                ->sortable(),
            TextColumn::make('instansi.nama_instansi')
                ->label('Instansi Peserta')
                ->sortable(),
            TextColumn::make('total_siswa')
                ->label('Total Siswa')
                ->getStateUsing(fn($record) => $record->total_siswa),
            TextColumn::make('skema')
                ->searchable()
                ->sortable(),
            TextColumn::make('kode_uji')
                ->searchable(),
            TextColumn::make('waktu_uji')
                ->dateTime('d F Y')
                ->sortable(),
            TextColumn::make('status_uji')
                ->searchable()
                ->badge()
                ->color(fn($state) => match ($state) {
                    'berjalan' => 'primary',
                    'dibuka' => 'success',
                    'ditutup' => 'danger',
                    default => 'secondary',
                }),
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
