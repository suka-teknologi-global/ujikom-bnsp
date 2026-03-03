<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class Instansiseeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Instansi::create([
            'nama_instansi' => 'Sekolah 1',
            'pimpinan' => 'Bapak A',
            'alamat' => 'Jl. Contoh Alamat No. 123, Jakarta',
            'email' => 'example@gmail.com',
            'no_telepon' => '081234567890',
        ]);

        \App\Models\Instansi::create([
            'nama_instansi' => 'Sekolah 2',
            'pimpinan' => 'Ibu B',
            'alamat' => 'Jl. Contoh Alamat No. 456, Bandung',
            'email' => 'example2@gmail.com',
            'no_telepon' => '081234567891',
        ]);

        \App\Models\Instansi::create([
            'nama_instansi' => 'Persuahaan 1',
            'pimpinan' => 'Bapak C',
            'alamat' => 'Jl. Contoh Alamat No. 789, Surabaya',
            'email' => 'example3@gmail.com',
            'no_telepon' => '081234567892',
        ]);

        \App\Models\Instansi::create([
            'nama_instansi' => 'Perusahaan 2',
            'pimpinan' => 'Ibu D',
            'alamat' => 'Jl. Contoh Alamat No. 101, Medan',
            'email' => 'example4@gmail.com',
            'no_telepon' => '081234567893',
        ]);
    }
}
