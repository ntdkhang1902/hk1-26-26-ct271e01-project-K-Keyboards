<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q'));

        $orders = Order::with('user')
            ->withCount('items')
            ->when(isset(Order::STATUSES[$status]), fn ($w) => $w->where('status', $status))
            ->when($q, fn ($w) => $w->where(fn ($s) => $s->where('code', 'like', "%$q%")
                ->orWhere('recipient_name', 'like', "%$q%")
                ->orWhere('phone', 'like', "%$q%")))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $counts = Order::selectRaw('status, COUNT(*) as c')->groupBy('status')->pluck('c', 'status');

        return view('admin.orders.index', compact('orders', 'status', 'q', 'counts'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.variant.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order, OrderService $service)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([Order::STATUS_SHIPPING, Order::STATUS_DELIVERED])],
        ]);
        $service->advance($order, $data['status']);

        return back()->with('success', 'Đơn '.$order->code.' chuyển sang "'.$order->statusLabel().'".');
    }

    public function cancel(Request $request, Order $order, OrderService $service)
    {
        $service->cancel($order, $request->user());

        return back()->with('success', 'Đã hủy đơn '.$order->code.' và hoàn lại tồn kho.');
    }
}
