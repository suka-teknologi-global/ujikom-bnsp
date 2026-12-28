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
            TextColumn::make('asesors.user.name')
                ->label('Asesor')
                ->getStateUsing(fn($record) => $record->asesors ? $record->asesors->user->name : '-'),
            TextColumn::make('pengetahuan')
                ->label('Nilai Pengetahuan'),
            TextColumn::make('presensi_benar')
                ->label('Jawaban Benar')
                ->state(function ($record) {
                    $attempt = self::latestPresensiAttempt($record);

                    return $attempt?->status === 'sudah_diisi'
                        ? $attempt->jawabans->where('benar', true)->count()
                        : '-';
                }),
            TextColumn::make('presensi_salah')
                ->label('Jawaban Salah')
                ->state(function ($record) {
                    $attempt = self::latestPresensiAttempt($record);

                    return $attempt?->status === 'sudah_diisi'
                        ? $attempt->jawabans->where('benar', false)->count()
                        : '-';
                }),
            TextColumn::make('presensi_dijawab')
                ->label('Soal Dijawab')
                ->state(fn ($record) => self::latestPresensiAttempt($record)?->jawabans->count() ?? 0),
            TextColumn::make('skill')
                ->label('Nilai Skill'),
            TextColumn::make('sikap')
                ->label('Nilai Sikap'),
            TextColumn::make('nilai')
                ->label('Nilai Akhir'),
            TextColumn::make('keterangan')
                ->label('Keterangan'),
            TextColumn::make('link_sertifikat')
                ->label('Sertifikat')
                ->formatStateUsing(fn($state, $record) => $record->nilai !== null && $record->nilai >= 61 ? 'Cetak Sertifikat' : 'Belum Tersedia')
                ->url(fn($record) => $record->nilai !== null && $record->nilai >= 61 ? route('cetak.sertifikat', ['record' => $record->id]) : null)
                ->openUrlInNewTab(),
        ];
    }

    private static function latestPresensiAttempt($record)
    {
        return $record->presensiAttempts
            ->where('user_id', $record->user_id)
            ->whereIn('status', ['sudah_diisi', 'sedang_dikerjakan'])
            ->sortByDesc('attempt_number')
            ->first();
    }
}
