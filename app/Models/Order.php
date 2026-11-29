<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_SHIPPING = 'shipping';

    public const STATUS_DELIVERED = 'delivered';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUSES = [
        self::STATUS_PENDING => 'Chờ duyệt',
        self::STATUS_SHIPPING => 'Đang giao',
        self::STATUS_DELIVERED => 'Đã giao',
        self::STATUS_CANCELLED => 'Đã hủy',
    ];

    public const STATUS_COLORS = [
        self::STATUS_PENDING => 'warning',
        self::STATUS_SHIPPING => 'info',
        self::STATUS_DELIVERED => 'success',
        self::STATUS_CANCELLED => 'secondary',
    ];

    /** Trang thai ke tiep hop le: Cho duyet -> Dang giao -> Da giao. */
    public const NEXT_STATUS = [
        self::STATUS_PENDING => self::STATUS_SHIPPING,
        self::STATUS_SHIPPING => self::STATUS_DELIVERED,
    ];

    public const PAYMENT_METHODS = [
        'cod' => 'Thanh toán khi nhận hàng (COD)',
        'bank_transfer' => 'Chuyển khoản ngân hàng',
    ];

    protected $fillable = [
        'code', 'user_id', 'recipient_name', 'phone', 'address', 'note', 'payment_method',
        'status', 'subtotal', 'shipping_fee', 'total', 'delivered_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'subtotal' => 'integer',
            'shipping_fee' => 'integer',
            'total' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function statusColor(): string
    {
        return self::STATUS_COLORS[$this->status] ?? 'secondary';
    }

    public function paymentLabel(): string
    {
        return self::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method;
    }

    public function nextStatus(): ?string
    {
        return self::NEXT_STATUS[$this->status] ?? null;
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [self::STATUS_PENDING, self::STATUS_SHIPPING], true);
    }
}
