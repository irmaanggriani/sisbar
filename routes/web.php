<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    AuthController,
    AdminController,
    EmployeeRequestController,
    ManagerRequestController,
    StaffGudangController,
    ManajerGudangController,
    ProductController,
    StockTransactionController,
    SupplierController,
    UserController,
    SettingController,
    ProductAttributeController,
    ProductMController,
    StockMController,
    StockSController,
    ReportController,
    ReportMController,
    ReportSController,
    DirectorDashboardController,
    KategoriController,
    PermintaanKaryawanController,
    TransactionDirekturController,
    ManajerPermintaanController
};
use App\Exports\ProductExport;
use App\Imports\ProductImport;
use Maatwebsite\Excel\Facades\Excel;

// Redirect root to the login page
Route::get('/', fn() => redirect()->route('login'));

// Login and logout routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Route group for Manajer
Route::prefix('manajer')->name('manajer.')->middleware(['auth', 'role:Manajer'])->group(function () {
    Route::get('/product/utama', [AdminController::class, 'utama'])->name('product.utama');
    Route::get('/dashboard/index', [AdminController::class, 'dashboard'])->name('dashboard.index');
    Route::get('/product', [AdminController::class, 'indexProduct'])->name('product.index');
    Route::get('/product/create', [AdminController::class, 'create'])->name('product.create');
    Route::post('/product', [AdminController::class, 'store'])->name('product.store');
    Route::get('/product/{id}/edit', [AdminController::class, 'edit'])->name('product.edit');
    Route::put('/product/{id}', [AdminController::class, 'update'])->name('product.update');
    Route::delete('/product/{id}', [AdminController::class, 'destroy'])->name('product.destroy');
    Route::get('/product/export', [AdminController::class, 'export'])->name('product.export');
    Route::get('/permintaan', [ManajerPermintaanController::class, 'index'])->name('permintaan.index');
    Route::post('/permintaan/{id}/setuju', [ManajerPermintaanController::class, 'setuju'])->name('permintaan.setuju');
    Route::post('/permintaan/{id}/tolak', [ManajerPermintaanController::class, 'tolak'])->name('permintaan.tolak');


    // Detail permintaan
    //Route::get('/permintaan/{id}', [ManajerPermintaanController::class, 'show'])->name('permintaan.show');

    // Setujui
    //Route::post('/manajer/permintaan/{id}/approve', [ManajerPermintaanController::class, 'approve'])->name('permintaan.approve');

    // Tolak
    //Route::post('/permintaan/{id}/reject', [ManajerPermintaanController::class, 'reject'])->name('.permintaan.reject');

    Route::post('/product/import', function () {
        Excel::import(new ProductImport, request()->file('file'));
        return back()->with('success', 'Data produk berhasil diimpor.');
    })->name('product.import');
    Route::get('/report/pdf', [ReportController::class, 'exportPdf'])->name('report.pdf');
    Route::get('/report/pdf1', [StockTransactionController::class, 'exportPdf'])->name('report.pdf1');

    Route::get('/product/attribute', [ProductController::class, 'index'])->name('product.attribute.index');
    Route::get('/product/attribute/create', [ProductController::class, 'create'])->name('product.attribute.create');
    Route::post('/product/attribute', [ProductController::class, 'store'])->name('product.attribute.store');
    Route::get('/product/attribute/{id}/edit', [ProductController::class, 'edit'])->name('product.attribute.edit');
    Route::put('/product/attribute/{id}', [ProductController::class, 'update'])->name('product.attribute.update');
    Route::delete('/product/attribute/{id}', [ProductController::class, 'destroy'])->name('product.attribute.destroy');
    Route::get('/stock/index', [StockTransactionController::class, 'index'])->name('stock.index');
    Route::get('/supplier/index', [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('/user/index', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}/update', [UserController::class, 'update'])->name('user.update');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::delete('/user/{id}/destroy', [UserController::class, 'destroy'])->name('user.destroy');
    Route::get('/setting/index', [SettingController::class, 'index'])->name('setting.index');
    Route::get('/report/index', [ReportController::class, 'index'])->name('report.index');
    Route::get('/report/stock', [ReportController::class, 'stockReport'])->name('report.stock');
    Route::get('/report/transaction', [ReportController::class, 'transactionReport'])->name('report.transaction');
    Route::get('/manajer/report/user', [ReportController::class, 'userActivityReport'])->name('report.user');
    Route::post('/setting/update', [SettingController::class, 'update'])->name('setting.update');


    // Stock management routes
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [StockTransactionController::class, 'index'])->name('index');
        Route::get('/transactions', [StockTransactionController::class, 'transactions'])->name('transactions');
        Route::get('/stock_opname', [StockTransactionController::class, 'stockOpname'])->name('stock_opname');
        Route::get('/stock_minimum', [StockTransactionController::class, 'stokMinimum'])->name('stock_minimum');
        Route::post('/barang_masuk', [StockTransactionController::class, 'storeBarangMasuk'])->name('store_barang_masuk');
        Route::post('/barang_keluar', [StockTransactionController::class, 'storeBarangKeluar'])->name('store_barang_keluar');
        Route::post('/stock_opname', [StockTransactionController::class, 'storeStockOpname'])->name('store_stock_opname');
        Route::post('/stock_minimum', [StockTransactionController::class, 'storeStockMinimum'])->name('store_stock_minimum');
    });
});

// Route group for Manajer Gudang
Route::prefix('karyawan')->name('karyawan.')->middleware(['auth', 'role:Karyawan'])->group(function () {
    Route::get('/dashboard', [ManajerGudangController::class, 'dashboard'])->name('dashboard.index');
    Route::post('/product/store', [ProductMController::class, 'store'])->name('product.store');
    Route::get('/product/index', [ProductMController::class, 'index'])->name('product.index');
    Route::get('/product/create', [ProductMController::class, 'create'])->name('product.create');
    Route::get('/product/{id}/edit', [ProductMController::class, 'edit'])->name('product.edit');
    Route::put('/product/{id}/update', [ProductMController::class, 'update'])->name('product.update');
    Route::delete('/product/{id}', [ProductMController::class, 'destroy'])->name('product.destroy');
    Route::get('/stock/index', [StockMController::class, 'index'])->name('stock.index');
    Route::put('/stock/update-status/{transactionId}', [StockMController::class, 'updateStatus'])->name('stock.updateStatus');
    Route::get('/permintaan/index', [PermintaanKaryawanController::class, 'index'])->name('permintaan.index');
    Route::put('/permintaan/{id}/selesai', [PermintaanKaryawanController::class, 'selesai'])->name('permintaan.selesai');
    Route::get('/permintaan/create/{id}', [ManajerGudangController::class, 'create'])->name('permintaan.create');
    Route::post('/permintaan/store', [ManajerGudangController::class, 'store'])->name('permintaan.store');
    Route::get('/supplier/index', [ManajerGudangController::class, 'supplier'])->name('supplier.index');
    Route::get('/report/index', [ReportMController::class, 'index'])->name('report.index');
    Route::get('/report/stock', [ReportMController::class, 'stockReport'])->name('report.stock');
    Route::get('/report/transaction', [ReportMController::class, 'transactionReport'])->name('report.transaction');
    Route::get('/report/pdf', [ReportMController::class, 'exportPdf'])->name('report.pdf');
    Route::get('/report/pdf1', [ManajerGudangController::class, 'exportPdf'])->name('report.pdf1');
    Route::get('/report/user', [ReportMController::class, 'userActivityReport'])->name('report.user');
    Route::get('/stock/konfirmasi', [StockMController::class, 'daftarTransaksiDikonfirmasi'])->name('manajergudang.stock.konfirmasi');
    Route::get('/kategori/index', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/create', [KategoriController::class, 'create'])->name('kategori.create');
    Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}/update', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // Stock management for Manajer Gudang
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/barang-masuk', [StockMController::class, 'barangMasuk'])->name('barang_masuk');
        Route::post('/barang-masuk', [StockMController::class, 'storeBarangMasuk'])->name('store_barang_masuk');
        Route::get('/barang-keluar', action: [StockMController::class, 'barangKeluar'])->name('barang_keluar');
        Route::post('/barang-keluar', [StockMController::class, 'storeBarangKeluar'])->name('store_barang_keluar');
        Route::get('/stock-opname', [StockMController::class, 'stockOpname'])->name('stock_opname');
        Route::post('/stock-opname', [StockMController::class, 'storeStockOpname'])->name('store_stock_opname');
        Route::post('/konfirmasi', [StockMController::class, 'daftarTransaksiDikonfirmasi'])->name('konfirmasi');
        // Route::patch('/stock/update-status/{id}', [StockMController::class, 'updateStatus'])->name('manajergudang.stock.updateStatus');

    });
});

// Product and Supplier Resource Routes
Route::resource('product', ProductController::class);
Route::resource('suppliers', SupplierController::class);
Route::resource('product.attribut', ProductAttributeController::class);


Route::prefix('direktur')->name('direktur.')->middleware(['auth', 'role:Direktur'])->group(function () {
    // Dashboard Direktur
    Route::get('/dashboard', [DirectorDashboardController::class, 'dashboard'])->name('dashboard.index');

    // Laporan
    Route::get('/report/index', [ReportSController::class, 'index'])->name('report.index');
    Route::get('/report/stock', [ReportSController::class, 'stockReport'])->name('report.stock');
    Route::get('/report/transaction', [ReportSController::class, 'transactionReport'])->name('report.transaction');
    Route::get('/report/pdf', [ReportSController::class, 'exportPdf'])->name('report.pdf');
    Route::get('/report/pdf1', [TransactionDirekturController::class, 'exportPdf'])->name('report.pdf1');
});


Route::prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('request', [EmployeeRequestController::class, 'index'])->name('request.index');
    Route::get('request/create', [EmployeeRequestController::class, 'create'])->name('request.create');
    Route::post('request', [EmployeeRequestController::class, 'store'])->name('request.store');
});
