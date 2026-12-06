<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\ChartOfAccount;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('chartOfAccount')->orderBy('tanggal', 'desc')->get();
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

        $debit = $request->debit ?? 0;
        $credit = $request->credit ?? 0;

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

    // FUNGSI EDIT & UPDATE (BARU)
    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);
        $coas = ChartOfAccount::all();
        return view('transactions.edit', compact('transaction', 'coas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'chart_of_account_id' => 'required|exists:chart_of_accounts,id',
            'debit' => 'nullable|numeric|min:0',
            'credit' => 'nullable|numeric|min:0',
        ]);

        $debit = $request->debit ?? 0;
        $credit = $request->credit ?? 0;

        if ($debit == 0 && $credit == 0) {
            return back()->withErrors(['debit' => 'Isi salah satu nominal Debit atau Credit.'])->withInput();
        }

        $transaction = Transaction::findOrFail($id);
        $transaction->update([
            'tanggal' => $request->tanggal,
            'chart_of_account_id' => $request->chart_of_account_id,
            'debit' => $debit,
            'credit' => $credit,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // Cek jika yang login bukan admin, tendang!
        if (auth()->user()->role !== 'admin') {
            return redirect()->back()->with('error', 'Hanya Admin yang boleh menghapus data!');
        }

        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return redirect()->back()->with('success', 'Transaksi berhasil dihapus!');
    }
}