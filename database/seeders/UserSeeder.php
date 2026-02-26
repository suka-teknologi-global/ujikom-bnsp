<?php

namespace Database\Seeders;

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
