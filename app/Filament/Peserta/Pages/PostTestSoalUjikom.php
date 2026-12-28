<?php

namespace App\Filament\Peserta\Pages;

use App\Models\ListSiswaUjikom;
use App\Filament\Peserta\Pages\KerjakanPresensiSoal;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class PostTestSoalUjikom extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-bar';

    protected static ?string $navigationLabel = 'Uji Kompetensi';

    protected static ?string $title = 'Uji Kompetensi';

    protected static ?int $navigationSort = 10;

    protected static ?string $slug = 'post-test-soal-ujikom';

    protected string $view = 'filament.peserta.pages.post-test-soal-ujikom';

    /**
     * Hanya peserta yang boleh mengakses halaman ini.
     */
    public static function canAccess(): bool
    {
        return Auth::check() && Auth::user()->hasRole('peserta');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(
                ListSiswaUjikom::query()
                    ->where('user_id', Auth::id())
                    ->with(['ujiKompetensi.program', 'ujiKompetensi.presensi'])
            )
            ->heading('Daftar Presensi Uji Kompetensi')
            ->description('Buka Presensi untuk mengerjakan soal Uji Kompetensi yang tersedia.')
            ->emptyStateHeading('Belum ada Uji Kompetensi')
            ->emptyStateDescription('Anda belum terdaftar pada Uji Kompetensi manapun.')
            ->emptyStateIcon('heroicon-o-clipboard-document-list')
            ->columns([
                TextColumn::make('ujiKompetensi.program.nama_program')
                    ->label('Program')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('ujiKompetensi.kode_uji')
                    ->label('Kode Ujian')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('ujiKompetensi.waktu_uji')
                    ->label('Tanggal Ujian')
                    ->date('d F Y')
                    ->sortable(),

                TextColumn::make('ujiKompetensi.presensi.nama_presensi')
                    ->label('Presensi')
                    ->formatStateUsing(fn (?string $state) => $state ? 'Buka Presensi' : '-')
                    ->url(fn (ListSiswaUjikom $record) => $record->ujiKompetensi?->presensi
                        ? KerjakanPresensiSoal::getUrl(['record' => $record->uji_kompetensi_id])
                        : null)
                    ->alignCenter(),

                TextColumn::make('ujiKompetensi.file_soal_uji')
                    ->label('Soal Uji Kompetensi')
                    ->formatStateUsing(fn(?string $state) => $state ? 'Unduh' : '-')
                    ->url(fn(?string $state) => $state ? asset('storage/' . ltrim($state, '/')) : null)
                    ->openUrlInNewTab()
                    ->alignCenter(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public function getSubheading(): string|Htmlable|null
    {
        $total = ListSiswaUjikom::where('user_id', Auth::id())->count();

        return "Total: {$total} Uji Kompetensi";
    }
}
