@extends('layouts.manajergudang')

@section('content')
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-8 text-center">Permintaan Barang</h1>

            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg shadow-sm">
                    <p class="text-green-700 font-medium">{{ session('success') }}</p>
                </div>
            @endif

            <!-- Toast Notifications -->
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

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-10">
                <a href="{{ route('manajergudang.permintaan_barang') }}"
                    class="block text-center text-white bg-orange-600 hover:bg-orange-700 focus:ring-4 focus:ring-orange-300 font-medium rounded-xl text-lg px-6 py-4 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-arrow-down mr-2"></i> Permintaan Barang
                </a>

                <a href="{{ route('manajergudang.permintaan.daftar_permintaan') }}"
                    class="block text-center text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-xl text-lg px-6 py-4 transition duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-arrow-up mr-2"></i> Daftar Permintaan Barang 
                </a>
                
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Auto-hide toast after 5 seconds
        setTimeout(() => {
            const toastItems = document.querySelectorAll('.toast-item');
            toastItems.forEach(item => item.classList.add('animate-fade-out'));
            setTimeout(() => toastItems.forEach(item => item.remove()), 1000);
        }, 5000);
    </script>

    <style>
        /* Toast Animations */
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

        .animate-fade-in {
            animation: fade-in 0.5s ease-in-out forwards;
        }

        .animate-fade-out {
            animation: fade-out 0.5s ease-in-out forwards;
        }
    </style>
@endsection