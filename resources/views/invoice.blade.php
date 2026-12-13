@extends('layouts.app')
@section('title','فاتورة بيع')
@section('content')
<div class="top no-print"><a class="btn btn-light" href="{{ route('dashboard') }}">لوحة التحكم</a><button class="btn btn-dark" onclick="window.print()">طباعة الفاتورة</button></div>
<div class="card" style="max-width:680px;margin:auto"><div style="text-align:center"><h1>جزارة الحرمين</h1><p>فاتورة بيع رقم #{{ $sale->id }}</p><p>{{ $sale->created_at->format('Y-m-d h:i A') }}</p></div>
<table><thead><tr><th>الصنف</th><th>الوزن</th><th>السعر</th><th>المجموع</th></tr></thead><tbody>@foreach($sale->items as $item)<tr><td>{{ $item->product->name }}</td><td>{{ number_format($item->weight_kg,3) }} كغ</td><td>{{ number_format($item->price_per_kg,2) }}</td><td>{{ number_format($item->subtotal,2) }} د.أ</td></tr>@endforeach</tbody></table>
<div style="display:flex;justify-content:flex-end;margin-top:20px"><h2>الإجمالي: {{ number_format($sale->total,2) }} د.أ</h2></div><p>طريقة الدفع: {{ $sale->payment_method==='cash'?'نقداً':'بطاقة' }} | الكاشير: {{ $sale->user->name }}</p></div>
@endsection
