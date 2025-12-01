@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Tombol Kembali -->
        <a href="{{ route('manajer.stock.index') }}"
            class="inline-flex items-center px-4 py-2 mb-6 text-white bg-indigo-500 hover:bg-indigo-600 rounded-lg shadow-md transition duration-300 ease-in-out">
            <i class="fa fa-arrow-left mr-2"></i> Kembali
        </a>

        <!-- Judul Halaman -->
        <h1 class="text-3xl font-bold mb-8 text-gray-800 text-center">Stock Opname</h1>

        <!-- Form Stock Opname -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <form action="{{ route('manajer.stock.store_stock_opname') }}" method="POST">
                @csrf

                <!-- Tabel Produk -->
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto">
                        <thead class="bg-gradient-to-r from-indigo-600 to-blue-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-center font-semibold">Jenis Produk</th>
                                <th class="px-6 py-4 text-center font-semibold">Stok Tercatat</th>
                                <th class="px-6 py-4 text-center font-semibold">Stok Fisik</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($products as $product)
                                <tr class="hover:bg-gray-50 transition duration-200">
                                    <!-- Nama Produk -->
                                    <td class="px-6 py-4 text-center text-gray-800 font-medium">{{ $product->jenis_produk }}</td>

                                    <!-- Stok Tercatat -->
                                    <td class="px-6 py-4 text-center text-gray-800">
                                        @php
                                            // Hitung stok tercatat
                                            $total_in = $stock_in_transactions
                                                ->where('product_id', $product->id)
                                                ->sum('quantity');
                                            $total_out = $stock_out_transactions
                                                ->where('product_id', $product->id)
                                                ->sum('quantity');
                                            $stock_recorded = $total_in - $total_out;
                                        @endphp
                                        {{ $stock_recorded }}
                                    </td>

                                    <!-- Stok Fisik -->
                                    <td class="px-6 py-4 text-center text-gray-800">{{ $product->stock_recorded }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
@endsection