<?php

namespace App\Filament\Resources\Instansis;

use App\Filament\Resources\Instansis\Pages\ManageInstansis;
use App\Filament\Resources\Instansis\Schemas\FormInstansi;
use App\Filament\Resources\Instansis\Schemas\TableInstansi;
use App\Models\Instansi;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InstansiResource extends Resource
{
    protected static ?string $model = Instansi::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Instansi';

    public static function form(Schema $schema): Schema
    {
        return FormInstansi::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('nama_instansi'),
                TextEntry::make('pimpinan')
                    ->placeholder('-'),
                TextEntry::make('alamat')
                    ->placeholder('-'),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('no_telepon')
                    ->placeholder('-'),
                TextEntry::make('profile_instansi')
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return TableInstansi::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageInstansis::route('/'),
        ];
    }
}
