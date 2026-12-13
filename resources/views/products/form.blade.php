@extends('layouts.app')
@section('title',isset($product)?'تعديل صنف':'إضافة صنف')
@section('content')
<div class="top"><h1>{{ isset($product)?'تعديل صنف':'إضافة صنف جديد' }}</h1><a class="btn btn-light" href="{{ route('products.index') }}">رجوع</a></div>
<div class="card"><form method="POST" action="{{ isset($product)?route('products.update',$product):route('products.store') }}">@csrf @if(isset($product))@method('PUT')@endif
<div class="form-grid">
<div class="field"><label>اسم الصنف</label><input name="name" value="{{ old('name',$product->name ?? '') }}" required></div>
<div class="field"><label>التصنيف</label><input name="category" value="{{ old('category',$product->category ?? '') }}" placeholder="خروف، عجل، دجاج..." required></div>
<div class="field"><label>باركود</label><input name="barcode" value="{{ old('barcode',$product->barcode ?? '') }}"></div>
<div class="field"><label>السعر لكل كيلو</label><input type="number" step="0.01" name="price_per_kg" value="{{ old('price_per_kg',$product->price_per_kg ?? '') }}" required></div>
<div class="field"><label>كمية المخزون بالكيلو</label><input type="number" step="0.001" name="stock_kg" value="{{ old('stock_kg',$product->stock_kg ?? '') }}" required></div>
<div class="field"><label>حد التنبيه للمخزون</label><input type="number" step="0.001" name="minimum_stock_kg" value="{{ old('minimum_stock_kg',$product->minimum_stock_kg ?? 5) }}" required></div>
</div><div style="margin-top:18px"><button class="btn btn-primary">حفظ الصنف</button></div></form></div>
@endsection
