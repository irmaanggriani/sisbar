@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Tombol Kembali -->
        <a href="{{ route('manajer.stock.index') }}"
            class="inline-flex items-center px-4 py-2 mb-6 text-white bg-blue-500 hover:bg-blue-600 rounded-lg shadow-md transition duration-300 ease-in-out">
            <i class="fa fa-arrow-left mr-2"></i> Kembali
        </a>

        <!-- Judul -->
        <h1 class="text-3xl font-bold mb-8 text-gray-800 text-center">Pengaturan Stok Minimum</h1>

        <!-- Form -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <form action="{{ route('manajer.stock.store_stock_minimum') }}" method="POST">
                @csrf

                <!-- Tabel -->
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto">
                        <thead class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-left font-semibold">Jenis Produk</th>
                                <th class="px-6 py-4 text-left font-semibold">Stok Minimum</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($products as $product)
                                <tr class="hover:bg-gray-50 transition duration-200">
                                    <td class="px-6 py-4 text-gray-800 font-medium">{{ $product->jenis_produk }}</td>
                                    <td class="px-6 py-4">
                                        <input type="number" name="products[{{ $product->id }}][stok_minimum]"
                                            value="{{ $product->stok_minimum }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                                            required>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Tombol Submit -->
                <div class="px-6 py-6 bg-gray-50 text-center">
                    <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-lg shadow-md transition duration-300 ease-in-out transform hover:scale-105">
                        Simpan Pengaturan Stok Minimum
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection