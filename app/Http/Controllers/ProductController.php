<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $gambar = null;

        if($request->hasFile('gambar')){

            $file = $request->file('gambar');

            $gambar = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('gambar'), $gambar);
        }

        Product::create([

            'nama_produk' => $request->nama_produk,
            'category_id' => $request->category_id,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar

        ]);

        return redirect('/products');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $gambar = $product->gambar;

        if($request->hasFile('gambar')){

            $file = $request->file('gambar');

            $gambar = time().'.'.$file->getClientOriginalExtension();

            $file->move(public_path('gambar'), $gambar);
        }

        $product->update([

            'nama_produk' => $request->nama_produk,
            'category_id' => $request->category_id,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambar

        ]);

        return redirect('/products');
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    public function destroy($id)
    {
        Product::find($id)->delete();

        return redirect('/products');
    }
}