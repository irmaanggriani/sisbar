<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionDirekturController extends Controller
{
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

        $pdf = PDF::loadView('direktur.report.pdf1', [
            'transactions' => $transactions
        ])->setPaper('a4', 'portrait');

        return $pdf->download('riwayat-transaksi.pdf');
    }
}
