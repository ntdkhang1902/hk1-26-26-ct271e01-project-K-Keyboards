@extends('auth._layout')

@section('title', 'Quên mật khẩu')
@section('art_title', 'Đừng lo, ai cũng có lúc quên')

@section('form')
    <h1 class="h3 mb-1">Quên mật khẩu?</h1>
    <p class="text-muted mb-4">Nhập email đã đăng ký, chúng tôi sẽ gửi liên kết đặt lại mật khẩu cho bạn.</p>
    <form method="POST" action="{{ route('password.email') }}" class="d-grid gap-3">
        @csrf
        <div>
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-primary btn-lg">Gửi liên kết đặt lại</button>
        <a href="{{ route('login') }}" class="text-center"><i class="bi bi-arrow-left"></i> Quay lại đăng nhập</a>
    </form>
@endsection
