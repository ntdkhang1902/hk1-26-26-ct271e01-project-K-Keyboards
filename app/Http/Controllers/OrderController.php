<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()
            ->withCount('items')
            ->latest('id')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order); // OrderPolicy chong IDOR
        $order->load('items.variant.product');

        return view('orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order, OrderService $service)
    {
        $this->authorize('cancel', $order);
        $service->cancel($order, $request->user());

        return back()->with('success', 'Đã hủy đơn hàng '.$order->code.'.');
    }
}
