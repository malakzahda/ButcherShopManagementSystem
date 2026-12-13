<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        $salesToday = Sale::whereDate('created_at', $today)->sum('total');
        $ordersToday = Sale::whereDate('created_at', $today)->count();
        $lowStock = Product::whereColumn('stock_kg', '<=', 'minimum_stock_kg')->get();

        $topProducts = SaleItem::query()
            ->select('product_id', DB::raw('SUM(weight_kg) as total_weight'), DB::raw('SUM(subtotal) as total_sales'))
            ->whereHas('product')
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sales')
            ->limit(5)
            ->get();

        $latestSales = Sale::with('items.product')->latest()->limit(8)->get();

        return view('dashboard', compact(
            'salesToday', 'ordersToday', 'lowStock', 'topProducts', 'latestSales'
        ));
    }
}
