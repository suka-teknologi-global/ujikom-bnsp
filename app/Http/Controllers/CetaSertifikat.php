<?php

namespace App\Http\Controllers;

use App\Models\ListSiswaUjikom;
use App\Services\CertificatePdfService;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class CetaSertifikat extends Controller
{
    public function __invoke(ListSiswaUjikom $record, CertificatePdfService $certificates): Response
    {
        $pdf = $certificates->make($record);
        $filename = 'sertifikat-' . Str::slug($record->user?->name ?? 'peserta') . '.pdf';

        return response($pdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }
}
