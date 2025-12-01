@extends('layouts.manajergudang')

@section('content')
    <div class="min-h-screen bg-white py-12 relative overflow-hidden">
        <!-- Background Pattern dihapus, sekarang putih polos -->

        <div class="relative max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            <!-- Header: Judul dengan Touch Modern -->
            <div class="text-center mb-16 animate-fade-in">
                <h1
                    class="text-5xl md:text-6xl font-extrabold bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-800 bg-clip-text text-transparent mb-4 drop-shadow-lg">
                    {{ $settings['app_name'] ?? 'Stokify' }}
                </h1>
                <p class="text-xl text-gray-700 font-medium italic">Dashboard Karyawan</p>
                <div class="mt-4 w-24 h-1 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto rounded-full"></div>
            </div>

            <!-- Ringkasan Informasi Stok -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Stok Menipis -->
                <div class="bg-gradient-to-br from-yellow-100 to-yellow-200 p-8 rounded-2xl shadow-lg border border-yellow-300 hover:shadow-2xl hover:scale-105 hover:-translate-y-2 transition-all duration-300 animate-fade-in"
                    aria-label="Stok Menipis">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-yellow-200 rounded-full mr-4">
                            <i class="fas fa-exclamation-triangle text-2xl text-yellow-700"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Stok Menipis</h3>
                    </div>
                    @if ($stockLow->isEmpty())
                        <p class="text-gray-600 text-center italic">Tidak ada stok menipis saat ini.</p>
                    @else
                        <ul class="text-gray-700 space-y-3 max-h-64 overflow-y-auto">
                            @foreach ($stockLow as $product)
                                <li
                                    class="flex justify-between items-center p-4 bg-white/80 rounded-xl shadow-md border hover:shadow-lg transition-shadow duration-200">
                                    <span class="font-medium text-gray-800">{{ $product->jenis_produk }}</span>
                                    <span
                                        class="font-semibold text-yellow-800 bg-yellow-300 px-3 py-1 rounded-full text-sm shadow-sm">{{ $product->actual_stock }}
                                        unit</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Barang Masuk Hari Ini -->
                <div
                    class="bg-gradient-to-br from-green-100 to-green-200 p-8 rounded-2xl shadow-lg border border-green-300 hover:shadow-2xl hover:scale-105 hover:-translate-y-2 transition-all duration-300 animate-fade-in delay-200">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-green-200 rounded-full mr-4">
                            <i class="fas fa-arrow-down text-2xl text-green-700"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Barang Masuk Hari Ini</h3>
                    </div>
                    <ul class="text-gray-700 space-y-3 max-h-64 overflow-y-auto">
                        @forelse ($productsInToday as $transaction)
                            <li
                                class="flex justify-between items-center p-4 bg-white/80 rounded-xl shadow-md border hover:shadow-lg transition-shadow duration-200">
                                <div>
                                    <span class="font-medium text-gray-800">{{ $transaction->product->name }}</span>
                                    <p class="text-xs text-gray-500 italic">
                                        Jenis: {{ $transaction->product->jenis_produk ?? 'Tidak ada kategori' }}
                                    </p>
                                </div>
                                <span
                                    class="font-semibold text-green-800 bg-green-300 px-3 py-1 rounded-full text-sm shadow-sm">
                                    {{ $transaction->quantity }} unit
                                </span>
                            </li>
                        @empty
                            <p class="text-center text-gray-600 italic">Tidak ada barang masuk hari ini.</p>
                        @endforelse
                    </ul>
                </div>

                <!-- Barang Keluar Hari Ini -->
                <div
                    class="bg-gradient-to-br from-red-100 to-red-200 p-8 rounded-2xl shadow-lg border border-red-300 hover:shadow-2xl hover:scale-105 hover:-translate-y-2 transition-all duration-300 animate-fade-in delay-400">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-red-200 rounded-full mr-4">
                            <i class="fas fa-arrow-up text-2xl text-red-700"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Barang Keluar Hari Ini</h3>
                    </div>
                    <ul class="text-gray-700 space-y-3 max-h-64 overflow-y-auto">
                        @forelse ($productsOutToday as $transaction)
                            <li
                                class="flex justify-between items-center p-4 bg-white/80 rounded-xl shadow-md border hover:shadow-lg transition-shadow duration-200">
                                <div>
                                    <span class="font-medium text-gray-800">{{ $transaction->product->name }}</span>
                                    <p class="text-xs text-gray-500 italic">
                                        Jenis: {{ $transaction->product->jenis_produk ?? 'Tidak ada kategori' }}
                                    </p>
                                </div>
                                <span
                                    class="font-semibold text-red-800 bg-red-300 px-3 py-1 rounded-full text-sm shadow-sm">
                                    {{ $transaction->quantity }} unit
                                </span>
                            </li>
                        @empty
                            <p class="text-center text-gray-600 italic">Tidak ada barang keluar hari ini.</p>
                        @endforelse
                    </ul>
                </div>

            </div>

            <!-- Footer dengan Touch Hidup -->
            <div class="text-center mt-16 text-gray-600 bg-white p-6 rounded-2xl shadow-lg border border-gray-200">
                <div class="flex items-center justify-center space-x-2 mb-2">
                    <i class="fas fa-warehouse text-blue-500"></i>
                    <span>Dashboard Karyawan - {{ now()->format('d M Y') }}</span>
                </div>
                <p class="text-sm text-gray-500">Kelola stok dengan efisiensi tinggi.</p>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Style untuk Animasi dan Efek Halus -->
    <style>
        /* Animasi Fade-In dengan Delay untuk Efek Bertahap */
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.8s ease-out forwards;
        }

        .delay-200 {
            animation-delay: 0.2s;
        }

        .delay-400 {
            animation-delay: 0.4s;
        }

        /* Hover Efek Lift Halus */
        .hover\:-translate-y-2:hover {
            transform: translateY(-8px) scale(1.05);
        }

        /* Responsivitas */
        @media (max-width: 768px) {
            .text-5xl {
                font-size: 2.5rem;
            }

            .text-6xl {
                font-size: 3rem;
            }
        }
    </style>
@endsection