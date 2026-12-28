<?php

namespace App\Filament\Resources\PresensiAttempts;

use App\Filament\Resources\PresensiAttempts\Pages\ManagePresensiAttempts;
use App\Models\PresensiAttempt;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PresensiAttemptResource extends Resource
{
    protected static ?string $model = PresensiAttempt::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::ArrowPath;
    protected static ?string $navigationLabel = 'Permintaan Ulang Presensi';
    protected static ?string $modelLabel = 'permintaan ulang presensi';
    protected static ?string $pluralModelLabel = 'Permintaan Ulang Presensi';
    protected static UnitEnum|string|null $navigationGroup = 'Uji Kompetensi';
    protected static ?int $navigationSort = 4;

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'super_admin']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query
                ->where('attempt_number', '>', 1)
                ->with(['user', 'ujiKompetensi.program', 'ujiKompetensi.presensi']))
            ->columns([
                TextColumn::make('user.name')->label('Peserta')->searchable(),
                TextColumn::make('ujiKompetensi.program.nama_program')->label('Program')->searchable(),
                TextColumn::make('ujiKompetensi.kode_uji')->label('Kode Ujikom')->searchable(),
                TextColumn::make('ujiKompetensi.presensi.nama_presensi')->label('Bank Presensi'),
                TextColumn::make('attempt_number')->label('Pengajuan Ke')->sortable(),
                TextColumn::make('requested_at')->label('Diajukan')->dateTime('d M Y H:i')->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'menunggu_persetujuan' => 'Menunggu persetujuan',
                        'sedang_dikerjakan' => 'Disetujui',
                        'sudah_diisi' => 'Selesai',
                        'ditolak' => 'Ditolak',
                        default => $state,
                    })
                    ->color(fn (string $state) => match ($state) {
                        'menunggu_persetujuan' => 'warning',
                        'sedang_dikerjakan', 'sudah_diisi' => 'success',
                        'ditolak' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('rejection_reason')->label('Alasan penolakan')->limit(50)->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('requested_at', 'desc')
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->icon(Heroicon::CheckCircle)
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (PresensiAttempt $record) => $record->status === 'menunggu_persetujuan')
                    ->action(function (PresensiAttempt $record): void {
                        $record->update([
                            'status' => 'sedang_dikerjakan',
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                            'rejection_reason' => null,
                        ]);

                        Notification::make()->title('Permintaan ulang disetujui')->success()->send();
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->icon(Heroicon::XCircle)
                    ->color('danger')
                    ->visible(fn (PresensiAttempt $record) => $record->status === 'menunggu_persetujuan')
                    ->schema([
                        Textarea::make('rejection_reason')->label('Alasan penolakan')->required()->maxLength(1000),
                    ])
                    ->action(function (PresensiAttempt $record, array $data): void {
                        $record->update([
                            'status' => 'ditolak',
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                            'rejection_reason' => $data['rejection_reason'],
                        ]);

                        Notification::make()->title('Permintaan ulang ditolak')->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePresensiAttempts::route('/')];
    }
}
