<?php

namespace App\Filament\Resources\PresensiSoals\Pages;

use App\Filament\Resources\PresensiSoals\PresensiSoalResource;
use App\Models\PresensiSoal;
use App\Models\Presensi;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use OpenSpout\Reader\Common\Creator\ReaderFactory;
use Throwable;

class ManagePresensiSoals extends ManageRecords
{
    protected static string $resource = PresensiSoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('downloadTemplate')
                ->label('Unduh Template Excel')
                ->icon('heroicon-o-arrow-down-tray')
                ->action(fn () => response()->download(resource_path('templates/template-import-soal.xlsx'))),
            Action::make('importQuestions')
                ->label('Import Soal')
                ->icon('heroicon-o-arrow-up-tray')
                ->schema([
                    FileUpload::make('file')
                        ->label('File Excel atau CSV')
                        ->helperText('Isi sheet Template Import, satu soal per baris. Kolom kode_presensi harus memakai kode bank presensi yang terdaftar. Semua soal akan menjadi bagian dari bank tersebut dan dapat dipakai ujikom yang ditautkan. Sheet Petunjuk dan Contoh tidak diimpor.')
                        ->acceptedFileTypes(['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv', 'text/plain', 'application/vnd.ms-excel'])
                        ->storeFiles(false)
                        ->required(),
                ])
                ->action(fn (array $data) => $this->importQuestions($data['file'])),
            CreateAction::make(),
        ];
    }

    private function importQuestions(TemporaryUploadedFile $file): void
    {
        $expectedHeaders = ['kode_presensi', 'pertanyaan', 'opsi_a', 'opsi_b', 'opsi_c', 'opsi_d', 'jawaban_benar', 'bobot_nilai'];
        $reader = ReaderFactory::createFromFile($file->getClientOriginalName());
        $reader->open($file->getRealPath());
        $rows = [];
        $sheetFound = false;
        $headerFound = false;
        $rowNumber = 0;

        try {
            foreach ($reader->getSheetIterator() as $sheet) {
                if (strtolower(pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION)) === 'xlsx' && $sheet->getName() !== 'Template Import') {
                    continue;
                }

                $sheetFound = true;

                foreach ($sheet->getRowIterator() as $spreadsheetRow) {
                    $rowNumber++;
                    $values = array_map(fn ($cell) => trim((string) ($cell->getValue() ?? '')), $spreadsheetRow->getCells());
                    $values = array_slice(array_pad($values, count($expectedHeaders), ''), 0, count($expectedHeaders));

                    if (! $headerFound) {
                        $headers = array_map(fn ($header) => strtolower($header), $values);

                        if ($headers !== $expectedHeaders) {
                            throw ValidationException::withMessages(['file' => 'Header sheet Template Import tidak sesuai. Unduh template terbaru dan jangan ubah nama atau urutan kolom.']);
                        }

                        $headerFound = true;
                        continue;
                    }

                    if (count(array_filter($values, fn ($value) => $value !== '')) === 0) {
                        continue;
                    }

                    $row = array_combine($expectedHeaders, $values);
                    $presensi = Presensi::query()->where('kode_presensi', $row['kode_presensi'])->first();

                    if (! $presensi) {
                        throw ValidationException::withMessages(['file' => "Kode presensi '{$row['kode_presensi']}' pada baris {$rowNumber} tidak ditemukan."]);
                    }

                    if ($row['pertanyaan'] === '' || $row['opsi_a'] === '' || $row['opsi_b'] === '' || $row['opsi_c'] === '' || $row['opsi_d'] === '') {
                        throw ValidationException::withMessages(['file' => "Pertanyaan dan semua pilihan wajib diisi pada baris {$rowNumber}."]);
                    }

                    $answer = strtoupper($row['jawaban_benar']);
                    if (! in_array($answer, ['A', 'B', 'C', 'D'], true)) {
                        throw ValidationException::withMessages(['file' => "Jawaban benar pada baris {$rowNumber} harus A, B, C, atau D."]);
                    }

                    if (! is_numeric($row['bobot_nilai']) || (float) $row['bobot_nilai'] <= 0) {
                        throw ValidationException::withMessages(['file' => "Bobot nilai pada baris {$rowNumber} harus berupa angka lebih besar dari 0."]);
                    }

                    $rows[] = [
                        'presensi_id' => $presensi->id,
                        'pertanyaan' => $row['pertanyaan'],
                        'opsi' => ['A' => $row['opsi_a'], 'B' => $row['opsi_b'], 'C' => $row['opsi_c'], 'D' => $row['opsi_d']],
                        'jawaban_benar' => $answer,
                        'bobot_nilai' => $row['bobot_nilai'],
                    ];
                }

                break;
            }
        } finally {
            $reader->close();
        }

        if (! $sheetFound || ! $headerFound) {
            throw ValidationException::withMessages(['file' => 'Sheet Template Import tidak ditemukan atau tidak memiliki header.']);
        }

        if ($rows === []) {
            throw ValidationException::withMessages(['file' => 'Tidak ada data soal untuk diimport.']);
        }

        try {
            DB::transaction(function () use ($rows): void {
                foreach ($rows as $row) {
                    PresensiSoal::query()->create($row);
                }
            });
        } catch (Throwable $exception) {
            report($exception);
            Notification::make()->title('Import soal gagal')->body('Data tidak berhasil disimpan. Periksa format file lalu coba lagi.')->danger()->send();
            return;
        }

        Notification::make()->title('Import soal berhasil')->body(count($rows) . ' soal berhasil ditambahkan.')->success()->send();
    }
}
