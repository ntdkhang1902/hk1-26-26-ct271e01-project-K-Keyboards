@extends('layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 mb-0">Đơn hàng của tôi</h1>
        <span class="small text-muted"><i class="bi bi-broadcast text-success"></i> Trạng thái cập nhật tự động</span>
    </div>

    @if ($orders->isEmpty())
        <div class="kk-panel kk-empty">
            <i class="bi bi-receipt"></i>
            <h4 class="mt-3">Bạn chưa có đơn hàng nào</h4>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-2">Bắt đầu mua sắm</a>
        </div>
    @else
        <div class="kk-table">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Sản phẩm</th><th>Thanh toán</th><th>Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="fw-bold">{{ $order->code }}</td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $order->items_count }}</td>
                                <td class="small">{{ $order->payment_method === 'cod' ? 'COD' : 'Chuyển khoản' }}</td>
                                <td class="fw-semibold">{{ vnd($order->total) }}</td>
                                <td><span class="badge text-bg-{{ $order->statusColor() }}" data-order-status="{{ $order->id }}">{{ $order->statusLabel() }}</span></td>
                                <td class="text-end"><a href="{{ route('orders.show', $order) }}" class="btn btn-light-soft btn-sm">Chi tiết</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-4">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
