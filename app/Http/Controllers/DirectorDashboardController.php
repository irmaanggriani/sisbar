<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Setting;
use App\Models\Activity;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DirectorDashboardController extends Controller
{
    public function dashboard()
    {
        // Ambil pengaturan aplikasi
        $settings = Setting::first();

        // Total data penting
        $totalProducts = Product::count();
        $totalSuppliers = Supplier::count();
        $totalCategories = Kategori::count();

        // Stok menipis berdasarkan total_in - total_out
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
            return $product->actual_stock <= 10;
        });

        // Barang masuk hari ini + jenis produk
        $productsInToday = StockTransaction::with('product')
            ->whereDate('created_at', today())
            ->where('type', 'masuk')
            ->get();

        // Barang keluar hari ini + jenis produk
        $productsOutToday = StockTransaction::with('product')
            ->whereDate('created_at', today())
            ->where('type', 'keluar')
            ->get();

        // Hitung jumlah transaksi hari ini
        $countProductsInToday = $productsInToday->count();
        $countProductsOutToday = $productsOutToday->count();

        // Jumlah barang masuk dan keluar bulan ini
        $productsInMonth = StockTransaction::whereMonth('created_at', Carbon::now()->month)
            ->where('type', 'asuk')
            ->sum('quantity');

        $productsOutMonth = StockTransaction::whereMonth('created_at', Carbon::now()->month)
            ->where('type', 'keluar')
            ->sum('quantity');

        // Riwayat aktivitas terbaru
        $recentActivities = Activity::latest()->limit(10)->get();

        return view('direktur.dashboard.index', compact(
            'settings',
            'stockLow',
            'productsInToday',
            'productsOutToday',
            'countProductsInToday',
            'countProductsOutToday',
            'productsInMonth',
            'productsOutMonth',
            'totalProducts',
            'totalSuppliers',
            'totalCategories',
            'recentActivities'
        ));
    }
}
