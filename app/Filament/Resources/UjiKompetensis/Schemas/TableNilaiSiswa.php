<?php

use Filament\Tables\Columns\TextColumn;

class TableNilaiSiswa
{
    public static function configure(): array
    {
        return [
            TextColumn::make('user.name')
                ->label('Siswa')
                ->searchable(),
            TextColumn::make('asesor.user.name')
                ->label('Asesor')
                ->getStateUsing(fn($record) => $record->asesor ? $record->asesor->user->name : '-'),
            TextColumn::make('pengetahuan')
                ->label('Nilai Pengetahuan'),
            TextColumn::make('skill')
                ->label('Nilai Skill'),
            TextColumn::make('sikap')
                ->label('Nilai Sikap'),
            TextColumn::make('nilai')
                ->label('Nilai Akhir'),
            TextColumn::make('keterangan')
                ->label('Keterangan'),
            TextColumn::make('updated_at')
                ->label('Terakhir Diubah')
                ->since(),
        ];
    }
}
