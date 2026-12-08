<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'hewan_id',
        'user_id',
        'nama_pemesan',
        'no_wa',
        'alamat',
        'catatan',
        'status',
    ];

    // relasi ke hewan yang dipesan
    public function hewan()
    {
        return $this->belongsTo(Hewan::class);
    }
}
