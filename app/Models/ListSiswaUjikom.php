<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** @property-read \App\Models\UjiKompetensi $ujiKompetensi */
class ListSiswaUjikom extends Model
{
    protected $table = 'list_siswa_ujikoms';

    protected $fillable = [
        'uji_kompetensi_id',
        'user_id',
        'asesor_id',
        'pengetahuan',
        'skill',
        'sikap',
        'nilai',
        'keterangan',
        'link_sertifikat',
    ];

    protected $casts = [
        'uji_kompetensi_id' => 'integer',
        'user_id' => 'integer',
        'asesor_id' => 'integer',
        'pengetahuan' => 'integer',
        'skill' => 'integer',
        'sikap' => 'integer',
        'nilai' => 'integer',
        'keterangan' => 'string',
        'link_sertifikat' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asesor()
    {
        return $this->belongsTo(ListAsesorUjikom::class, 'asesor_id');
    }

    public function ujiKompetensi()
    {
        return $this->belongsTo(UjiKompetensi::class, 'uji_kompetensi_id');
    }
}
