@extends('layouts.admin')

@section('content')
<div class="container mx-auto p-6 bg-gray-50 min-h-screen">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Laporan Manajemen</h1>
        <p class="text-gray-600">Akses berbagai laporan untuk memantau stok dan transaksi.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-8 place-items-center">
        <!-- Laporan Stok Barang -->
        <a href="{{ route('manajer.report.stock') }}"
           class="group block p-8 bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 ease-in-out">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-blue-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                <h2 class="text-xl font-semibold text-blue-700 group-hover:text-blue-800">Laporan Stok Barang</h2>
            </div>
            <p class="text-sm text-blue-600 group-hover:text-blue-700">Lihat laporan stok barang berdasarkan kategori atau periode tertentu.</p>
        </a>

        <!-- Laporan Transaksi -->
        <a href="{{ route('manajer.report.transaction') }}"
           class="group block p-8 bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 ease-in-out">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                </svg>
                <h2 class="text-xl font-semibold text-green-700 group-hover:text-green-800">Laporan Transaksi</h2>
            </div>
            <p class="text-sm text-green-600 group-hover:text-green-700">Lihat laporan transaksi barang masuk dan keluar berdasarkan periode.</p>
        </a>

        <!-- Laporan Aktivitas Pengguna -->
        <!--<a href="{{ route('manajer.report.user') }}"
           class="group block p-8 bg-gradient-to-br from-yellow-50 to-yellow-100 border border-yellow-200 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-all duration-300 ease-in-out">
            <div class="flex items-center mb-4">
                <svg class="w-8 h-8 text-yellow-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <h2 class="text-xl font-semibold text-yellow-700 group-hover:text-yellow-800">Laporan Aktivitas Pengguna</h2>
            </div>
            <p class="text-sm text-yellow-600 group-hover:text-yellow-700">Lihat aktivitas pengguna seperti transaksi yang mereka lakukan.</p>
        </a>-->
    </div>
</div>
@endsection