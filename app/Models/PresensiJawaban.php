<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresensiJawaban extends Model
{
    protected $fillable = [
        'presensi_attempt_id',
        'presensi_soal_id',
        'pertanyaan_snapshot',
        'opsi_snapshot',
        'jawaban_peserta',
        'jawaban_benar',
        'bobot_nilai',
        'benar',
        'nilai',
    ];

    protected function casts(): array
    {
        return [
            'opsi_snapshot' => 'array',
            'bobot_nilai' => 'decimal:2',
            'benar' => 'boolean',
            'nilai' => 'decimal:2',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(PresensiAttempt::class, 'presensi_attempt_id');
    }

    public function soal(): BelongsTo
    {
        return $this->belongsTo(PresensiSoal::class, 'presensi_soal_id');
    }
}
