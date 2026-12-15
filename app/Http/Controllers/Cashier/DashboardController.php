<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $cashier = $request->user();
        $todayOrders = Order::whereBelongsTo($cashier, 'cashier')
            ->whereDate('created_at', now()->toDateString());
        $todayOrderCount = (clone $todayOrders)->count();
        $todaySales = (clone $todayOrders)->sum('total_price');
        $recentOrders = Order::whereBelongsTo($cashier, 'cashier')
            ->latest()
            ->limit(5)
            ->get();

        return view('kasir.dashboard', compact(
            'todayOrderCount',
            'todaySales',
            'recentOrders'
        ));
    }
}
