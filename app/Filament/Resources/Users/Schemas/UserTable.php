<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\DetailUser;
use App\Models\ListSiswaUjikom;
use App\Models\UjiKompetensi;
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
                TextColumn::make('detailUser.nisn')
                    ->label('NISN')
                    ->sortable()
                    ->searchable()
                    ->default('-'),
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
                SelectFilter::make('uji_kompetensi_id')
                    ->label('Jadwal Ujikom')
                    ->options(function () {
                        return UjiKompetensi::with('instansi')
                            ->orderByDesc('waktu_uji')
                            ->get()
                            ->mapWithKeys(function (UjiKompetensi $uji) {
                                $instansiName = $uji->instansi->nama_instansi ?? '-';

                                return [$uji->id => "{$uji->skema} - {$instansiName}"];
                            })
                            ->all();
                    })
                    ->searchable()
                    ->query(function ($query, array $data) {
                        $ujiKompetensiId = $data['value'] ?? null;

                        if (!$ujiKompetensiId) {
                            return $query;
                        }

                        return $query->whereIn('id', function ($subQuery) use ($ujiKompetensiId) {
                            $subQuery->select('user_id')
                                ->from((new ListSiswaUjikom())->getTable())
                                ->where('uji_kompetensi_id', $ujiKompetensiId);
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
                        if (empty($data['password'])) {
                            $data['password'] = $record->password;
                        } else {
                            $data['password'] = Hash::make($data['password']);
                        }
                        $record->save();
                        return $data;
                    })
                    ->after(function (User $record, array $data = []) {
                        DetailUser::updateOrCreate(
                            ['user_id' => $record->id],
                            ['nisn' => $data['nisn'] ?? $record->detailUser?->nisn],
                        );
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
