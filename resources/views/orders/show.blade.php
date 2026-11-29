@extends('layouts.app')

@section('title', 'Đơn hàng '.$order->code)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('orders.index') }}">Đơn hàng của tôi</a></li>
            <li class="breadcrumb-item active">{{ $order->code }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Đơn hàng #{{ $order->code }}</h1>
            <span class="text-muted">Đặt lúc {{ $order->created_at->format('H:i d/m/Y') }}</span>
        </div>
        <span class="badge fs-6 text-bg-{{ $order->statusColor() }}" data-order-status="{{ $order->id }}">{{ $order->statusLabel() }}</span>
    </div>

    <div class="kk-panel mb-4">
        @if ($order->status === 'cancelled')
            <div class="alert alert-secondary mb-3"><i class="bi bi-x-circle"></i> Đơn hàng đã bị hủy lúc {{ $order->cancelled_at?->format('H:i d/m/Y') }}.</div>
        @endif
        @include('orders._steps')
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="kk-panel">
                <h5 class="mb-3">Sản phẩm</h5>
                @foreach ($order->items as $item)
                    <div class="kk-cart-item">
                        <div class="thumb"><img src="{{ $item->variant->imageUrl() }}" alt=""></div>
                        <div class="flex-grow-1">
                            @if ($item->variant->product->is_active)
                                <a href="{{ route('products.show', $item->variant->product) }}" class="fw-bold text-body">{{ $item->product_name }}</a>
                            @else
                                <span class="fw-bold">{{ $item->product_name }}</span>
                            @endif
                            <div class="small text-muted">{{ $item->variant_label }}</div>
                            <div class="small">{{ vnd($item->unit_price) }} × {{ $item->quantity }}</div>
                        </div>
                        <div class="fw-bold">{{ vnd($item->line_total) }}</div>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between"><span class="text-muted">Tạm tính</span><span>{{ vnd($order->subtotal) }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Vận chuyển</span><span>{{ $order->shipping_fee ? vnd($order->shipping_fee) : 'Miễn phí' }}</span></div>
                <div class="d-flex justify-content-between align-items-center mt-2"><span class="fw-bold">Tổng cộng</span><span class="kk-price fs-4">{{ vnd($order->total) }}</span></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="kk-panel mb-4">
                <h5 class="mb-3">Giao đến</h5>
                <div class="fw-semibold">{{ $order->recipient_name }}</div>
                <div class="text-muted small">{{ $order->phone }}</div>
                <div class="small mt-1">{{ $order->address }}</div>
                @if ($order->note)<div class="small mt-2 fst-italic">“{{ $order->note }}”</div>@endif
            </div>
            <div class="kk-panel mb-4">
                <h5 class="mb-2">Thanh toán</h5>
                <div class="small">{{ $order->paymentLabel() }}</div>
                @if ($order->payment_method === 'bank_transfer' && $order->status !== 'cancelled')
                    <div class="bg-soft rounded-3 p-3 mt-3 small">
                        <div>Ngân hàng: <strong>{{ config('shop.bank.name') }}</strong></div>
                        <div>Số tài khoản: <strong>{{ config('shop.bank.account') }}</strong></div>
                        <div>Chủ tài khoản: <strong>{{ config('shop.bank.holder') }}</strong></div>
                        <div>Số tiền: <strong class="text-primary">{{ vnd($order->total) }}</strong></div>
                        <div>Nội dung: <strong>{{ $order->code }}</strong></div>
                    </div>
                @endif
            </div>
            @can('cancel', $order)
                <form method="POST" action="{{ route('orders.cancel', $order) }}" data-confirm="Bạn chắc chắn muốn hủy đơn hàng này?">
                    @csrf
                    <button class="btn btn-outline-danger w-100"><i class="bi bi-x-circle"></i> Hủy đơn hàng</button>
                </form>
            @endcan
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Cập nhật thanh tiến trình khi nhận sự kiện SSE cho chính đơn này
    document.addEventListener('kk:order-status', (e) => {
        if (e.detail.id !== {{ $order->id }}) return;
        const flow = ['pending', 'shipping', 'delivered'];
        const steps = document.getElementById('orderSteps');
        const reached = flow.indexOf(e.detail.status);
        steps.classList.toggle('cancelled', e.detail.status === 'cancelled');
        steps.querySelectorAll('[data-step]').forEach((s) => {
            s.classList.toggle('done', reached >= 0 && flow.indexOf(s.dataset.step) <= reached);
        });
        if (e.detail.status !== 'pending') {
            document.querySelectorAll('form[action$="/cancel"]').forEach((f) => f.remove());
        }
    });
</script>
@endpush
