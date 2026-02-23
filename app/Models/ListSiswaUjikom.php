<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListSiswaUjikom extends Model
{
    protected $table = 'list_siswa_ujikoms';

    protected $fillable = [
        'uji_kompetensi_id',
        'user_id',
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
        'pengetahuan' => 'integer',
        'skill' => 'integer',
        'sikap' => 'integer',
        'nilai' => 'integer',
        'keterangan' => 'string',
        'link_sertifikat' => 'string',
    ];
}
