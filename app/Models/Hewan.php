<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hewan extends Model
{
    protected $table = 'hewan';

    protected $fillable = [
        'jenis',
        'nama',
        'harga',
        'deskripsi',
        'stok',
        'foto',
    ];

    // relasi: satu hewan punya banyak pesanan (materi 12)
    public function pesanan()
    {
        return $this->hasMany(Pesanan::class);
    }

    // helper biar harga tampil "Rp 2.500.000"
    public function hargaRp()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
