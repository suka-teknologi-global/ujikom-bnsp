<?php

namespace App\Services;

use App\Models\ListSiswaUjikom;
use Barryvdh\DomPDF\PDF;
use Barryvdh\DomPDF\Facade\Pdf as DomPdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\DB;

class CertificatePdfService
{
    public function make(ListSiswaUjikom $record): PDF
    {
        abort_if($record->nilai === null || $record->nilai < 61, 422, 'Nilai siswa belum memenuhi syarat sertifikat.');
        $record->load(['asesors.user.detailUser', 'ujiKompetensi.program', 'ujiKompetensi.instansi', 'user.detailUser.instansi']);
        if (!$record->nomor_sertifikat) {
            DB::transaction(function () use ($record) {
                $record->refresh();
                $record->nomor_sertifikat ??= ListSiswaUjikom::generateNomorSertifikat();
                $record->save();
            });
        }

        $qrCode = $this->generateQrCode(route('cetak.sertifikat', ['record' => $record->id]));
        $signature = $record->asesors?->user?->detailUser?->file_tanda_tangan;
        $pdf = DomPdf::loadView('pdf.certificate', [
            'record' => $record,
            'qrCode' => $qrCode,
            'tandaTanganAssesor' => $this->signatureDataUri($signature),
        ])->setPaper('A4', 'portrait');

        $pdf->setOption([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'isFontSubsettingEnabled' => true,
            'defaultFont' => 'times new roman',
            'dpi' => 150,
        ]);

        return $pdf;
    }

    private function generateQrCode(string $url): string
    {
        $result = (new Builder(
            writer: new PngWriter(), writerOptions: [], validateResult: false, data: $url,
            encoding: new Encoding('UTF-8'), errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300, margin: 10, roundBlockSizeMode: RoundBlockSizeMode::Margin,
            logoPath: public_path('assets/logo-stg-white-bg.png'), logoResizeToWidth: 100,
            logoPunchoutBackground: true,
            foregroundColor: new \Endroid\QrCode\Color\Color(0, 0, 0),
            backgroundColor: new \Endroid\QrCode\Color\Color(255, 255, 255),
        ))->build();

        return $result->getString();
    }

    private function signatureDataUri(?string $signature): ?string
    {
        if (!$signature) return null;
        if (str_starts_with($signature, 'data:image')) return $signature;

        $cleanPath = ltrim($signature, '/');
        $path = storage_path('app/public/' . $cleanPath);
        if (!file_exists($path)) $path = public_path($cleanPath);
        return file_exists($path) ? 'data:image/png;base64,' . base64_encode(file_get_contents($path)) : null;
    }
}

