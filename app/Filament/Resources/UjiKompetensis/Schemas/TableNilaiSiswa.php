<?php

use Filament\Tables\Columns\TextColumn;

class TableNilaiSiswa
{
    public static function configure(): array
    {
        return [
            TextColumn::make("nomor_sertifikat")
                ->label('Nomor Sertifikat')
                ->searchable(),
            TextColumn::make('user.name')
                ->label('Siswa')
                ->searchable(),
            TextColumn::make('asesors.user.name')
                ->label('Asesor')
                ->getStateUsing(fn($record) => $record->asesors ? $record->asesors->user->name : '-'),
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
            TextColumn::make('link_sertifikat')
                ->label('Link Sertifikat')
                ->formatStateUsing(fn($state) => $state ? 'Tersedia' : 'Belum Tersedia')
                ->url(fn($record) => $record->link_sertifikat ? asset('storage/' . $record->link_sertifikat) : null)
                ->openUrlInNewTab(),
        ];
    }
}
