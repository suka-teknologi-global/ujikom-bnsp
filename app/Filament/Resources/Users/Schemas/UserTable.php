<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Hash;

class UserTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('Peserta')
            ->columns([
                TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')
                    ->label('Email address')
                    ->searchable(),
                TextColumn::make('roles.name')
                    ->label('Role')
                    ->sortable(),
                TextColumn::make('email_verified_at')
                    ->dateTime()
                    ->sortable(),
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
                Filter::make('duplicate_name')
                    ->label('Nama Sama')
                    ->query(function ($query) {
                        $query->whereIn('name', function ($subQuery) {
                            $subQuery->select('name')
                                ->from('users')
                                ->groupBy('name')
                                ->havingRaw('COUNT(*) > 1');
                        });
                    }),
                SelectFilter::make('roles')
                    ->label('Role')
                    ->relationship('roles', 'name')
                    ->multiple(),
            ])
            ->recordActions([
                EditAction::make()
                    ->schema(fn(Schema $schema) => UserEditForm::configure($schema))
                    ->mutateDataUsing(function (User $record, array $data) {
                        $record->has_email_authentication = true;
                        // set password dengan password sebelumnya jika password tidak diubah
                        if (empty($data['password'])) {
                            $data['password'] = $record->password;
                        } else {
                            $data['password'] = Hash::make($data['password']);
                        }
                        $record->save();
                        return $data;
                    }),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
