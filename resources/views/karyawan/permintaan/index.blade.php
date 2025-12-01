@extends('layouts.manajergudang')

@section('title', 'Daftar Permintaan Barang')

@section('content')
    <div class="container mx-auto px-4 py-8">

        <h1 class="text-3xl font-bold text-gray-800 mb-6">Daftar Barang yang Diajukan</h1>

        <!-- Tabel -->
        <div class="bg-white shadow-lg rounded-xl p-6 border border-gray-200">
            <table class="w-full border-collapse">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-3 border">No</th>
                        <th class="px-4 py-3 border">Nama Produk</th>
                        <th class="px-4 py-3 border">Jumlah</th>
                        <th class="px-4 py-3 border">Keperluan</th>
                        <th class="px-4 py-3 border">Status</th>
                        <th class="px-4 py-3 border">Tanggal</th>
                        <th class="px-4 py-3 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($permintaan as $p)
                        <tr class="text-center border-b">
                            <td class="px-4 py-3 border">{{ $loop->iteration }}</td>

                            <td class="px-4 py-3 border font-semibold">
                                {{ $p->produk->jenis_produk }} ({{ $p->produk->kode_produk }})
                            </td>

                            <td class="px-4 py-3 border">{{ $p->jumlah }}</td>

                            <td class="px-4 py-3 border">{{ $p->keperluan }}</td>

                            <td class="px-4 py-3 border">
                                @if ($p->status == 'menunggu')
                                    <span class="px-3 py-1 bg-yellow-400 text-white rounded-lg">Menunggu</span>
                                @elseif ($p->status == 'disetujui')
                                    <span class="px-3 py-1 bg-green-600 text-white rounded-lg">Disetujui</span>
                                @elseif ($p->status == 'ditolak')
                                    <span class="px-3 py-1 bg-red-600 text-white rounded-lg">Ditolak</span>
                                @elseif ($p->status == 'selesai')
                                    <span class="px-3 py-1 bg-blue-600 text-white rounded-lg">Selesai</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 border">
                                {{ $p->created_at->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 border"> <!-- KOLOM AKSI -->
                                @if ($p->status == 'disetujui')
                                    <form action="{{ route('karyawan.permintaan.selesai', $p->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')

                                        <button class="bg-blue-600 text-white px-3 py-1 rounded-lg hover:bg-blue-700">
                                            ✔ Tandai Selesai
                                        </button>
                                    </form>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-gray-500 text-center">
                                Belum ada permintaan barang yang diajukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
@endsection
