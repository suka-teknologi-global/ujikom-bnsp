<?php

namespace App\Filament\Resources\UjiKompetensis\Pages;

use App\Filament\Resources\UjiKompetensis\Schemas\FormPenilaianSiswaByAsesor;
use App\Filament\Resources\UjiKompetensis\UjiKompetensiResource;
use App\Jobs\UnduhSekumpulanSertifikatSiswa;
use App\Models\ListSiswaUjikom;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use TableNilaiSiswa;

class ManageNilaiSiswa extends ManageRelatedRecords
{
    protected static string $resource = UjiKompetensiResource::class;
    protected static string $relationship = 'siswas';
    protected static ?string $title = 'Manajemen Nilai Siswa';
    protected static ?string $relatedResource = UjiKompetensiResource::class;
    protected $listeners = [
        'echo-private:admin-channel,SiswaMendaftarUjikom' => 'refreshTable',
    ];

    protected function getHeaderActions(): array
    {
        return [];
    }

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
            ->recordAction(null)
            ->columns(TableNilaiSiswa::configure())
            ->filters([
                SelectFilter::make('nilai')
                    ->label('Status Penilaian')
                    ->options([
                        'belum_dinilai' => 'Belum Dinilai',
                        'sudah_dinilai' => 'Sudah Dinilai',
                    ])
                    ->query(function ($query, $value) {
                        if ($value === 'belum_dinilai') {
                            $query->whereNull('nilai');
                        } elseif ($value === 'sudah_dinilai') {
                            $query->whereNotNull('nilai');
                        }
                    }),
                Filter::make('duplicate_name')
                    ->label('Nama Siswa Sama')
                    ->query(function ($query) {
                        $query->whereIn('user_id', function ($subQuery) {
                            $subQuery->select('users.id')
                                ->from('users')
                                ->joinSub(

                                    $this->duplicateNameSubquery(),
                                    'dup_names',
                                    function ($join) {
                                        $join->on('users.name', '=', 'dup_names.name');
                                    }
                                );
                        });
                    }),
                Filter::make('duplicate_nisn')
                    ->label('NISN Sama')
                    ->query(function ($query) {
                        $query->whereIn('user_id', function ($subQuery) {
                            $subQuery->select('detail_users.user_id')
                                ->from('detail_users')
                                ->joinSub(
                                    $this->duplicateNisnSubquery(),
                                    'dup_nisn',
                                    function ($join) {
                                        $join->on('detail_users.nisn', '=', 'dup_nisn.nisn');
                                    }
                                );
                        });
                    }),
            ])
            ->filtersTriggerAction(
                fn(Action $action) => $action
                    ->button()
                    ->label('Filter'),
            )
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
                    BulkAction::make('unduh_sertifikat_bulk')
                        ->label('Unduh Sertifikat (.ZIP)')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('success')
                        ->action(function ($records) {
                            $recordIds = $records->pluck('id')->toArray();
                            UnduhSekumpulanSertifikatSiswa::dispatch($recordIds, auth()->id());

                            Notification::make()
                                ->title('Proses unduh dimulai')
                                ->body('Arsip sertifikat sedang diproses. Notifikasi akan dikirim saat siap.')
                                ->success()
                                ->send();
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
                            'nilai_akhir' => $record->nilai,
                            'keterangan' => $record->keterangan,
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
                    DeleteAction::make()->hidden(fn(ListSiswaUjikom $record) => $this->hiddenWhereIsLoggedIsAssesor($record)),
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

    private function hiddenWhereIsLoggedIsAssesor(ListSiswaUjikom $record): bool
    {
        $user = auth()->user();
        if ($user->hasRole('asesor')) {
            return true;
        }
        return false;
    }

    private function isLoggedAsesorAsigment(ListSiswaUjikom $record): bool
    {
        $user = auth()->user();
        return $record->asesors->user_id !== $user->id;
    }

    private function duplicateNameSubquery()
    {
        return \Illuminate\Support\Facades\DB::table('users')
            ->select('name')
            ->groupBy('name')
            ->havingRaw('COUNT(*) > 1');
    }

    private function duplicateNisnSubquery()
    {
        return \Illuminate\Support\Facades\DB::table('detail_users')
            ->select('nisn')
            ->whereNotNull('nisn')
            ->groupBy('nisn')
            ->havingRaw('COUNT(*) > 1');
    }

    private function bulkGenerateCertifikat($records): void
    {
        $recordIds = $records->pluck('id')->toArray();
        $url = route('cetak.sertifikat.bulk.get') . '?ids=' . implode(',', $recordIds);
        redirect()->to($url);
    }
}
