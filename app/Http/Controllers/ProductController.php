<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Product::create($request->only(['name', 'price', 'stock']));
        
        session()->flash('success', 'Produk berhasil ditambahkan!');
        return redirect()->route('products.index');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:100',
            'price' => 'required|numeric|min:0.01',
            'stock' => 'required|integer|min:0'
        ]);

        if ($validator->fails()) {
            session()->flash('error', 'Validasi gagal! Periksa input Anda.');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $product = Product::findOrFail($id);
        
        $product->update($request->only(['name', 'price', 'stock']));
        
        session()->flash('success', 'Produk berhasil diupdate!');
        return redirect()->route('products.index');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        session()->flash('success', 'Produk berhasil dihapus!');
        return redirect()->route('products.index');
    }
}