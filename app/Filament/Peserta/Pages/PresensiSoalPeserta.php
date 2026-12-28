<?php

namespace App\Filament\Peserta\Pages;

use App\Models\ListSiswaUjikom;
use Filament\Pages\Page;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\WithPagination;

class PresensiSoalPeserta extends Page
{
    use WithPagination;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationLabel = 'Presensi Soal';
    protected static ?string $title = 'Presensi Soal Uji Kompetensi';
    protected static ?int $navigationSort = 11;
    protected static ?string $slug = 'presensi-soal-peserta';
    protected string $view = 'filament.peserta.pages.presensi-soal-peserta';

    public string $search = '';

    public static function canAccess(): bool
    {
        return Auth::check() && Auth::user()->hasRole('peserta');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    protected function getViewData(): array
    {
        $search = trim($this->search);

        $presensis = ListSiswaUjikom::query()
            ->where('user_id', Auth::id())
            ->whereHas('ujiKompetensi.presensi')
            ->with([
                'ujiKompetensi.program',
                'ujiKompetensi.presensi',
                'presensiAttempts' => fn ($query) => $query
                    ->where('user_id', Auth::id())
                    ->orderByDesc('attempt_number'),
            ])
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->whereHas('ujiKompetensi', function (Builder $ujiKompetensi) use ($search): void {
                    $ujiKompetensi
                        ->where('kode_uji', 'like', "%{$search}%")
                        ->orWhereHas('program', fn (Builder $program) => $program->where('nama_program', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('created_at')
            ->paginate(9);

        return compact('presensis');
    }
}
