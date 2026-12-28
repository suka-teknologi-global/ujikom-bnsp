<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UjiKompetensi extends Model
{
    protected $table = 'uji_kompetensis';

    protected $fillable = [
        'program_id',
        'presensi_id',
        'skema',
        'skema_in_en',
        'kode_uji',
        'file_berita_acara',
        'file_laporan_ujikom',
        'link_post_test',
        'link_jawaban_post_test',
        'file_soal_uji',
        'waktu_uji',
        'status_uji',
        'instansi_id',
    ];

    protected $casts = [
        'program_id' => 'integer',
        'presensi_id' => 'integer',
        'skema' => 'string',
        'kode_uji' => 'string',
        'waktu_uji' => 'datetime',
        'status_uji' => 'string',
        'instansi_id' => 'integer',
    ];

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function asesors()
    {
        return $this->hasMany(ListAsesorUjikom::class);
    }

    public function siswas()
    {
        return $this->hasMany(ListSiswaUjikom::class);
    }

    public function instansi()
    {
        return $this->belongsTo(Instansi::class);
    }

    public function presensi(): BelongsTo
    {
        return $this->belongsTo(Presensi::class);
    }

    public function presensiSoals()
    {
        return $this->hasMany(PresensiSoal::class);
    }
}
