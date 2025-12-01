@extends('layouts.admin')

@section('content')
<div class="container mx-auto px-4">

    <h1 class="text-xl font-bold mb-4">Detail Permintaan Pembelian</h1>

    <div class="bg-white shadow-md rounded p-5">

        <p><strong>Pemohon:</strong> {{ $permintaan->user->name }}</p>
        <p><strong>Produk:</strong> {{ $permintaan->product->jenis_produk }}</p>
        <p><strong>Kode:</strong> {{ $permintaan->product->kode_produk }}</p>
        <p><strong>Jumlah:</strong> {{ $permintaan->jumlah }}</p>
        <p><strong>Keperluan:</strong> {{ $permintaan->keperluan }}</p>
        <p><strong>Status:</strong> {{ ucfirst($permintaan->status) }}</p>

        <div class="mt-5">

            @if($permintaan->status == 'menunggu')

            <form action="{{ route('manajer.permintaan.approve', $permintaan->id) }}"
                  method="POST" class="inline-block">
                @csrf
                <button class="bg-green-600 text-white px-4 py-2 rounded">
                    Setujui Pembelian
                </button>
            </form>

            <form action="{{ route('manajer.permintaan.reject', $permintaan->id) }}"
                  method="POST" class="inline-block">
                @csrf
                <button class="bg-red-600 text-white px-4 py-2 rounded">
                    Tolak Permintaan
                </button>
            </form>

            @endif

        </div>

    </div>

</div>
@endsection
