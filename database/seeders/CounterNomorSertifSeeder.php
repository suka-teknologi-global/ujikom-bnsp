<?php

namespace Database\Seeders;

use App\Models\Instansi;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CounterNomorSertifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < Instansi::count(); $i++) {
            DB::table('nomor_sertifikat_counter')->insert([
                'tahun' => 2026,
                'instansis_id' => Instansi::find($i + 1)->id,
                'first_number' => 0,
                'current_number' => 0,
                'last_number' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
