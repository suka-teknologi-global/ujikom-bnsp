<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PresensiSoal extends Model
{
    protected $table = 'presensi_soals';

    protected $fillable = [
        'presensi_id',
        'pertanyaan',
        'opsi',
        'jawaban_benar',
        'bobot_nilai',
    ];

    protected function casts(): array
    {
        return [
            'opsi' => 'array',
            'bobot_nilai' => 'decimal:2',
        ];
    }

    public function presensi(): BelongsTo
    {
        return $this->belongsTo(Presensi::class);
    }
}
