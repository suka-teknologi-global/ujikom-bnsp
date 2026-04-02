<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Filament\Auth\MultiFactor\Email\Contracts\HasEmailAuthentication;
use Filament\Auth\MultiFactor\Email\Concerns\InteractsWithEmailAuthentication;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class User extends Authenticatable implements FilamentUser, HasEmailAuthentication, MustVerifyEmail
{
    use Notifiable, HasRoles, InteractsWithEmailAuthentication;

    public function canAccessPanel($panel): bool
    {
        return true;
    }

    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verified_at',
        'has_email_authentication',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'has_email_authentication' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public static function getPeserta()
    {
        return self::whereHas('roles', function ($query) {
            $query->where('name', 'peserta');
        });
    }

    public function detailUser()
    {
        return $this->hasOne(DetailUser::class);
    }

    public function listAsesorUjikoms()
    {
        return $this->hasMany(ListAsesorUjikom::class);
    }
}
