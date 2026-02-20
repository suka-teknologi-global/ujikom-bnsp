<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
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

        $admin->assignRole(Role::findByName('admin', 'admin'));
        $peserta->assignRole(Role::findByName('peserta', 'peserta'));
        $superAdmin->assignRole(Role::findByName('super-admin', 'admin'));
    }
}
