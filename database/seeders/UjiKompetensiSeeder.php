<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UjiKompetensiSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\UjiKompetensi::create([
            'kode_uji' => 'UJI-001',
            'program_id' => 1,
            'skema' => 'Pengembang Perangkat Lunak',
            'skema_in_en' => 'Software Developer',
            'waktu_uji' => now('Asia/Jakarta'),
            'status_uji' => 'dibuka',
        ]);

        \App\Models\UjiKompetensi::create([
            'kode_uji' => 'UJI-002',
            'program_id' => 2,
            'skema' => 'Analis Sistem',
            'skema_in_en' => 'System Analyst',
            'waktu_uji' => now('Asia/Jakarta'),
            'status_uji' => 'dibuka',
        ]);

        \App\Models\UjiKompetensi::create([
            'kode_uji' => 'UJI-003',
            'program_id' => 3,
            'skema' => 'Administrator Jaringan',
            'skema_in_en' => 'Network Administrator',
            'waktu_uji' => now('Asia/Jakarta'),
            'status_uji' => 'dibuka',
        ]);
    }
}
