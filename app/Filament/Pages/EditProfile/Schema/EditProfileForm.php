<?php

namespace App\Filament\Pages\EditProfile\Schema;

use App\Models\Instansi;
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
                    ->maxLength(20),
                TextInput::make('no_hp')
                    ->label('No. HP / WhatsApp')
                    ->tel()
                    ->maxLength(20),
                TextInput::make('tempat_lahir')
                    ->label('Tempat Lahir')
                    ->maxLength(100),
                DatePicker::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->native(false)
                    ->displayFormat('d F Y'),
                Select::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options([
                        'laki-laki' => 'Laki-laki',
                        'perempuan' => 'Perempuan',
                    ]),
                Select::make('agama')
                    ->label('Agama')
                    ->options([
                        'Islam'     => 'Islam',
                        'Kristen'   => 'Kristen',
                        'Katolik'   => 'Katolik',
                        'Hindu'     => 'Hindu',
                        'Budha'     => 'Budha',
                        'Konghucu'  => 'Konghucu',
                    ]),
                Select::make('golongan_darah')
                    ->label('Golongan Darah')
                    ->options(['A' => 'A', 'B' => 'B', 'AB' => 'AB', 'O' => 'O']),
                Select::make('instansi_id')
                    ->label('Instansi / Sekolah')
                    ->options(fn() => Instansi::pluck('nama_instansi', 'id')->toArray())
                    ->searchable(),
                TextInput::make('alamat')
                    ->label('Alamat Lengkap')
                    ->maxLength(500)
                    ->columnSpanFull(),
                FileUpload::make('file_tanda_tangan')
                    ->label('File Tanda Tangan')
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
