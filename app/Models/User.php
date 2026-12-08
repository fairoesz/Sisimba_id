<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'no_wa',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // biar password otomatis di-hash saat disimpan
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }

    // cek apakah user ini admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
