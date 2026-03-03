<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Program::create([
            'nama_program' => 'Program A',
            'nama_program_in_en' => 'Program A in English',
            'code_program' => 'PROG-A',
        ]);

        \App\Models\Program::create([
            'nama_program' => 'Program B',
            'nama_program_in_en' => 'Program B in English',
            'code_program' => 'PROG-B',
        ]);

        \App\Models\Program::create([
            'nama_program' => 'Program C',
            'nama_program_in_en' => 'Program C in English',
            'code_program' => 'PROG-C',
        ]);
    }
}
