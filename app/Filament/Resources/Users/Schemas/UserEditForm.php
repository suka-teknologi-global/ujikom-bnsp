<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Illuminate\Validation\Rule;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserEditForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('email')
                    ->label('Email address')
                    ->email()
                    ->required(),
                TextInput::make('nisn')
                    ->label('NISN')
                    ->maxLength(20)
                    ->regex('/^\d+$/')
                    ->default(fn (?User $record) => $record?->detailUser?->nisn)
                    ->rules([
                        fn (callable $get) => Rule::unique('detail_users', 'nisn')->ignore($get('id'), 'user_id'),
                    ])
                    ->hidden(fn (?User $record) => $record && ! $record->hasRole('peserta')),
                DateTimePicker::make('email_verified_at')
                    ->label('Email Verified At')
                    ->nullable(),
                TextInput::make('password')
                    ->password()
                    ->nullable(),
                Select::make('roles')
                    ->relationship('roles', 'name')
                    ->preload(),
            ]);
    }
}
