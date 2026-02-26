<?php

namespace App\Filament\Resources\Instansis;

use App\Filament\Resources\Instansis\Pages\ManageInstansis;
use App\Filament\Resources\Instansis\Schemas\FormInstansi;
use App\Filament\Resources\Instansis\Schemas\TableInstansi;
use App\Models\Instansi;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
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
