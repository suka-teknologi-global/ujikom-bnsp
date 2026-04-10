<?php

namespace App\Filament\Resources\UjiKompetensis\Pages;

use App\Filament\Resources\UjiKompetensis\Schemas\ShowUjiKompetensi;
use App\Filament\Resources\UjiKompetensis\Schemas\FormPilihAssesor;
use App\Filament\Resources\UjiKompetensis\UjiKompetensiResource;
use App\Models\ListSiswaUjikom;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Schema;

class IkutiUjiKompetensi extends ViewRecord
{
    protected static string $resource = UjiKompetensiResource::class;

    protected static ?string $title = 'Daftar Uji Kompetensi';

    public function mount(int|string $record): void
    {
        parent::mount($record);

        abort_unless(auth()->user()->hasRole('peserta'), 403);
    }

    public function infolist(Schema $schema): Schema
    {
        return ShowUjiKompetensi::configure($schema);
    }

    public function sudahTerdaftar(): bool
    {
        return ListSiswaUjikom::where('uji_kompetensi_id', $this->record->id)
            ->where('user_id', auth()->id())
            ->exists();
    }

    public function ujikompDitutup(): bool
    {
        return $this->record->status_uji === 'ditutup';
    }

    public function sudahPilihAsesor(): bool
    {
        return ListSiswaUjikom::where('uji_kompetensi_id', $this->record->id)
            ->where('user_id', auth()->id())
            ->whereNotNull('asesor_id')
            ->exists();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('daftar')
                ->label('Daftar Sekarang')
                ->color('primary')
                ->icon('heroicon-o-clipboard-document-check')
                ->visible(fn() => !$this->sudahTerdaftar() && !$this->ujikompDitutup())
                ->requiresConfirmation()
                ->modalHeading('Konfirmasi Pendaftaran')
                ->modalDescription(
                    fn() => 'Anda akan mendaftar untuk uji kompetensi ' .
                        $this->record->kode_uji . ' — ' .
                        $this->record->program->nama_program .
                        '. Pastikan data Anda sudah lengkap sebelum mendaftar.'
                )
                ->modalSubmitActionLabel('Ya, Daftar')
                ->action(function () {
                    if ($this->sudahTerdaftar()) {
                        Notification::make()
                            ->title('Sudah terdaftar')
                            ->body('Anda sudah terdaftar untuk uji kompetensi ini.')
                            ->warning()
                            ->send();
                        return;
                    }

                    ListSiswaUjikom::create([
                        'uji_kompetensi_id' => $this->record->id,
                        'user_id'           => auth()->id(),
                    ]);

                    Notification::make()
                        ->title('Pendaftaran berhasil!')
                        ->body('Anda berhasil mendaftar untuk uji kompetensi ' . $this->record->kode_uji . '.')
                        ->success()
                        ->send();

                    $this->redirect(UjiKompetensiResource::getUrl());
                }),

            Action::make('sudah_terdaftar')
                ->label('Sudah Terdaftar')
                ->color('success')
                ->icon('heroicon-o-check-badge')
                ->disabled()
                ->visible(fn() => $this->sudahTerdaftar()),

            Action::make('pilih_asesor')
                ->label('Pilih Asesor')
                ->color('success')
                ->icon('heroicon-o-user-circle')
                ->visible(fn() => $this->sudahTerdaftar() && !$this->sudahPilihAsesor())
                ->schema(fn(Schema $schema) => FormPilihAssesor::configure($schema, $this->record))
                ->action(function (array $data): void {
                    $listSiswa = ListSiswaUjikom::where('uji_kompetensi_id', $this->record->id)
                        ->where('user_id', auth()->id())
                        ->first();

                    if (!$listSiswa) {
                        Notification::make()
                            ->title('Data siswa tidak ditemukan.')
                            ->danger()
                            ->send();
                        return;
                    }

                    if ($listSiswa->asesor_id) {
                        Notification::make()
                            ->title('Asesor sudah dipilih sebelumnya.')
                            ->warning()
                            ->send();
                        return;
                    }

                    $listSiswa->update([
                        'asesor_id' => $data['asesor_id'],
                    ]);

                    Notification::make()
                        ->title('Asesor berhasil dipilih.')
                        ->success()
                        ->send();
                }),

            Action::make('pendaftaran_ditutup')
                ->label('Pendaftaran Ditutup')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->disabled()
                ->visible(fn() => !$this->sudahTerdaftar() && $this->ujikompDitutup()),

            Action::make('kembali')
                ->label('Kembali')
                ->color('gray')
                ->icon('heroicon-o-arrow-left')
                ->url(UjiKompetensiResource::getUrl()),
        ];
    }
}
