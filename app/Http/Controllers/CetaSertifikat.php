<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateCertificateJob;
use App\Models\ListSiswaUjikom;
use Filament\Notifications\Notification;

class CetaSertifikat extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ListSiswaUjikom $record)
    {
        return $this->generateSertifikat($record);
    }

    /**
     * Dispatch certificate generation job
     */
    public function generateSertifikat(ListSiswaUjikom $record)
    {
        $receipent = auth()->user();
        $siswa = $record->user;
        // Send notification
        Notification::make()
            ->title('Proses pembuatan sertifikat dimulai')
            ->body('Sertifikat untuk ' . $record->user->name . ' sedang diproses. Harap tunggu...')
            ->info()
            ->sendToDatabase($receipent, true);
        GenerateCertificateJob::dispatch($record->id, $receipent, $siswa);

        return redirect()->back();
    }
}
