<x-filament-panels::page>
    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4 lg:grid-cols-3">
            <section
                class="flex h-full items-start gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 sm:p-5">
                <span
                    class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-sm font-semibold text-primary-700 dark:bg-primary-400/10 dark:text-primary-300">1</span>
                <div>
                    <p class="text-sm font-semibold text-gray-950 dark:text-white">Pilih presensi</p>
                    <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-400">Gunakan aksi pada ujian yang ingin dikerjakan.</p>
                </div>
            </section>
            <section
                class="flex h-full items-start gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 sm:p-5">
                <span
                    class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-sm font-semibold text-primary-700 dark:bg-primary-400/10 dark:text-primary-300">2</span>
                <div>
                    <p class="text-sm font-semibold text-gray-950 dark:text-white">Jawab setiap soal</p>
                    <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-400">Periksa kembali pilihan sebelum mengirim jawaban.</p>
                </div>
            </section>
            <section
                class="flex h-full items-start gap-3 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10 sm:p-5">
                <span
                    class="flex size-9 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-sm font-semibold text-primary-700 dark:bg-primary-400/10 dark:text-primary-300">3</span>
                <div>
                    <p class="text-sm font-semibold text-gray-950 dark:text-white">Pantau hasil</p>
                    <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-400">Status dan nilai akan tampil pada daftar presensi.</p>
                </div>
            </section>
        </div>

        <section class="space-y-4">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-gray-950 dark:text-white">Daftar Presensi Soal</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih uji kompetensi untuk mengisi soal dari bank presensi.</p>
                </div>

                <label class="relative block w-full sm:max-w-xs">
                    <span class="sr-only">Cari program atau kode uji kompetensi</span>
                    <x-filament::icon
                        icon="heroicon-o-magnifying-glass"
                        class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-gray-400" />
                    <input
                        type="search"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari program atau kode..."
                        class="w-full rounded-xl border-0 bg-white py-2.5 pl-10 pr-4 text-sm text-gray-950 shadow-sm ring-1 ring-inset ring-gray-950/10 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-gray-900 dark:text-white dark:ring-white/10 dark:placeholder:text-gray-500 dark:focus:ring-primary-400">
                </label>
            </div>

            @if ($presensis->isEmpty())
                <div class="rounded-2xl bg-white px-6 py-12 text-center shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                    <span class="mx-auto flex size-12 items-center justify-center rounded-2xl bg-primary-50 text-primary-600 dark:bg-primary-400/10 dark:text-primary-400">
                        <x-filament::icon icon="heroicon-o-clipboard-document-list" class="size-6" />
                    </span>
                    <h3 class="mt-4 text-base font-semibold text-gray-950 dark:text-white">
                        {{ filled($search) ? 'Presensi tidak ditemukan' : 'Belum ada presensi soal' }}
                    </h3>
                    <p class="mx-auto mt-1 max-w-md text-sm leading-6 text-gray-500 dark:text-gray-400">
                        {{ filled($search) ? 'Coba kata kunci atau kode uji kompetensi yang lain.' : 'Uji kompetensi yang Anda ikuti belum memiliki bank presensi soal.' }}
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($presensis as $record)
                        @php
                            $attempt = $record->presensiAttempts->first();
                            $status = $attempt?->status ?? 'belum_diisi';

                            [$statusLabel, $statusClasses, $actionLabel] = match ($status) {
                                'sudah_diisi' => [
                                    'Sudah diisi',
                                    'bg-success-50 text-success-700 ring-success-600/20 dark:bg-success-400/10 dark:text-success-300 dark:ring-success-400/20',
                                    'Lihat Hasil',
                                ],
                                'sedang_dikerjakan' => [
                                    'Sedang dikerjakan',
                                    'bg-warning-50 text-warning-700 ring-warning-600/20 dark:bg-warning-400/10 dark:text-warning-300 dark:ring-warning-400/20',
                                    'Lanjutkan',
                                ],
                                'menunggu_persetujuan' => [
                                    'Menunggu persetujuan admin',
                                    'bg-warning-50 text-warning-700 ring-warning-600/20 dark:bg-warning-400/10 dark:text-warning-300 dark:ring-warning-400/20',
                                    'Lihat Status',
                                ],
                                'ditolak' => [
                                    'Permintaan ditolak',
                                    'bg-danger-50 text-danger-700 ring-danger-600/20 dark:bg-danger-400/10 dark:text-danger-300 dark:ring-danger-400/20',
                                    'Lihat Hasil',
                                ],
                                default => [
                                    'Belum diisi',
                                    'bg-gray-50 text-gray-700 ring-gray-600/20 dark:bg-white/5 dark:text-gray-300 dark:ring-white/10',
                                    'Isi Soal',
                                ],
                            };
                        @endphp

                        <article wire:key="presensi-{{ $record->getKey() }}"
                            class="flex h-full flex-col rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-950/5 transition hover:shadow-md dark:bg-gray-900 dark:ring-white/10 sm:p-6">
                            <div class="flex items-start justify-between gap-3">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-primary-50 text-primary-600 dark:bg-primary-400/10 dark:text-primary-400">
                                    <x-filament::icon icon="heroicon-o-academic-cap" class="size-6" />
                                </span>
                                <span class="inline-flex max-w-[65%] items-center rounded-full px-2.5 py-1 text-center text-xs font-medium ring-1 ring-inset {{ $statusClasses }}">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            <div class="mt-5 flex-1">
                                <p class="text-sm font-medium text-primary-600 dark:text-primary-400">
                                    {{ $record->ujiKompetensi->program?->nama_program ?? 'Program tidak tersedia' }}
                                </p>
                                <h3 class="mt-1 text-base font-semibold leading-6 text-gray-950 dark:text-white">
                                    {{ $record->ujiKompetensi->presensi?->nama_presensi ?? 'Bank presensi' }}
                                </h3>
                                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                    Kode Uji: <span class="font-medium text-gray-700 dark:text-gray-300">{{ $record->ujiKompetensi->kode_uji }}</span>
                                </p>
                            </div>

                            <div class="mt-5 flex items-center justify-between border-t border-gray-200 pt-4 dark:border-white/10">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Nilai</span>
                                <span class="text-sm font-semibold text-gray-950 dark:text-white">
                                    {{ $attempt?->nilai !== null ? number_format((float) $attempt->nilai, 2) : '-' }}
                                    @if ($attempt?->nilai !== null)
                                        <span class="font-normal text-gray-400">/ 100</span>
                                    @endif
                                </span>
                            </div>

                            <a
                                href="{{ \App\Filament\Peserta\Pages\KerjakanPresensiSoal::getUrl(['record' => $record->uji_kompetensi_id]) }}"
                                class="mt-4 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-primary-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-primary-500 focus-visible:ring-offset-2 dark:bg-primary-500 dark:hover:bg-primary-400 dark:focus-visible:ring-offset-gray-900">
                                {{ $actionLabel }}
                                <x-filament::icon icon="heroicon-o-arrow-right" class="size-4" />
                            </a>
                        </article>
                    @endforeach
                </div>

                @if ($presensis->hasPages())
                    <div class="rounded-2xl bg-white px-4 py-3 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
                        {{ $presensis->links() }}
                    </div>
                @endif
            @endif
        </section>
    </div>
</x-filament-panels::page>
