<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListAsesorUjikom extends Model
{
    protected $table = 'list_asesor_ujikoms';

    protected $fillable = [
        'uji_kompetensi_id',
        'user_id',
    ];

    protected $casts = [
        'uji_kompetensi_id' => 'integer',
        'user_id' => 'integer',
    ];

    public function ujiKompetensi()
    {
        return $this->belongsTo(UjiKompetensi::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function siswas()
    {
        return $this->hasMany(ListSiswaUjikom::class, 'asesor_id');
    }
}
