@extends('layouts.app')
@section('title','Point of Sale')
@section('content')
<div class="top"><h1>Point of Sale</h1></div>
<form id="saleForm" method="POST" action="{{ route('sales.store') }}">@csrf
<div class="grid" style="grid-template-columns:1.5fr .8fr">
<div class="card"><h3>Select Products</h3><div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px">
@foreach($products as $product)<button type="button" class="btn btn-light product-btn" data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-price="{{ $product->price_per_kg }}" style="text-align:left;height:82px"><strong>{{ $product->name }}</strong><br><small>{{ number_format($product->price_per_kg,2) }} JOD / kg</small></button>@endforeach
</div></div>
<div class="card"><h3>Sale Details</h3><div class="field"><label>Customer Name (optional)</label><input name="customer_name"></div><div class="field" style="margin-top:10px"><label>Payment Method</label><select name="payment_method"><option value="cash">Cash</option><option value="card">Card</option></select></div><div id="items" style="margin-top:12px"></div><h2 style="margin-top:20px">Total: <span id="total">0.00</span> JOD</h2><button class="btn btn-primary" type="submit" style="width:100%">Complete Sale and Print Invoice</button></div>
</div></form>
<script>
let selected=[];
function render(){
 let items=document.getElementById('items'); items.innerHTML=''; let total=0;
 selected.forEach((item,index)=>{
  let subtotal=item.weight*item.price; total+=subtotal;
  items.insertAdjacentHTML('beforeend',`<div style="border-bottom:1px solid #eee;padding:8px 0"><strong>${item.name}</strong><div style="display:flex;gap:6px;margin-top:6px"><input type="hidden" name="items[${index}][product_id]" value="${item.id}"><input type="number" step="0.001" min="0.001" name="items[${index}][weight_kg]" value="${item.weight}" onchange="updateWeight(${index},this.value)" style="width:100px;padding:7px"><span>kg × ${item.price.toFixed(2)}</span><strong>${subtotal.toFixed(2)} JOD</strong><button type="button" onclick="removeItem(${index})" class="btn danger">×</button></div></div>`);
 });
 document.getElementById('total').textContent=total.toFixed(2);
}
function updateWeight(index,value){selected[index].weight=parseFloat(value)||0;render()}
function removeItem(index){selected.splice(index,1);render()}
document.querySelectorAll('.product-btn').forEach(btn=>btn.addEventListener('click',()=>{
 let id=btn.dataset.id, existing=selected.find(x=>x.id===id);
 if(existing){existing.weight+=1}else{selected.push({id,name:btn.dataset.name,price:parseFloat(btn.dataset.price),weight:1})}
 render();
}));
render();
</script>
@endsection
