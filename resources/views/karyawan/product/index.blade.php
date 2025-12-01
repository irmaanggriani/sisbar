@extends('layouts.manajergudang')

@section('title', 'Daftar Produk')

@section('content')
    <div class="container mx-auto px-4">
        <h1 class="text-2xl font-bold text-gray-800 mb-4">Daftar Produk</h1>

        @if (session('success'))
            <div class="mb-4 p-4 text-green-700 bg-green-100 rounded">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form Pencarian dan Filter Kategori -->
        <form action="{{ route('karyawan.product.index') }}" method="GET" class="mb-4 flex space-x-2">
            <input type="text" name="search" placeholder="Cari produk..." class="py-2 px-4 border border-gray-300 rounded"
                value="{{ request('search') }}">
            <select name="category" class="py-2 px-4 border border-gray-300 rounded">
                <option value="">Filter Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-indigo-600 text-white py-2 px-4 rounded hover:bg-blue-600">Cari</button>
        </form>

        <!-- Tombol Import/Export -->
        <div class="mb-4 flex space-x-2">
            <a href="{{ route('karyawan.product.create') }}"
                class="inline-block bg-indigo-600 text-white font-semibold py-2 px-4 rounded hover:bg-blue-600">Tambah Data
                Produk</a>
            <a href="{{ route('karyawan.kategori.index') }}"
                class="inline-block bg-yellow-600 text-white font-semibold py-2 px-4 rounded hover:bg-yellow-700">Kelola
                Kategori Produk</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-left table-auto">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="px-4 py-2 text-center border border-gray-300">No</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Kode Produk</th>
                        <th class="px-4 py-2 text-center border border-gray-300">SKU</th>
                        <th class="px-4 py-2 text-center border border-gray-300">No Jenis</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Jenis Produk</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Kategori</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Kode</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Merk</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Spesifikasi</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Ukuran</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Warna</th>
                        {{-- <th class="px-4 py-2 text-center border border-gray-300">Quantity</th> --}}
                        <th class="px-4 py-2 text-center border border-gray-300">Harga</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Gambar</th>
                        <th class="px-4 py-2 text-center border border-gray-300">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr class="bg-white border-b hover:bg-gray-50">
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $loop->iteration }}</td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->kode_produk }}</td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->sku }}</td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->no_jenis }}</td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->jenis_produk }}</td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->category->name ?? '-' }}
                            </td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->kode }}</td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->merk }}</td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->spesifikasi }}</td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->ukuran }}</td>
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->warna }}</td>
                            {{-- <td class="px-4 py-2 text-center border border-gray-300">{{ $product->quantity }}</td> --}}
                            <td class="px-4 py-2 text-center border border-gray-300">{{ $product->harga }}</td>

                            <td class="px-6 py-6 text-center border border-gray-300">
                                @if ($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar Produk">
                                @else
                                    Tidak ada gambar
                                @endif
                            </td>
                            <td class="px-4 py-2 text-center border border-gray-300">
                                <div class="inline-flex items-center space-x-2">
                                    <a href="{{ route('karyawan.product.edit', $product->id) }}"
                                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 focus:ring-2 focus:ring-yellow-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 17l-1.5-1.5m0 0l-2-2m2 2l2-2m-2 2V7m6 0h2m0 0a2 2 0 112-2m-2 2h-2m6 0V7m0 6H7m4-4V7m0 4H7m4 0a2 2 0 012-2m2 2a2 2 0 11-2 2z" />
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('karyawan.product.destroy', $product->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-2 focus:ring-red-500">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 4v16m8-8H4" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                    <a href="{{ route('karyawan.permintaan.create', $product->id) }}"
                                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-400">
                                        Ajukan Permintaan
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Link pagination -->
        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
@endsection
