@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <!-- Tombol Kembali -->
        <a href="{{ route('manajer.stock.index') }}"
            class="inline-flex items-center px-4 py-2 mb-6 text-white bg-blue-500 hover:bg-blue-600 rounded-lg shadow-md transition duration-300 ease-in-out">
            <i class="fa fa-arrow-left mr-2"></i> Kembali
        </a>

        <!-- Judul -->
        <h1 class="text-3xl font-bold mb-8 text-gray-800 text-center">Riwayat Transaksi Barang Masuk dan Keluar</h1>

        <!-- Tabel -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-center font-semibold">Jenis Produk</th>
                            <th class="px-6 py-4 text-center font-semibold">Jumlah</th>
                            <th class="px-6 py-4 text-center font-semibold">Tipe Transaksi</th>
                            <th class="px-6 py-4 text-center font-semibold">Tanggal</th>
                            <th class="px-6 py-4 text-center font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($transactions as $transaction)
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="px-6 py-4 text-center text-gray-800">{{ $transaction->product->jenis_produk }}</td>
                                <td class="px-6 py-4 text-center text-gray-800">{{ $transaction->quantity }}</td>
                                <td class="px-6 py-4 text-center font-medium
                                    @if ($transaction->type === 'masuk') text-green-600
                                    @elseif ($transaction->type === 'keluar') text-red-600
                                    @else text-gray-500 @endif">
                                    {{ ucfirst($transaction->type ?? 'Tidak Diketahui') }}
                                </td>
                                <td class="px-6 py-4 text-center text-gray-800">
                                    {{ $transaction->created_at->timezone('Asia/Jakarta')->format('d M Y H:i:s') }}
                                </td>
                                <td class="px-6 py-4 text-center text-gray-800">{{ $transaction->notes ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection