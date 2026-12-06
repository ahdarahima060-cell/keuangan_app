<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // 1. READ: Menampilkan daftar kategori
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // 2. CREATE: Menyimpan kategori baru
    public function store(Request $request)
    {
        $request->validate(['nama' => 'required']);
        Category::create(['nama' => $request->nama]);
        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    // 3. UPDATE (Bagian 1): Menampilkan form edit
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    // 4. UPDATE (Bagian 2): Memproses data yang diedit
    public function update(Request $request, $id)
    {
        $request->validate(['nama' => 'required']);
        
        $category = Category::findOrFail($id);
        $category->update(['nama' => $request->nama]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    // 5. DELETE: Menghapus kategori
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }
}