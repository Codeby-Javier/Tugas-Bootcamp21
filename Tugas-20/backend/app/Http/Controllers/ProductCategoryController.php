<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function create()
{
    return view('product_categories.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
    ]);

    ProductCategory::create($request->all());

    return redirect()->back()->with('success', 'Kategori berhasil ditambahkan');
}

}
