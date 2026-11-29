<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    /** Nhan hien thi cho cac thong so ky thuat. */
    public const SPEC_LABELS = [
        'case_material' => 'Chất liệu vỏ',
        'switch' => 'Switch',
        'keycap' => 'Keycap',
        'battery' => 'Pin',
        'led' => 'LED',
        'connection_standard' => 'Chuẩn kết nối',
        'hotswap' => 'Hotswap',
        'mount' => 'Kiểu mount',
        'weight' => 'Trọng lượng',
    ];

    protected $fillable = [
        'brand_id', 'category_id', 'name', 'code', 'slug', 'short_description',
        'description', 'specs', 'image', 'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'specs' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function variants(): HasMany
    {
        return $this->hasMany(KeyboardVariant::class);
    }

    public function activeVariants(): HasMany
    {
        return $this->variants()->where('is_active', true)->orderBy('id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Phien ban dai dien (re nhat) - nen eager load activeVariants. */
    public function primaryVariant(): ?KeyboardVariant
    {
        return $this->activeVariants->sortBy(fn ($v) => $v->price)->first();
    }

    public function minPrice(): ?int
    {
        return $this->primaryVariant()?->price;
    }

    public function totalStock(): int
    {
        return (int) $this->activeVariants->sum('stock');
    }

    public function imageUrl(): string
    {
        if ($this->image) {
            return Storage::url($this->image);
        }

        $variant = $this->primaryVariant() ?? $this->variants()->first();

        return $variant ? $variant->imageUrl() : asset('images/placeholder.svg');
    }
}
