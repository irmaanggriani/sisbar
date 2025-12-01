<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        // FIELD BARU HASIL IMPORT EXCEL
        'kode_produk',
        'sku',
        'no_jenis',
        'jenis_produk',
        'kategori',
        'kode',
        'merk',
        'spesifikasi',
        'ukuran',
        'warna',
        'quantity',
        'harga',

        // FIELD TAMBAHAN
        'category_id',
        'image',
    ];

    // ============================
    // RELASI
    // ============================

    // Relasi ke kategori
    public function category()
    {
        return $this->belongsTo(Kategori::class, 'category_id');
    }

    // Relasi ke supplier (jika digunakan)
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relasi ke transaksi stok
    public function stockTransactions()
    {
        return $this->hasMany(StockTransaction::class, 'product_id');
    }

    // ============================
    // PERHITUNGAN STOK OTOMATIS
    // ============================

    /**
     * Stok yang dihitung berdasarkan semua transaksi
     * stok = total transaksi "masuk" - total transaksi "keluar"
     */
    public function getStockCalculatedAttribute()
    {
        $masuk = $this->stockTransactions()
                      ->where('type', 'masuk')
                      ->sum('quantity');

        $keluar = $this->stockTransactions()
                       ->where('type', 'keluar')
                       ->sum('quantity');

        return $masuk - $keluar;
    }

    /**
     * Opsional: jika tetap ingin akses $product->total_stock
     */
    public function getTotalStockAttribute()
    {
        return $this->stock_calculated;
    }
}
