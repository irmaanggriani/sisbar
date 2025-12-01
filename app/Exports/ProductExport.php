<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Product::with('category')->get()->map(function($p){
            return [
                'kode_produk' => $p->kode_produk,
                'sku'         => $p->sku,
                'no_jenis'    => $p->no_jenis,
                'jenis_produk'=> $p->jenis_produk,
                'kategori'    => $p->category->name ?? '-',
                'kode'        => $p->kode,
                'merk'        => $p->merk,
                'spesifikasi' => $p->spesifikasi,
                'ukuran'      => $p->ukuran,
                'warna'       => $p->warna,
                'harga'       => $p->harga,
                'image'       => $p->image,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Kode Produk',
            'SKU',
            'No Jenis',
            'Jenis Produk',
            'Kategori',
            'Kode',
            'Merk',
            'Spesifikasi',
            'Ukuran',
            'Warna',
            'Harga',
            'Image'
        ];
    }
}
