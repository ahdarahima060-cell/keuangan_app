<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use App\Models\Category;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    public function index()
    {
        $coas = ChartOfAccount::with('category')->get();
        $categories = Category::all();
        return view('coa.index', compact('coas', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|unique:chart_of_accounts,kode',
            'nama' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id'
        ]);

        ChartOfAccount::create([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'category_id' => $request->category_id
        ]);

        return redirect()->back()->with('success', 'COA berhasil ditambahkan!');
    }

    // FUNGSI EDIT & UPDATE (BARU)
    public function edit($id)
    {
        $coa = ChartOfAccount::findOrFail($id);
        $categories = Category::all();
        return view('coa.edit', compact('coa', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            // Validasi unique dikecualikan untuk ID yang sedang diedit
            'kode' => 'required|string|unique:chart_of_accounts,kode,'.$id,
            'nama' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id'
        ]);

        $coa = ChartOfAccount::findOrFail($id);
        $coa->update([
            'kode' => $request->kode,
            'nama' => $request->nama,
            'category_id' => $request->category_id
        ]);

        return redirect()->route('chart-of-accounts.index')->with('success', 'COA berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $coa = ChartOfAccount::findOrFail($id);
        $coa->delete();
        return redirect()->back()->with('success', 'COA berhasil dihapus!');
    }
}