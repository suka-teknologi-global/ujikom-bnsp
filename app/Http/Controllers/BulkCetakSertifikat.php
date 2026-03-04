<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Jobs\BulkGenerateCertificateJob;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;

class BulkCetakSertifikat extends Controller
{
    /**
     * Handle bulk certificate generation request (POST)
     */
    public function __invoke(Request $request)
    {
        return $this->generateBulkSertifikat($request);
    }

    /**
     * Handle bulk certificate generation via GET (from Filament)
     */
    public function handleBulk(Request $request)
    {
        return $this->generateBulkSertifikat($request);
    }

    /**
     * Dispatch bulk certificate generation job
     */
    public function generateBulkSertifikat(Request $request)
    {
        // Handle both POST and GET with form data
        $recordIds = $request->input('ids', []);

        // If IDs come as array
        if (is_string($recordIds)) {
            $recordIds = explode(',', $recordIds);
        }

        $recordIds = array_filter(array_map('intval', (array)$recordIds));

        if (empty($recordIds)) {
            Notification::make()
                ->title('Tidak ada siswa yang dipilih')
                ->body('Pilih minimal satu siswa untuk membuat sertifikat.')
                ->warning()
                ->send();

            return redirect()->back();
        }

        $user = auth()->user();

        // Send notification
        Notification::make()
            ->title('Proses pembuatan sertifikat dimulai')
            ->body('Sertifikat untuk ' . count($recordIds) . ' siswa sedang diproses. Harap tunggu...')
            ->info()
            ->sendToDatabase($user, true);

        // Dispatch bulk job
        BulkGenerateCertificateJob::dispatch($recordIds, $user);

        return redirect()->back();
    }
}
