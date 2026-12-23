<?php

namespace App\Http\Controllers;

use App\Models\ListSiswaUjikom;
use App\Services\CertificatePdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use ZipArchive;

class BulkCetakSertifikat extends Controller
{
    public function __invoke(Request $request, CertificatePdfService $certificates)
    {
        return $this->download($request, $certificates);
    }

    public function handleBulk(Request $request, CertificatePdfService $certificates)
    {
        return $this->download($request, $certificates);
    }

    private function download(Request $request, CertificatePdfService $certificates)
    {
        $ids = $request->input('ids', []);
        if (is_string($ids)) $ids = explode(',', $ids);
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) $ids))));
        abort_if (!$ids, 422, 'Pilih minimal satu siswa.');

        $records = ListSiswaUjikom::with('user')->whereIn('id', $ids)->get();
        $tempPath = tempnam(sys_get_temp_dir(), 'sertifikat-') . '.zip';
        $zip = new ZipArchive();
        abort_unless($zip->open($tempPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true, 500, 'Gagal membuat arsip sertifikat.');

        $added = 0;
        foreach ($records as $record) {
            if ($record->nilai === null || $record->nilai < 61) continue;
            $name = 'sertifikat-' . Str::slug($record->user?->name ?? 'peserta') . '-' . $record->id . '.pdf';
            $zip->addFromString($name, $certificates->make($record)->output());
            $added++;
        }
        $zip->close();

        if ($added === 0) {
            @unlink($tempPath);
            abort(422, 'Tidak ada sertifikat yang memenuhi syarat untuk diunduh.');
        }

        return response()->download($tempPath, 'sertifikat-bulk.zip')->deleteFileAfterSend(true);
    }
}
