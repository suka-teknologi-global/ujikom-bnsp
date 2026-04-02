<?php

namespace App\Filament\Peserta\Pages;

use BackedEnum;
use App\Models\ListSiswaUjikom;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Auth;

class LihatNilaiSaya extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Nilai Saya';

    protected static ?string $title = 'Hasil Uji Kompetensi Saya';

    protected static ?int $navigationSort = 10;
    protected static ?string $slug = 'nilai-saya';
    protected string $view = 'filament.peserta.pages.lihat-nilai-saya';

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
                    ->with(['ujiKompetensi.program'])
            )
            ->heading('Daftar Nilai Uji Kompetensi')
            ->description('Berikut adalah hasil dari setiap uji kompetensi yang telah Anda ikuti.')
            ->emptyStateHeading('Belum ada hasil ujian')
            ->emptyStateDescription('Anda belum terdaftar pada uji kompetensi manapun atau penilaian belum diberikan.')
            ->emptyStateIcon('heroicon-o-academic-cap')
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

                TextColumn::make('asesor.user.name')
                    ->label('Asesor')
                    ->getStateUsing(
                        fn(ListSiswaUjikom $record) => $record->asesors?->user?->name ?? 'Belum ditentukan'
                    )
                    ->placeholder('Belum ditentukan'),

                TextColumn::make('pengetahuan')
                    ->label('Pengetahuan')
                    ->placeholder('-')
                    ->numeric()
                    ->alignCenter(),

                TextColumn::make('skill')
                    ->label('Skill')
                    ->placeholder('-')
                    ->numeric()
                    ->alignCenter(),

                TextColumn::make('nilai')
                    ->label('Nilai Akhir')
                    ->placeholder('Belum dinilai')
                    ->numeric()
                    ->alignCenter()
                    ->weight('bold')
                    ->sortable(),

                TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->placeholder('Menunggu penilaian')
                    ->badge()
                    ->color(fn(?string $state): string => match ($state) {
                        'Sangat Kompeten' => 'success',
                        'Kompeten'        => 'success',
                        'Cukup Kompeten'  => 'warning',
                        'Belum Kompeten'  => 'danger',
                        default           => 'gray',
                    }),

                TextColumn::make('link_sertifikat')
                    ->label('Sertifikat')
                    ->formatStateUsing(fn(?string $state) => $state ? 'Unduh' : '-')
                    ->url(fn($record) => $record->link_sertifikat ? asset('storage/' . $record->link_sertifikat) : null)
                    ->openUrlInNewTab()
                    ->alignCenter(),
                TextColumn::make('ujiKompetensi.link_post_test')
                    ->label('Link Post Test')
                    ->formatStateUsing(fn(?string $state) => $state ? 'Lihat' : '-')
                    ->url(fn($record) => $record->ujiKompetensi->link_post_test ?? null)
                    ->openUrlInNewTab()
                    ->alignCenter(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public function getSubheading(): string|Htmlable|null
    {
        $total = ListSiswaUjikom::where('user_id', Auth::id())->count();
        $dinilai = ListSiswaUjikom::where('user_id', Auth::id())->whereNotNull('nilai')->count();

        return "Total: {$total} ujian | Sudah dinilai: {$dinilai} ujian";
    }
}
