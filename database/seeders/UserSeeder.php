<?php

namespace Database\Seeders;

use App\Models\DetailUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $assesor = \App\Models\User::create([
            'name' => 'Asesor',
            'email' => 'assesor1@gmail.com',
            'password' => Hash::make('password'),
            'has_email_authentication' => true,
            'email_verified_at' => now(),
        ]);

        DetailUser::create([
            'user_id' => $assesor->id,
            'instansi_id' => 1,
            'nisn' => '1234567890',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'agama' => 'Islam',
            'alamat' => 'Jl. Contoh No. 123, Jakarta',
            'no_hp' => '081234567890',
            'jenis_kelamin' => 'Laki-laki',
            'golongan_darah' => 'O',
        ]);

        $admin = \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@stg.com',
            'password' => Hash::make('password'),
            'has_email_authentication' => true,
            'email_verified_at' => now(),
        ]);

        $peserta  = \App\Models\User::create([
            'name' => 'Peserta',
            'email' => 'peserta@gmail.com',
            'password' => Hash::make('password'),
            'has_email_authentication' => true,
            'email_verified_at' => now(),
        ]);

        $superAdmin = \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@stg.com',
            'has_email_authentication' => true,
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);
        $assesor->assignRole(Role::findByName('asesor', 'web'));
        $admin->assignRole(Role::findByName('admin', 'web'));
        $peserta->assignRole(Role::findByName('peserta', 'web'));
        $superAdmin->assignRole(Role::findByName('super_admin', 'web'));
    }
}
