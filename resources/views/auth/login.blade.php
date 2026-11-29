@extends('auth._layout')

@section('title', 'Đăng nhập')

@section('form')
    <h1 class="h3 mb-1">Chào mừng trở lại 👋</h1>
    <p class="text-muted mb-4">Đăng nhập để đặt hàng và theo dõi đơn của bạn.</p>
    <form method="POST" action="{{ route('login') }}" class="d-grid gap-3">
        @csrf
        <div>
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <div class="d-flex justify-content-between">
                <label class="form-label" for="password">Mật khẩu</label>
                <a href="{{ route('password.request') }}" class="small">Quên mật khẩu?</a>
            </div>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
            <label class="form-check-label" for="remember">Ghi nhớ đăng nhập</label>
        </div>
        <button class="btn btn-primary btn-lg">Đăng nhập</button>
        <p class="text-center text-muted mb-0">Chưa có tài khoản? <a href="{{ route('register') }}" class="fw-semibold">Đăng ký ngay</a></p>
    </form>
@endsection
