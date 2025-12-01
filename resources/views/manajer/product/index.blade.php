@extends('layouts.admin')

@section('title', 'Daftar Produk')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="bg-white shadow-lg rounded-xl p-6 mb-6 border border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-indigo-100 rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <h1 class="text-3xl font-bold text-gray-800">Daftar Produk</h1>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="bg-white shadow-lg rounded-xl p-6 mb-6 border border-gray-200">
                <div class="flex flex-wrap gap-4 items-center">
                    <a href="{{ route('manajer.product.export') }}"
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500 to-green-600 text-white font-semibold text-sm rounded-lg shadow-md hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Ekspor Data
                    </a>

                    {{-- 
                    <form action="{{ route('manajer.product.import') }}" method="POST" enctype="multipart/form-data"
                        class="inline-flex items-center space-x-2">
                        @csrf
                        <button type="submit"
                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-teal-500 to-teal-600 text-white font-semibold text-sm rounded-lg shadow-md hover:from-teal-600 hover:to-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                            </svg>
                            Impor Data
                        </button>
                        <input type="file" name="file" accept=".xlsx, .xls, .csv" required
                            class="text-sm text-gray-500 rounded-lg border border-gray-300 cursor-pointer focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent px-3 py-2">
                    </form>
                    --}}
                </div>
            </div>

            <!-- Success Notification -->
            @if (session('success'))
                <div class="bg-white shadow-lg rounded-xl p-6 mb-6 border border-gray-200">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-green-100 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Products Table -->
            <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left table-auto">
                        <thead class="bg-gradient-to-r from-indigo-500 to-indigo-600 text-white">
                            <tr>
                                <th class="px-6 py-4 text-center font-semibold">No</th>
                                <th class="px-6 py-4 text-center font-semibold">Kode Produk</th>
                                <th class="px-6 py-4 text-center font-semibold">SKU</th>
                                <th class="px-6 py-4 text-center font-semibold">No Jenis</th>
                                <th class="px-6 py-4 text-center font-semibold">Jenis Produk</th>
                                <th class="px-6 py-4 text-center font-semibold">Kategori</th>
                                <th class="px-6 py-4 text-center font-semibold">Kode</th>
                                <th class="px-6 py-4 text-center font-semibold">Merk</th>
                                <th class="px-6 py-4 text-center font-semibold">Spesifikasi</th>
                                <th class="px-6 py-4 text-center font-semibold">Ukuran</th>
                                <th class="px-6 py-4 text-center font-semibold">Warna</th>
                                <th class="px-6 py-4 text-center font-semibold">Harga</th>
                                <th class="px-6 py-4 text-center font-semibold">Gambar</th>
                                <!--<th class="px-6 py-4 text-center font-semibold">Aksi</th>-->
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($products as $product)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->kode_produk }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->sku }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->no_jenis }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->jenis_produk }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->category->name ?? '-' }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->kode }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->merk }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->spesifikasi }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->ukuran }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->warna }}</td>
                                    <td class="px-6 py-4 text-center text-gray-700">{{ $product->harga }}</td>
                                    <td class="px-6 py-4 text-center">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar Produk" class="h-16 w-16 object-cover rounded-lg mx-auto shadow-sm">
                                        @else
                                            <span class="text-gray-500 text-sm">Tidak ada gambar</span>
                                        @endif
                                    </td>
                                    <!--<td class="px-6 py-4 text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a href="{{ route('manajer.product.edit', $product->id) }}"
                                                class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-lg hover:from-yellow-600 hover:to-yellow-700 focus:ring-2 focus:ring-yellow-400 transition-all duration-200 transform hover:scale-105">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('manajer.product.destroy', $product->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-red-500 to-red-600 rounded-lg hover:from-red-600 hover:to-red-700 focus:ring-2 focus:ring-red-500 transition-all duration-200 transform hover:scale-105">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>-->
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection