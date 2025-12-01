<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Permintaan;
use Barryvdh\DomPDF\Facade\Pdf;

class ManajerGudangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('layouts.manajergudang');
    }

    public function dashboard()
    {
        // Ambil pengaturan aplikasi
        $settings = Setting::first();

        // Hitung stok menipis berdasarkan transaksi
        $stockLow = Product::withSum(
            ['stockTransactions as total_in' => function ($q) {
                $q->where('type', 'masuk');
            }],
            'quantity'
        )
            ->withSum(
                ['stockTransactions as total_out' => function ($q) {
                    $q->where('type', 'keluar');
                }],
                'quantity'
            )
            ->get()
            ->map(function ($product) {
                $product->actual_stock = ($product->total_in ?? 0) - ($product->total_out ?? 0);
                return $product;
            })
            ->filter(function ($product) {
                // Menipis jika stok <= 10 (atau ubah sesuai kebutuhan)
                return $product->actual_stock <= 10;
            });

        // Barang masuk hari ini
        $productsInToday = stockTransaction::whereDate('created_at', today())
            ->where('type', 'masuk')
            ->get();

        // Barang keluar hari ini
        $productsOutToday = stockTransaction::whereDate('created_at', today())
            ->where('type', 'keluar')
            ->get();

        return view('karyawan.dashboard.index', compact(
            'settings',
            'stockLow',
            'productsInToday',
            'productsOutToday'
        ));
    }

    public function supplier()
    {
        $suppliers = Supplier::all(); // Ambil semua data supplier
        return view('karyawan.supplier.index', compact('suppliers'));
    }

    public function create($id)
    {
        $product = Product::findOrFail($id);
        return view('karyawan.permintaan.create', compact('product'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required',
            'jumlah' => 'required|integer|min:1',
            'keperluan' => 'required'
        ]);

        Permintaan::create([
            'user_id'     => auth()->id(),
            'produk_id'   => $request->produk_id,
            'jumlah'      => $request->jumlah,
            'keperluan'   => $request->keperluan,
            'status'      => 'menunggu',
        ]);

        return redirect()->route('karyawan.product.index')
    ->with('success', 'Permintaan berhasil diajukan!');

    }

        public function exportPdf(Request $request)
    {
        $query = StockTransaction::with('product');

        // Filter
        if ($request->type) {
            $query->where('type', $request->type);
        }

        if ($request->date) {
            $query->whereDate('date', $request->date);
        }

        if ($request->month) {
            $query->whereMonth('date', substr($request->month, 5))
                ->whereYear('date', substr($request->month, 0, 4));
        }

        $transactions = $query->get();

        $pdf = PDF::loadView('manajer.report.pdf1', [
            'transactions' => $transactions
        ])->setPaper('a4', 'portrait');

        return $pdf->download('riwayat-transaksi.pdf');
    }
}
