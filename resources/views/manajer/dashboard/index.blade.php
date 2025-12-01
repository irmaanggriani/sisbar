@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-white py-12 relative overflow-hidden">
        <!-- Background Pattern dihapus, sekarang putih polos -->

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header dengan animasi lebih smooth -->
            <div class="text-center mb-16 animate-fade-in-up">
                <h1 class="text-5xl md:text-6xl font-extrabold bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-800 bg-clip-text text-transparent mb-4 drop-shadow-lg animate-pulse">
                    {{ $settings['app_name'] ?? 'Stokify' }}
                </h1>
                <p class="text-xl text-gray-700 font-medium italic">Dashboard Manajer</p>
                <div class="mt-4 w-32 h-1 bg-gradient-to-r from-blue-500 to-purple-500 mx-auto rounded-full animate-expand"></div>
            </div>

            <!-- Kartu Statistik dengan animasi stagger -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <!-- Jumlah Produk -->
                <div class="group bg-gradient-to-r from-red-400 to-red-500 p-8 rounded-2xl shadow-xl flex items-center space-x-6 transform hover:scale-105 hover:-translate-y-2 transition-all duration-500 ease-out animate-fade-in-up delay-100 hover:shadow-2xl">
                    <div class="p-4 bg-white/20 rounded-full group-hover:bg-white/30 transition-colors duration-300 animate-bounce">
                        <i class="fas fa-cogs text-4xl text-white"></i>
                    </div>
                    <div class="text-white">
                        <h3 class="text-xl font-semibold">Jumlah Produk</h3>
                        <p class="text-4xl font-bold">{{ $productsCount }}</p>
                    </div>
                </div>

                <!-- Transaksi Masuk -->
                <div class="group bg-gradient-to-r from-sky-400 to-sky-500 p-8 rounded-2xl shadow-xl flex items-center space-x-6 transform hover:scale-105 hover:-translate-y-2 transition-all duration-500 ease-out animate-fade-in-up delay-300 hover:shadow-2xl">
                    <div class="p-4 bg-white/20 rounded-full group-hover:bg-white/30 transition-colors duration-300 animate-bounce">
                        <i class="fas fa-arrow-down text-4xl text-white"></i>
                    </div>
                    <div class="text-white">
                        <h3 class="text-xl font-semibold">Transaksi Masuk</h3>
                        <p class="text-4xl font-bold">{{ $transactionsInCount }}</p>
                    </div>
                </div>

                <!-- Transaksi Keluar -->
                <div class="group bg-gradient-to-r from-yellow-400 to-yellow-500 p-8 rounded-2xl shadow-xl flex items-center space-x-6 transform hover:scale-105 hover:-translate-y-2 transition-all duration-500 ease-out animate-fade-in-up delay-500 hover:shadow-2xl">
                    <div class="p-4 bg-white/20 rounded-full group-hover:bg-white/30 transition-colors duration-300 animate-bounce">
                        <i class="fas fa-arrow-up text-4xl text-white"></i>
                    </div>
                    <div class="text-white">
                        <h3 class="text-xl font-semibold">Transaksi Keluar</h3>
                        <p class="text-4xl font-bold">{{ $transactionsOutCount }}</p>
                    </div>
                </div>
            </div>

            <!-- Aktivitas Terbaru dengan efek hover yang lebih halus -->
            <div class="bg-white p-8 rounded-2xl shadow-lg border border-gray-200 mb-12 hover:shadow-xl transition-shadow duration-300 animate-fade-in-up delay-900">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <div class="p-2 bg-blue-100 rounded-full mr-3">
                        <i class="fas fa-history text-blue-600"></i>
                    </div>
                    Aktivitas Terbaru
                </h2>
                <div class="space-y-4 max-h-80 overflow-y-auto scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100">
                    @forelse ($latestActivities as $activity)
                        <div class="border-b border-gray-200 py-4 flex justify-between items-center hover:bg-gradient-to-r hover:from-blue-50 hover:to-indigo-50 rounded-lg px-4 transition-all duration-300 cursor-pointer">
                            <div>
                                <strong class="text-gray-900 font-semibold flex items-center">
                                    <i class="fas fa-user mr-2 text-blue-500"></i>
                                    {{ $activity->user->name ?? 'Tidak ada nama' }}
                                </strong>
                                <span class="text-gray-600 ml-2">{{ $activity->activity_description }}</span>
                            </div>
                            <small class="text-gray-500 bg-gray-100 px-3 py-1 rounded-full hover:bg-gray-200 transition-colors">{{ $activity->created_at->diffForHumans() }}</small>
                        </div>
                    @empty
                        <p class="text-gray-500 italic text-center py-8">Tidak ada aktivitas terbaru.</p>
                    @endforelse
                </div>
            </div>

            <!-- Footer dengan efek elegan -->
            <div class="text-center mt-16 text-gray-500 text-sm bg-white p-6 rounded-2xl shadow-lg border border-gray-200 hover:shadow-xl transition-shadow duration-300 animate-fade-in-up delay-1100">
                <div class="flex items-center justify-center space-x-2 mb-2">
                    <i class="fas fa-cog text-blue-500 animate-spin-slow"></i>
                    <span>Dashboard Manajer - {{ now()->format('d M Y') }}</span>
                </div>
                <p>Kelola sistem dengan efisiensi tinggi dan gaya yang tak tertandingi.</p>
            </div>
        </div>
    </div>

    <style>
        .animate-fade-in-up {
            animation: fadeInUp 1s ease-out forwards;
            opacity: 0;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-expand {
            animation: expand 1s ease-out;
        }

        @keyframes expand {
            from { width: 0; }
            to { width: 8rem; }
        }

        .animate-spin-slow {
            animation: spin 3s linear infinite;
        }

        .delay-100 { animation-delay: 0.1s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-500 { animation-delay: 0.5s; }
        .delay-700 { animation-delay: 0.7s; }
        .delay-900 { animation-delay: 0.9s; }
        .delay-1100 { animation-delay: 1.1s; }

        /* Custom scrollbar */
        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }
        .scrollbar-thin::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }
        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var ctx = document.getElementById('categoryChart').getContext('2d');
            var categories = {!! json_encode($categories ?? []) !!};
            var productCounts = {!! json_encode($productCounts ? $productCounts->values() : []) !!};

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: categories,
                    datasets: [{
                        label: 'Jumlah Produk',
                        data: productCounts,
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(239, 68, 68, 0.8)',
                            'rgba(139, 92, 246, 0.8)'
                        ],
                        borderColor: [
                            'rgba(59, 130, 246, 1)',
                            'rgba(16, 185, 129, 1)',
                            'rgba(245, 158, 11, 1)',
                            'rgba(239, 68, 68, 1)',
                            'rgba(139, 92, 246, 1)'
                        ],
                        borderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            labels: {
                                font: {
                                    size: 14,
                                    weight: 'bold'
                                }
                            }
                        },
                        tooltip: {
                            enabled: true,
                            backgroundColor: 'rgba(0,0,0,0.8)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            cornerRadius: 8
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            },
                            ticks: {
                                color: 'rgba(75, 85, 99, 1)',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: 'rgba(75, 85, 99, 1)',
                                font: {
                                    size: 12
                                }
                            }
                        }
                    },
                    animation: {
                        duration: 2000,
                        easing: 'easeInOutBounce'
                    }
                }
            });
        });
    </script>
@endsection