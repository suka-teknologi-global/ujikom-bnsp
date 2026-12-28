<?php

namespace App\Filament\Resources\Presensis;

use App\Filament\Resources\Presensis\Pages\ManagePresensis;
use App\Models\Presensi;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class PresensiResource extends Resource
{
    protected static ?string $model = Presensi::class;
    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;
    protected static ?string $navigationLabel = 'Bank Presensi';
    protected static ?string $modelLabel = 'bank presensi';
    protected static ?string $pluralModelLabel = 'Bank Presensi';
    protected static UnitEnum|string|null $navigationGroup = 'Uji Kompetensi';
    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'super_admin']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('program_id')->label('Program / Materi')->relationship('program', 'nama_program')->searchable()->preload()->required(),
            TextInput::make('kode_presensi')->label('Kode Presensi')->unique(ignoreRecord: true)->required(),
            TextInput::make('nama_presensi')->label('Nama Bank Presensi')->required(),
            Textarea::make('deskripsi')->label('Deskripsi')->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('kode_presensi')->label('Kode Presensi')->searchable()->sortable(),
            TextColumn::make('nama_presensi')->label('Nama Presensi')->searchable(),
            TextColumn::make('program.nama_program')->label('Program / Materi')->searchable(),
            TextColumn::make('soal_count')->counts('soal')->label('Jumlah Soal')->sortable(),
            TextColumn::make('uji_kompetensis_count')->counts('ujiKompetensis')->label('Dipakai Ujikom')->sortable(),
        ])->recordActions([
            \Filament\Actions\EditAction::make(),
            \Filament\Actions\DeleteAction::make(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManagePresensis::route('/')];
    }
}
