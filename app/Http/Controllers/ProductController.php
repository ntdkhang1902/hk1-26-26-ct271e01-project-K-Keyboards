<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\KeyboardVariant;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public const SORTS = [
        'newest' => 'Mới nhất',
        'price_asc' => 'Giá tăng dần',
        'price_desc' => 'Giá giảm dần',
        'name' => 'Tên A → Z',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'array'],
            'brand.*' => ['string', 'max:120'],
            'category' => ['nullable', 'string', 'max:120'],
            'layout' => ['nullable', 'array'],
            'layout.*' => ['string', 'in:'.implode(',', KeyboardVariant::LAYOUTS)],
            'price_min' => ['nullable', 'integer', 'min:0'],
            'price_max' => ['nullable', 'integer', 'min:0'],
            'in_stock' => ['nullable', 'boolean'],
            'sort' => ['nullable', 'in:'.implode(',', array_keys(self::SORTS))],
        ]);

        $query = Product::active()
            ->with(['brand', 'activeVariants'])
            ->whereHas('activeVariants')
            ->addSelect(['min_price' => KeyboardVariant::selectRaw("MIN(price)")
                ->whereColumn('product_id', 'products.id')
                ->where('is_active', true)]);

        if ($q = trim($filters['q'] ?? '')) {
            $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%"));
        }
        if (! empty($filters['brand'])) {
            $query->whereHas('brand', fn ($b) => $b->whereIn('slug', $filters['brand']));
        }
        if (! empty($filters['category'])) {
            $query->whereHas('category', fn ($c) => $c->where('slug', $filters['category']));
        }

        // Cac dieu kien tren phien ban phai cung thoa man tren MOT phien ban
        $min = $filters['price_min'] ?? null;
        $max = $filters['price_max'] ?? null;
        $layouts = $filters['layout'] ?? [];
        $inStock = ! empty($filters['in_stock']);
        if ($min !== null || $max !== null || $layouts || $inStock) {
            $query->whereHas('activeVariants', function ($v) use ($min, $max, $layouts, $inStock) {
                if ($min !== null) {
                    $v->where('price', '>=', $min);
                }
                if ($max !== null) {
                    $v->where('price', '<=', $max);
                }
                if ($layouts) {
                    $v->whereIn('layout', $layouts);
                }
                if ($inStock) {
                    $v->where('stock', '>', 0);
                }
            });
        }

        match ($filters['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('min_price'),
            'price_desc' => $query->orderByDesc('min_price'),
            'name' => $query->orderBy('name'),
            default => $query->latest('id'),
        };

        return view('products.index', [
            'products' => $query->paginate(12)->withQueryString(),
            'filters' => $filters,
            'brands' => Brand::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'layouts' => KeyboardVariant::LAYOUTS,
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Request $request, Product $product)
    {
        abort_unless($product->is_active || $request->user()?->isAdmin(), 404);

        $product->load(['brand', 'category', 'activeVariants']);

        $variants = $product->activeVariants->map(fn (KeyboardVariant $v) => [
            'id' => $v->id,
            'sku' => $v->sku,
            'color' => $v->color,
            'color_hex' => $v->color_hex,
            'layout' => $v->layout,
            'connection' => $v->connection_type,
            'price' => $v->price,
            'stock' => $v->stock,
            'image' => $product->image && ! $v->image ? $product->imageUrl() : $v->imageUrl(),
            'specs' => collect(Product::SPEC_LABELS)
                ->map(fn ($label, $key) => ['label' => $label, 'value' => $v->mergedSpecs()[$key] ?? null])
                ->filter(fn ($s) => $s['value'])
                ->values(),
        ])->values();

        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->whereHas('activeVariants')
            ->with(['brand', 'activeVariants'])
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'variants', 'related'));
    }
}
