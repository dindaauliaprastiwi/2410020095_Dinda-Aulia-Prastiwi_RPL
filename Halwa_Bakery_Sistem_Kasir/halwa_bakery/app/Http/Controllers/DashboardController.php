<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        $todaySales = Sale::whereDate('created_at', today())->sum('total');
        $todayTransactions = Sale::whereDate('created_at', today())->count();
        $productCount = Product::count();
        $lowStock = Product::where('stock', '<=', 5)->orderBy('stock')->take(8)->get();
        $recentSales = Sale::with('user')->latest()->take(8)->get();

        return view('dashboard', compact('todaySales', 'todayTransactions', 'productCount', 'lowStock', 'recentSales'));
    }
}
