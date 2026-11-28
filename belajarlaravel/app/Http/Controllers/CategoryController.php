<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::paginate(5);
        return view('pages.category.index', ['categories' => $categories]);
    }

    public function create()
    {
        return view('pages.category.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name_category' => 'required|min:3|max:50',
            'desc_category' => 'required',
        ]);

        Category::create([
            'name_category' => $request->name_category,
            'desc_category' => $request->desc_category,
        ]);

        return redirect('/category')->with('success', 'Data Berhasil Disimpan');
    }

    public function show(string $id)
    {
        return redirect('/category');
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view('pages.category.form', ['category' => $category]);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name_category' => 'required|min:3|max:50',
            'desc_category' => 'required',
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name_category' => $request->name_category,
            'desc_category' => $request->desc_category,
        ]);

        return redirect('/category')->with('success', 'Data Berhasil Diupdate');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect('/category')->with('success', 'Data Berhasil Dihapus');
    }
}
