@extends('layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
<div class="container">
    <h1 class="h2 mb-4"><i class="bi bi-bag-heart text-gradient"></i> Giỏ hàng của bạn</h1>

    @if ($items->isEmpty())
        <div class="kk-panel kk-empty">
            <i class="bi bi-bag-x"></i>
            <h4 class="mt-3">Giỏ hàng đang trống</h4>
            <p class="text-muted">Còn chần chờ gì nữa, chọn ngay một chiếc bàn phím thật “chill” nào!</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">Mua sắm ngay</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="kk-panel">
                    @foreach ($items as $item)
                        @php $v = $item['variant']; @endphp
                        <div class="kk-cart-item">
                            <a href="{{ route('products.show', $v->product) }}" class="thumb"><img src="{{ $v->product->image ? $v->product->imageUrl() : $v->imageUrl() }}" alt="{{ $v->product->name }}"></a>
                            <div class="flex-grow-1 min-w-0">
                                <a href="{{ route('products.show', $v->product) }}" class="fw-bold text-body d-block">{{ $v->product->name }}</a>
                                <div class="small text-muted">{{ $v->label() }}</div>
                                <div class="small mt-1">
                                    <span class="fw-semibold text-primary">{{ vnd($item['unit_price']) }}</span>
                                </div>
                                @if ($item['error'])
                                    <div class="small text-danger mt-1"><i class="bi bi-exclamation-triangle"></i> {{ $item['error'] }}</div>
                                @endif
                            </div>
                            <form method="POST" action="{{ route('cart.update', $v) }}" data-autosubmit>
                                @csrf @method('PATCH')
                                <div class="kk-qty">
                                    <button type="button" data-qty="-1" aria-label="Giảm">−</button>
                                    <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ max(1, $v->stock) }}" aria-label="Số lượng">
                                    <button type="button" data-qty="1" aria-label="Tăng">+</button>
                                </div>
                            </form>
                            <div class="text-end d-none d-md-block" style="min-width: 120px">
                                <div class="fw-bold">{{ vnd($item['line_total']) }}</div>
                            </div>
                            <form method="POST" action="{{ route('cart.destroy', $v) }}">
                                @csrf @method('DELETE')
                                <button class="kk-icon-btn" title="Xóa"><i class="bi bi-trash3"></i></button>
                            </form>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-light-soft mt-3"><i class="bi bi-arrow-left"></i> Tiếp tục mua sắm</a>
            </div>

            <div class="col-lg-4">
                <div class="kk-panel kk-summary">
                    <h5 class="mb-3">Tóm tắt đơn hàng</h5>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Tạm tính</span><span>{{ vnd($subtotal) }}</span></div>
                    <div class="d-flex justify-content-between mb-2"><span class="text-muted">Phí vận chuyển</span><span>{{ $shipping ? vnd($shipping) : 'Miễn phí' }}</span></div>
                    @if ($shipping)
                        <div class="small text-muted mb-2">Mua thêm {{ vnd(1000000 - $subtotal) }} để được miễn phí vận chuyển.</div>
                        <div class="kk-bar mb-3"><span style="width: {{ min(100, $subtotal / 10000) }}%"></span></div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold">Tổng cộng</span><span class="kk-price fs-4">{{ vnd($subtotal + $shipping) }}</span>
                    </div>
                    @if ($hasErrors)
                        <div class="alert alert-danger small">Có sản phẩm vượt tồn kho hoặc ngừng bán. Vui lòng điều chỉnh trước khi thanh toán.</div>
                    @endif
                    <a href="{{ route('checkout.show') }}" @class(['btn btn-primary btn-lg w-100', 'disabled' => $hasErrors])>
                        Tiến hành đặt hàng <i class="bi bi-arrow-right"></i>
                    </a>
                    @guest
                        <p class="small text-muted text-center mt-2 mb-0">Bạn cần <a href="{{ route('login') }}">đăng nhập</a> để đặt hàng.</p>
                    @endguest
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
