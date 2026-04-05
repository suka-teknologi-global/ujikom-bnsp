<?php

namespace App\Filament\Pages\EditProfile\Schema;

use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EditProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                self::accountSection(),
                self::passwordSection(),
                self::detailProfileSection(),
            ]);
    }

    private static function accountSection(): Section
    {
        return Section::make('Informasi Akun')
            ->description('Perbarui nama lengkap dan alamat email akun Anda.')
            ->schema([
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),
                TextInput::make('email')
                    ->label('Alamat Email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->rules([
                        fn() => Rule::unique('users', 'email')->ignore(Auth::id()),
                    ]),
            ]);
    }

    private static function passwordSection(): Section
    {
        return Section::make('Ubah Password')
            ->description('Biarkan kosong jika tidak ingin mengubah password.')
            ->schema([
                TextInput::make('current_password')
                    ->label('Password Saat Ini')
                    ->password()
                    ->revealable()
                    ->requiredWith('password')
                    ->rules([
                        function () {
                            return function (string $attribute, mixed $value, \Closure $fail): void {
                                if (!empty($value) && !Hash::check($value, Auth::user()->password)) {
                                    $fail('Password saat ini tidak cocok.');
                                }
                            };
                        },
                    ]),
                TextInput::make('password')
                    ->label('Password Baru')
                    ->password()
                    ->revealable()
                    ->minLength(8)
                    ->confirmed(),
                TextInput::make('password_confirmation')
                    ->label('Konfirmasi Password Baru')
                    ->password()
                    ->revealable(),
            ]);
    }

    private static function detailProfileSection(): Section
    {
        return Section::make('Detail Profil')
            ->description('Informasi detail profil Anda.')
            ->schema([
                TextInput::make('nisn')
                    ->label('NISN')
                    ->maxLength(20)
                    ->hidden(fn(User $user) => $user->hasRole(['asesor', 'admin', 'super_admin'])),
                TextInput::make('no_hp')
                    ->label('No. HP / WhatsApp')
                    ->tel()
                    ->maxLength(20)
                    ->hidden(fn(User $user) => $user->hasRole(['asesor', 'admin', 'super_admin'])),
                TextInput::make('tempat_lahir')
                    ->label('Tempat Lahir')
                    ->maxLength(100)
                    ->hidden(fn(User $user) => $user->hasRole(['asesor', 'admin', 'super_admin'])),
                DatePicker::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->native(false)
                    ->displayFormat('d F Y')
                    ->hidden(fn(User $user) => $user->hasRole(['asesor', 'admin', 'super_admin'])),
                Select::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'laki-laki' => 'Laki-laki',
                        'perempuan' => 'Perempuan',
                    ])
                    ->hidden(fn(User $user) => $user->hasRole(['asesor', 'admin', 'super_admin'])),
                Select::make('agama')
                    ->label('Agama')
                    ->options([
                        'Islam'     => 'Islam',
                        'Kristen'   => 'Kristen',
                        'Katolik'   => 'Katolik',
                        'Hindu'     => 'Hindu',
                        'Budha'     => 'Budha',
                        'Konghucu'  => 'Konghucu',
                    ])
                    ->hidden(fn(User $user) => $user->hasRole(['asesor', 'admin', 'super_admin'])),
                Select::make('golongan_darah')
                    ->label('Golongan Darah')
                    ->options(['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O'])
                    ->hidden(fn(User $user) => $user->hasRole(['asesor', 'admin', 'super_admin'])),
                TextInput::make('alamat')
                    ->label('Alamat Lengkap')
                    ->maxLength(500)
                    ->columnSpanFull()
                    ->hidden(fn(User $user) => $user->hasRole(['asesor', 'admin', 'super_admin'])),
                FileUpload::make('file_tanda_tangan')
                    ->label('File Tanda Tangan')
                    ->preserveFilenames()
                    ->disk('public')
                    ->directory('tanda-tangan')
                    ->maxSize(1024) // 1MB
                    ->acceptedFileTypes(['image/*'])
                    ->image()
                    ->hidden(fn(User $user) => $user->hasRole(['peserta']))
                    ->columnSpanFull(),
            ]);
    }
}
