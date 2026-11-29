<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartRequest;
use App\Models\KeyboardVariant;
use App\Services\CartService;

class CartController extends Controller
{
    public function __construct(private CartService $cart) {}

    public function index()
    {
        $items = $this->cart->items();
        $subtotal = $this->cart->subtotal($items);

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => CartService::shippingFee($subtotal),
            'hasErrors' => $items->contains(fn ($i) => $i['error']),
        ]);
    }

    public function store(CartRequest $request)
    {
        $variant = KeyboardVariant::with('product')->findOrFail($request->integer('variant_id'));
        $result = $this->cart->add($variant, $request->integer('quantity'));

        if ($request->input('buy_now') && $result['ok']) {
            return redirect()->route('checkout.show');
        }

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function update(CartRequest $request, KeyboardVariant $variant)
    {
        $result = $this->cart->update($variant, $request->integer('quantity'));

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function destroy(KeyboardVariant $variant)
    {
        $this->cart->remove($variant->id);

        return back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
    }
}
