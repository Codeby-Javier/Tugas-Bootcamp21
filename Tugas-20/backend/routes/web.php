<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController; // ✅ Harus di luar function

Route::get('/', function () {
    return view('welcome');
});

Route::post('/products', [ProductController::class, 'store']);
Route::get('/products/create', [ProductController::class, 'create']);
