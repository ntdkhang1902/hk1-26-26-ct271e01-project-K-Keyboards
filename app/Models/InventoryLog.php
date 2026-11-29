<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryLog extends Model
{
    public const TYPES = [
        'import' => 'Nhập kho',
        'export' => 'Xuất kho',
        'order' => 'Bán hàng',
        'cancel' => 'Hoàn kho (hủy đơn)',
    ];

    protected $fillable = [
        'keyboard_variant_id', 'user_id', 'order_id', 'type', 'quantity', 'stock_after', 'unit_cost', 'note',
    ];

    public function variant(): BelongsTo
    {
        return $this->belongsTo(KeyboardVariant::class, 'keyboard_variant_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
