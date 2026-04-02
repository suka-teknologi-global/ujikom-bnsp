<?php

namespace App\Jobs;

use App\Models\ListSiswaUjikom;
use App\Models\UjiKompetensi;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class GenerateLaporanUjikom implements ShouldQueue, ShouldBeEncrypted
{
    use Queueable;

    protected int $recordId;
    protected $user;

    public function __construct(int $recordId, $user)
    {
        $this->recordId = $recordId;
        $this->user = $user;
    }

    public function handle(): void
    {
        try {
            $record = UjiKompetensi::with([
                'program',
                'instansi',
                'asesors.user',
                'asesors.siswas',
                'siswas.user.detailUser',
            ])->find($this->recordId);

            if (!$record) {
                Notification::make()
                    ->title('Gagal menghasilkan laporan ujikom')
                    ->body('Data ujikom tidak ditemukan.')
                    ->danger()
                    ->sendToDatabase($this->user, true);
                return;
            }

            if ($record->siswas->isEmpty()) {
                Notification::make()
                    ->title('Gagal menghasilkan laporan ujikom')
                    ->body('Tidak ada siswa yang terdaftar untuk ujikom ini.')
                    ->danger()
                    ->sendToDatabase($this->user, true);
                return;
            }

            Notification::make()
                ->title('Proses pembuatan laporan ujikom dimulai')
                ->body('Laporan untuk ' . $record->kode_uji . ' sedang diproses. Harap tunggu...')
                ->info()
                ->sendToDatabase(Auth::user(), true);

            $jumlahSiswaTotal = $record->siswas->count();
            $asesorStats = $record->asesors->map(function ($asesor) {
                return [
                    'name' => $asesor->user?->name ?? '-',
                    'total' => $asesor->siswas->count(),
                ];
            });

            $keteranganCounts = [
                'Sangat Kompeten' => $record->siswas->where('keterangan', 'Sangat Kompeten')->count(),
                'Kompeten' => $record->siswas->where('keterangan', 'Kompeten')->count(),
                'Cukup Kompeten' => $record->siswas->where('keterangan', 'Cukup Kompeten')->count(),
                'Belum Kompeten' => $record->siswas->where('keterangan', 'Belum Kompeten')->count(),
            ];

            $beritaAcaraLink = $record->file_berita_acara
                ? url($record->file_berita_acara)
                : '-';

            Carbon::setLocale('id');
            $tanggalUji = $record->waktu_uji
                ? Carbon::parse($record->waktu_uji)
                : now();

            $fileName = 'laporan_ujikom_' . $record->kode_uji . '_' . time() . '.pdf';
            $directoryPath = storage_path('app/public/laporan-ujikom/' . $record->kode_uji);

            if (!file_exists($directoryPath)) {
                mkdir($directoryPath, 0755, true);
            }

            $pdf = Pdf::loadView('pdf.laporan-ujikom', [
                'record' => $record,
                'tanggalUji' => $tanggalUji,
                'jumlahSiswaTotal' => $jumlahSiswaTotal,
                'asesorStats' => $asesorStats,
                'keteranganCounts' => $keteranganCounts,
                'beritaAcaraLink' => $beritaAcaraLink,
                'logoStg' => $this->prepareImageDataUri('assets/logo-stg.png'),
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

            $relativePath = 'storage/laporan-ujikom/' . $record->kode_uji . '/' . $fileName;
            $this->saveToRecord($record, $relativePath);
            Notification::make()
                ->title('Laporan ujikom berhasil dihasilkan')
                ->body('Laporan untuk ' . $record->kode_uji . ' berhasil dibuat. File: ' . $relativePath)
                ->success()
                ->sendToDatabase($this->user, true);
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Gagal menghasilkan laporan ujikom')
                ->body('Terjadi kesalahan: ' . $e->getMessage())
                ->danger()
                ->sendToDatabase($this->user, true);

            Log::error('Error generating laporan ujikom: ' . $e->getMessage(), [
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

    private function saveToRecord(UjiKompetensi $record, string $filePath): void
    {
        $record->update([
            'file_laporan_ujikom' => $filePath,
        ]);
        $record->refresh();
    }
}
