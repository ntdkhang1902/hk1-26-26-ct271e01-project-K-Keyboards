<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InventoryRequest;
use App\Models\InventoryLog;
use App\Models\KeyboardVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $logs = InventoryLog::with(['variant.product', 'user', 'order'])
            ->when($request->query('type'), fn ($w, $t) => $w->where('type', $t))
            ->when($request->query('variant'), fn ($w, $v) => $w->where('keyboard_variant_id', $v))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $variants = KeyboardVariant::with('product:id,name')
            ->orderBy('product_id')->orderBy('id')
            ->get(['id', 'product_id', 'sku', 'color', 'layout', 'connection_type', 'stock', 'cost_price']);

        return view('admin.inventory.index', [
            'logs' => $logs,
            'variants' => $variants,
            'types' => InventoryLog::TYPES,
            'selected' => $request->query('variant'),
        ]);
    }

    public function store(InventoryRequest $request)
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request) {
            $variant = KeyboardVariant::whereKey($data['keyboard_variant_id'])->lockForUpdate()->firstOrFail();
            $qty = (int) $data['quantity'];

            if ($data['type'] === 'export' && $qty > $variant->stock) {
                throw ValidationException::withMessages(['quantity' => "Không thể xuất {$qty}, tồn kho hiện tại chỉ còn {$variant->stock}."]);
            }

            $data['type'] === 'import' ? $variant->increment('stock', $qty) : $variant->decrement('stock', $qty);

            // Cap nhat gia von khi nhap hang voi gia moi
            if ($data['type'] === 'import' && ! empty($data['unit_cost'])) {
                $variant->update(['cost_price' => $data['unit_cost']]);
            }

            InventoryLog::create([
                'keyboard_variant_id' => $variant->id,
                'user_id' => $request->user()->id,
                'type' => $data['type'],
                'quantity' => $data['type'] === 'import' ? $qty : -$qty,
                'stock_after' => $variant->stock,
                'unit_cost' => $data['unit_cost'] ?? $variant->cost_price,
                'note' => $data['note'] ?? null,
            ]);
        });

        return back()->with('success', 'Đã ghi phiếu '.InventoryLog::TYPES[$data['type']].'.');
    }
}
