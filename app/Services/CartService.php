<?php

namespace App\Services;

use App\Models\KeyboardVariant;
use Illuminate\Support\Collection;

/**
 * Gio hang luu trong Session dang [variant_id => so_luong].
 * Gia va ton kho luon doc lai tu CSDL, khong tin du lieu tu client.
 */
class CartService
{
    private const KEY = 'cart';

    public function raw(): array
    {
        return session(self::KEY, []);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    /** @return array{ok: bool, message: string} */
    public function add(KeyboardVariant $variant, int $qty): array
    {
        $cart = $this->raw();
        $newQty = ($cart[$variant->id] ?? 0) + $qty;

        if (! $variant->is_active || ! $variant->product?->is_active) {
            return ['ok' => false, 'message' => 'Phiên bản này hiện không còn kinh doanh.'];
        }
        if ($newQty > $variant->stock) {
            return ['ok' => false, 'message' => "Chỉ còn {$variant->stock} sản phẩm trong kho (giỏ đã có ".($cart[$variant->id] ?? 0).').'];
        }

        $cart[$variant->id] = $newQty;
        session([self::KEY => $cart]);

        return ['ok' => true, 'message' => 'Đã thêm '.$variant->product->name.' vào giỏ hàng.'];
    }

    /** @return array{ok: bool, message: string} */
    public function update(KeyboardVariant $variant, int $qty): array
    {
        $cart = $this->raw();
        if (! isset($cart[$variant->id])) {
            return ['ok' => false, 'message' => 'Sản phẩm không có trong giỏ.'];
        }
        if ($qty > $variant->stock) {
            return ['ok' => false, 'message' => "Chỉ còn {$variant->stock} sản phẩm trong kho."];
        }

        $cart[$variant->id] = $qty;
        session([self::KEY => $cart]);

        return ['ok' => true, 'message' => 'Đã cập nhật số lượng.'];
    }

    public function remove(int $variantId): void
    {
        $cart = $this->raw();
        unset($cart[$variantId]);
        session([self::KEY => $cart]);
    }

    public function clear(): void
    {
        session()->forget(self::KEY);
    }

    /**
     * Dong gio hang day du thong tin, kem canh bao vuot ton kho.
     *
     * @return Collection<int, array{variant: KeyboardVariant, quantity: int, unit_price: int, line_total: int, error: ?string}>
     */
    public function items(): Collection
    {
        $cart = $this->raw();
        if (! $cart) {
            return collect();
        }

        $variants = KeyboardVariant::with('product.brand')->whereIn('id', array_keys($cart))->get()->keyBy('id');

        // Bo cac phien ban da bi xoa khoi CSDL
        $missing = array_diff(array_keys($cart), $variants->keys()->all());
        if ($missing) {
            session([self::KEY => array_diff_key($cart, array_flip($missing))]);
        }

        return $variants->map(function (KeyboardVariant $v) use ($cart) {
            $qty = $cart[$v->id];
            $error = null;
            if (! $v->is_active || ! $v->product->is_active) {
                $error = 'Sản phẩm đã ngừng kinh doanh.';
            } elseif ($v->stock === 0) {
                $error = 'Đã hết hàng.';
            } elseif ($qty > $v->stock) {
                $error = "Chỉ còn {$v->stock} sản phẩm.";
            }

            return [
                'variant' => $v,
                'quantity' => $qty,
                'unit_price' => $v->price,
                'line_total' => $v->price * $qty,
                'error' => $error,
            ];
        })->values();
    }

    public function subtotal(?Collection $items = null): int
    {
        return ($items ?? $this->items())->sum('line_total');
    }

    public static function shippingFee(int $subtotal): int
    {
        return $subtotal >= 1000000 || $subtotal === 0 ? 0 : 30000;
    }
}
