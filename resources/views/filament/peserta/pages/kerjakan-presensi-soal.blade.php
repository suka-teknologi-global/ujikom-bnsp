<x-filament-panels::page>
    @php
        $totalQuestions = $questions->count();
        $answeredQuestions = collect($questions)
            ->filter(fn ($question) => filled($answers[$question->id] ?? null))
            ->count();
        $progress = $totalQuestions > 0 ? round(($answeredQuestions / $totalQuestions) * 100) : 0;
    @endphp

    <div class="mx-auto w-full max-w-5xl space-y-6">
        <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-sm font-medium text-primary-600 dark:text-primary-400">{{ $ujiKompetensi->program?->nama_program }}</p>
                    <h1 class="mt-1 text-2xl font-bold tracking-tight text-gray-950 dark:text-white">Kerjakan Presensi Soal</h1>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">Pilih satu jawaban terbaik untuk setiap soal.</p>
                </div>
                <div class="flex w-fit flex-wrap items-center gap-2">
                    <span class="rounded-lg bg-gray-50 px-3 py-2 text-sm font-medium text-gray-700 ring-1 ring-gray-950/5 dark:bg-white/5 dark:text-gray-300 dark:ring-white/10">
                        Ujikom {{ $ujiKompetensi->kode_uji }}
                    </span>
                    <span class="rounded-lg bg-primary-50 px-3 py-2 text-sm font-semibold text-primary-700 dark:bg-primary-400/10 dark:text-primary-300">
                        {{ $ujiKompetensi->presensi?->kode_presensi }}
                    </span>
                </div>
            </div>
        </section>

        @if ($attempt->status === 'menunggu_persetujuan')
            <section class="rounded-xl border border-warning-200 bg-warning-50 p-5 dark:border-warning-500/20 dark:bg-warning-500/10 sm:p-6">
                <h2 class="font-semibold text-gray-950 dark:text-white">Permintaan pengerjaan ulang menunggu persetujuan admin</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Anda akan dapat mengerjakan soal setelah permintaan ini disetujui.</p>
            </section>
        @elseif ($attempt->status === 'ditolak')
            <section class="rounded-xl border border-danger-200 bg-danger-50 p-5 dark:border-danger-500/20 dark:bg-danger-500/10 sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="font-semibold text-gray-950 dark:text-white">Permintaan pengerjaan ulang ditolak</h2>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">{{ $attempt->rejection_reason }}</p>
                    </div>
                    <x-filament::button color="primary" icon="heroicon-o-arrow-path" wire:click="requestRetake">
                        Ajukan Ulang
                    </x-filament::button>
                </div>
            </section>
        @endif

        @if ($reviewAttempt)
            <section class="rounded-xl border border-success-200 bg-success-50 p-5 dark:border-success-500/20 dark:bg-success-500/10 sm:p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <span class="inline-flex rounded-full bg-success-100 px-3 py-1 text-xs font-semibold text-success-700 dark:bg-success-400/10 dark:text-success-400">Attempt ke-{{ $reviewAttempt->attempt_number }} selesai</span>
                        <h2 class="mt-3 text-lg font-semibold text-gray-950 dark:text-white">Jawaban Anda sudah dikirim</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Dikirim {{ $reviewAttempt->submitted_at?->format('d M Y, H:i') }}</p>
                    </div>
                    <div class="rounded-lg bg-white px-5 py-3 text-left shadow-sm dark:bg-gray-900 sm:text-right">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">Nilai</p>
                        <p class="mt-1 text-3xl font-bold text-primary-600 dark:text-primary-400">{{ number_format((float) $reviewAttempt->nilai, 2) }}<span class="text-base font-medium text-gray-400"> / 100</span></p>
                    </div>
                </div>
                @if ($attempt->status === 'sudah_diisi')
                    <div class="mt-5 border-t border-success-200 pt-4 dark:border-success-500/20">
                        <p class="mb-3 text-sm text-gray-600 dark:text-gray-300">Ingin mengulang presensi? Ajukan permintaan kepada admin.</p>
                        <x-filament::button color="gray" icon="heroicon-o-arrow-path" wire:click="requestRetake">
                            Minta Izin Mengulang
                        </x-filament::button>
                    </div>
                @endif
            </section>

            <div class="space-y-4">
                @foreach ($reviewAttempt->jawabans as $index => $jawaban)
                    <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 sm:p-6">
                        <div class="flex items-start gap-4">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-lg {{ $jawaban->benar ? 'bg-success-50 text-success-700 dark:bg-success-400/10 dark:text-success-400' : 'bg-danger-50 text-danger-700 dark:bg-danger-400/10 dark:text-danger-400' }} text-sm font-semibold">{{ $index + 1 }}</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <h2 class="font-semibold leading-6 text-gray-950 dark:text-white">{{ $jawaban->pertanyaan_snapshot }}</h2>
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $jawaban->benar ? 'bg-success-50 text-success-700 dark:bg-success-400/10 dark:text-success-400' : 'bg-danger-50 text-danger-700 dark:bg-danger-400/10 dark:text-danger-400' }}">{{ $jawaban->benar ? 'Benar' : 'Salah' }}</span>
                                </div>
                                <div class="mt-4 space-y-2">
                                    @foreach ($jawaban->opsi_snapshot as $huruf => $teks)
                                        @php
                                            $isCorrect = $huruf === $jawaban->jawaban_benar;
                                            $isSelected = $huruf === $jawaban->jawaban_peserta;
                                        @endphp
                                        <div class="flex items-start gap-3 rounded-lg border px-4 py-3 text-sm {{ $isCorrect ? 'border-success-300 bg-success-50 text-success-800 dark:border-success-500/30 dark:bg-success-500/10 dark:text-success-300' : ($isSelected ? 'border-danger-300 bg-danger-50 text-danger-800 dark:border-danger-500/30 dark:bg-danger-500/10 dark:text-danger-300' : 'border-gray-200 text-gray-700 dark:border-white/10 dark:text-gray-300') }}">
                                            <span class="font-semibold">{{ $huruf }}.</span>
                                            <span class="min-w-0 flex-1">{{ $teks }}</span>
                                            @if ($isSelected)<span class="shrink-0 text-xs font-medium">Jawaban Anda</span>@endif
                                            @if ($isCorrect)<span class="shrink-0 text-xs font-medium">Kunci jawaban</span>@endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </section>
                @endforeach
            </div>
        @elseif ($attempt->status === 'sedang_dikerjakan')
            <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 sm:p-6">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-sm font-semibold text-gray-950 dark:text-white">Progress pengerjaan</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $answeredQuestions }} dari {{ $totalQuestions }} soal dijawab</p>
                    </div>
                    <span class="text-sm font-semibold text-primary-600 dark:text-primary-400">{{ $progress }}%</span>
                </div>
                <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-100 dark:bg-white/10">
                    <div class="h-full rounded-full bg-primary-600 transition-all duration-300" style="width: {{ $progress }}%"></div>
                </div>
            </section>

            @error('answers')
                <div class="rounded-lg border border-danger-200 bg-danger-50 px-4 py-3 text-sm text-danger-700 dark:border-danger-500/20 dark:bg-danger-500/10 dark:text-danger-300">{{ $message }}</div>
            @enderror

            <form wire:submit="submit" class="space-y-4">
                @forelse ($questions as $index => $question)
                    <section class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 sm:p-6">
                        <div class="flex items-start gap-4">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-sm font-semibold text-primary-700 dark:bg-primary-400/10 dark:text-primary-300">{{ $index + 1 }}</span>
                            <div class="min-w-0 flex-1">
                                <h2 class="font-semibold leading-6 text-gray-950 dark:text-white">{{ $question->pertanyaan }}</h2>
                                <div class="mt-4 space-y-2">
                                    @foreach ($question->opsi as $huruf => $teks)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 px-4 py-3 transition hover:border-primary-300 hover:bg-primary-50/50 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50 dark:border-white/10 dark:hover:border-primary-500/50 dark:hover:bg-primary-500/5 dark:has-[:checked]:border-primary-400 dark:has-[:checked]:bg-primary-400/10">
                                            <input type="radio" wire:model.live="answers.{{ $question->id }}" value="{{ $huruf }}" class="mt-0.5 size-4 border-gray-300 text-primary-600 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800">
                                            <span class="min-w-0 text-sm leading-6 text-gray-700 dark:text-gray-300"><strong class="mr-1 text-gray-950 dark:text-white">{{ $huruf }}.</strong>{{ $teks }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('answers.' . $question->id)
                                    <p class="mt-2 text-sm font-medium text-danger-600 dark:text-danger-400">Pilih satu jawaban untuk soal ini.</p>
                                @enderror
                            </div>
                        </div>
                    </section>
                @empty
                    <section class="rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center dark:border-white/15 dark:bg-gray-900">
                        <h2 class="font-semibold text-gray-950 dark:text-white">Soal belum tersedia</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Bank presensi ini belum memiliki soal.</p>
                    </section>
                @endforelse

                @if ($questions->isNotEmpty())
                    <section class="flex flex-col gap-4 rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Periksa jawaban Anda sebelum dikirim. Jawaban tidak dapat diubah setelah dikirim.</p>
                        <x-filament::button type="submit" color="primary" icon="heroicon-o-paper-airplane" wire:confirm="Kirim jawaban sekarang? Setelah dikirim, jawaban tidak dapat diubah." wire:loading.attr="disabled">
                            <span wire:loading.remove wire:target="submit">Kirim Jawaban</span>
                            <span wire:loading wire:target="submit">Mengirim...</span>
                        </x-filament::button>
                    </section>
                @endif
            </form>
        @endif
    </div>
</x-filament-panels::page>
