<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function create()
    {
        $products = Product::where('stock_kg', '>', 0)->orderBy('name')->get();
        return view('pos', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'payment_method' => 'required|in:cash,card',
            'customer_name' => 'nullable|string|max:120',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.weight_kg' => 'required|numeric|min:0.001',
        ]);

        $sale = DB::transaction(function () use ($data) {
            $customerId = null;
            if (!empty($data['customer_name'])) {
                $customerId = Customer::firstOrCreate(['name' => $data['customer_name']])->id;
            }

            $total = 0;
            $calculatedItems = [];

            foreach ($data['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $weight = (float) $item['weight_kg'];
                if ($weight > (float) $product->stock_kg) {
                    throw ValidationException::withMessages([
                        'items' => "The requested quantity of {$product->name} exceeds the available stock.",
                    ]);
                }
                $subtotal = round($weight * (float) $product->price_per_kg, 2);
                $total += $subtotal;
                $calculatedItems[] = [
                    'product_id' => $product->id,
                    'weight_kg' => $weight,
                    'price_per_kg' => $product->price_per_kg,
                    'subtotal' => $subtotal,
                ];
                $product->decrement('stock_kg', $weight);
            }

            $sale = Sale::create([
                'customer_id' => $customerId,
                'user_id' => auth()->id(),
                'total' => round($total, 2),
                'payment_method' => $data['payment_method'],
            ]);
            foreach ($calculatedItems as $item) {
                $sale->items()->create($item);
            }
            return $sale;
        });

        return redirect()->route('sales.invoice', $sale)->with('success', 'Sale saved successfully.');
    }

    public function invoice(Sale $sale)
    {
        $sale->load(['items.product', 'user']);
        return view('invoice', compact('sale'));
    }
}
