@extends('layouts.admin')

@section('title', 'Đơn hàng '.$order->code)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-light-soft btn-sm"><i class="bi bi-arrow-left"></i> Danh sách đơn</a>
    <div class="d-flex gap-2">
        @if ($next = $order->nextStatus())
            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                @csrf @method('PATCH')
                <input type="hidden" name="status" value="{{ $next }}">
                <button class="btn btn-primary"><i class="bi {{ $next === 'shipping' ? 'bi-truck' : 'bi-house-check' }}"></i> Chuyển sang “{{ \App\Models\Order::STATUSES[$next] }}”</button>
            </form>
        @endif
        @if ($order->canBeCancelled())
            <form method="POST" action="{{ route('admin.orders.cancel', $order) }}" data-confirm="Hủy đơn {{ $order->code }} và hoàn lại tồn kho?">
                @csrf
                <button class="btn btn-outline-danger"><i class="bi bi-x-circle"></i> Hủy đơn</button>
            </form>
        @endif
    </div>
</div>

<div class="kk-panel mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div><span class="text-muted small">Trạng thái hiện tại</span><br><span class="badge fs-6 text-bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span></div>
        <div class="text-end small text-muted">Đặt lúc {{ $order->created_at->format('H:i d/m/Y') }}@if ($order->delivered_at)<br>Giao lúc {{ $order->delivered_at->format('H:i d/m/Y') }}@endif</div>
    </div>
    @include('orders._steps')
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="kk-table">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Sản phẩm</th><th>Đơn giá (chốt)</th><th>SL</th><th>Giá vốn</th><th class="text-end">Thành tiền</th></tr></thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="kk-thumb-sm"><img src="{{ $item->variant->imageUrl() }}" alt=""></div>
                                        <div><div class="fw-semibold">{{ $item->product_name }}</div><div class="small text-muted">{{ $item->variant_label }} · {{ $item->variant->sku }}</div></div>
                                    </div>
                                </td>
                                <td>{{ vnd($item->unit_price) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td class="small text-muted">{{ vnd($item->unit_cost) }}</td>
                                <td class="text-end fw-semibold">{{ vnd($item->line_total) }}</td>
                            </tr>
                        @endforeach
                        <tr><td colspan="4" class="text-end text-muted">Tạm tính</td><td class="text-end">{{ vnd($order->subtotal) }}</td></tr>
                        <tr><td colspan="4" class="text-end text-muted">Vận chuyển</td><td class="text-end">{{ vnd($order->shipping_fee) }}</td></tr>
                        <tr><td colspan="4" class="text-end fw-bold">Tổng cộng</td><td class="text-end kk-price">{{ vnd($order->total) }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="kk-panel mb-3">
            <h6 class="fw-bold">Khách hàng</h6>
            <div>{{ $order->user->name }}</div>
            <div class="small text-muted">{{ $order->user->email }}</div>
        </div>
        <div class="kk-panel mb-3">
            <h6 class="fw-bold">Giao hàng</h6>
            <div class="fw-semibold">{{ $order->recipient_name }} · {{ $order->phone }}</div>
            <div class="small">{{ $order->address }}</div>
            @if ($order->note)<div class="small fst-italic mt-2">Ghi chú: {{ $order->note }}</div>@endif
        </div>
        <div class="kk-panel">
            <h6 class="fw-bold">Thanh toán</h6>
            <div class="small">{{ $order->paymentLabel() }}</div>
        </div>
    </div>
</div>
@endsection
