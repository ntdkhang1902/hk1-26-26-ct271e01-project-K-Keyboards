<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VariantRequest;
use App\Models\InventoryLog;
use App\Models\KeyboardVariant;
use App\Models\Product;
use App\Support\Uploads;
use Illuminate\Support\Facades\DB;

class VariantController extends Controller
{
    public function store(VariantRequest $request, Product $product)
    {
        DB::transaction(function () use ($request, $product) {
            $data = $request->safe()->except('image');
            $data['specs'] = array_filter($data['specs'] ?? []);
            if ($request->hasFile('image')) {
                $data['image'] = Uploads::storeProductImage($request->file('image'), 'variants');
            }

            $variant = $product->variants()->create($data);

            if ($variant->stock > 0) {
                InventoryLog::create([
                    'keyboard_variant_id' => $variant->id,
                    'user_id' => $request->user()->id,
                    'type' => 'import',
                    'quantity' => $variant->stock,
                    'stock_after' => $variant->stock,
                    'unit_cost' => $variant->cost_price,
                    'note' => 'Tồn kho khởi tạo khi tạo phiên bản',
                ]);
            }
        });

        return back()->with('success', 'Đã thêm phiên bản mới.');
    }

    public function update(VariantRequest $request, KeyboardVariant $variant)
    {
        $data = $request->safe()->except('image');
        $data['specs'] = array_filter($data['specs'] ?? []);
        if ($request->hasFile('image')) {
            Uploads::delete($variant->image);
            $data['image'] = Uploads::storeProductImage($request->file('image'), 'variants');
        }

        $variant->update($data);

        return back()->with('success', 'Đã cập nhật phiên bản '.$variant->sku.'.');
    }
}
