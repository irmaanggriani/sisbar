@extends('layouts.direktur')

@section('content')
<div class="min-h-screen bg-white py-10 relative overflow-hidden">
    <!-- Background Pattern dihapus, sekarang putih polos -->

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header -->
        <div class="text-center mb-16 animate-fade-in">
            <h1 class="text-5xl md:text-6xl font-extrabold bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-800 bg-clip-text text-transparent mb-4 drop-shadow-lg">
                {{ $settings->app_name ?? 'Stokify' }}
            </h1>
            <p class="text-gray-700 text-xl font-medium italic">Dashboard Direktur – Ringkasan Kinerja Stok dan Transaksi dalam Satu Tampilan</p>
            <div class="mt-4 w-24 h-1 bg-gradient-to-r from-blue-500 to-indigo-500 mx-auto rounded-full"></div>
        </div>

        <!-- Kartu Statistik -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-16">
            <div class="group p-10 bg-gradient-to-br from-teal-50/80 to-teal-100/80 backdrop-blur-sm rounded-3xl shadow-xl border border-teal-200/50 hover:shadow-2xl hover:scale-105 transition-all duration-500 transform hover:-translate-y-3 hover:from-teal-100/90 hover:to-teal-200/90">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-slate-500 text-sm font-semibold uppercase tracking-wider mb-1">Total Produk</div>
                        <div class="text-5xl font-black text-slate-900 mt-3">{{ $totalProducts }}</div>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-teal-100 to-teal-200 rounded-2xl group-hover:from-teal-200 group-hover:to-teal-300 transition-all duration-300 shadow-lg">
                        <i class="fas fa-box text-teal-600 text-4xl"></i>
                    </div>
                </div>
            </div>

            <div class="group p-10 bg-gradient-to-br from-orange-50/80 to-orange-100/80 backdrop-blur-sm rounded-3xl shadow-xl border border-orange-200/50 hover:shadow-2xl hover:scale-105 transition-all duration-500 transform hover:-translate-y-3 hover:from-orange-100/90 hover:to-orange-200/90">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-slate-500 text-sm font-semibold uppercase tracking-wider mb-1">Total Supplier</div>
                        <div class="text-5xl font-black text-slate-900 mt-3">{{ $totalSuppliers }}</div>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-orange-100 to-orange-200 rounded-2xl group-hover:from-orange-200 group-hover:to-orange-300 transition-all duration-300 shadow-lg">
                        <i class="fas fa-truck text-orange-600 text-4xl"></i>
                    </div>
                </div>
            </div>

            <div class="group p-10 bg-gradient-to-br from-amber-50/80 to-amber-100/80 backdrop-blur-sm rounded-3xl shadow-xl border border-amber-200/50 hover:shadow-2xl hover:scale-105 transition-all duration-500 transform hover:-translate-y-3 hover:from-amber-100/90 hover:to-amber-200/90">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-slate-500 text-sm font-semibold uppercase tracking-wider mb-1">Total Kategori</div>
                        <div class="text-5xl font-black text-slate-900 mt-3">{{ $totalCategories }}</div>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl group-hover:from-amber-200 group-hover:to-amber-300 transition-all duration-300 shadow-lg">
                        <i class="fas fa-tags text-amber-600 text-4xl"></i>
                    </div>
                </div>
            </div>

            <div class="group p-10 bg-gradient-to-br from-red-50/80 to-red-100/80 backdrop-blur-sm rounded-3xl shadow-xl border border-red-200/50 hover:shadow-2xl hover:scale-105 transition-all duration-500 transform hover:-translate-y-3 hover:from-red-100/90 hover:to-red-200/90">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-slate-700 text-sm font-semibold uppercase tracking-wider mb-1">Stok Menipis</div>
                        <div class="text-5xl font-black text-red-600 mt-3">{{ $stockLow->count() }}</div>
                    </div>
                    <div class="p-4 bg-gradient-to-br from-red-100 to-red-200 rounded-2xl group-hover:from-red-200 group-hover:to-red-300 transition-all duration-300 shadow-lg">
                        <i class="fas fa-exclamation-triangle text-red-600 text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Harian: Stok Menipis, Masuk, Keluar -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 mb-20">
            <!-- Stok Menipis -->
            <div class="bg-gradient-to-br from-amber-50/80 to-amber-100/80 backdrop-blur-sm p-10 rounded-3xl shadow-xl border border-amber-200/50 hover:shadow-2xl transition-all duration-500">
                <div class="flex items-center mb-8">
                    <div class="p-4 bg-gradient-to-br from-amber-200 to-amber-300 rounded-2xl mr-5 shadow-lg">
                        <i class="fas fa-exclamation-triangle text-amber-700 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900">Stok Menipis</h3>
                </div>
                <div class="space-y-4 max-h-72 overflow-y-auto scrollbar-thin scrollbar-thumb-amber-300 scrollbar-track-amber-100">
                    @forelse ($stockLow as $product)
                        <div class="flex justify-between items-center bg-white/90 rounded-2xl p-5 shadow-md border border-amber-100 hover:shadow-lg hover:bg-white transition-all duration-300">
                            <span class="text-slate-800 font-medium">{{ $product->name }}</span>
                            <span class="text-sm font-bold bg-gradient-to-r from-amber-200 to-amber-300 text-amber-900 px-4 py-2 rounded-full shadow-sm">
                                {{ $product->actual_stock }} unit
                            </span>
                        </div>
                    @empty
                        <p class="text-slate-500 text-center italic">Semua stok aman.</p>
                    @endforelse
                </div>
            </div>

            <!-- Barang Masuk Hari Ini -->
            <div class="bg-gradient-to-br from-emerald-50/80 to-emerald-100/80 backdrop-blur-sm p-10 rounded-3xl shadow-xl border border-emerald-200/50 hover:shadow-2xl transition-all duration-500">
                <div class="flex items-center mb-8">
                    <div class="p-4 bg-gradient-to-br from-emerald-200 to-emerald-300 rounded-2xl mr-5 shadow-lg">
                        <i class="fas fa-arrow-down text-emerald-700 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900">Barang Masuk Hari Ini</h3>
                </div>
                <div class="space-y-4 max-h-72 overflow-y-auto scrollbar-thin scrollbar-thumb-emerald-300 scrollbar-track-emerald-100">
                    @forelse ($productsInToday as $transaction)
                        <div class="flex justify-between items-center bg-white/90 rounded-2xl p-5 shadow-md border border-emerald-100 hover:shadow-lg hover:bg-white transition-all duration-300">
                            <span class="text-slate-800 font-medium">{{ $transaction->product->jenis_produk }}</span>
                            <span class="text-sm font-bold bg-gradient-to-r from-emerald-200 to-emerald-300 text-emerald-900 px-4 py-2 rounded-full shadow-sm">
                                {{ $transaction->quantity }} unit
                            </span>
                        </div>
                    @empty
                        <p class="text-center text-slate-500 italic">Tidak ada barang masuk hari ini.</p>
                    @endforelse
                </div>
            </div>

            <!-- Barang Keluar Hari Ini -->
            <div class="bg-gradient-to-br from-rose-50/80 to-rose-100/80 backdrop-blur-sm p-10 rounded-3xl shadow-xl border border-rose-200/50 hover:shadow-2xl transition-all duration-500">
                <div class="flex items-center mb-8">
                    <div class="p-4 bg-gradient-to-br from-rose-200 to-rose-300 rounded-2xl mr-5 shadow-lg">
                        <i class="fas fa-arrow-up text-rose-700 text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900">Barang Keluar Hari Ini</h3>
                </div>
                <div class="space-y-4 max-h-72 overflow-y-auto scrollbar-thin scrollbar-thumb-rose-300 scrollbar-track-rose-100">
                    @forelse ($productsOutToday as $transaction)
                        <div class="flex justify-between items-center bg-white/90 rounded-2xl p-5 shadow-md border border-rose-100 hover:shadow-lg hover:bg-white transition-all duration-300">
                            <span class="text-slate-800 font-medium">{{ $transaction->product->jenis_produk }}</span>
                            <span class="text-sm font-bold bg-gradient-to-r from-rose-200 to-rose-300 text-rose-900 px-4 py-2 rounded-full shadow-sm">
                                {{ $transaction->quantity }} unit
                            </span>
                        </div>
                    @empty
                        <p class="text-center text-slate-500 italic">Tidak ada barang keluar hari ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-200 mb-12 hover:shadow-xl transition-shadow duration-300">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <div class="p-2 bg-blue-100 rounded-full mr-3">
                    <i class="fas fa-history text-blue-600"></i>
                </div>
                Aktivitas Terbaru
            </h2>
            <ul class="space-y-4 max-h-80 overflow-y-auto">
                @forelse ($recentActivities as $activity)
                    <li class="border-b border-gray-200 py-4 flex justify-between items-center hover:bg-gray-50 rounded-lg px-4 transition-colors duration-200">
                        <div>
                            <strong class="text-gray-900 font-semibold">{{ $activity->user->name ?? 'Sistem' }}</strong>
                            <span class="text-gray-600 ml-2">{{ $activity->description }}</span>
                        </div>
                        <small class="text-gray-500 bg-gray-100 px-2 py-1 rounded-full">{{ $activity->created_at->diffForHumans() }}</small>
                    </li>
                @empty
                    <p class="text-gray-500 italic text-center">Tidak ada aktivitas terbaru.</p>
                @endforelse
            </ul>
        </div>

        <!-- Footer -->
        <div class="text-center mt-16 text-gray-500 text-sm bg-white p-6 rounded-2xl shadow-lg border border-gray-200">
            <div class="flex items-center justify-center space-x-2 mb-2">
                <i class="fas fa-building text-blue-500"></i>
                <span>{{ $settings->company_name ?? 'Perusahaan' }}</span>
            </div>
            <p>Versi {{ $settings->app_version ?? '1.0' }} | {{ now()->format('d M Y') }}</p>
        </div>

    </div>
</div>

<style>
    .animate-fade-in {
        animation: fadeIn 1s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('stockChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Barang Masuk', 'Barang Keluar'],
            datasets: [{
                label: 'Jumlah Unit Bulan Ini',
                data: [{{ $productsInMonth }}, {{ $productsOutMonth }}],
                backgroundColor: ['rgba(59, 130, 246, 0.8)', 'rgba(239, 68, 68, 0.8)'],
                borderColor: ['rgba(59, 130, 246, 1)', 'rgba(239, 68, 68, 1)'],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: true, position: 'top', labels: { font: { size: 14, weight: 'bold' } } },
                tooltip: { enabled: true, backgroundColor: 'rgba(0,0,0,0.8)', titleColor: '#fff', bodyColor: '#fff' }
            },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.1)' }, ticks: { font: { size: 12 } } },
                x: { grid: { display: false }, ticks: { font: { size: 12 } } }
            },
            animation: { duration: 1500, easing: 'easeInOutBounce' }
        }
    });
});
</script>
@endsection