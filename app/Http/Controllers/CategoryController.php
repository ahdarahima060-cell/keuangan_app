<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required']);
        Category::create(['nama' => $request->nama]);
        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }
}