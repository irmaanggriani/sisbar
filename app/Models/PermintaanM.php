<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanM extends Model
{
    protected $fillable = [
        'user_id',
        'produk_id',
        'jumlah',
        'keperluan',
        'status'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'produk_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
