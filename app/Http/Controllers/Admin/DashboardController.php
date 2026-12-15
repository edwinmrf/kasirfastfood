<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();
        $menuCount = Menu::count();
        $availableMenuCount = Menu::where('is_available', true)->count();
        $activeCashierCount = User::where('role', 'kasir')
            ->where('status', 'active')
            ->where('is_active', true)
            ->count();
        $pendingCashierCount = User::where('role', 'kasir')
            ->where('status', 'pending')
            ->count();
        $todayOrders = Order::whereDate('created_at', $today);
        $todayOrderCount = (clone $todayOrders)->count();
        $todaySales = (clone $todayOrders)->sum('total_price');
        $recentOrders = Order::with('cashier:id,name')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'menuCount',
            'availableMenuCount',
            'activeCashierCount',
            'pendingCashierCount',
            'todayOrderCount',
            'todaySales',
            'recentOrders'
        ));
    }
}
