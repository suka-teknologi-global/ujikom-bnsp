<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UjiKompetensi extends Model
{
    protected $table = 'uji_kompetensis';

    protected $fillable = [
        'program_id',
        'skema',
        'skema_in_en',
        'kode_uji',
        'waktu_uji',
        'status_uji',
    ];

    protected $casts = [
        'program_id' => 'integer',
        'skema' => 'string',
        'kode_uji' => 'string',
        'waktu_uji' => 'datetime',
        'status_uji' => 'string',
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
}
