<?php

namespace App\Filament\Resources\UjiKompetensis\Pages;

use App\Filament\Resources\UjiKompetensis\Schemas\FormPenilaianSiswaByAsesor;
use App\Filament\Resources\UjiKompetensis\UjiKompetensiResource;
use App\Models\ListSiswaUjikom;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ManageNilaiSiswa extends ManageRelatedRecords
{
    protected static string $resource = UjiKompetensiResource::class;
    protected static string $relationship = 'siswas';
    protected static ?string $title = 'Manajemen Nilai Siswa';
    protected static ?string $relatedResource = UjiKompetensiResource::class;

    public function table(Table $table): Table
    {
        return $table
            ->inverseRelationship('ujiKompetensi')
            ->heading('Penugasan Siswa per Asesor')
            ->recordTitleAttribute('siswa_id')
            ->columns([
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
            ])
            ->actions([
                ActionGroup::make([
                    Action::make('edit')
                        ->hidden(fn(ListSiswaUjikom $record) => $this->hiddenWhereIsLogggedNotAdminOrAsesor($record))
                        ->disabled(fn(ListSiswaUjikom $record) => !$this->asesorIsAssigned($record))
                        ->label('Nilai Siswa')
                        ->icon('heroicon-o-pencil')
                        ->color('primary')
                        ->schema(fn($schema) => FormPenilaianSiswaByAsesor::configure($schema))
                        ->modalSubmitAction(false)
                        ->action(
                            function (ListSiswaUjikom $record, array $data) {
                                $this->updateSiswaNilai($record, $data);
                            }
                        )
                        ->successNotificationTitle('Nilai siswa berhasil disimpan.'),
                    DeleteAction::make(),
                ])
            ]);
    }

    private function updateSiswaNilai(ListSiswaUjikom $record, array $data): void
    {
        $finalScore = $this->calculateFinalScore($data);
        $keterangan = $this->determineKeterangan($finalScore);
        $record->update([
            'pengetahuan' => $data['pengetahuan'],
            'skill'       => $data['skill'],
            'sikap'       => $data['sikap'],
            'nilai'       => round($finalScore),
            'keterangan'  => $keterangan,
        ]);
        $record->refresh();
    }

    private function calculateFinalScore(array $data): float
    {
        // Contoh perhitungan nilai akhir dengan bobot 40% pengetahuan, 40% skill, dan 20% sikap
        $pengetahuan = $data['pengetahuan'] ?? 0;
        $skill = $data['skill'] ?? 0;
        $sikap = $data['sikap'] ?? 0;
        return ($pengetahuan * 0.2) + ($skill * 0.4) + ($sikap * 0.4);
    }

    private function determineKeterangan(float $finalScore): string
    {
        if ($finalScore >= 91) {
            return 'Sangat Kompeten';
        } elseif ($finalScore >= 75) {
            return 'Kompeten';
        } elseif ($finalScore >= 61) {
            return 'Cukup Kompeten';
        } else {
            return 'Belum Kompeten';
        }
    }

    private function asesorIsAssigned(ListSiswaUjikom $record): bool
    {
        return $record->asesor_id !== null;
    }

    private function hiddenWhereIsLogggedNotAdminOrAsesor(ListSiswaUjikom $record): bool
    {
        $user = auth()->user();
        if (!$user->hasRole('super_admin') && !$user->hasRole('admin') && !$user->hasRole('asesor')) {
            return true;
        }
        if ($user->hasRole('asesor')) {
            return $this->isLoggedAsesorAsigment($record);
        }
        return false;
    }

    private function isLoggedAsesorAsigment(ListSiswaUjikom $record): bool
    {
        $user = auth()->user();
        return $record->asesor->user_id !== $user->id;
    }
}
