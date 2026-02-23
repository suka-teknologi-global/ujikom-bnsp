<?php

namespace App\Filament\Resources\UjiKompetensis;

use App\Filament\Resources\UjiKompetensis\Pages\ManageUjiKompetensis;
use App\Filament\Resources\UjiKompetensis\Schemas\ShowUjiKompetensi;
use App\Filament\Resources\UjiKompetensis\Schemas\UjiKompetensiForm;
use App\Models\UjiKompetensi;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UjiKompetensiResource extends Resource
{
    protected static ?string $model = UjiKompetensi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Uji Kompetensi';

    public static function form(Schema $schema): Schema
    {
        return UjiKompetensiForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Uji Kompetensi')
            ->columns([
                TextColumn::make('program.nama_program')
                    ->label('Nama Program')
                    ->sortable(),
                TextColumn::make('kode_uji')
                    ->searchable(),
                TextColumn::make('waktu_uji')
                    ->dateTime('d F Y')
                    ->sortable(),
                TextColumn::make('status_uji')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make()->schema(fn(Schema $schema) => ShowUjiKompetensi::configure($schema)),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageUjiKompetensis::route('/'),
        ];
    }
}
