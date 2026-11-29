<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class KeyboardVariant extends Model
{
    public const LAYOUTS = ['60%', '65%', '68%', '75%', 'TKL', 'Fullsize'];

    public const CONNECTIONS = ['1 Mode', '3 Mode'];

    protected $fillable = [
        'product_id', 'sku', 'color', 'color_hex', 'keycap_hex', 'layout', 'connection_type',
        'price', 'cost_price', 'stock', 'specs', 'image', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'specs' => 'array',
            'is_active' => 'boolean',
            'price' => 'integer',
            'cost_price' => 'integer',
            'stock' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function inventoryLogs(): HasMany
    {
        return $this->hasMany(InventoryLog::class);
    }

    public function label(): string
    {
        return "{$this->color} / {$this->layout} / {$this->connection_type}";
    }

    /** Thong so da gop: thong so chung cua san pham + thong so rieng cua phien ban. */
    public function mergedSpecs(): array
    {
        $own = array_filter($this->specs ?? [], fn ($v) => $v !== null && $v !== '');
        $specs = array_merge($this->product->specs ?? [], $own);

        if (! isset($own['connection_standard'])) {
            $specs['connection_standard'] = $this->connection_type === '3 Mode'
                ? 'USB-C, Bluetooth 5.1, Wireless 2.4GHz'
                : 'USB-C có dây';
        }
        if ($this->connection_type === '1 Mode' && ! isset($own['battery'])) {
            $specs['battery'] = 'Không có (dùng dây)';
        }

        return $specs;
    }

    public function imageUrl(): string
    {
        if ($this->image) {
            return Storage::url($this->image);
        }

        return route('art.variant', $this->id).'?v='.substr(md5($this->color_hex.$this->keycap_hex.$this->layout), 0, 8);
    }
}
