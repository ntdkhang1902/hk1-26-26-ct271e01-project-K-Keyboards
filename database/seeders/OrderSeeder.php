<?php

namespace Database\Seeders;

use App\Models\KeyboardVariant;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Sinh don hang mau rai rac trong ~4 thang de trang thong ke co du lieu. */
class OrderSeeder extends Seeder
{
    public function run(OrderService $service): void
    {
        mt_srand(2026);
        $customers = User::where('role', User::ROLE_CUSTOMER)->get();
        $variantIds = KeyboardVariant::where('stock', '>', 3)->pluck('id')->all();

        for ($i = 0; $i < 70; $i++) {
            $user = $customers[mt_rand(0, $customers->count() - 1)];
            $lines = [];
            foreach ((array) array_rand(array_flip($variantIds), mt_rand(1, 2)) as $vid) {
                $lines[$vid] = mt_rand(1, 2);
            }

            $order = $service->place($user, $lines, [
                'recipient_name' => $user->name,
                'phone' => $user->phone ?? '0909000000',
                'address' => $user->address ?? 'Cần Thơ',
                'payment_method' => mt_rand(0, 1) ? 'cod' : 'bank_transfer',
            ]);

            $daysAgo = 120 - (int) round($i * 120 / 70);
            $createdAt = now()->subDays($daysAgo)->setTime(mt_rand(8, 21), mt_rand(0, 59));

            $roll = mt_rand(1, 100);
            if ($daysAgo <= 7) {
                $status = $roll <= 60 ? Order::STATUS_PENDING : Order::STATUS_SHIPPING;
            } elseif ($roll <= 8) {
                $status = Order::STATUS_CANCELLED;
            } elseif ($daysAgo <= 12 && $roll <= 50) {
                $status = Order::STATUS_SHIPPING;
            } else {
                $status = Order::STATUS_DELIVERED;
            }

            if ($status === Order::STATUS_CANCELLED) {
                $service->cancel($order);
            }

            DB::table('orders')->where('id', $order->id)->update([
                'status' => $status,
                'created_at' => $createdAt,
                'updated_at' => $createdAt->copy()->addDays(2),
                'delivered_at' => $status === Order::STATUS_DELIVERED ? $createdAt->copy()->addDays(2) : null,
                'cancelled_at' => $status === Order::STATUS_CANCELLED ? $createdAt->copy()->addHours(5) : null,
            ]);
            DB::table('inventory_logs')->where('order_id', $order->id)->update(['created_at' => $createdAt, 'updated_at' => $createdAt]);
        }
    }
}
