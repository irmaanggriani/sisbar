@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Judul -->
        <h1 class="text-4xl font-bold mb-8 text-gray-800 text-center">Manajemen Stok</h1>

        <!-- Alert Sukses -->
        @if (session('success'))
            <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-md animate-fade-in">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-600 mr-2"></i>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <!-- Toast Notifications -->
        @if ($stockWarnings)
            <div id="toast-container" class="fixed top-4 right-4 space-y-2 z-50">
                @foreach ($stockWarnings as $warning)
                    <div class="toast-item bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg shadow-lg flex items-start space-x-2 animate-fade-in">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mt-1"></i>
                        <span>{{ $warning }}</span>
                        <button type="button" class="ml-auto text-yellow-500 hover:text-yellow-700 focus:outline-none" onclick="this.parentElement.remove()">✖</button>
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Grid Kartu -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Riwayat Transaksi Barang -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-lg p-6 hover:shadow-2xl hover:scale-105 transition-all duration-300 ease-in-out transform">
                <div class="text-center">
                    <i class="fas fa-history text-blue-600 text-4xl mb-4"></i>
                    <a href="{{ route('manajer.stock.transactions') }}"
                        class="inline-block w-full text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 py-3 px-4 rounded-lg font-semibold transition-all duration-300 ease-in-out">
                        Riwayat Transaksi Barang
                    </a>
                </div>
            </div>

            <!-- Stock Opname -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-lg p-6 hover:shadow-2xl hover:scale-105 transition-all duration-300 ease-in-out transform">
                <div class="text-center">
                    <i class="fas fa-clipboard-check text-green-600 text-4xl mb-4"></i>
                    <a href="{{ route('manajer.stock.stock_opname') }}"
                        class="inline-block w-full text-white bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 py-3 px-4 rounded-lg font-semibold transition-all duration-300 ease-in-out">
                        Stock Opname
                    </a>
                </div>
            </div>

            <!-- Pengaturan Stok Minimum -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-lg p-6 hover:shadow-2xl hover:scale-105 transition-all duration-300 ease-in-out transform">
                <div class="text-center">
                    <i class="fas fa-cogs text-yellow-600 text-4xl mb-4"></i>
                    <a href="{{ route('manajer.stock.stock_minimum') }}"
                        class="inline-block w-full text-white bg-gradient-to-r from-yellow-600 to-yellow-700 hover:from-yellow-700 hover:to-yellow-800 py-3 px-4 rounded-lg font-semibold transition-all duration-300 ease-in-out">
                        Pengaturan Stok Minimum
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection