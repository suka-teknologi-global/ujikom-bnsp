<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ListSiswaUjikom;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class CetaSertifikat extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ListSiswaUjikom $record)
    {
        return $this->generateSertifikat($record);
    }


    public function generateSertifikat(ListSiswaUjikom $record)
    {
        $record->load(['asesor.user', 'ujiKompetensi', 'user']);
        $namaUjikom = $record->ujiKompetensi ? $record->ujiKompetensi->kode_uji : 'ujikom';
        $fileName = 'sertifikat_' . $record->user->name . '_' . time() . '.pdf';
        $qrCode = $this->generateQrCode($record);
        $pdf = Pdf::loadView('pdf.certificate', ['record' => $record, 'qrCode' => $qrCode]);
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption([
            'isRemoteEnabled' => true,
            'isHtml5ParserEnabled' => true,
            'defaultFont' => 'DejaVu Sans',
        ]);

        $pdfPath = storage_path('app/public/sertifikat/' . $namaUjikom);
        if (!file_exists($pdfPath)) {
            mkdir($pdfPath, 0755, true);
        }
        $pdf->save($pdfPath . '/' . $fileName);
        return $pdf->stream($fileName);
    }

    public function generateQrCode(ListSiswaUjikom $record): string
    {
        $url = route('cetak.sertifikat', ['record' => $record->id]);

        $builder = new Builder(
            writer: new PngWriter(),
            writerOptions: [],
            validateResult: false,
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
            logoPath: public_path('assets/logo-stg-white-bg.png'),
            logoResizeToWidth: 100,
            logoPunchoutBackground: true,
            foregroundColor: new \Endroid\QrCode\Color\Color(0, 0, 0),
            backgroundColor: new \Endroid\QrCode\Color\Color(255, 255, 255)
        );
        $result = $builder->build();

        return $result->getString();
    }
}
