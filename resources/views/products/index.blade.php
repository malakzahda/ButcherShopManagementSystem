@extends('layouts.app')
@section('title','Manage Products')
@section('content')
<div class="top"><h1>Products and Inventory</h1><a class="btn btn-primary" href="{{ route('products.create') }}">Add Product</a></div>
<div class="card"><table><thead><tr><th>Product</th><th>Category</th><th>Price/kg</th><th>Stock</th><th>Barcode</th><th>Actions</th></tr></thead><tbody>
@foreach($products as $product)<tr><td><strong>{{ $product->name }}</strong></td><td><span class="badge">{{ $product->category }}</span></td><td>{{ number_format($product->price_per_kg,2) }} JOD</td><td class="{{ $product->stock_kg <= $product->minimum_stock_kg?'low':'' }}">{{ $product->stock_kg }} kg</td><td>{{ $product->barcode ?? '-' }}</td><td><div class="actions"><a class="btn btn-light" href="{{ route('products.edit',$product) }}">Edit</a><form method="POST" action="{{ route('products.destroy',$product) }}" onsubmit="return confirm('Delete this product?')">@csrf @method('DELETE')<button class="btn danger">Delete</button></form></div></td></tr>@endforeach
</tbody></table>{{ $products->links() }}</div>
@endsection
