<?php

namespace App\Http\Controllers;

use App\Models\Permintaan;
use Illuminate\Http\Request;


class PermintaanKaryawanController extends Controller
{
    public function index()
    {
        $permintaan = Permintaan::with('produk')
            ->where('status', '!=', 'selesai')  // Hanya permintaan selain selesai
            ->orderBy('created_at', 'DESC')
            ->get();

        return view('karyawan.permintaan.index', compact('permintaan'));
    }

    public function selesai($id)
    {
        $permintaan = Permintaan::findOrFail($id);
        $permintaan->status = 'selesai';
        $permintaan->save();

        return back()->with('success', 'Permintaan ditandai selesai.');
    }
}
