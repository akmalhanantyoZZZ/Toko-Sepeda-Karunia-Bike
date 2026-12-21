<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * Nomor ponsel Indonesia: diawali 08 atau 62 8, boleh memakai spasi, titik, atau strip.
     */
    public const POLA_NO_WA = '/^(\+?62|0)[\s.-]*8(?:[\s.-]*\d){7,12}$/';

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
