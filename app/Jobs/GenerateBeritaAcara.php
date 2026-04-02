<?php

namespace App\Jobs;

use App\Models\ListSiswaUjikom;
use App\Models\UjiKompetensi;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GenerateBeritaAcara implements ShouldQueue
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
                'siswas.user.detailUser',
            ])->find($this->recordId);

            if (!$record) {
                Notification::make()
                    ->title('Gagal menghasilkan berita acara')
                    ->body('Data ujikom tidak ditemukan.')
                    ->danger()
                    ->sendToDatabase($this->user, true);
                return;
            }

            if ($record->siswas->isEmpty()) {
                Notification::make()
                    ->title('Gagal menghasilkan berita acara')
                    ->body('Tidak ada siswa yang terdaftar untuk ujikom ini.')
                    ->danger()
                    ->sendToDatabase($this->user, true);
                return;
            }
            Notification::make()
                ->title('Proses pembuatan berita acara dimulai')
                ->body('Berita acara untuk ' . $record->kode_uji . ' sedang diproses. Harap tunggu...')
                ->info()
                ->sendToDatabase(Auth::user(), true);

            $jumlahSiswaKompeten     = ListSiswaUjikom::where('uji_kompetensi_id', $record->id)->siswaKompeten()->count();
            $jumlahSiswaBelumKompeten = ListSiswaUjikom::where('uji_kompetensi_id', $record->id)->siswaBelumKompeten()->count();

            Carbon::setLocale('id');
            $tanggalUji = $record->waktu_uji
                ? Carbon::parse($record->waktu_uji)
                : now();

            $fileName = 'berita_acara_' . $record->kode_uji . '_' . time() . '.pdf';
            $directoryPath = storage_path('app/public/berita-acara/' . $record->kode_uji);

            if (!file_exists($directoryPath)) {
                mkdir($directoryPath, 0755, true);
            }

            $pdf = Pdf::loadView('pdf.berita-acara', [
                'record' => $record,
                'tanggalUji' => $tanggalUji,
                'jumlahSiswaKompeten' => $jumlahSiswaKompeten,
                'jumlahSiswaBelumKompeten' => $jumlahSiswaBelumKompeten,
                'headerBa' => $this->prepareImageDataUri('kelengkapan-ba/header.png'),
                'footerBa' => $this->prepareImageDataUri('kelengkapan-ba/footer.png'),
                'capPerusahaan' => $this->prepareImageDataUri('kelengkapan-ba/cap-stg.png'),
                'ttdJafar' => $this->prepareImageDataUri('kelengkapan-ba/ttd-jafar.png'),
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
            $this->saveFieldFileBA($record, 'storage/berita-acara/' . $record->kode_uji . '/' . $fileName);
            Notification::make()
                ->title('Berita acara berhasil dihasilkan')
                ->body('Berita acara untuk ' . $record->kode_uji . ' berhasil dibuat.')
                ->success()
                ->sendToDatabase($this->user, true);
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Gagal menghasilkan berita acara')
                ->body('Terjadi kesalahan: ' . $e->getMessage())
                ->danger()
                ->sendToDatabase($this->user, true);

            Log::error('Error generating berita acara: ' . $e->getMessage(), [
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

    private function saveFieldFileBA(UjiKompetensi $record, $filePath): void
    {
        $record->file_berita_acara = $filePath;
        $record->save();
    }
}
