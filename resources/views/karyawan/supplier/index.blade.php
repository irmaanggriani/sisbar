@extends('layouts.manajergudang')

@section('content')
<div class="container mx-auto p-4 max-w-6xl">
    <a href="{{ url()->previous() }}" class="btn btn-secondary text-white bg-blue-500 hover:bg-blue-600 px-4 py-2 rounded-lg mb-4 inline-flex items-center transition duration-200">
        <i class="fa fa-arrow-left mr-2"></i> Kembali
    </a>

    <h1 class="text-3xl font-bold text-gray-800 mb-6 text-center">Daftar Supplier</h1>

    <div class="bg-white p-6 rounded-lg shadow-lg">
        @if($suppliers->isEmpty())
            <div class="text-center py-8">
                <i class="fa fa-inbox text-gray-400 text-4xl mb-4"></i>
                <p class="text-gray-600 text-lg">Tidak ada supplier yang tersedia.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse bg-white rounded-lg overflow-hidden shadow-sm">
                    <thead>
                        <tr class="bg-blue-600 text-white">
                            <th class="border border-blue-500 px-6 py-3 text-left font-semibold">No</th>
                            <th class="border border-blue-500 px-6 py-3 text-left font-semibold">Nama Supplier</th>
                            <th class="border border-blue-500 px-6 py-3 text-left font-semibold">Alamat</th>
                            <th class="border border-blue-500 px-6 py-3 text-left font-semibold">Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($suppliers as $index => $supplier)
                            <tr class="hover:bg-gray-50 transition duration-200">
                                <td class="border border-gray-300 px-6 py-4 text-center">{{ $index + 1 }}</td>
                                <td class="border border-gray-300 px-6 py-4">{{ $supplier->name }}</td>
                                <td class="border border-gray-300 px-6 py-4">{{ $supplier->address ?? '-' }}</td>
                                <td class="border border-gray-300 px-6 py-4">{{ $supplier->phone ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection