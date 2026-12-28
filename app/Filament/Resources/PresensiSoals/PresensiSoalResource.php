<?php

namespace App\Filament\Resources\PresensiSoals;

use App\Filament\Resources\PresensiSoals\Pages\ManagePresensiSoals;
use App\Models\PresensiSoal;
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

class PresensiSoalResource extends Resource
{
    protected static ?string $model = PresensiSoal::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ClipboardDocumentList;

    protected static ?string $navigationLabel = 'Soal Presensi';

    protected static ?string $modelLabel = 'soal presensi';

    protected static ?string $pluralModelLabel = 'Soal Presensi';

    protected static UnitEnum|string|null $navigationGroup = 'Uji Kompetensi';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return auth()->check() && auth()->user()->hasAnyRole(['admin', 'super_admin']);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('presensi_id')
                ->label('Bank Presensi')
                ->relationship('presensi', 'nama_presensi')
                ->searchable()
                ->preload()
                ->required(),
            Textarea::make('pertanyaan')
                ->label('Pertanyaan')
                ->required()
                ->columnSpanFull(),
            TextInput::make('opsi.A')->label('Pilihan A')->required(),
            TextInput::make('opsi.B')->label('Pilihan B')->required(),
            TextInput::make('opsi.C')->label('Pilihan C')->required(),
            TextInput::make('opsi.D')->label('Pilihan D')->required(),
            Select::make('jawaban_benar')
                ->label('Jawaban Benar')
                ->options(['A' => 'A', 'B' => 'B', 'C' => 'C', 'D' => 'D'])
                ->required(),
            TextInput::make('bobot_nilai')
                ->label('Bobot Nilai')
                ->numeric()
                ->minValue(0.01)
                ->default(1)
                ->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('presensi.kode_presensi')->label('Kode Presensi')->searchable()->sortable(),
                TextColumn::make('presensi.nama_presensi')->label('Bank Presensi')->searchable(),
                TextColumn::make('pertanyaan')->limit(70)->searchable(),
                TextColumn::make('jawaban_benar')->label('Kunci'),
                TextColumn::make('bobot_nilai')->label('Bobot')->numeric(decimalPlaces: 2)->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                \Filament\Actions\EditAction::make(),
                \Filament\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManagePresensiSoals::route('/'),
        ];
    }
}
