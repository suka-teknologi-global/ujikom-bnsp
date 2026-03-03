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
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;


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
        if ($record->nilai === null) {
            Notification::make()
                ->title('Gagal menghasilkan sertifikat')
                ->body('Nilai siswa belum diinput...')
                ->danger()
                ->send();

            return redirect()->back();
        }
        $record->load(['asesor.user', 'ujiKompetensi.program', 'user.detailUser.instansi']);
        $this->queryUpdateNomorSertifikat($record);

        $namaUjikom = $record->ujiKompetensi ? $record->ujiKompetensi->kode_uji : 'ujikom';
        $fileName = 'sertifikat_' . $record->user->name . '_' . time() . '.pdf';
        $qrCode = $this->generateQrCode($record);
        $pdf = Pdf::loadView('pdf.certificate', ['record' => $record, 'qrCode' => $qrCode]);
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOption([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'isFontSubsettingEnabled' => true,
            'defaultFont' => 'times new roman',
            'dpi' => 150,
        ]);
        $pdfPath = storage_path('app/public/sertifikat/' . $namaUjikom);
        if (!file_exists($pdfPath)) {
            mkdir($pdfPath, 0755, true);
        }
        $this->queryUpdateLinkSertifikat($record, 'sertifikat/' . $namaUjikom . '/' . $fileName);
        $pdf->save($pdfPath . '/' . $fileName);
        Notification::make()
            ->title('Sertifikat berhasil dihasilkan')
            ->body('Sertifikat untuk ' . $record->user->name . ' berhasil dibuat.')
            ->success()
            ->send();
        return redirect()->back();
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

    private function queryUpdateNomorSertifikat(ListSiswaUjikom $record): void
    {
        try {
            if ($record->nomor_sertifikat) {
                return;
            } else {
                DB::beginTransaction();
                $record->nomor_sertifikat = $record->generateNomorSertifikat();
                $record->save();
                DB::commit();
            }
        } catch (\Exception $e) {
            DB::rollBack();
            response()->json(['error' => 'Gagal menghasilkan nomor sertifikat: ' . $e->getMessage()], 500);
        }
    }

    private function queryUpdateLinkSertifikat(ListSiswaUjikom $record, string $link): void
    {
        try {
            DB::beginTransaction();
            $record->link_sertifikat = $link;
            $record->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            response()->json(['error' => 'Gagal menyimpan link sertifikat: ' . $e->getMessage()], 500);
        }
    }
}
