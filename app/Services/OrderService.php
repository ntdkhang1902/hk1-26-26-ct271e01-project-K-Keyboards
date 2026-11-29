<?php

namespace App\Services;

use App\Models\InventoryLog;
use App\Models\KeyboardVariant;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Dat hang nguyen tu: tao orders + order_items + tru ton kho trong MOT transaction.
     * Khoa dong (lockForUpdate) cac phien ban de tranh ban vuot ton khi nhieu nguoi dat cung luc.
     * Gia luon lay tu CSDL va chot cung vao order_items.unit_price.
     *
     * @param  array<int, int>  $lines  [variant_id => quantity]
     * @param  array{recipient_name: string, phone: string, address: string, note?: ?string, payment_method: string}  $info
     */
    public function place(User $user, array $lines, array $info): Order
    {
        if (! $lines) {
            throw ValidationException::withMessages(['cart' => 'Giỏ hàng đang trống.']);
        }

        return DB::transaction(function () use ($user, $lines, $info) {
            $variants = KeyboardVariant::with('product')
                ->whereIn('id', array_keys($lines))
                ->orderBy('id') // khoa theo thu tu co dinh de tranh deadlock
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $errors = [];
            $subtotal = 0;
            foreach ($lines as $variantId => $qty) {
                $v = $variants->get($variantId);
                if (! $v || ! $v->is_active || ! $v->product->is_active) {
                    $errors[] = 'Một sản phẩm trong giỏ đã ngừng kinh doanh.';
                } elseif ($qty < 1 || $qty > $v->stock) {
                    $errors[] = "{$v->product->name} ({$v->label()}) chỉ còn {$v->stock} sản phẩm.";
                } else {
                    $subtotal += $v->price * $qty;
                }
            }
            if ($errors) {
                throw ValidationException::withMessages(['cart' => $errors]);
            }

            $shipping = CartService::shippingFee($subtotal);
            $order = Order::create([
                'code' => $this->generateCode(),
                'user_id' => $user->id,
                'recipient_name' => $info['recipient_name'],
                'phone' => $info['phone'],
                'address' => $info['address'],
                'note' => $info['note'] ?? null,
                'payment_method' => $info['payment_method'],
                'status' => Order::STATUS_PENDING,
                'subtotal' => $subtotal,
                'shipping_fee' => $shipping,
                'total' => $subtotal + $shipping,
            ]);

            foreach ($lines as $variantId => $qty) {
                $v = $variants[$variantId];
                $price = $v->price;

                $order->items()->create([
                    'keyboard_variant_id' => $v->id,
                    'product_name' => $v->product->name,
                    'variant_label' => $v->label(),
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'unit_cost' => $v->cost_price,
                    'line_total' => $price * $qty,
                ]);

                $v->decrement('stock', $qty);
                InventoryLog::create([
                    'keyboard_variant_id' => $v->id,
                    'user_id' => $user->id,
                    'order_id' => $order->id,
                    'type' => 'order',
                    'quantity' => -$qty,
                    'stock_after' => $v->stock,
                    'unit_cost' => $v->cost_price,
                    'note' => 'Bán theo đơn '.$order->code,
                ]);
            }

            return $order;
        });
    }

    /** Huy don va hoan lai ton kho trong transaction. */
    public function cancel(Order $order, ?User $by = null): Order
    {
        return DB::transaction(function () use ($order, $by) {
            $order = Order::whereKey($order->id)->lockForUpdate()->firstOrFail();
            if (! $order->canBeCancelled()) {
                throw ValidationException::withMessages(['status' => 'Không thể hủy đơn ở trạng thái "'.$order->statusLabel().'".']);
            }

            $items = $order->items()->get();
            $variants = KeyboardVariant::whereIn('id', $items->pluck('keyboard_variant_id'))
                ->orderBy('id')->lockForUpdate()->get()->keyBy('id');

            foreach ($items as $item) {
                $v = $variants[$item->keyboard_variant_id];
                $v->increment('stock', $item->quantity);
                InventoryLog::create([
                    'keyboard_variant_id' => $v->id,
                    'user_id' => $by?->id,
                    'order_id' => $order->id,
                    'type' => 'cancel',
                    'quantity' => $item->quantity,
                    'stock_after' => $v->stock,
                    'unit_cost' => $item->unit_cost,
                    'note' => 'Hoàn kho do hủy đơn '.$order->code,
                ]);
            }

            $order->update(['status' => Order::STATUS_CANCELLED, 'cancelled_at' => now()]);

            return $order;
        });
    }

    /** Chuyen sang trang thai ke tiep: Cho duyet -> Dang giao -> Da giao. */
    public function advance(Order $order, string $status): Order
    {
        if ($order->nextStatus() !== $status) {
            throw ValidationException::withMessages([
                'status' => 'Không thể chuyển từ "'.$order->statusLabel().'" sang "'.(Order::STATUSES[$status] ?? $status).'".',
            ]);
        }

        $order->update([
            'status' => $status,
            'delivered_at' => $status === Order::STATUS_DELIVERED ? now() : $order->delivered_at,
        ]);

        return $order;
    }

    private function generateCode(): string
    {
        do {
            $code = 'TD'.now()->format('ymd').strtoupper(Str::random(4));
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
