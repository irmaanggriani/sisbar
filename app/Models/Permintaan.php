<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permintaan extends Model
{
    use HasFactory;

    protected $table = 'permintaan';

    protected $fillable = [
        'user_id',
        'produk_id',
        'jumlah',
        'keperluan',
        'status',
    ];

    // === RELASI KE PRODUK ===
    public function produk()
    {
        return $this->belongsTo(\App\Models\Product::class, 'produk_id');
    }

    // RELASI KE USER
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }
}
