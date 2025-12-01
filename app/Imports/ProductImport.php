<?php

namespace App\Imports;

use App\Models\Product;
use App\Models\Kategori; // Asumsikan ada model Category
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow; // Untuk menggunakan header
use Maatwebsite\Excel\Concerns\WithValidation; // Untuk validasi
use Illuminate\Support\Facades\Storage; // Jika perlu handle gambar

class ProductImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        // Cari atau buat kategori berdasarkan nama
        $category = Kategori::firstOrCreate(['name' => $row['kategori'] ?? null]);

        // Handle gambar: Jika path diberikan, simpan atau validasi
        $imagePath = null;
        if (!empty($row['gambar'])) {
            // Asumsikan gambar adalah path relatif, simpan ke storage
            // Jika gambar adalah URL atau file, sesuaikan logika
            $imagePath = $row['gambar']; // Atau upload jika perlu
        }

        return new Product([
            'kode_produk'   => $row['kode_produk'] ?? null,
            'sku'           => $row['sku'] ?? null,
            'no_jenis'      => $row['no_jenis'] ?? null,
            'jenis_produk'  => $row['jenis_produk'] ?? null,
            'category_id'   => $category->id ?? null, // Gunakan ID kategori, bukan nama
            'kode'          => $row['kode'] ?? null,
            'merk'          => $row['merk'] ?? null,
            'spesifikasi'   => $row['spesifikasi'] ?? null,
            'ukuran'        => $row['ukuran'] ?? null,
            'warna'         => $row['warna'] ?? null,
            'harga'         => $row['harga'] ?? null,
            'image'         => $imagePath,
        ]);
    }

    // Validasi data
    public function rules(): array
    {
        return [
            'kode_produk' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'harga' => 'required|numeric|min:0',
            // Tambahkan validasi lainnya sesuai kebutuhan
        ];
    }

    // Pesan error kustom
    public function customValidationMessages()
    {
        return [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'sku.unique' => 'SKU sudah ada.',
        ];
    }
}
