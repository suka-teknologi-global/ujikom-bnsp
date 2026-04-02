<?php

namespace App\Http\Controllers;

use App\Models\UjiKompetensi;
use App\Jobs\GenerateLaporanUjikom;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CetakLaporanUjikom extends Controller
{
    public function __invoke(UjiKompetensi $record)
    {
        $record->load(['program', 'instansi', 'asesors', 'siswas']);
        return $this->generateLaporan($record);
    }

    private function generateLaporan(UjiKompetensi $record)
    {
        if ($record->siswas->isEmpty()) {
            Notification::make()
                ->title('Gagal Cetak Laporan Uji Kompetensi')
                ->body('Tidak ada siswa yang terdaftar untuk ujikom ini.')
                ->danger()
                ->send();
            return redirect()->back();
        }

        GenerateLaporanUjikom::dispatch($record->id, Auth::user());

        return redirect()->back();
    }
}
