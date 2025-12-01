<?php

namespace App\Http\Controllers;

use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;
use App\Models\Permintaan;

class ManajerPermintaanController extends Controller
{
    // Tampilkan daftar permintaan
    public function index()
    {
        $permintaan = Permintaan::with(['user', 'produk'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('manajer.permintaan.index', compact('permintaan'));
    }

    // Setuju permintaan
    public function setuju($id)
    {
        $permintaan = Permintaan::findOrFail($id);
        $permintaan->status = 'disetujui';
        $permintaan->save();

        return redirect()->route('manajer.permintaan.index')
            ->with('success', 'Permintaan disetujui.');
    }

    // Tolak permintaan
    public function tolak($id)
    {
        $permintaan = Permintaan::findOrFail($id);
        $permintaan->status = 'ditolak';
        $permintaan->save();

        return redirect()->route('manajer.permintaan.index')
            ->with('success', 'Permintaan ditolak.');
    }
}
