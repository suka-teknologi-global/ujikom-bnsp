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

    public function user()
    {
        return $this->hasMany(DetailUser::class);
    }

    public function users()
    {
        return $this->hasManyThrough(
            User::class,
            DetailUser::class,
            'instansi_id',
            'id',
            'id',
            'user_id'
        );
    }

    public function ujiKompetensis()
    {
        return $this->hasMany(UjiKompetensi::class);
    }
}
