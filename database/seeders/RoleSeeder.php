<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'admin',
        ]);

        Role::firstOrCreate([
            'name' => 'peserta',
            'guard_name' => 'peserta',
        ]);

        Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'admin',
        ]);

        Role::firstOrCreate([
            'name' => 'asesor',
            'guard_name' => 'admin',
        ]);
    }
}
