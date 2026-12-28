<?php

namespace App\Filament\Resources\UjiKompetensis;

use App\Filament\Resources\UjiKompetensis\Pages\ManageNilaiSiswa;
use App\Filament\Resources\UjiKompetensis\Pages\ManageUjiKompetensis;
use App\Filament\Resources\UjiKompetensis\Schemas\FormPilihAssesor;
use App\Filament\Resources\UjiKompetensis\Schemas\FormSiswaByKAsesor;
use App\Filament\Resources\UjiKompetensis\Schemas\ShowUjiKompetensi;
use App\Filament\Resources\UjiKompetensis\Schemas\TableUjiKompetensi;
use App\Filament\Resources\UjiKompetensis\Schemas\UjiKompetensiForm;
use App\Models\ListSiswaUjikom;
use App\Models\UjiKompetensi;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UjiKompetensiResource extends Resource
{
    protected static ?string $model = UjiKompetensi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;

    protected static ?string $navigationLabel = 'Jadwal Uji Kompetensi';

    public static function form(Schema $schema): Schema
    {
        return UjiKompetensiForm::configure($schema);
    }

    public function view(User $user, ListSiswaUjikom $model): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Uji Kompetensi')
            ->defaultSort('waktu_uji', 'desc')
            ->modifyQueryUsing(function ($query) {
                $user = auth()->user();
                // Jika role asesor, hanya tampilkan ujikom yang ditugaskan kepadanya
                if ($user->hasRole('asesor')) {
                    $query->whereHas('asesors', function ($q) use ($user) {
                        $q->where('user_id', $user->id);
                    });
                }

                return $query;
            })
            ->columns(TableUjiKompetensi::configure())
            ->filters([
                SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(fn (): array => UjiKompetensi::query()
                        ->whereNotNull('waktu_uji')
                        ->selectRaw('YEAR(waktu_uji) as tahun')
                        ->distinct()
                        ->orderByDesc('tahun')
                        ->pluck('tahun', 'tahun')
                        ->all())
                    ->query(fn ($query, array $data) => filled($data['value'] ?? null)
                        ? $query->whereYear('waktu_uji', $data['value'])
                        : $query),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make()->schema(fn(Schema $schema) => ShowUjiKompetensi::configure($schema)),
                    Action::make('Ikut Uji Kompetensi')
                        ->label('Ikut Uji Kompetensi')
                        ->hidden(fn() => !auth()->user()->hasRole('peserta'))
                        ->icon(Heroicon::ArrowRightOnRectangle)
                        ->color('primary')
                        ->url(fn(UjiKompetensi $record) => UjiKompetensiResource::getUrl('ikuti-uji-kompetensi', ['record' => $record])),
                    Action::make('nilai-siswa')
                        ->label('Presensi & Nilai Siswa')
                        ->hidden(fn() => !auth()->user()->hasRole(['admin', 'super_admin', 'asesor']))
                        ->icon(Heroicon::AcademicCap)
                        ->color('primary')
                        ->url(fn(UjiKompetensi $record) => ManageNilaiSiswa::getUrl(['record' => $record])),
                    Action::make('cetak-berita-acara')
                        ->label('Cetak Berita Acara')
                        ->icon(Heroicon::DocumentText)
                        ->color('success')
                        ->hidden(fn() => !auth()->user()->hasRole(['admin', 'super_admin']))
                        ->url(fn(UjiKompetensi $record) => route('ujikom.cetak-berita-acara', ['record' => $record])),
                    Action::make('cetak-laporan-ujikom')
                        ->label('Cetak Laporan Uji Kompetensi')
                        ->icon(Heroicon::Printer)
                        ->color('success')
                        ->hidden(fn() => !auth()->user()->hasRole(['admin', 'super_admin']))
                        ->url(fn(UjiKompetensi $record) => route('ujikom.cetak-laporan-ujikom', ['record' => $record])),
                    Action::make('cetak-daftar-hadir')
                        ->label('Cetak Daftar Hadir')
                        ->icon(Heroicon::UserGroup)
                        ->color('success')
                        ->hidden(fn() => !auth()->user()->hasRole(['admin', 'super_admin']))
                        ->url(fn(UjiKompetensi $record) => route('ujikom.cetak-daftar-hadir', ['record' => $record])),
                    Action::make('kategorikan-siswa-by-asesor')
                        ->label('Pilah Siswa')
                        ->hidden(fn() => !auth()->user()->hasRole(['admin', 'super_admin']))
                        ->icon(Heroicon::Users)
                        ->color('success')
                        ->schema(fn(Schema $schema) => FormSiswaByKAsesor::configure($schema))
                        ->fillForm(function (UjiKompetensi $record) {
                            $array =  [
                                'assignments' => $record->asesors->map(function ($item) {
                                    return [
                                        'asesor_id' => $item->id,
                                        'siswa_ids' => $item->siswas->pluck('id')->toArray(),
                                    ];
                                })->toArray(),
                            ];
                            return $array;
                        })
                        ->successNotificationTitle('Data siswa berhasil dipilah berdasarkan asesor.')
                        ->action(function (UjiKompetensi $record, array $data) {
                            foreach ($data['assignments'] as $assignment) {
                                foreach ($assignment['siswa_ids'] as $siswa_id) {
                                    $siswaInUjikom = ListSiswaUjikom::where('uji_kompetensi_id', $record->id)
                                        ->where('id', $siswa_id)
                                        ->first();
                                    $siswaInUjikom->asesor_id = $assignment['asesor_id'];
                                    $siswaInUjikom->save();
                                }
                            }
                        }),
                    EditAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ])->visible(fn() => auth()->user()->hasRole(['admin', 'super_admin'])),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'               => ManageUjiKompetensis::route('/'),
            'ikuti-uji-kompetensi' => Pages\IkutiUjiKompetensi::route('/{record}/ikuti'),
            'nilai-siswa'         => Pages\ManageNilaiSiswa::route('/{record}/nilai-siswa'),
        ];
    }
}
