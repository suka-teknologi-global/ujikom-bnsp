<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateBeritaAcara;
use App\Models\UjiKompetensi;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;

class CetakBeritaAcara extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UjiKompetensi $record)
    {
        // load record with related data
        $record->load(['siswas']);
        return $this->generateBeritaAcara($record);
    }

    public function generateBeritaAcara($record)
    {
        if ($record->siswas->isEmpty()) {
            Notification::make()
                ->title('Gagal Cetak Berita Acara')
                ->body('Tidak ada siswa yang terdaftar untuk ujikom ini.')
                ->danger()
                ->send();
            return redirect()->back();
        } else {
            GenerateBeritaAcara::dispatch($record->id, Auth::user());

            return redirect()->back();
        }
    }
}
