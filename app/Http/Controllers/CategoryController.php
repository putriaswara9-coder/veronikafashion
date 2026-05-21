<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    // =====================
    // LIST CATEGORY
    // =====================
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    // =====================
    // FORM TAMBAH
    // =====================
    public function create()
    {
        return view('categories.create');
    }

    // =====================
    // SIMPAN DATA
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required',
        ]);

        Category::create([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect('/categories');
    }

    // =====================
    // EDIT FORM
    // =====================
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('categories.edit', compact('category'));
    }

    // =====================
    // UPDATE DATA
    // =====================
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $category->update([
            'nama_kategori' => $request->nama_kategori,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect('/categories');
    }

    // =====================
    // HAPUS DATA
    // =====================
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('/categories');
    }
}