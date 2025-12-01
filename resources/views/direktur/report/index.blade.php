@extends('layouts.direktur')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 py-12 relative overflow-hidden">
        <!-- Background Pattern for Aesthetic Touch -->
        <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%239C92AC" fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
        
        <div class="container mx-auto px-6 py-8 max-w-7xl relative z-10">
            <!-- Judul dengan Gradient Text dan Shadow -->
            <h1 class="text-6xl font-extrabold mb-20 text-transparent bg-clip-text bg-gradient-to-r from-gray-800 via-blue-600 to-indigo-600 text-center tracking-tight drop-shadow-lg animate-fade-in">
                Laporan
            </h1>

            <!-- Flex Container untuk Centering dengan Animasi Masuk -->
            <div class="flex flex-wrap justify-center gap-12">
                <!-- Laporan Stok Barang -->
                <div class="bg-gradient-to-br from-indigo-50 via-blue-50 to-cyan-50 border border-indigo-200/50 rounded-3xl shadow-2xl p-10 hover:shadow-3xl hover:scale-110 hover:-rotate-2 transition-all duration-700 ease-out transform group max-w-md w-full backdrop-blur-sm animate-slide-up">
                    <a href="{{ route('direktur.report.stock') }}" class="block h-full">
                        <div class="text-center">
                            <div class="bg-gradient-to-br from-indigo-100 to-blue-100 rounded-full p-6 inline-block mb-8 group-hover:from-indigo-200 group-hover:to-blue-200 transition-all duration-500 shadow-lg group-hover:shadow-xl">
                                <i class="fas fa-boxes text-indigo-600 text-7xl group-hover:text-indigo-700 group-hover:animate-pulse transition-all duration-500"></i>
                            </div>
                            <h2 class="text-3xl font-bold text-indigo-800 mb-4 group-hover:text-indigo-900 transition-colors duration-500">Laporan Stok Barang</h2>
                            <p class="text-lg text-gray-700 leading-relaxed group-hover:text-gray-800 transition-colors duration-500">Lihat laporan stok barang berdasarkan kategori atau periode tertentu.</p>
                        </div>
                    </a>
                </div>

                <!-- Laporan Transaksi -->
                <div class="bg-gradient-to-br from-emerald-50 via-green-50 to-teal-50 border border-emerald-200/50 rounded-3xl shadow-2xl p-10 hover:shadow-3xl hover:scale-110 hover:rotate-2 transition-all duration-700 ease-out transform group max-w-md w-full backdrop-blur-sm animate-slide-up-delay">
                    <a href="{{ route('direktur.report.transaction') }}" class="block h-full">
                        <div class="text-center">
                            <div class="bg-gradient-to-br from-emerald-100 to-green-100 rounded-full p-6 inline-block mb-8 group-hover:from-emerald-200 group-hover:to-green-200 transition-all duration-500 shadow-lg group-hover:shadow-xl">
                                <i class="fas fa-exchange-alt text-emerald-600 text-7xl group-hover:text-emerald-700 group-hover:animate-pulse transition-all duration-500"></i>
                            </div>
                            <h2 class="text-3xl font-bold text-emerald-800 mb-4 group-hover:text-emerald-900 transition-colors duration-500">Laporan Transaksi</h2>
                            <p class="text-lg text-gray-700 leading-relaxed group-hover:text-gray-800 transition-colors duration-500">Lihat laporan transaksi barang masuk dan keluar berdasarkan periode.</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom CSS untuk Animasi Tambahan -->
    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slide-up {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slide-up-delay {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in {
            animation: fade-in 1s ease-out;
        }
        .animate-slide-up {
            animation: slide-up 1s ease-out 0.2s both;
        }
        .animate-slide-up-delay {
            animation: slide-up-delay 1s ease-out 0.4s both;
        }
        .shadow-3xl {
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
@endsection