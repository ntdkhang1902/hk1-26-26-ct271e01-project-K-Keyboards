@extends('layouts.app')

@section('title', 'Đặt hàng')

@section('content')
<div class="container">
    <h1 class="h2 mb-4">Thông tin đặt hàng</h1>

    @if ($errors->has('cart'))
        <div class="alert alert-danger">
            @foreach ($errors->get('cart') as $msg)<div>{{ is_array($msg) ? implode(' ', $msg) : $msg }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}" class="row g-4">
        @csrf
        <div class="col-lg-7">
            <div class="kk-panel mb-4">
                <h5 class="mb-3"><i class="bi bi-geo-alt text-primary"></i> Địa chỉ nhận hàng</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="recipient_name">Họ tên người nhận</label>
                        <input type="text" class="form-control @error('recipient_name') is-invalid @enderror" id="recipient_name" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" required maxlength="100">
                        @error('recipient_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Số điện thoại</label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required placeholder="09xxxxxxxx">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Địa chỉ</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $user->address) }}" required maxlength="255" placeholder="Số nhà, đường, phường/xã, quận/huyện, tỉnh/thành">
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="note">Ghi chú (không bắt buộc)</label>
                        <textarea class="form-control" id="note" name="note" rows="2" maxlength="500" placeholder="Ví dụ: giao giờ hành chính">{{ old('note') }}</textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="save_address" value="1" id="save_address" @checked(old('save_address', ! $user->address))>
                            <label class="form-check-label" for="save_address">Lưu làm địa chỉ mặc định</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="kk-panel">
                <h5 class="mb-3"><i class="bi bi-wallet2 text-primary"></i> Phương thức thanh toán</h5>
                <div class="d-grid gap-2">
                    <label class="kk-pay-option">
                        <input class="form-check-input mt-0" type="radio" name="payment_method" value="cod" @checked(old('payment_method', 'cod') === 'cod')>
                        <i class="bi bi-cash-coin"></i>
                        <div><div class="fw-bold">Thanh toán khi nhận hàng (COD)</div><small class="text-muted">Kiểm tra hàng rồi mới thanh toán cho shipper.</small></div>
                    </label>
                    <label class="kk-pay-option">
                        <input class="form-check-input mt-0" type="radio" name="payment_method" value="bank_transfer" @checked(old('payment_method') === 'bank_transfer')>
                        <i class="bi bi-bank"></i>
                        <div><div class="fw-bold">Chuyển khoản ngân hàng</div><small class="text-muted">Thông tin tài khoản hiển thị sau khi đặt hàng.</small></div>
                    </label>
                </div>
                @error('payment_method')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="col-lg-5">
            <div class="kk-panel kk-summary">
                <h5 class="mb-3">Đơn hàng ({{ $items->sum('quantity') }} sản phẩm)</h5>
                @foreach ($items as $item)
                    @php $v = $item['variant']; @endphp
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <div class="kk-thumb-sm position-relative">
                            <img src="{{ $v->product->image ? $v->product->imageUrl() : $v->imageUrl() }}" alt="">
                        </div>
                        <div class="flex-grow-1 small">
                            <div class="fw-semibold">{{ $v->product->name }}</div>
                            <div class="text-muted">{{ $v->label() }} × {{ $item['quantity'] }}</div>
                        </div>
                        <div class="fw-semibold small">{{ vnd($item['line_total']) }}</div>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Tạm tính</span><span>{{ vnd($subtotal) }}</span></div>
                <div class="d-flex justify-content-between mb-2"><span class="text-muted">Vận chuyển</span><span>{{ $shipping ? vnd($shipping) : 'Miễn phí' }}</span></div>
                <div class="d-flex justify-content-between align-items-center my-3">
                    <span class="fw-bold">Tổng thanh toán</span><span class="kk-price fs-4">{{ vnd($subtotal + $shipping) }}</span>
                </div>
                <button class="btn btn-primary btn-lg w-100"><i class="bi bi-bag-check"></i> Xác nhận đặt hàng</button>
                <a href="{{ route('cart.index') }}" class="btn btn-link w-100 mt-1">Quay lại giỏ hàng</a>
            </div>
        </div>
    </form>
</div>
@endsection
