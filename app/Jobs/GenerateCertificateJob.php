<?php

namespace App\Jobs;

use App\Models\ListSiswaUjikom;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GenerateCertificateJob implements ShouldQueue
{
    use Queueable;

    protected int $recordId;
    protected $user;
    protected $siswa;
    /**
     * Create a new job instance.
     */
    public function __construct(int $recordId, $user, $siswa)
    {
        $this->recordId = $recordId;
        $this->user = $user;
        $this->siswa = $siswa;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $record = ListSiswaUjikom::find($this->recordId);

            if (!$record) {
                Notification::make()
                    ->title('Gagal menghasilkan sertifikat')
                    ->body('Data siswa tidak ditemukan.')
                    ->danger()
                    ->sendToDatabase($this->user, true);
                return;
            }

            if (!$this->cekIsAllSiswaWithSameInstansiHasNomorSertifikat($record)) {
                return;
            }

            if (!$this->cekIsAllSiswaInDifferentInstansiHasNomorSertifikat($record)) {
                return;
            }

            if ($record->nomor_sertifikat == null) {
                Notification::make()
                    ->title('Gagal menghasilkan sertifikat')
                    ->body('Nomor sertifikat belum dihasilkan. Pastikan nomor sertifikat sudah dibuat sebelum menghasilkan sertifikat.')
                    ->danger()
                    ->sendToDatabase($this->user, true);
                return;
            }

            if ($record->nilai === null) {
                Notification::make()
                    ->title('Gagal menghasilkan sertifikat')
                    ->body('Nilai siswa belum diinput. Pastikan nilai pengetahuan, skill, dan sikap sudah diisi.')
                    ->danger()
                    ->sendToDatabase($this->user, true);
                return;
            }

            $record->load(['asesors.user', 'ujiKompetensi.program', 'user.detailUser.instansi']);

            $namaUjikom = $record->ujiKompetensi ? $record->ujiKompetensi->kode_uji : 'ujikom';
            $fileName = 'sertifikat_' . $record->user->name . '_' . time() . '.pdf';
            $pdfPath = url('storage/sertifikat/' . $namaUjikom . '/' . $fileName);
            $qrCode = $this->generateQrCode($record, $pdfPath);
            $tandaTanganAssesor = $this->prepareAssesorSignatureDataUri(
                $record->asesors->user->detailUser->file_tanda_tangan ?? null
            );
            $pdf = Pdf::loadView('pdf.certificate', ['record' => $record, 'qrCode' => $qrCode, 'tandaTanganAssesor' => $tandaTanganAssesor]);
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

            $this->updateLinkSertifikat($record, 'sertifikat/' . $namaUjikom . '/' . $fileName);
            $pdf->save($pdfPath . '/' . $fileName);

            Notification::make()
                ->title('Sertifikat berhasil dihasilkan')
                ->body('Sertifikat untuk ' . $record->user->name . ' berhasil dibuat. Nomor: ' . $record->nomor_sertifikat)
                ->success()
                ->sendToDatabase($this->user, true);

            // Notifikasi ke siswa
            Notification::make()
                ->title('Sertifikat Anda sudah siap')
                ->body('Sertifikat untuk ujikom ' . $record->ujiKompetensi->kode_uji . ' sudah bisa diunduh. Nomor: ' . $record->nomor_sertifikat)
                ->success()
                ->sendToDatabase($this->siswa, true);
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal menghasilkan sertifikat')
                ->body('Terjadi kesalahan: ' . $e->getMessage())
                ->danger()
                ->sendToDatabase($this->user, true);

            Log::error('Error generating certificate: ' . $e->getMessage());
        }
    }

    private function generateQrCode(string $pdfPath): string
    {
        $url = $pdfPath;
        // log::info('Generating QR code for URL: ' . $url);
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

    private function updateLinkSertifikat(ListSiswaUjikom $record, string $link): void
    {
        try {
            DB::beginTransaction();
            $record->link_sertifikat = $link;
            $record->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating link sertifikat: ' . $e->getMessage());
            throw $e;
        }
    }

    private function prepareAssesorSignatureDataUri(?string $signature): ?string
    {
        if (!$signature) {
            return null;
        }

        if (str_starts_with($signature, 'data:image')) {
            return $signature;
        }

        $cleanPath = ltrim($signature, '/');
        $storagePath = storage_path('app/public/' . $cleanPath);
        $publicPath = public_path($cleanPath);

        $signatureBinary = null;
        if (file_exists($storagePath)) {
            $signatureBinary = file_get_contents($storagePath);
        } elseif (file_exists($publicPath)) {
            $signatureBinary = file_get_contents($publicPath);
        }

        if ($signatureBinary !== null) {
            return 'data:image/png;base64,' . base64_encode($signatureBinary);
        }

        return null;
    }

    private function cekIsAllSiswaWithSameInstansiHasNomorSertifikat(ListSiswaUjikom $record): bool
    {
        $sameInstansiCount = ListSiswaUjikom::whereHas('user.detailUser', function ($query) use ($record) {
            $query->where('instansi_id', $record->user->detailUser->instansi_id);
        })->whereNull('nomor_sertifikat')->count();

        if ($sameInstansiCount > 0) {
            Notification::make()
                ->title('Gagal menghasilkan sertifikat')
                ->body("Terdapat {$sameInstansiCount} siswa dari instansi yang sama yang belum memiliki nomor sertifikat. Pastikan semua siswa dari instansi yang sama sudah memiliki nomor sertifikat sebelum menghasilkan sertifikat.")
                ->danger()
                ->sendToDatabase($this->user, true);
            return false;
        }
        return true;
    }

    private function cekIsAllSiswaInDifferentInstansiHasNomorSertifikat(ListSiswaUjikom $record): bool
    {
        $differentInstansiCount = ListSiswaUjikom::whereHas('user.detailUser', function ($query) use ($record) {
            $query->where('instansi_id', '!=', $record->user->detailUser->instansi_id);
        })->whereNull('nomor_sertifikat')->count();

        if ($differentInstansiCount > 0) {
            Notification::make()
                ->title('Gagal menghasilkan sertifikat')
                ->body("Terdapat {$differentInstansiCount} siswa dari instansi lain yang belum memiliki nomor sertifikat. Pastikan semua siswa dari instansi lain sudah memiliki nomor sertifikat sebelum menghasilkan sertifikat.")
                ->danger()
                ->sendToDatabase($this->user, true);
            return false;
        }

        return true;
    }
}
