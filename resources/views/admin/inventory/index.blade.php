@extends('layouts.admin')

@section('title', 'Kho hàng')

@section('content')
<div class="row g-4">
    <div class="col-xl-4">
        <div class="kk-panel">
            <h6 class="fw-bold mb-3">Lập phiếu nhập / xuất kho</h6>
            <form method="POST" action="{{ route('admin.inventory.store') }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label class="form-label" for="keyboard_variant_id">Phiên bản</label>
                    <select class="form-select" id="keyboard_variant_id" name="keyboard_variant_id" required>
                        @foreach ($variants as $v)
                            <option value="{{ $v->id }}" data-cost="{{ $v->cost_price }}" @selected(old('keyboard_variant_id', $selected) == $v->id)>
                                {{ $v->product->name }} – {{ $v->color }} / {{ $v->layout }} / {{ $v->connection_type }} (tồn {{ $v->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="kk-toggle-group">
                    <input type="radio" class="btn-check" name="type" id="t-import" value="import" @checked(old('type', 'import') === 'import')>
                    <label for="t-import"><i class="bi bi-box-arrow-in-down"></i> Nhập kho</label>
                    <input type="radio" class="btn-check" name="type" id="t-export" value="export" @checked(old('type') === 'export')>
                    <label for="t-export"><i class="bi bi-box-arrow-up"></i> Xuất kho</label>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label" for="quantity">Số lượng</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" value="{{ old('quantity', 1) }}" min="1" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label" for="unit_cost">Giá nhập</label>
                        <input type="number" class="form-control" id="unit_cost" name="unit_cost" value="{{ old('unit_cost') }}" min="0" step="1000" placeholder="Giữ giá vốn">
                    </div>
                </div>
                <div>
                    <label class="form-label" for="note">Ghi chú</label>
                    <input class="form-control" id="note" name="note" value="{{ old('note') }}" maxlength="255" placeholder="VD: Nhập lô tháng 11">
                </div>
                <button class="btn btn-primary">Ghi phiếu</button>
            </form>
        </div>
    </div>
    <div class="col-xl-8">
        <form class="d-flex gap-2 mb-3" method="GET">
            <select name="type" class="form-select" style="max-width: 220px" onchange="this.form.submit()">
                <option value="">Mọi loại phiếu</option>
                @foreach ($types as $k => $l)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $l }}</option>@endforeach
            </select>
            @if ($selected)
                <a href="{{ route('admin.inventory.index') }}" class="btn btn-light-soft">Bỏ lọc phiên bản</a>
                <input type="hidden" name="variant" value="{{ $selected }}">
            @endif
        </form>
        <div class="kk-table">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Thời gian</th><th>Phiên bản</th><th>Loại</th><th class="text-end">SL</th><th class="text-end">Tồn sau</th><th>Ghi chú</th></tr></thead>
                    <tbody>
                        @forelse ($logs as $log)
                            <tr>
                                <td class="small text-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                                <td class="small"><div class="fw-semibold">{{ $log->variant->product->name }}</div><span class="text-muted">{{ $log->variant->sku }}</span></td>
                                <td><span class="badge {{ $log->quantity > 0 ? 'text-bg-success' : 'text-bg-warning' }}">{{ $log->typeLabel() }}</span></td>
                                <td class="text-end fw-bold {{ $log->quantity > 0 ? 'text-success' : 'text-danger' }}">{{ $log->quantity > 0 ? '+' : '' }}{{ $log->quantity }}</td>
                                <td class="text-end">{{ $log->stock_after }}</td>
                                <td class="small">
                                    {{ $log->note }}
                                    @if ($log->order)<a href="{{ route('admin.orders.show', $log->order) }}">{{ $log->order->code }}</a>@endif
                                    @if ($log->user)<div class="text-muted">bởi {{ $log->user->name }}</div>@endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Chưa có phiếu kho.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
