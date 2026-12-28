<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Presensi extends Model
{
    protected $fillable = ['program_id', 'kode_presensi', 'nama_presensi', 'deskripsi'];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function ujiKompetensis(): HasMany
    {
        return $this->hasMany(UjiKompetensi::class);
    }

    public function soal(): HasMany
    {
        return $this->hasMany(PresensiSoal::class);
    }
}
