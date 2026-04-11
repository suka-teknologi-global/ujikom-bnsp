<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateDaftarHadirSiswa;
use App\Models\UjiKompetensi;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CetakDaftarHadir extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UjiKompetensi $record)
    {
        $record->load(['siswas']);
        return $this->generateDaftarHadir($record);
    }

    private function generateDaftarHadir(UjiKompetensi $record)
    {
        if ($record->siswas->isEmpty()) {
            Notification::make()
                ->title('Gagal Cetak Daftar Hadir')
                ->body('Tidak ada siswa yang terdaftar untuk ujikom ini.')
                ->danger()
                ->send();
            return redirect()->back();
        }

        Notification::make()
            ->title('Proses pembuatan daftar hadir dimulai')
            ->body('Daftar hadir untuk ' . $record->kode_uji . ' sedang diproses. Harap tunggu...')
            ->info()
            ->send();

        GenerateDaftarHadirSiswa::dispatch($record->id, Auth::user());

        return redirect()->back();
    }
}
