<?php

namespace App\Http\Controllers;

use App\Models\UjiKompetensi;
use Illuminate\Support\Str;

class ExportNilaiSiswaController extends Controller
{
    public function __invoke(UjiKompetensi $record)
    {
        $record->load([
            'siswas.user.detailUser',
            'siswas.asesors.user',
            'program',
            'instansi',
        ]);

        $fileName = 'nilai-siswa-' . Str::slug($record->kode_uji . '-' . ($record->instansi->nama_instansi ?? 'instansi')) . '-' . now()->format('Ymd_His') . '.xls';

        $callback = function () use ($record) {
            echo '<html><meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/><body><table border="1">';
            echo '<tr>';
            echo '<th>Instansi</th>';
            echo '<th>Kode UJK</th>';
            echo '<th>Program</th>';
            echo '<th>Nama Siswa</th>';
            echo '<th>NISN</th>';
            echo '<th>Asesor</th>';
            echo '<th>Pengetahuan</th>';
            echo '<th>Skill</th>';
            echo '<th>Sikap</th>';
            echo '<th>Nilai Akhir</th>';
            echo '<th>Keterangan</th>';
            echo '<th>Tanggal Uji</th>';
            echo '</tr>';

            foreach ($record->siswas as $siswa) {
                $siswaName = $siswa->user->name ?? '-';
                $nisn = $siswa->user->detailUser->nisn ?? '-';
                $asesor = $siswa->asesors?->user->name ?? '-';
                $instansi = $record->instansi->nama_instansi ?? '-';
                $program = $record->program->nama_program ?? '-';
                $tanggalUji = $record->waktu_uji ? $record->waktu_uji->translatedFormat('d F Y') : ($record->created_at ? $record->created_at->translatedFormat('d F Y') : '-');

                echo '<tr>';
                echo '<td>' . htmlentities($instansi) . '</td>';
                echo '<td>' . htmlentities($record->kode_uji ?? '-') . '</td>';
                echo '<td>' . htmlentities($program) . '</td>';
                echo '<td>' . htmlentities($siswaName) . '</td>';
                echo '<td>' . htmlentities($nisn) . '</td>';
                echo '<td>' . htmlentities($asesor) . '</td>';
                echo '<td>' . htmlentities($siswa->pengetahuan ?? '-') . '</td>';
                echo '<td>' . htmlentities($siswa->skill ?? '-') . '</td>';
                echo '<td>' . htmlentities($siswa->sikap ?? '-') . '</td>';
                echo '<td>' . htmlentities($siswa->nilai ?? '-') . '</td>';
                echo '<td>' . htmlentities($siswa->keterangan ?? '-') . '</td>';
                echo '<td>' . htmlentities($tanggalUji) . '</td>';
                echo '</tr>';
            }

            echo '</table></body></html>';
        };

        return response()->streamDownload($callback, $fileName, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }
}
