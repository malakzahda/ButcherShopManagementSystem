<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('name')->paginate(12);
        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('products.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'regex:/^[\x20-\x7E]+$/'],
            'category' => ['required', 'string', 'max:60', 'regex:/^[\x20-\x7E]+$/'],
            'barcode' => 'nullable|string|max:80|unique:products,barcode',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_kg' => 'required|numeric|min:0',
            'minimum_stock_kg' => 'required|numeric|min:0',
        ]);
        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Product added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('products.form', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'regex:/^[\x20-\x7E]+$/'],
            'category' => ['required', 'string', 'max:60', 'regex:/^[\x20-\x7E]+$/'],
            'barcode' => 'nullable|string|max:80|unique:products,barcode,' . $product->id,
            'price_per_kg' => 'required|numeric|min:0',
            'stock_kg' => 'required|numeric|min:0',
            'minimum_stock_kg' => 'required|numeric|min:0',
        ]);
        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Product deleted successfully.');
    }
}
