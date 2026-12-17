<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_users';

    protected $fillable = [
        'nama_lengkap',
        'no_hp',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function naskah()
    {
        return $this->hasMany(Naskah::class, 'user_id', 'id_users');
    }

    public function isPenerbit(): bool
    {
        return $this->role === 'penerbit';
    }
}
