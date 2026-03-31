<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Instansi;

class DetailUser extends Model
{
    protected $table = 'detail_users';

    protected $fillable = [
        'user_id',
        'instansi_id',
        'nisn',
        'tempat_lahir',
        'tanggal_lahir',
        'agama',
        'alamat',
        'no_hp',
        'jenis_kelamin',
        'golongan_darah',
        'file_tanda_tangan',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'instansi_id' => 'integer',
        'nisn' => 'string',
        'tempat_lahir' => 'string',
        'tanggal_lahir' => 'date',
        'agama' => 'string',
        'alamat' => 'string',
        'no_hp' => 'string',
        'jenis_kelamin' => 'string',
        'golongan_darah' => 'string',
        'file_tanda_tangan' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function instansi()
    {
        return $this->belongsTo(Instansi::class);
    }
}
