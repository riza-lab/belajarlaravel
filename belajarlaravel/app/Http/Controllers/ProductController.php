<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::paginate(5);

        return view('pages.product.index', [
            'products' => $products,
            'toko' => [
                'nama'   => 'Toko Riza',
                'alamat' => 'Jl. Contoh No. 1, Bandung',
                'status' => 'Buka',
            ],
        ]);
    }

    public function addProduct()
    {
        return view('pages.product.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_product'  => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product'  => 'required',
        ]);

        Product::create([
            'name_product'  => $request->name_product,
            'stock_product' => $request->stock_product,
            'price_product' => $request->price_product,
            'desc_product'  => $request->desc_product,
        ]);

        return redirect('/product')->with('success', 'Data Berhasil Disimpan');
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.product.show', ['product' => $product]);
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.product.edit', ['product' => $product]);
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'name_product'  => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product'  => 'required',
        ]);

        $product = Product::findOrFail($id);
        $product->update([
            'name_product'  => $request->name_product,
            'stock_product' => $request->stock_product,
            'price_product' => $request->price_product,
            'desc_product'  => $request->desc_product,
        ]);

        return redirect('/product')->with('success', 'Data Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/product')->with('success', 'Data Berhasil Dihapus');
    }
}
