<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // READ - daftar produk
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('products.index', compact('products'));
    }

    // CREATE - form input
    public function create()
    {
        return view('products.create');
    }

    // STORE - simpan produk baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required|max:100',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            session()->flash('error', 'Validasi gagal. Periksa kembali input Anda.');
            return back()->withErrors($validator)->withInput();
        }

        Product::create($request->only('name', 'price', 'stock'));

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan.');
    }

    // EDIT - form edit
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // UPDATE - update produk
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name'  => 'required|max:100',
            'price' => 'required|numeric|min:1',
            'stock' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            session()->flash('error', 'Validasi gagal. Periksa kembali input Anda.');
            return back()->withErrors($validator)->withInput();
        }

        $product = Product::findOrFail($id);
        $product->update($request->only('name', 'price', 'stock'));

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diperbarui.');
    }

    // DELETE - hapus produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil dihapus.');
    }
}
