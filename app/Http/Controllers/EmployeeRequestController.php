<?php

namespace App\Http\Controllers;

use App\Models\Request;
use App\Models\Product;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;

class EmployeeRequestController extends Controller
{
    // Daftar permintaan milik karyawan
    public function index()
    {
        $requests = Request::where('user_id', Auth::id())->latest()->paginate(10);
        return view('karyawan.request.index', compact('requests'));
    }

    // Form membuat permintaan
    public function create()
    {
        $products = Product::all();
        return view('karyawan.request.create', compact('products'));
    }

    // Simpan permintaan
    public function store(HttpRequest $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'nullable|string',
        ]);

        Request::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('karyawan.request.index')->with('success', 'Permintaan berhasil dikirim.');
    }
}
