@extends('layouts.app')
@section('title','لوحة التحكم')
@section('content')
<div class="top"><div><h1>لوحة التحكم</h1><small>{{ now()->format('Y-m-d') }}</small></div><a class="btn btn-primary" href="{{ route('pos') }}">فاتورة جديدة</a></div>
<div class="cards">
 <div class="card"><small>مبيعات اليوم</small><div class="metric">{{ number_format($salesToday,2) }} د.أ</div></div>
 <div class="card"><small>عدد الفواتير اليوم</small><div class="metric">{{ $ordersToday }}</div></div>
 <div class="card"><small>تنبيهات المخزون</small><div class="metric low">{{ $lowStock->count() }}</div></div>
</div>
<div class="grid">
 <div class="card"><h3>تنبيهات نقص المخزون</h3>
 @forelse($lowStock as $product)<div style="display:flex;justify-content:space-between;padding:9px 0;border-bottom:1px solid #eee"><span>{{ $product->name }}</span><span class="low">{{ $product->stock_kg }} كغ متبقي</span></div>@empty<p>جميع الكميات ضمن الحد الآمن.</p>@endforelse
 </div>
 <div class="card"><h3>الأكثر مبيعاً</h3>
 @foreach($topProducts as $row)<div class="bar-row"><span>{{ $row->product->name }}</span><div class="bar"><i style="width:{{ $topProducts->max('total_weight') ? min(100,$row->total_weight/$topProducts->max('total_weight')*100) : 0 }}%"></i></div><span>{{ number_format($row->total_weight,1) }} كغ</span></div>@endforeach
 </div>
</div>
<div class="card" style="margin-top:16px"><h3>آخر الفواتير</h3><table><thead><tr><th>رقم الفاتورة</th><th>الوقت</th><th>المدفوع</th><th>المجموع</th></tr></thead><tbody>@foreach($latestSales as $sale)<tr><td>#{{ $sale->id }}</td><td>{{ $sale->created_at->format('h:i A') }}</td><td>{{ $sale->payment_method==='cash'?'نقداً':'بطاقة' }}</td><td><strong>{{ number_format($sale->total,2) }} د.أ</strong></td></tr>@endforeach</tbody></table></div>
@endsection
