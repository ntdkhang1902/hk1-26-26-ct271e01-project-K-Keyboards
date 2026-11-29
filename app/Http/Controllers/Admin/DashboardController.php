<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KeyboardVariant;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $deliveredThisMonth = Order::where('status', Order::STATUS_DELIVERED)
            ->where('delivered_at', '>=', now()->startOfMonth());

        $chart = collect(range(13, 0))->mapWithKeys(fn ($d) => [now()->subDays($d)->format('d/m') => 0])->all();
        Order::where('status', '!=', Order::STATUS_CANCELLED)
            ->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->get(['total', 'created_at'])
            ->each(function ($o) use (&$chart) {
                $chart[$o->created_at->format('d/m')] += $o->total;
            });

        return view('admin.dashboard', [
            'stats' => [
                'revenue_month' => (clone $deliveredThisMonth)->sum('total'),
                'orders_pending' => Order::where('status', Order::STATUS_PENDING)->count(),
                'orders_shipping' => Order::where('status', Order::STATUS_SHIPPING)->count(),
                'orders_today' => Order::whereDate('created_at', today())->count(),
                'products' => Product::where('is_active', true)->count(),
                'customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
                'low_stock' => KeyboardVariant::where('is_active', true)->where('stock', '<=', 5)->count(),
            ],
            'chart' => $chart,
            'latestOrders' => Order::with('user')->latest('id')->take(8)->get(),
            'lowStock' => KeyboardVariant::with('product')->where('is_active', true)->orderBy('stock')->take(6)->get(),
        ]);
    }
}
