<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;

class ProductMController extends Controller
{
    // =============================
    // INDEX
    // =============================
    public function index(Request $request)
    {
        // Load relasi supaya kategori bisa muncul
        $query = Product::with('category');

        // Pencarian
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_produk', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%')
                  ->orWhere('merk', 'like', '%' . $request->search . '%');
            });
        }

        // Filter kategori
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        $products = $query->paginate(10);
        $categories = Kategori::all();

        return view('karyawan.product.index', compact('products', 'categories'));
    }

    // =============================
    // CREATE
    // =============================
    public function create()
    {
        $categories = Kategori::all();
        return view('karyawan.product.create', compact('categories'));
    }

    // =============================
    // STORE
    // =============================
    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'no_jenis' => 'required|integer',
            'jenis_produk' => 'required|string|max:255',
            'kode' => 'required|string|max:255',
            'merk' => 'nullable|string|max:255',
            'spesifikasi' => 'nullable|string|max:255',
            'ukuran' => 'nullable|string|max:255',
            'warna' => 'nullable|string|max:255',
            //'quantity' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',

            // kategori
            'category_id' => 'required|exists:categories,id',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except(['_token']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()
            ->route('karyawan.product.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    // =============================
    // EDIT
    // =============================
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Kategori::all();

        return view('karyawan.product.edit', compact('product', 'categories'));
    }

    // =============================
    // UPDATE
    // =============================
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'kode_produk' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku,' . $id,
            'no_jenis' => 'required|integer',
            'jenis_produk' => 'required|string|max:255',
            'kode' => 'required|string|max:255',
            'merk' => 'nullable|string|max:255',
            'spesifikasi' => 'nullable|string|max:255',
            'ukuran' => 'nullable|string|max:255',
            'warna' => 'nullable|string|max:255',
            //'quantity' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',

            'category_id' => 'required|exists:categories,id',

            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except(['_token']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('karyawan.product.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // =============================
    // DELETE
    // =============================
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()
            ->route('karyawan.product.index')
            ->with('success', 'Produk berhasil dihapus');
    }
}
