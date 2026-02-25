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
        ]);

        $admin = \App\Models\User::create([
            'name' => 'Admin',
            'email' => 'admin@stg.com',
            'password' => Hash::make('password'),
        ]);

        $peserta  = \App\Models\User::create([
            'name' => 'Peserta',
            'email' => 'peserta@gmail.com',
            'password' => Hash::make('password'),
        ]);

        $superAdmin = \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@stg.com',
            'password' => Hash::make('password'),
        ]);
        $assesor->assignRole(Role::findByName('asesor', 'admin'));
        $admin->assignRole(Role::findByName('admin', 'admin'));
        $peserta->assignRole(Role::findByName('peserta', 'peserta'));
        $superAdmin->assignRole(Role::findByName('super_admin', 'admin'));
    }
}
