<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        // Ambil transaksi beserta data COA-nya, urutkan dari tanggal terbaru
        $transactions = Transaction::with('chartOfAccount')->orderBy('tanggal', 'desc')->get();
        // Ambil semua COA untuk pilihan di form dropdown
        $coas = ChartOfAccount::all();
        
        return view('transactions.index', compact('transactions', 'coas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'chart_of_account_id' => 'required|exists:chart_of_accounts,id',
            'debit' => 'nullable|numeric|min:0',
            'credit' => 'nullable|numeric|min:0',
        ]);

        // Jika kosong, anggap 0
        $debit = $request->debit ?? 0;
        $credit = $request->credit ?? 0;

        // Validasi: tidak boleh kosong keduanya
        if ($debit == 0 && $credit == 0) {
            return back()->withErrors(['debit' => 'Isi salah satu nominal Debit atau Credit.'])->withInput();
        }

        Transaction::create([
            'tanggal' => $request->tanggal,
            'chart_of_account_id' => $request->chart_of_account_id,
            'debit' => $debit,
            'credit' => $credit,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil ditambahkan!');
    }
}