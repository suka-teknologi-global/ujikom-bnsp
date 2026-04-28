<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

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
        $month = date('n');
        $year = date('Y');

        $lastRecord = self::whereNotNull('nomor_sertifikat')
            ->whereYear('created_at', $year)
            ->lockForUpdate()
            ->latest()
            ->first();
        $lastNumber = $lastRecord
            ? (int) substr($lastRecord->nomor_sertifikat, 0, 3)
            : 0;

        $newNumber = $lastNumber + 1;

        return self::formatNomorSertifikat($newNumber, (int) $month, (int) $year);
    }

    public static function formatNomorSertifikat(int $number, ?int $month = null, ?int $year = null): string
    {
        $month = $month ?? (int) date('n');
        $year = $year ?? (int) date('Y');
        $newNumber = str_pad($number, 3, '0', STR_PAD_LEFT);
        $monthInRoman = (new self())->monthInRoman[$month] ?? 'XX';

        return "{$newNumber}/B-1/PT.STG/{$monthInRoman}/{$year}";
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function asesors()
    {
        return $this->belongsTo(ListAsesorUjikom::class, 'asesor_id');
    }

    public function ujiKompetensi()
    {
        return $this->belongsTo(UjiKompetensi::class, 'uji_kompetensi_id');
    }

    public function scopeSiswaKompeten(Builder $query): Builder
    {
        return $query->whereIn('keterangan', [
            'Cukup Kompeten',
            'Kompeten',
            'Sangat Kompeten',
        ]);
    }

    public function scopeSiswaBelumKompeten(Builder $query): Builder
    {
        return $query->where('keterangan', 'Belum Kompeten');
    }
}
