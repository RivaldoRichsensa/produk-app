<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Models\Product;

Route::get('/dashboard', function () {
    $products = Product::latest()->get();
    return view('dashboard', compact('products'));
})->middleware(['auth'])->name('dashboard');


// Halaman utama
Route::get('/', function () {
    return redirect()->route('products.index');
});

// Daftar produk bisa dilihat semua user
Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

// CRUD hanya untuk user yg login
Route::middleware('auth')->group(function () {

    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');

    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
        ->name('products.edit');

    Route::put('/products/{id}', [ProductController::class, 'update'])
        ->name('products.update');

    Route::delete('/products/{id}', [ProductController::class, 'destroy'])
        ->name('products.destroy');
});

// route auth (tetap paling bawah)
require __DIR__.'/auth.php';
