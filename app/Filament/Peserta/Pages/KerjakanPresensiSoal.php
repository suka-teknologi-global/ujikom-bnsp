<?php

namespace App\Filament\Peserta\Pages;

use App\Models\ListSiswaUjikom;
use App\Models\PresensiAttempt;
use App\Models\PresensiSoal;
use App\Models\UjiKompetensi;
use App\Models\User;
use App\Filament\Resources\PresensiAttempts\PresensiAttemptResource;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KerjakanPresensiSoal extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-pencil-square';
    protected static ?string $slug = 'presensi-soal/{record}';
    protected static bool $shouldRegisterNavigation = false;
    protected string $view = 'filament.peserta.pages.kerjakan-presensi-soal';

    public int $record;

    public array $answers = [];

    public function updatedAnswers(mixed $value, string|int|null $questionId = null): void
    {
        if ($questionId === null) {
            return;
        }

        $ujiKompetensi = $this->assertParticipantAccess();
        $attempt = PresensiAttempt::query()
            ->where('user_id', Auth::id())
            ->where('uji_kompetensi_id', $this->record)
            ->orderByDesc('attempt_number')
            ->firstOrFail();

        if ($attempt->status !== 'sedang_dikerjakan' || ! in_array(strtoupper((string) $value), ['A', 'B', 'C', 'D'], true)) {
            return;
        }

        $question = $ujiKompetensi->presensi->soal()->find($questionId);
        if (! $question) {
            return;
        }

        $attempt->jawabans()->updateOrCreate(
            ['presensi_soal_id' => $question->id],
            [
                'pertanyaan_snapshot' => $question->pertanyaan,
                'opsi_snapshot' => $question->opsi,
                'jawaban_peserta' => strtoupper((string) $value),
                'jawaban_benar' => strtoupper($question->jawaban_benar),
                'bobot_nilai' => $question->bobot_nilai,
                'benar' => false,
                'nilai' => 0,
            ],
        );
    }

    public static function canAccess(): bool
    {
        return Auth::check() && Auth::user()->hasRole('peserta');
    }

    public function mount(int $record): void
    {
        $this->record = $record;
        $this->assertParticipantAccess();

        $attempt = PresensiAttempt::query()
            ->where('user_id', Auth::id())
            ->where('uji_kompetensi_id', $this->record)
            ->orderByDesc('attempt_number')
            ->first();

        if (! $attempt) {
            $attempt = PresensiAttempt::query()->create([
                'user_id' => Auth::id(),
                'uji_kompetensi_id' => $this->record,
                'attempt_number' => 1,
                'status' => 'sedang_dikerjakan',
            ]);
        }

        if ($attempt->status === 'sedang_dikerjakan') {
            $this->answers = $attempt->jawabans()->pluck('jawaban_peserta', 'presensi_soal_id')->all();
        }
    }

    public function requestRetake(): void
    {
        $this->assertParticipantAccess();
        $latestAttempt = PresensiAttempt::query()
            ->where('user_id', Auth::id())
            ->where('uji_kompetensi_id', $this->record)
            ->orderByDesc('attempt_number')
            ->firstOrFail();

        if (! in_array($latestAttempt->status, ['sudah_diisi', 'ditolak'], true)) {
            return;
        }

        $newAttempt = PresensiAttempt::query()->create([
            'user_id' => Auth::id(),
            'uji_kompetensi_id' => $this->record,
            'attempt_number' => $latestAttempt->attempt_number + 1,
            'status' => 'menunggu_persetujuan',
            'requested_at' => now(),
        ]);

        $admins = User::query()
            ->whereHas('roles', fn ($query) => $query->whereIn('name', ['admin', 'super_admin']))
            ->get();

        if ($admins->isNotEmpty()) {
            Notification::make()
                ->title('Permintaan ulang presensi')
                ->body(Auth::user()->name . ' meminta izin mengulang ' . $this->ujiKompetensi->kode_uji . ' (attempt ke-' . $newAttempt->attempt_number . ').')
                ->actions([
                    Action::make('review')
                        ->label('Tinjau permintaan')
                        ->url(PresensiAttemptResource::getUrl()),
                ])
                ->sendToDatabase($admins, true);
        }

        $this->answers = [];
        Notification::make()
            ->title('Permintaan ulang dikirim')
            ->body('Tunggu persetujuan admin sebelum mengerjakan kembali.')
            ->success()
            ->send();
    }

    public function submit(): void
    {
        $ujiKompetensi = $this->assertParticipantAccess();
        $attempt = PresensiAttempt::query()
            ->where('user_id', Auth::id())
            ->where('uji_kompetensi_id', $this->record)
            ->where('status', 'sedang_dikerjakan')
            ->orderByDesc('attempt_number')
            ->firstOrFail();

        $questions = $ujiKompetensi->presensi->soal()->orderBy('id')->get();

        if ($questions->isEmpty()) {
            throw ValidationException::withMessages(['answers' => 'Bank presensi ini belum memiliki soal.']);
        }

        $rules = [];
        foreach ($questions as $question) {
            $rules["answers.{$question->id}"] = ['required', 'in:A,B,C,D'];
        }
        $this->validate($rules, [], ['answers.*' => 'Jawaban']);

        $totalBobot = (float) $questions->sum(fn (PresensiSoal $question) => (float) $question->bobot_nilai);
        $nilaiBenar = 0.0;

        DB::transaction(function () use ($attempt, $questions, $totalBobot, &$nilaiBenar): void {
            $attempt = PresensiAttempt::query()->lockForUpdate()->findOrFail($attempt->id);

            if ($attempt->status === 'sudah_diisi') {
                return;
            }

            foreach ($questions as $question) {
                $answer = strtoupper((string) $this->answers[$question->id]);
                $correct = $answer === strtoupper($question->jawaban_benar);
                $weight = (float) $question->bobot_nilai;
                $earned = $correct ? $weight : 0;

                $attempt->jawabans()->updateOrCreate(
                    ['presensi_soal_id' => $question->id],
                    [
                        'pertanyaan_snapshot' => $question->pertanyaan,
                        'opsi_snapshot' => $question->opsi,
                        'jawaban_peserta' => $answer,
                        'jawaban_benar' => strtoupper($question->jawaban_benar),
                        'bobot_nilai' => $weight,
                        'benar' => $correct,
                        'nilai' => $earned,
                    ],
                );

                $nilaiBenar += $earned;
            }

            $attempt->update([
                'status' => 'sudah_diisi',
                'nilai' => $totalBobot > 0 ? round(($nilaiBenar / $totalBobot) * 100, 2) : 0,
                'total_bobot' => $totalBobot,
                'submitted_at' => now(),
            ]);

            ListSiswaUjikom::query()
                ->where('user_id', Auth::id())
                ->where('uji_kompetensi_id', $this->record)
                ->update(['pengetahuan' => (int) round((float) $attempt->nilai)]);
        });

        Notification::make()->title('Jawaban berhasil dikirim')->success()->send();
        $this->answers = [];
    }

    public function getUjiKompetensiProperty(): UjiKompetensi
    {
        return UjiKompetensi::query()->with(['program', 'presensi'])->findOrFail($this->record);
    }

    public function getAttemptProperty(): PresensiAttempt
    {
        return PresensiAttempt::query()
            ->with('jawabans')
            ->where('user_id', Auth::id())
            ->where('uji_kompetensi_id', $this->record)
            ->orderByDesc('attempt_number')
            ->firstOrFail();
    }

    public function getReviewAttemptProperty(): ?PresensiAttempt
    {
        $attempt = $this->attempt;

        if ($attempt->status === 'sudah_diisi') {
            return $attempt;
        }

        if (in_array($attempt->status, ['menunggu_persetujuan', 'ditolak'], true)) {
            return PresensiAttempt::query()
                ->with('jawabans')
                ->where('user_id', Auth::id())
                ->where('uji_kompetensi_id', $this->record)
                ->where('status', 'sudah_diisi')
                ->where('attempt_number', '<', $attempt->attempt_number)
                ->orderByDesc('attempt_number')
                ->first();
        }

        return null;
    }

    public function getQuestionsProperty()
    {
        return $this->ujiKompetensi->presensi?->soal()->orderBy('id')->get() ?? collect();
    }

    private function assertParticipantAccess(): UjiKompetensi
    {
        abort_unless(ListSiswaUjikom::query()
            ->where('user_id', Auth::id())
            ->where('uji_kompetensi_id', $this->record)
            ->exists(), 403);

        $ujiKompetensi = UjiKompetensi::query()->with(['program', 'presensi'])->findOrFail($this->record);
        abort_unless($ujiKompetensi->presensi, 404);

        return $ujiKompetensi;
    }

    protected function getViewData(): array
    {
        return [
            ...parent::getViewData(),
            'ujiKompetensi' => $this->ujiKompetensi,
            'attempt' => $this->attempt,
            'reviewAttempt' => $this->reviewAttempt,
            'questions' => $this->questions,
        ];
    }
}
