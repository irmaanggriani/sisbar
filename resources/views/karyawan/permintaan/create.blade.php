@extends('layouts.manajergudang')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto">
        <!-- Header dengan Tombol Kembali -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Ajukan Permintaan Barang</h1>
            <button onclick="history.back()" 
                    class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-200 flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali
            </button>
        </div>

        <!-- Card Form -->
        <div class="bg-white shadow-lg rounded-xl p-8 border border-gray-200">
            <form action="{{ route('karyawan.permintaan.store') }}" method="POST">
                @csrf

                {{-- Kirim ID produk --}}
                <input type="hidden" name="produk_id" value="{{ $product->id }}">

                <!-- Nama Produk -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk</label>
                    <input type="text"
                           value="{{ $product->jenis_produk }} ({{ $product->kode_produk }})"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500"
                           readonly>
                </div>

                <!-- Jumlah Permintaan -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Permintaan</label>
                    <input type="number" name="jumlah" min="1" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="Masukkan jumlah">
                </div>

                <!-- Keperluan -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Keperluan</label>
                    <textarea name="keperluan" required
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              rows="4"
                              placeholder="Jelaskan keperluan permintaan barang"></textarea>
                </div>

                <!-- Tombol Submit -->
                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition duration-200 font-semibold shadow-md">
                        Ajukan Permintaan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection