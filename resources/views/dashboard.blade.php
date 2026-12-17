@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="top"><div><h1>Dashboard</h1><small>{{ now()->format('Y-m-d') }}</small></div><a class="btn btn-primary" href="{{ route('pos') }}">New Sale</a></div>
<div class="cards">
 <div class="card"><small>Today's Sales</small><div class="metric">{{ number_format($salesToday,2) }} JOD</div></div>
 <div class="card"><small>Today's Invoices</small><div class="metric">{{ $ordersToday }}</div></div>
 <div class="card"><small>Low-stock Alerts</small><div class="metric low">{{ $lowStock->count() }}</div></div>
</div>
<div class="grid">
 <div class="card"><h3>Low-stock Alerts</h3>
 @forelse($lowStock as $product)<div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid #eee"><span>{{ $product->name }}</span><span class="low">{{ $product->stock_kg }} kg remaining</span></div>@empty<p>All stock levels are within the safe range.</p>@endforelse
 </div>
 <div class="card"><h3>Best-selling Products</h3>
 @foreach($topProducts as $row)<div class="bar-row"><span>{{ $row->product->name }}</span><div class="bar"><i style="width:{{ $topProducts->max('total_weight') ? min(100,$row->total_weight/$topProducts->max('total_weight')*100) : 0 }}%"></i></div><span>{{ number_format($row->total_weight,1) }} kg</span></div>@endforeach
 </div>
</div>
<div class="card" style="margin-top:16px"><h3>Recent Invoices</h3><table><thead><tr><th>Invoice #</th><th>Time</th><th>Payment</th><th>Total</th></tr></thead><tbody>@foreach($latestSales as $sale)<tr><td>#{{ $sale->id }}</td><td>{{ $sale->created_at->format('h:i A') }}</td><td>{{ $sale->payment_method==='cash'?'Cash':'Card' }}</td><td><strong>{{ number_format($sale->total,2) }} JOD</strong></td></tr>@endforeach</tbody></table></div>
@endsection
