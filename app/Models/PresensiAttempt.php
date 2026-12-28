<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PresensiAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'uji_kompetensi_id',
        'attempt_number',
        'status',
        'nilai',
        'total_bobot',
        'submitted_at',
        'requested_at',
        'approved_by',
        'approved_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'nilai' => 'decimal:2',
            'total_bobot' => 'decimal:2',
            'submitted_at' => 'datetime',
            'requested_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ujiKompetensi(): BelongsTo
    {
        return $this->belongsTo(UjiKompetensi::class);
    }

    public function jawabans(): HasMany
    {
        return $this->hasMany(PresensiJawaban::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
