<?php

namespace App\Filament\Resources\UjiKompetensis\Pages;

use App\Filament\Resources\UjiKompetensis\Schemas\FormPenilaianSiswaByAsesor;
use App\Filament\Resources\UjiKompetensis\UjiKompetensiResource;
use App\Models\ListSiswaUjikom;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;
use TableNilaiSiswa;
use Filament\Actions\BulkAction;

class ManageNilaiSiswa extends ManageRelatedRecords
{
    protected static string $resource = UjiKompetensiResource::class;
    protected static string $relationship = 'siswas';
    protected static ?string $title = 'Manajemen Nilai Siswa';
    protected static ?string $relatedResource = UjiKompetensiResource::class;
    protected $listeners = [
        'echo-private:admin-channel,SiswaMendaftarUjikom' => 'refreshTable',
    ];

    public function refreshTable()
    {
        $this->dispatch('refreshTable');
    }

    public function table(Table $table): Table
    {
        return $table
            ->inverseRelationship('ujiKompetensi')
            ->heading('Penugasan Siswa per Asesor')
            ->recordTitleAttribute('siswa_id')
            ->columns(TableNilaiSiswa::configure())
            ->modifyQueryUsing(function ($query) {
                $user = auth()->user();

                // Jika role asesor, hanya tampilkan siswa yang ditugaskan kepadanya
                if ($user->hasRole('asesor')) {
                    $query->whereHas('asesors', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    });
                }

                return $query;
            })
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('cetak_sertifikat_bulk')
                        ->label('Cetak Sertifikat')
                        ->icon('heroicon-o-document-text')
                        ->color('primary')
                        ->requiresConfirmation()
                        ->modalHeading('Cetak Sertifikat')
                        ->modalDescription('Anda akan membuat sertifikat untuk  siswa yang dipilih. Lanjutkan?')
                        ->modalSubmitActionLabel('Ya, Buat Sertifikat')
                        ->action(function ($records) {
                            $this->bulkGenerateCertifikat($records);
                        }),
                    DeleteBulkAction::make(),
                ]),
            ])
            ->actions(
                ActionGroup::make([
                    Action::make('edit')
                        ->hidden(fn(ListSiswaUjikom $record) => $this->hiddenWhereIsLogggedNotAdminOrAsesor($record))
                        ->disabled(fn(ListSiswaUjikom $record) => !$this->asesorIsAssigned($record))
                        ->label('Nilai Siswa')
                        ->icon('heroicon-o-pencil')
                        ->color('primary')
                        ->fillForm(fn(ListSiswaUjikom $record): array => [
                            'pengetahuan' => $record->pengetahuan,
                            'skill' => $record->skill,
                            'sikap' => $record->sikap,
                        ])
                        ->schema(fn($schema) => FormPenilaianSiswaByAsesor::configure($schema))
                        ->modalSubmitAction(false)
                        ->action(
                            function (ListSiswaUjikom $record, array $data) {
                                $this->updateSiswaNilai($record, $data);
                            }
                        )
                        ->successNotificationTitle('Nilai siswa berhasil disimpan.'),
                    Action::make('cetak_sertifikat')
                        ->hidden(fn(ListSiswaUjikom $record) => $this->getNotKompoetenSiswaIds($record))
                        ->label('Cetak Sertifikat')
                        ->icon('heroicon-o-document-text')
                        ->url(fn(ListSiswaUjikom $record) => route('cetak.sertifikat', ['record' => $record->id])),
                    DeleteAction::make(),
                ])
            );
    }

    public function getTable(): Table
    {
        return parent::getTable();
    }

    private function getNotKompoetenSiswaIds(ListSiswaUjikom $record)
    {
        return $record->keterangan == "Belum Kompeten";
    }

    private function updateSiswaNilai(ListSiswaUjikom $record, array $data): void
    {
        $finalScore = $this->calculateFinalScore($data);
        $keterangan = $this->determineKeterangan($finalScore, $data['sikap'] ?? 0);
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
        $pengetahuan = $data['pengetahuan'] ?? 0;
        $skill = $data['skill'] ?? 0;
        $sikap = $data['sikap'] ?? 0;
        return ($pengetahuan * 0.3) + ($skill * 0.7);
    }

    private function determineKeterangan(float $finalScore, float $nilaiSikap): string
    {
        if ($nilaiSikap < 75) {
            return 'Belum Kompeten';
        }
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
        return $record->asesors->user_id !== $user->id;
    }

    private function bulkGenerateCertifikat($records): void
    {
        $recordIds = $records->pluck('id')->toArray();
        $url = route('cetak.sertifikat.bulk.get') . '?ids=' . implode(',', $recordIds);
        redirect()->to($url);
    }
}
