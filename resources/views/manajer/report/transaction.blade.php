@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 bg-gray-50 min-h-screen">
    <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div class="flex items-center mb-4 md:mb-0">
                <a href="{{ route('manajer.report.index') }}"
                    class="btn btn-secondary text-white bg-gray-500 hover:bg-gray-600 px-4 py-2 rounded-lg inline-flex items-center mr-4 transition duration-300 ease-in-out hover:shadow-md">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800">Riwayat Transaksi Barang Masuk dan Keluar</h1>
            </div>
            <a href="{{ route('manajer.report.pdf1', request()->all()) }}"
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
    <div class="bg-white p-6 rounded-xl shadow-md mb-8">
        <h2 class="text-xl font-semibold text-gray-700 mb-4">Filter Riwayat Transaksi</h2>
        <form method="GET" class="flex flex-col md:flex-row items-start md:items-center space-y-4 md:space-y-0 md:space-x-4">
            <div class="flex-1">
                <label for="type" class="block text-sm font-medium text-gray-600 mb-1">Tipe Transaksi</label>
                <select name="type" id="type" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Tipe</option>
                    <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                    <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                </select>
            </div>

            <div class="flex-1">
                <label for="date" class="block text-sm font-medium text-gray-600 mb-1">Tanggal</label>
                <input type="date" name="date" id="date" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ request('date') }}" placeholder="Tanggal">
            </div>

            <div class="flex-1">
                <label for="month" class="block text-sm font-medium text-gray-600 mb-1">Bulan</label>
                <input type="month" name="month" id="month" class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" value="{{ request('month') }}" placeholder="Bulan">
            </div>

            <div class="flex-shrink-0">
                <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300 ease-in-out hover:shadow-md inline-flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <table class="w-full border-collapse">
            <thead class="bg-gradient-to-r from-blue-600 to-blue-700 text-white">
                <tr>
                    <th class="border border-blue-500 p-4 text-center font-semibold">Jenis Produk</th>
                    <th class="border border-blue-500 p-4 text-center font-semibold">Jumlah</th>
                    <th class="border border-blue-500 p-4 text-center font-semibold">Tipe Transaksi</th>
                    <th class="border border-blue-500 p-4 text-center font-semibold">Tanggal</th>
                    <th class="border border-blue-500 p-4 text-center font-semibold">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $transaction)
                    <tr class="hover:bg-gray-50 transition duration-200">
                        <td class="border border-gray-200 p-4 text-center">{{ $transaction->product->jenis_produk }}</td>
                        <td class="border border-gray-200 p-4 text-center">{{ $transaction->quantity }}</td>
                        <td class="border border-gray-200 p-4 text-center font-semibold 
                            @if ($transaction->type === 'Masuk') bg-green-100 text-green-800 border-green-300
                            @elseif ($transaction->type === 'Keluar') bg-red-100 text-red-800 border-red-300
                            @else bg-gray-100 text-gray-800 border-gray-300 @endif">
                            {{ ucfirst($transaction->type ?? 'Tidak Diketahui') }}
                        </td>
                        <td class="border border-gray-200 p-4 text-center">
                            {{ \Carbon\Carbon::parse($transaction->date)->translatedFormat('d M Y H:i') }}
                        </td>
                        <td class="border border-gray-200 p-4 text-center">{{ $transaction->notes ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection