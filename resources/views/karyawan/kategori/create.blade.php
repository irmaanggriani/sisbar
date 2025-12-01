@extends('layouts.manajergudang')

@section('title', 'Tambah Kategori Produk')

@section('content')
    <a href="{{ route('karyawan.kategori.index') }}"
        class="btn btn-secondary text-white bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg mb-4 inline-flex items-center transition duration-200">
        <i class="fa fa-arrow-left mr-2"></i> Kembali
    </a>

    <div class="container mx-auto px-4 max-w-2xl">
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tambah Kategori Produk</h1>

            <form action="{{ route('karyawan.kategori.store') }}" method="POST">
                @csrf
                <div class="mb-6">
                    <label for="name" class="block text-gray-700 font-semibold mb-2">Nama Kategori</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="w-full py-3 px-4 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                        placeholder="Masukkan Nama Kategori" required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-2 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit"
                        class="bg-blue-600 text-white py-2 px-6 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200 font-semibold">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection