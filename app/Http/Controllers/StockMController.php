<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role != 'Karyawan') {
                abort(403, 'Unauthorized');
            }
            return $next($request);
        });
    }

    // INDEX
    public function index()
    {
        $products = Product::all();
        $transactions = StockTransaction::where('status', 'Pending')->get();

        $stockWarnings = [];
        foreach ($products as $product) {
            if ($product->quantity <= 10) {
                $stockWarnings[] = "Stok rendah untuk produk: {$product->jenis_produk}. Sisa stok: {$product->quantity}.";
            }
        }

        return view('karyawan.stock.index', compact('products', 'transactions', 'stockWarnings'));
    }

    // BARANG MASUK
    public function barangMasuk()
    {
        $products = Product::all();
        $suppliers = Supplier::all();

        return view('karyawan.stock.barang_masuk', compact('products', 'suppliers'));
    }

    public function storeBarangMasuk(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
        ]);

        StockTransaction::create([
            'product_id' => $request->product_id,
            'supplier_id' => $request->supplier_id,
            'user_id' => auth()->id(),
            'type' => 'Masuk',
            'quantity' => $request->quantity,
            'date' => \Carbon\Carbon::now('Asia/Jakarta'),
            'status' => 'Pending',
            'notes' => $request->notes,
        ]);

        return redirect()->route('karyawan.stock.index')->with('success', 'Transaksi barang masuk berhasil disimpan.');
    }

    // BARANG KELUAR
    public function barangKeluar()
    {
        $products = Product::all();
        return view('karyawan.stock.barang_keluar', compact('products'));
    }

    public function storeBarangKeluar(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::find($request->product_id);

        // Cek stok cukup atau tidak
        if ($request->quantity > $product->quantity) {
            return back()->with('error', 'Stok tidak cukup untuk barang keluar.');
        }

        // Kurangi stok langsung
        $product->quantity -= $request->quantity;
        $product->save();

        // Simpan transaksi
        StockTransaction::create([
            'product_id' => $request->product_id,
            'user_id' => auth()->id(),
            'type' => 'Keluar',
            'quantity' => $request->quantity,
            'date' => \Carbon\Carbon::now('Asia/Jakarta'),
            'status' => 'Dikeluarkan', // langsung dikeluarkan
            'notes' => $request->notes,
        ]);

        return redirect()->route('karyawan.stock.index')
            ->with('success', 'Transaksi barang keluar berhasil disimpan dan stok diperbarui.');
    }


    // STOCK OPNAME
    public function stockOpname()
    {
        $products = Product::all();

        $stock_transactions = StockTransaction::select(
            'product_id',
            DB::raw("
                SUM(CASE WHEN type = 'Masuk' AND status NOT IN ('Pending','Ditolak') THEN quantity ELSE 0 END) AS total_masuk,
                SUM(CASE WHEN type = 'Keluar' AND status NOT IN ('Pending','Ditolak') THEN quantity ELSE 0 END) AS total_keluar
            ")
        )
            ->groupBy('product_id')
            ->get();

        foreach ($products as $product) {
            $transaction = $stock_transactions->firstWhere('product_id', $product->id);
            $product->stock_calculated = ($transaction->total_masuk ?? 0) - ($transaction->total_keluar ?? 0);
        }

        return view('karyawan.stock.stock_opname', compact('products', 'stock_transactions'));
    }

    public function storeStockOpname(Request $request)
    {
        foreach ($request->products as $productId => $data) {

            if (!isset($data['stock_fisik']) || $data['stock_fisik'] < 0) {
                return back()->with('error', 'Stok fisik tidak valid.');
            }

            $product = Product::find($productId);

            $product->update([
                'quantity' => $data['stock_fisik'],
            ]);
        }

        return redirect()->route('karyawan.stock.index')->with('success', 'Stock opname berhasil disimpan.');
    }

    // DAFTAR TRANSAKSI DIKONFIRMASI
    public function daftarTransaksiDikonfirmasi()
    {
        $transactions = StockTransaction::with('product')
            ->whereIn('status', ['diterima', 'dikeluarkan'])
            ->whereIn('type', ['Masuk', 'Keluar'])
            ->get();

        return view('karyawan.stock.konfirmasi', compact('transactions'));
    }
}
