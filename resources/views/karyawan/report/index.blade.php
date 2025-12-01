@extends('layouts.manajergudang')

@section('content')
    <!-- Halaman Laporan -->
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-12">
        <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-10">
            <!-- Header -->
            <div class="text-center mb-12">
                <h1 class="text-4xl font-extrabold text-gray-900 mb-4 flex items-center justify-center">
                    <i class="fas fa-chart-line text-blue-600 mr-3 text-3xl"></i>
                    Laporan
                </h1>
                <p class="text-lg text-gray-600">Akses laporan stok dan transaksi untuk analisis yang lebih baik.</p>
            </div>

            <!-- Grid Kartu Laporan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 justify-items-center">
                <!-- Laporan Stok Barang -->
                <a href="{{ route('karyawan.report.stock') }}"
                   class="block p-8 bg-gradient-to-r from-blue-500 to-blue-600 border border-blue-300/50 rounded-2xl hover:from-blue-600 hover:to-blue-700 text-white transition-all duration-500 shadow-lg hover:shadow-2xl transform hover:scale-105 hover:rotate-1 min-h-[160px] flex flex-col justify-center items-center backdrop-blur-sm animate-fade-in"
                   aria-label="Laporan Stok Barang">
                    <i class="fas fa-chart-bar text-3xl mb-4 hover:text-blue-200 transition-colors duration-300"></i>
                    <h2 class="text-xl font-bold mb-2">Laporan Stok Barang</h2>
                    <p class="text-sm text-center leading-relaxed opacity-90">Lihat laporan stok barang berdasarkan kategori atau periode tertentu untuk pengelolaan inventaris yang optimal.</p>
                </a>

                <!-- Laporan Transaksi -->
                <a href="{{ route('karyawan.report.transaction') }}"
                   class="block p-8 bg-gradient-to-r from-green-500 to-green-600 border border-green-300/50 rounded-2xl hover:from-green-600 hover:to-green-700 text-white transition-all duration-500 shadow-lg hover:shadow-2xl transform hover:scale-105 hover:rotate-1 min-h-[160px] flex flex-col justify-center items-center backdrop-blur-sm animate-fade-in"
                   aria-label="Laporan Transaksi">
                    <i class="fas fa-exchange-alt text-3xl mb-4 hover:text-green-200 transition-colors duration-300"></i>
                    <h2 class="text-xl font-bold mb-2">Laporan Transaksi</h2>
                    <p class="text-sm text-center leading-relaxed opacity-90">Lihat laporan transaksi barang masuk dan keluar berdasarkan periode untuk tracking aktivitas gudang.</p>
                </a>
            </div>

            <!-- Footer Kecil (Opsional, untuk Profesionalitas) -->
            <div class="text-center mt-16 text-gray-500 text-sm">
                <p>&copy; 2023 Sistem Manajemen Gudang. Semua hak dilindungi.</p>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Style untuk Animasi Fade-In -->
    <style>
        /* Animasi Fade-In untuk Kartu */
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

        /* Kelas Animasi */
        .animate-fade-in {
            animation: fade-in 0.8s ease-out forwards;
        }
    </style>
@endsection