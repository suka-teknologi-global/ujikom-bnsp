<?php

namespace App\Filament\Resources\Instansis\Schemas;

use App\Filament\Resources\Instansis\Pages\ManageSiswa;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Schemas\Schema;

class TableInstansi
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Instansi')
            ->columns([
                TextColumn::make('nama_instansi')
                    ->searchable(),
                TextColumn::make('pimpinan')
                    ->label('Nama Pimpinan')
                    ->searchable(),
                TextColumn::make('alamat')
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('no_telepon')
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
                ActionGroup::make([
                    ViewAction::make()->schema(fn(Schema $schema) => InstansiInfolist::configure($schema)),
                    EditAction::make()->schema(fn(Schema $schema) => FormEditInstansi::configure($schema)),
                    Action::make('list-siswa')
                        ->label('List Siswa')
                        ->icon('heroicon-o-users')
                        ->url(fn($record) => ManageSiswa::getUrl(['record' => $record])),
                    DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
