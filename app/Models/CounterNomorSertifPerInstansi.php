<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounterNomorSertifPerInstansi extends Model
{
    protected $table = 'nomor_sertifikat_counter';

    protected $fillable = [
        'tahun',
        'instansis_id',
        'first_number',
        'last_number',
        'current_number',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'instansis_id' => 'integer',
        'first_number' => 'integer',
        'last_number' => 'integer',
        'current_number' => 'integer',
    ];

    public static function reserveNextNumber(int $instansiId): int
    {
        $counter = self::where('instansis_id', $instansiId)
            ->lockForUpdate()
            ->first();

        if (!$counter) {
            throw new \RuntimeException('Range nomor sertifikat untuk instansi ini belum diset.');
        }

        $current = (int) $counter->current_number;
        $minNumber = (int) $counter->first_number;
        $maxNumber = (int) $counter->last_number;
        $nextNumber = max($current, $minNumber - 1) + 1;

        if ($maxNumber > 0 && $nextNumber > $maxNumber) {
            throw new \RuntimeException('Nomor sertifikat untuk instansi ini sudah melewati batas.');
        }

        $counter->current_number = $nextNumber;
        $counter->save();

        return $nextNumber;
    }
}
