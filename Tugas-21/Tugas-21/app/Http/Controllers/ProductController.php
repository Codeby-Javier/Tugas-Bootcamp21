<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        return response()->json([
            'products' => Product::with('category')->get(),
            'categories' => Category::all()
        ]);
    }
}
