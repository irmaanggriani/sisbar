<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Kategori;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function index()
    {
        return view('manajer.report.index');
    }

    // =============================================================
    //                  LAPORAN STOK BARANG
    // =============================================================
    public function stockReport(Request $request)
    {
        $categories = Kategori::all();
        $category = $request->category;
        $date = $request->date;
        $month = $request->month;

        $products = Product::query()
            ->when($category, fn($q) => $q->where('category_id', $category))
            ->with(['category'])
            ->get();

        foreach ($products as $product) {

            // TRANSAKSI MASUK
            $incoming = StockTransaction::where('product_id', $product->id)
                ->where('type', 'Masuk')
                ->when($date, fn($q) => $q->whereDate('date', $date))
                ->when(
                    $month,
                    fn($q) =>
                    $q->whereMonth('date', substr($month, 5, 2))
                        ->whereYear('date', substr($month, 0, 4))
                )
                ->sum('quantity');

            // TRANSAKSI KELUAR
            $outgoing = StockTransaction::where('product_id', $product->id)
                ->where('type', 'Keluar')
                ->when($date, fn($q) => $q->whereDate('date', $date))
                ->when(
                    $month,
                    fn($q) =>
                    $q->whereMonth('date', substr($month, 5, 2))
                        ->whereYear('date', substr($month, 0, 4))
                )
                ->sum('quantity');

            // HITUNG STOCK
            $product->quantity = $incoming - $outgoing;
        }

        // Hanya tampilkan produk yang memiliki transaksi jika difilter
        if ($date || $month) {
            $products = $products->filter(fn($p) => $p->quantity != 0);
        }

        return view('manajer.report.stock', compact('products', 'categories'));
    }



    // =============================================================
    //        LAPORAN TRANSAKSI MASUK & KELUAR (PERBAIKAN PENUH)
    // =============================================================
    public function transactionReport(Request $request)
    {
        $type     = $request->type;
        $category = $request->category;
        $date     = $request->date;
        $month    = $request->month;

        $transactions = StockTransaction::with('product');

        // FILTER TYPE
        if ($type) {
            // Normalisasi agar cocok dengan DB: Masuk / Keluar
            $type = ucfirst(strtolower($type));
            $transactions->where('type', $type);
        }

        // FILTER CATEGORY
        if ($category) {
            $transactions->whereHas('product', function ($q) use ($category) {
                $q->where('category_id', $category);
            });
        }

        // FILTER DATE
        if ($date) {
            $transactions->whereDate('date', $date);
        }

        // FILTER MONTH
        if ($month) {
            $transactions->whereMonth('date', substr($month, 5, 2))
                ->whereYear('date', substr($month, 0, 4));
        }

        // TIDAK MENGHAPUS TRANSAKSI MASUK
        // Jika ingin hanya transaksi valid:
        // ->whereNotIn('status', ['Pending', 'Ditolak'])
        $transactions = $transactions->orderBy('date', 'DESC')->get();

        return view('manajer.report.transaction', compact(
            'transactions',
            'type',
            'category',
            'date',
            'month'
        ));
    }

    public function exportPdf(Request $request)
    {
        $query = Product::with('category');

        if ($request->category) {
            $query->where('kategori_id', $request->category);
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->month) {
            $query->whereMonth('created_at', substr($request->month, 5))
                ->whereYear('created_at', substr($request->month, 0, 4));
        }

        $products = $query->get();
        $categories = Kategori::all();

        $pdf = Pdf::loadView('manajer.report.pdf', compact('products', 'categories'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('laporan-stok.pdf');
    }
}
