<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function show(Request $request)
    {
        $items = $this->cart->items();
        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng đang trống.');
        }
        if ($items->contains(fn ($i) => $i['error'])) {
            return redirect()->route('cart.index')->with('error', 'Vui lòng điều chỉnh các sản phẩm vượt tồn kho trước khi đặt hàng.');
        }

        $subtotal = $this->cart->subtotal($items);

        return view('checkout.show', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => CartService::shippingFee($subtotal),
            'user' => $request->user(),
            'paymentMethods' => Order::PAYMENT_METHODS,
        ]);
    }

    public function store(CheckoutRequest $request, OrderService $orders)
    {
        $data = $request->validated();

        // Chi gui [variant_id => so luong]; gia va ton kho duoc kiem tra lai trong transaction
        $order = $orders->place($request->user(), $this->cart->raw(), $data);

        $this->cart->clear();
        if ($request->boolean('save_address')) {
            $request->user()->update(['phone' => $data['phone'], 'address' => $data['address']]);
        }

        return redirect()->route('orders.show', $order)->with('success', 'Đặt hàng thành công! Mã đơn của bạn là '.$order->code.'.');
    }
}
