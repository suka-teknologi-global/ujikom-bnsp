<?php

namespace App\Jobs;

use App\Models\ListSiswaUjikom;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class BulkGenerateCertificateJob implements ShouldQueue
{
    use Queueable;

    protected array $recordIds;
    protected $user;

    /**
     * Create a new job instance.
     */
    public function __construct(array $recordIds, $user)
    {
        $this->recordIds = $recordIds;
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $succeedCount = 0;
            $failedCount = 0;
            $failedNames = [];

            foreach ($this->recordIds as $recordId) {
                try {
                    $record = ListSiswaUjikom::find($recordId);

                    if (!$record) {
                        $failedCount++;
                        continue;
                    }

                    if ($record->nilai === null) {
                        $failedCount++;
                        $failedNames[] = $record->user->name . ' (Nilai belum diinput)';
                        continue;
                    }

                    // Dispatch individual job for each record
                    GenerateCertificateJob::dispatch($recordId, $this->user, $record->user);
                    $succeedCount++;
                } catch (\Exception $e) {
                    $failedCount++;
                    Log::error('Error processing record ' . $recordId . ': ' . $e->getMessage());
                }
            }

            // Send summary notification
            $message = $succeedCount . ' sertifikat berhasil diproses.';
            if ($failedCount > 0) {
                $message .= ' ' . $failedCount . ' sertifikat gagal diproses.';
                if (!empty($failedNames)) {
                    $message .= ' (' . implode(', ', array_slice($failedNames, 0, 3));
                    if (count($failedNames) > 3) {
                        $message .= ', dan ' . (count($failedNames) - 3) . ' lainnya';
                    }
                    $message .= ')';
                }
            }

            Notification::make()
                ->title('Proses pembuatan sertifikat selesai')
                ->body($message)
                ->success()
                ->sendToDatabase($this->user, true);
        } catch (\Exception $e) {
            Notification::make()
                ->title('Gagal memproses sertifikat')
                ->body('Terjadi kesalahan: ' . $e->getMessage())
                ->danger()
                ->sendToDatabase($this->user, true);

            Log::error('Error in bulk certificate generation: ' . $e->getMessage());
        }
    }
}
