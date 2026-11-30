<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::latest()->get();

        return view('transaction.transaction', compact('transactions'));
    }

    public function cetak()
    {
        $transactions = Transaction::latest()->get();
        $pdf = Pdf::loadView('transaction.transaction-cetak', compact('transactions'));

        return $pdf->download('laporan-transaksi.pdf');
    }
}
