@extends('auth._layout')

@section('title', 'Đăng ký')
@section('art_title', 'Gia nhập hội mê phím cơ')

@section('form')
    <h1 class="h3 mb-1">Tạo tài khoản ✨</h1>
    <p class="text-muted mb-4">Chỉ mất 30 giây để bắt đầu mua sắm.</p>
    <form method="POST" action="{{ route('register') }}" class="row g-3">
        @csrf
        <div class="col-12">
            <label class="form-label" for="name">Họ tên</label>
            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required autofocus maxlength="100">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-7">
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-5">
            <label class="form-label" for="phone">Số điện thoại</label>
            <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Không bắt buộc">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password">Mật khẩu</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="password_confirmation">Nhập lại mật khẩu</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>
        <div class="col-12 small text-muted">Mật khẩu tối thiểu 8 ký tự, gồm cả chữ và số.</div>
        <div class="col-12 d-grid"><button class="btn btn-primary btn-lg">Đăng ký</button></div>
        <p class="text-center text-muted mb-0">Đã có tài khoản? <a href="{{ route('login') }}" class="fw-semibold">Đăng nhập</a></p>
    </form>
@endsection
