@extends('layouts.app')
@section('title','إدارة الأصناف')
@section('content')
<div class="top"><h1>إدارة الأصناف والمخزون</h1><a class="btn btn-primary" href="{{ route('products.create') }}">إضافة صنف</a></div>
<div class="card"><table><thead><tr><th>الصنف</th><th>التصنيف</th><th>السعر/كغ</th><th>المخزون</th><th>الباركود</th><th>إجراء</th></tr></thead><tbody>
@foreach($products as $product)<tr><td><strong>{{ $product->name }}</strong></td><td><span class="badge">{{ $product->category }}</span></td><td>{{ number_format($product->price_per_kg,2) }} د.أ</td><td class="{{ $product->stock_kg <= $product->minimum_stock_kg?'low':'' }}">{{ $product->stock_kg }} كغ</td><td>{{ $product->barcode ?? '-' }}</td><td><div class="actions"><a class="btn btn-light" href="{{ route('products.edit',$product) }}">تعديل</a><form method="POST" action="{{ route('products.destroy',$product) }}" onsubmit="return confirm('هل تريد حذف الصنف؟')">@csrf @method('DELETE')<button class="btn danger">حذف</button></form></div></td></tr>@endforeach
</tbody></table>{{ $products->links() }}</div>
@endsection
