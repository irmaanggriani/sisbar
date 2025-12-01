<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StockTransactionController extends Controller
{
    // Halaman index stok
    public function index()
    {
        $products = Product::with('stockTransactions')->get();

        $role = auth()->user()->role;
        $stockWarnings = [];

        foreach ($products as $product) {

            $total_stock = $product->stockTransactions()
                ->where('type', 'masuk')->sum('quantity')
                -
                $product->stockTransactions()
                ->where('type', 'keluar')->sum('quantity');

            if ($total_stock <= $product->stok_minimum) {
                $stockWarnings[] =
                    "Peringatan: Stok untuk produk '{$product->jenis_produk}' telah mencapai atau di bawah batas minimum ({$product->stok_minimum}).";
            }
        }

        return view('manajer.stock.index', compact('products', 'stockWarnings'));
    }

    // Riwayat transaksi
    public function transactions(Request $request)
    {
        $type = $request->type;
        $date = $request->date;
        $month = $request->month;

        $transactions = StockTransaction::with('product')
            ->when($type, function ($q) use ($type) {
                $q->where('type', $type);
            })
            ->when($date, function ($q) use ($date) {
                $q->whereDate('date', $date);
            })
            ->when($month, function ($q) use ($month) {
                // format month: 2025-11
                [$year, $mon] = explode('-', $month);
                $q->whereYear('date', $year)
                    ->whereMonth('date', $mon);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('manajer.stock.transactions', compact('transactions', 'type', 'date', 'month'));
    }

    // Halaman stock opname
    public function stockOpname()
    {
        $products = Product::all();

        $stock_in_transactions = StockTransaction::where('type', 'masuk')->get();
        $stock_out_transactions = StockTransaction::where('type', 'keluar')->get();

        return view(
            'manajer.stock.stock_opname',
            compact('products', 'stock_in_transactions', 'stock_out_transactions')
        );
    }

    public function storeStockOpname(Request $request)
    {
        foreach ($request->products as $productId => $data) {
            $product = Product::find($productId);
            $product->update([
                'quantity' => $data['stock_fisik'],
            ]);
        }

        return redirect()->route('manajer.stock.index')
            ->with('success', 'Stock opname berhasil disimpan.');
    }

    // Pengaturan stok minimum
    public function stokMinimum()
    {
        $products = Product::all();
        return view('manajer.stock.minimum_stock', compact('products'));
    }

    public function storeStockMinimum(Request $request)
    {
        $request->validate([
            'products.*.stok_minimum' => 'required|integer|min:0',
        ]);

        foreach ($request->products as $productId => $values) {
            $product = Product::findOrFail($productId);
            $product->stok_minimum = $values['stok_minimum'];
            $product->save();
        }

        return redirect()->route('manajer.stock.index')
            ->with('success', 'Pengaturan stok minimum berhasil disimpan.');
    }

    // SIMPAN BARANG MASUK
    public function storeBarangMasuk(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        StockTransaction::create([
            'product_id' => $request->product_id,
            'type' => 'masuk',
            'quantity' => $request->quantity,
            'notes' => $request->notes,
            'date' => now()->toDateString(),
        ]);

        return redirect()->route('manajer.stock.transactions')
            ->with('success', 'Transaksi barang masuk berhasil.');
    }

    // SIMPAN BARANG KELUAR
    public function storeBarangKeluar(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Hitung stok berdasarkan transaksi
        $current_stock =
            $product->stockTransactions()->where('type', 'masuk')->sum('quantity')
            -
            $product->stockTransactions()->where('type', 'keluar')->sum('quantity');

        if ($current_stock < $request->quantity) {
            return back()->withErrors(['error' => 'Stok tidak mencukupi untuk barang keluar.']);
        }

        StockTransaction::create([
            'product_id' => $request->product_id,
            'type' => 'keluar',
            'quantity' => $request->quantity,
            'notes' => $request->notes,
            'date' => now()->toDateString(),
        ]);

        return redirect()->route('manajer.stock.transactions')
            ->with('success', 'Transaksi barang keluar berhasil.');
    }

    public function checkStock(StockTransaction $transaction)
    {
        $transaction->update(['is_checked' => true]);

        return redirect()->route('staffgudang.dashboard.index')
            ->with('success', 'Tugas berhasil diselesaikan.');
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
