<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function create()
{
    $categories = ProductCategory::all();
    return view('products.create', compact('categories'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric',
        'image' => 'nullable|image',
        'category_id' => 'required|exists:product_categories,id',
    ]);

    $imagePath = $request->file('image')?->store('products', 'public');

    Product::create([
        'name' => $request->name,
        'price' => $request->price,
        'image' => $imagePath,
        'category_id' => $request->category_id,
    ]);

    return redirect()->back()->with('success', 'Produk berhasil ditambahkan');
}

}
