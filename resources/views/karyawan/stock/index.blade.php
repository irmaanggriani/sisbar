@extends('layouts.manajergudang')

@section('content')
    <!-- Halaman Utama Manajemen Stok -->
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Judul Halaman -->
            <h1 class="text-4xl font-bold text-gray-900 mb-8 text-center">Manajemen Stok</h1>

            <!-- Notifikasi Sukses -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg shadow-sm">
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Toast Notifications untuk Peringatan Stok -->
            @if ($stockWarnings)
                <div id="toast-container" class="fixed bottom-4 right-4 space-y-2 z-50">
                    @foreach ($stockWarnings as $warning)
                        <div class="toast-item bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded-lg shadow-lg flex items-start space-x-2 animate-fade-in">
                            <i class="fas fa-exclamation-triangle text-yellow-600 mt-1"></i>
                            <span>{{ $warning }}</span>
                            <button type="button" class="ml-auto text-yellow-500 hover:text-yellow-700 focus:outline-none" onclick="this.parentElement.remove()">✖</button>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Grid Menu Aksi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-10 justify-items-center">
                <!-- Kartu Transaksi Barang Masuk -->
                <a href="{{ route('karyawan.stock.barang_masuk') }}"
                    class="block text-center text-white bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 focus:ring-4 focus:ring-orange-300 font-medium rounded-xl text-lg px-6 py-6 transition-all duration-300 shadow-md hover:shadow-2xl transform hover:scale-105 min-h-[120px] flex flex-col justify-center items-center"
                    aria-label="Transaksi Barang Masuk">
                    <i class="fas fa-arrow-down text-2xl mb-2"></i>
                    <span>Transaksi Barang Masuk</span>
                </a>

                <!-- Kartu Transaksi Barang Keluar -->
                <a href="{{ route('karyawan.stock.barang_keluar') }}"
                    class="block text-center text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-xl text-lg px-6 py-6 transition-all duration-300 shadow-md hover:shadow-2xl transform hover:scale-105 min-h-[120px] flex flex-col justify-center items-center"
                    aria-label="Transaksi Barang Keluar">
                    <i class="fas fa-arrow-up text-2xl mb-2"></i>
                    <span>Transaksi Barang Keluar</span>
                </a>

                <!-- Kartu Stock Opname -->
                <a href="{{ route('karyawan.stock.stock_opname') }}"
                    class="block text-center text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-xl text-lg px-6 py-6 transition-all duration-300 shadow-md hover:shadow-2xl transform hover:scale-105 min-h-[120px] flex flex-col justify-center items-center"
                    aria-label="Stock Opname">
                    <i class="fas fa-clipboard-list text-2xl mb-2"></i>
                    <span>Stock Opname</span>
                </a>

                <!-- Kartu Status Produk (Dinonaktifkan) -->
                <!-- Kartu ini telah dinonaktifkan sesuai permintaan -->
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Script untuk Auto-Hide Toast -->
    <script>
        // Auto-hide toast setelah 5 detik
        setTimeout(() => {
            const toastItems = document.querySelectorAll('.toast-item');
            toastItems.forEach(item => item.classList.add('animate-fade-out'));
            setTimeout(() => toastItems.forEach(item => item.remove()), 1000);
        }, 5000);
    </script>

    <!-- Style untuk Animasi Toast -->
    <style>
        /* Animasi Fade-In */
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Animasi Fade-Out */
        @keyframes fade-out {
            from {
                opacity: 1;
                transform: translateY(0);
            }
            to {
                opacity: 0;
                transform: translateY(-20px);
            }
        }

        /* Kelas Animasi */
        .animate-fade-in {
            animation: fade-in 0.5s ease-in-out forwards;
        }

        .animate-fade-out {
            animation: fade-out 0.5s ease-in-out forwards;
        }
    </style>
@endsection