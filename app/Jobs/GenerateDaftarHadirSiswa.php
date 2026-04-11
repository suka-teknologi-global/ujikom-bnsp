<?php

namespace App\Jobs;

use App\Models\UjiKompetensi;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class GenerateDaftarHadirSiswa implements ShouldQueue
{
    use Queueable;

    protected int $recordId;
    protected $user;

    /**
     * Create a new job instance.
     */
    public function __construct(int $recordId, $user)
    {
        $this->recordId = $recordId;
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $record = UjiKompetensi::with([
                'program',
                'instansi',
                'asesors.user',
                'siswas.user.detailUser',
            ])->find($this->recordId);

            if (!$record) {
                Notification::make()
                    ->title('Gagal menghasilkan daftar hadir')
                    ->body('Data ujikom tidak ditemukan.')
                    ->danger()
                    ->sendToDatabase($this->user, true);
                return;
            }

            if ($record->siswas->isEmpty()) {
                Notification::make()
                    ->title('Gagal menghasilkan daftar hadir')
                    ->body('Tidak ada siswa yang terdaftar untuk ujikom ini.')
                    ->danger()
                    ->sendToDatabase($this->user, true);
                return;
            }

            Carbon::setLocale('id');
            $tanggalUji = $record->waktu_uji
                ? Carbon::parse($record->waktu_uji)
                : now();

            $fileName = 'daftar_hadir_' . $record->kode_uji . '_' . time() . '.pdf';
            $directoryPath = storage_path('app/public/daftar-hadir/' . $record->kode_uji);

            if (!file_exists($directoryPath)) {
                mkdir($directoryPath, 0755, true);
            }

            $pdf = Pdf::loadView('pdf.daftar-hadir', [
                'record' => $record,
                'tanggalUji' => $tanggalUji,
                'headerBa' => $this->prepareImageDataUri('kelengkapan-ba/header-ba.png'),
                'footerBa' => $this->prepareImageDataUri('kelengkapan-ba/footer-ba.png'),
            ]);

            $pdf->setPaper('A4', 'portrait');
            $pdf->setOption([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'isFontSubsettingEnabled' => true,
                'defaultFont' => 'times new roman',
                'dpi' => 150,
            ]);

            $pdf->save($directoryPath . '/' . $fileName);

            $relativePath = 'storage/daftar-hadir/' . $record->kode_uji . '/' . $fileName;
            $tagAnchor = '<a href="' . url($relativePath) . '" target="_blank">Lihat Daftar Hadir</a>';
            Notification::make()
                ->title('Daftar hadir berhasil dihasilkan')
                ->body('Daftar hadir untuk ' . $record->kode_uji . ' berhasil dibuat. File: ' . $tagAnchor)
                ->success()
                ->sendToDatabase($this->user, true);
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Gagal menghasilkan daftar hadir')
                ->body('Terjadi kesalahan: ' . $e->getMessage())
                ->danger()
                ->sendToDatabase($this->user, true);

            Log::error('Error generating daftar hadir: ' . $e->getMessage(), [
                'record_id' => $this->recordId,
            ]);
        }
    }

    private function prepareImageDataUri(string $publicRelativePath): ?string
    {
        $path = public_path(ltrim($publicRelativePath, '/'));

        if (!file_exists($path)) {
            return null;
        }

        $imageBinary = file_get_contents($path);

        if ($imageBinary === false) {
            return null;
        }

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            default => 'application/octet-stream',
        };

        return 'data:' . $mime . ';base64,' . base64_encode($imageBinary);
    }
}
