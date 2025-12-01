@extends('layouts.manajergudang')

@section('content')
<div class="container mx-auto p-4 max-w-2xl">
    <a href="{{ route('karyawan.stock.index') }}"
       class="btn btn-secondary text-white bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg mb-4 inline-flex items-center transition duration-200">
        <i class="fa fa-arrow-left mr-2"></i> Kembali
    </a>

    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Transaksi Barang Keluar</h1>

    <form action="{{ route('karyawan.stock.store_barang_keluar') }}" method="POST"
          class="bg-white p-6 rounded-lg shadow-lg">
        @csrf

        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Produk:</label>
            <select name="product_id" required
                class="mt-1 block w-full py-3 px-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">-- Pilih Produk --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}">
                        {{ $product->jenis_produk }} (Stok: {{ $product->quantity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Jumlah:</label>
            <input type="number" name="quantity" min="1" required
                class="mt-1 block w-full py-3 px-4 border rounded-lg focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Catatan:</label>
            <textarea name="notes" rows="4"
                class="mt-1 block w-full py-3 px-4 border rounded-lg focus:ring-2 focus:ring-blue-500"></textarea>
        </div>

        <button type="submit"
            class="w-full py-3 px-6 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700">
            Simpan Transaksi Keluar
        </button>
    </form>
</div>
@endsection
