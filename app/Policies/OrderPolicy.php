<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/** Chong IDOR: khach hang chi duoc xem / huy don cua chinh minh. */
class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }

    public function cancel(User $user, Order $order): bool
    {
        return $order->user_id === $user->id && $order->status === Order::STATUS_PENDING;
    }
}
