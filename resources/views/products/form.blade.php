@extends('layouts.app')
@section('title',isset($product)?'Edit Product':'Add Product')
@section('content')
<div class="top"><h1>{{ isset($product)?'Edit Product':'Add New Product' }}</h1><a class="btn btn-light" href="{{ route('products.index') }}">Back</a></div>
<div class="card"><form method="POST" action="{{ isset($product)?route('products.update',$product):route('products.store') }}">@csrf @if(isset($product))@method('PUT')@endif
<div class="form-grid">
<div class="field"><label>Product Name</label><input name="name" value="{{ old('name',$product->name ?? '') }}" required></div>
<div class="field"><label>Category</label><input name="category" value="{{ old('category',$product->category ?? '') }}" placeholder="Lamb, beef, poultry..." required></div>
<div class="field"><label>Barcode</label><input name="barcode" value="{{ old('barcode',$product->barcode ?? '') }}"></div>
<div class="field"><label>Price per Kilogram</label><input type="number" step="0.01" name="price_per_kg" value="{{ old('price_per_kg',$product->price_per_kg ?? '') }}" required></div>
<div class="field"><label>Stock (kg)</label><input type="number" step="0.001" name="stock_kg" value="{{ old('stock_kg',$product->stock_kg ?? '') }}" required></div>
<div class="field"><label>Low-stock Alert Threshold</label><input type="number" step="0.001" name="minimum_stock_kg" value="{{ old('minimum_stock_kg',$product->minimum_stock_kg ?? 5) }}" required></div>
</div><div style="margin-top:18px"><button class="btn btn-primary">Save Product</button></div></form></div>
@endsection
