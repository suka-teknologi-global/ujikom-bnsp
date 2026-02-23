<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Program::create([
            'nama_program' => 'Program A',
            'code_program' => 'PROG-A',
        ]);

        \App\Models\Program::create([
            'nama_program' => 'Program B',
            'code_program' => 'PROG-B',
        ]);

        \App\Models\Program::create([
            'nama_program' => 'Program C',
            'code_program' => 'PROG-C',
        ]);
    }
}
