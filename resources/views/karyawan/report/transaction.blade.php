@extends('layouts.manajergudang')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div class="flex items-center mb-4 md:mb-0">
                <a href="{{ route('karyawan.report.index') }}"
                    class="btn btn-secondary text-white bg-gray-500 hover:bg-gray-600 px-4 py-2 rounded-lg inline-flex items-center mr-4 transition duration-300 ease-in-out hover:shadow-md">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Riwayat Transaksi Barang Masuk dan Keluar</h1>
            </div>
            <a href="{{ route('karyawan.report.pdf1', request()->all()) }}"
                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 inline-flex items-center transition duration-300 ease-in-out hover:shadow-md">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                    </path>
                </svg>
                Download PDF
            </a>
        </div>

        <!-- Filter Form -->
        <form method="GET" class="bg-white p-4 rounded-lg shadow-md mb-6">
            <div class="flex flex-col md:flex-row md:items-end md:space-x-4 space-y-4 md:space-y-0">
                <div class="flex-1">
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe Transaksi</label>
                    <select name="type" id="type" class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Tipe</option>
                        <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                </div>
                <div class="flex-1">
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input type="date" name="date" id="date" class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" value="{{ request('date') }}">
                </div>
                <div class="flex-1">
                    <label for="month" class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                    <input type="month" name="month" id="month" class="w-full p-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" value="{{ request('month') }}">
                </div>
                <div>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-300 ease-in-out hover:shadow-md">Filter</button>
                </div>
            </div>
        </form>

        <!-- Transactions Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="table-auto w-full border-collapse">
                    <thead class="bg-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-center font-semibold">Jenis Produk</th>
                            <th class="px-6 py-3 text-center font-semibold">Jumlah</th>
                            <th class="px-6 py-3 text-center font-semibold">Tipe Transaksi</th>
                            <th class="px-6 py-3 text-center font-semibold">Tanggal</th>
                            <th class="px-6 py-3 text-center font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($transactions as $transaction)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-center">{{ $transaction->product->jenis_produk }}</td>
                                <td class="px-6 py-4 text-center">{{ $transaction->quantity }}</td>
                                <td class="px-6 py-4 text-center 
                                    @if ($transaction->type === 'Masuk') text-green-600 font-medium
                                    @elseif ($transaction->type === 'Keluar') text-red-600 font-medium
                                    @else text-gray-500 @endif">
                                    {{ ucfirst($transaction->type ?? 'Tidak Diketahui') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    {{ \Carbon\Carbon::parse($transaction->date)->translatedFormat('d M Y H:i') }}
                                </td>
                                <td class="px-6 py-4 text-center">{{ $transaction->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">Tidak ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection