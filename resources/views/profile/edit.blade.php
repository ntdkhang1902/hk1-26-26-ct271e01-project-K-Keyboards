@extends('layouts.app')

@section('title', 'Tài khoản của tôi')

@section('content')
<div class="container">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="kk-panel text-center">
                <span class="kk-avatar mx-auto mb-3" style="width: 84px; height: 84px; font-size: 2rem">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <h4 class="mb-0">{{ $user->name }}</h4>
                <div class="text-muted small">{{ $user->email }}</div>
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <span class="kk-chip"><i class="bi bi-receipt"></i> {{ $orderCount }} đơn hàng</span>
                    <span class="kk-chip"><i class="bi bi-calendar-heart"></i> Từ {{ $user->created_at->format('m/Y') }}</span>
                </div>
                <a href="{{ route('orders.index') }}" class="btn btn-light-soft w-100 mt-4">Xem đơn hàng</a>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="kk-panel mb-4">
                <h5 class="mb-3">Thông tin cá nhân</h5>
                <form method="POST" action="{{ route('profile.update') }}" class="row g-3">
                    @csrf @method('PUT')
                    <div class="col-md-6">
                        <label class="form-label" for="name">Họ tên</label>
                        <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="100">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Số điện thoại</label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="address">Địa chỉ nhận hàng mặc định</label>
                        <input class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $user->address) }}" maxlength="255">
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12"><button class="btn btn-primary">Lưu thay đổi</button></div>
                </form>
            </div>
            <div class="kk-panel">
                <h5 class="mb-3">Đổi mật khẩu</h5>
                <form method="POST" action="{{ route('profile.password') }}" class="row g-3">
                    @csrf @method('PUT')
                    <div class="col-md-4">
                        <label class="form-label" for="current_password">Mật khẩu hiện tại</label>
                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required autocomplete="current-password">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="password">Mật khẩu mới</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="password_confirmation">Nhập lại</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                    </div>
                    <div class="col-12"><button class="btn btn-light-soft">Cập nhật mật khẩu</button></div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
