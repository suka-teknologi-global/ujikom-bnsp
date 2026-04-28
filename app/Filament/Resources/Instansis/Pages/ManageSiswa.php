<?php

namespace App\Filament\Resources\Instansis\Pages;

use App\Filament\Resources\Instansis\InstansiResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\ListSiswaUjikom;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\DB;

class ManageSiswa extends ManageRelatedRecords
{
    protected static string $resource = InstansiResource::class;

    protected static string $relationship = 'users';

    protected static ?string $relatedResource = UserResource::class;

    protected static ?string $title = 'Daftar Siswa Instansi';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate_nomor_sertifikat')
                ->label('Generate Nomor Sertifikat')
                ->icon('heroicon-o-document-text')
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Generate Nomor Sertifikat')
                ->modalDescription('Nomor sertifikat akan dibuat untuk semua siswa instansi ini yang mengikuti ujikom dan belum memiliki nomor. Lanjutkan?')
                ->action(function () {
                    $this->generateNomorSertifikatForInstansi();
                }),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Daftar Siswa Instansi')
            ->recordTitleAttribute('name')
            ->modifyQueryUsing(function ($query) {
                $query
                    ->with('detailUser')
                    ->whereHas('roles', function ($roleQuery) {
                        $roleQuery->where('name', 'peserta');
                    });
            })
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('detailUser.nisn')
                    ->label('NISN')
                    ->searchable(),
                TextColumn::make('detailUser.no_hp')
                    ->label('No HP')
                    ->searchable(),
                TextColumn::make('detailUser.jenis_kelamin')
                    ->label('Jenis Kelamin'),
                TextColumn::make('detailUser.tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->date(),
            ])
            ->filters([])
            ->toolbarActions([])
            ->actions([]);
    }

    private function generateNomorSertifikatForInstansi(): void
    {
        $instansi = $this->getOwnerRecord();
        $updated = 0;
        if (!$this->cekIsAllSiswaInDifferentInstansiHasNomorSertifikat()) {
            return;
        }
        try {
            DB::transaction(function () use ($instansi, &$updated) {
                $records = ListSiswaUjikom::query()
                    ->whereNull('nomor_sertifikat')
                    ->whereHas('ujiKompetensi', function ($query) use ($instansi) {
                        $query->where('instansi_id', $instansi->id);
                    })
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                foreach ($records as $record) {
                    $record->nomor_sertifikat = ListSiswaUjikom::generateNomorSertifikat();
                    $record->save();
                    $updated++;
                }
            });

            Notification::make()
                ->title('Nomor sertifikat dibuat')
                ->body($updated > 0
                    ? "Berhasil membuat {$updated} nomor sertifikat."
                    : 'Tidak ada siswa yang perlu dibuatkan nomor sertifikat.')
                ->success()
                ->send();
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal membuat nomor sertifikat')
                ->body('Terjadi kesalahan: ' . $e->getMessage())
                ->danger()
                ->send();
        }
    }

    private function cekIsAllSiswaInDifferentInstansiHasNomorSertifikat(): bool
    {

        $differentInstansiCount = ListSiswaUjikom::whereHas('user.detailUser', function ($query) {
            $query->where('instansi_id', '!=', $this->getOwnerRecord()->id);
        })->whereNull('nomor_sertifikat')->count();

        if ($differentInstansiCount > 0) {
            Notification::make()
                ->title('Gagal menghasilkan sertifikat')
                ->body("Terdapat {$differentInstansiCount} siswa dari instansi yang berbeda yang belum memiliki nomor sertifikat. Pastikan semua siswa dari instansi yang berbeda sudah memiliki nomor sertifikat sebelum menghasilkan sertifikat.")
                ->danger()
                ->sendToDatabase(auth()->user(), true);
            return false;
        }
        return true;
    }
}
