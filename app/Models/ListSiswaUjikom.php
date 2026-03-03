<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** @property-read \App\Models\UjiKompetensi $ujiKompetensi */
class ListSiswaUjikom extends Model
{
    protected $table = 'list_siswa_ujikoms';

    protected $fillable = [
        'nomor_sertifikat',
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
        'nomor_sertifikat' => 'string',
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

    public $monthInRoman = [
        1 => 'I',
        2 => 'II',
        3 => 'III',
        4 => 'IV',
        5 => 'V',
        6 => 'VI',
        7 => 'VII',
        8 => 'VIII',
        9 => 'IX',
        10 => 'X',
        11 => 'XI',
        12 => 'XII',
    ];

    public static function generateNomorSertifikat(): string
    {
        $lastRecord = self::count() > 0 ? self::latest()->first() : null;
        $lastNumber = $lastRecord ? (int) substr($lastRecord->nomor_sertifikat, 0, 3) : 0;
        $newNumber = str_pad($lastNumber + 1, 3, '0', STR_PAD_LEFT);
        $month = date('n');
        $year = date('Y');
        $monthInRoman = (new self())->monthInRoman[$month] ?? 'XX';
        return "{$newNumber}/B-1/PT.STG/{$monthInRoman}/{$year}";
    }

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
