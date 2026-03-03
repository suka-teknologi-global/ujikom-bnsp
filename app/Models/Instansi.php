<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instansi extends Model
{
    protected $table = 'instansis';

    protected $fillable = [
        'nama_instansi',
        'alamat',
        'pimpinan',
        'email',
        'no_telepon',
        'profile_instansi',
    ];
}
