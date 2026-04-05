<?php

namespace App\Jobs;

use App\Models\ListSiswaUjikom;
use App\Models\User;
use Filament\Notifications\Notification;
use Filament\Actions\Action;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;
use ZipArchive;

class UnduhSekumpulanSertifikatSiswa implements ShouldQueue
{
    use Queueable;

    protected array $recordIds;
    protected int $userId;

    /**
     * Create a new job instance.
     */
    public function __construct(array $recordIds, int $userId)
    {
        $this->recordIds = $recordIds;
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $user = User::find($this->userId);
        $records = ListSiswaUjikom::whereIn('id', $this->recordIds)->get();

        if ($records->isEmpty()) {
            if ($user) {
                Notification::make()
                    ->title('Gagal mengunduh sertifikat')
                    ->body('Tidak ada data siswa yang dipilih.')
                    ->danger()
                    ->sendToDatabase($user, true);
            }
            return;
        }

        $files = [];
        foreach ($records as $record) {
            if (!$record->link_sertifikat) {
                continue;
            }

            $relativePath = ltrim($record->link_sertifikat, '/');
            $fullPath = storage_path('app/public/' . $relativePath);

            if (file_exists($fullPath)) {
                $files[] = [
                    'path' => $fullPath,
                    'name' => basename($fullPath),
                ];
            }
        }

        if (empty($files)) {
            if ($user) {
                Notification::make()
                    ->title('Gagal mengunduh sertifikat')
                    ->body('Sertifikat untuk siswa yang dipilih belum tersedia.')
                    ->danger()
                    ->sendToDatabase($user, true);
            }
            return;
        }

        $downloadDir = storage_path('app/public/unduhan-sertifikat');
        if (!file_exists($downloadDir)) {
            mkdir($downloadDir, 0755, true);
        }

        $timestamp = now()->format('Ymd_His');
        $baseName = 'sertifikat-bulk-' . $timestamp;

        $archivePath = $this->createArchive($downloadDir, $baseName, $files, $user);
        if (!$archivePath) {
            return;
        }

        if ($user) {
            $downloadUrl = route('sertifikat.bulk.download', [
                'filename' => basename($archivePath),
            ]);

            Notification::make()
                ->title('Sertifikat siap diunduh')
                ->body('Klik untuk mengunduh file arsip sertifikat.')
                ->success()
                ->actions([
                    Action::make('unduh')
                        ->label('Unduh')
                        ->url($downloadUrl, true),
                ])
                ->sendToDatabase($user, true);
        }
    }

    private function createArchive(string $downloadDir, string $baseName, array $files, ?User $user): ?string
    {
        $archivePath = $downloadDir . '/' . $baseName . '.zip';
        $zip = new ZipArchive();

        if ($zip->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            if ($user) {
                Notification::make()
                    ->title('Gagal membuat arsip ZIP')
                    ->body('Tidak dapat membuat file arsip di server.')
                    ->danger()
                    ->sendToDatabase($user, true);
            }
            return null;
        }

        foreach ($files as $file) {
            $zip->addFile($file['path'], $this->sanitizeFilename($file['name']));
        }

        $zip->close();

        return $archivePath;
    }

    private function sanitizeFilename(string $name): string
    {
        $safe = Str::slug(pathinfo($name, PATHINFO_FILENAME));
        $ext = pathinfo($name, PATHINFO_EXTENSION);

        if ($safe === '') {
            $safe = 'file';
        }

        return $ext ? $safe . '.' . $ext : $safe;
    }
}
