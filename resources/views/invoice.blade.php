@extends('layouts.app')
@section('title','Sales Invoice')
@section('content')
<div class="top no-print"><a class="btn btn-light" href="{{ route('dashboard') }}">Dashboard</a><button class="btn btn-dark" onclick="window.print()">Print Invoice</button></div>
<div class="card" style="max-width:680px;margin:auto"><div style="text-align:center"><h1>Al Haramin Butcher Shop</h1><p>Sales Invoice #{{ $sale->id }}</p><p>{{ $sale->created_at->format('Y-m-d h:i A') }}</p></div>
<table><thead><tr><th>Product</th><th>Weight</th><th>Price</th><th>Subtotal</th></tr></thead><tbody>@foreach($sale->items as $item)<tr><td>{{ $item->product->name }}</td><td>{{ number_format($item->weight_kg,3) }} kg</td><td>{{ number_format($item->price_per_kg,2) }}</td><td>{{ number_format($item->subtotal,2) }}</td></tr>@endforeach</tbody></table>
<div style="display:flex;justify-content:flex-end;margin-top:20px"><h2>Total: {{ number_format($sale->total,2) }} JOD</h2></div><p>Payment method: {{ $sale->payment_method==='cash'?'Cash':'Card' }} | Cashier: {{ $sale->user->name }}</p></div>
@endsection
