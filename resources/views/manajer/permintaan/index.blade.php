@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4">

        <h1 class="text-2xl font-bold mb-4">Daftar Permintaan Barang</h1>

        @if (session('success'))
            <div class="bg-green-200 text-green-800 p-2 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-md rounded p-4">
            <table class="w-full border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="p-2 border">Tanggal</th>
                        <th class="p-2 border">Pemohon</th>
                        <th class="p-2 border">Produk</th>
                        <th class="p-2 border">Jumlah</th>
                        <th class="p-2 border">Status</th>
                        <th class="p-2 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permintaan as $p)
                        <tr>
                            <td class="border p-2">{{ $p->created_at->format('d M Y') }}</td>
                            <td class="border p-2">{{ $p->user->name }}</td>
                            <td class="px-4 py-3 border font-semibold">
                                {{ $p->produk->jenis_produk }} ({{ $p->produk->kode_produk }})
                            </td>
                            <td class="border p-2">{{ $p->jumlah }}</td>
                            <td class="border p-2">
                                <span
                                    class="px-2 py-1 rounded text-sm
                            @if ($p->status == 'menunggu') bg-yellow-100 text-yellow-700
                            @elseif($p->status == 'disetujui') bg-green-100 text-green-700
                            @else bg-red-100 text-red-700 @endif">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td class="border p-2 space-x-2">
                                @if ($p->status == 'menunggu')
                                    <form action="{{ route('manajer.permintaan.setuju', $p->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        <button
                                            class="bg-green-500 text-white px-2 py-1 rounded hover:bg-green-600">Setuju</button>
                                    </form>
                                    <form action="{{ route('manajer.permintaan.tolak', $p->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        <button
                                            class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Tolak</button>
                                    </form>
                                @else
                                    <span class="text-gray-500">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
@endsection
