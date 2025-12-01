@extends('layouts.manajergudang')

@section('content')
    <div class="container mx-auto p-6 bg-gray-50 min-h-screen">
        <!-- Tombol Kembali -->
        <a href="{{ route('karyawan.stock.index') }}"
            class="inline-flex items-center px-4 py-2 mb-6 text-white bg-gray-500 hover:bg-gray-600 rounded-lg shadow-md transition duration-200">
            <i class="fa fa-arrow-left mr-2"></i> Kembali
        </a>

        <!-- Judul Halaman -->
        <h1 class="text-3xl font-bold text-gray-800 mb-8 text-center">Transaksi Barang Masuk</h1>

        <!-- Form Transaksi -->
        <div class="max-w-2xl mx-auto bg-white p-8 rounded-xl shadow-lg border border-gray-200">
            <form action="{{ route('karyawan.stock.store_barang_masuk') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Pilih Produk -->
                <div>
                    <label for="product_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Produk <span class="text-red-500">*</span>
                    </label>
                    <select id="product_id" name="product_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                        <option value="">Pilih Produk</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->jenis_produk }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Jumlah -->
                <div>
                    <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah <span class="text-red-500">*</span>
                    </label>
                    <input type="number" id="quantity" name="quantity" required min="1"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                        placeholder="Masukkan jumlah barang">
                </div>

                <!-- Pilih Supplier -->
                <div>
                    <label for="supplier_id" class="block text-sm font-semibold text-gray-700 mb-2">
                        Supplier <span class="text-red-500">*</span>
                    </label>
                    <select id="supplier_id" name="supplier_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200">
                        <option value="">Pilih Supplier</option>
                        @foreach ($suppliers as $supplier)
                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Catatan -->
                <div>
                    <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">
                        Catatan (Opsional)
                    </label>
                    <textarea id="notes" name="notes" rows="4"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                        placeholder="Tambahkan catatan jika diperlukan"></textarea>
                </div>

                <!-- Hidden Fields -->
                <input type="hidden" name="type" value="masuk">
                <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                <input type="hidden" name="status" value="pending">
                <input type="hidden" name="date" value="{{ now()->toDateString() }}">

                <!-- Tombol Submit -->
                <button type="submit"
                    class="w-full py-3 px-6 bg-indigo-600 text-white font-semibold rounded-lg hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition duration-200 shadow-md">
                    <i class="fa fa-save mr-2"></i> Simpan Transaksi Masuk
                </button>
            </form>
        </div>
    </div>
@endsection