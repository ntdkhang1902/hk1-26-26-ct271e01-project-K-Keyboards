@extends('auth._layout')

@section('title', 'Đặt lại mật khẩu')

@section('form')
    <h1 class="h3 mb-1">Đặt lại mật khẩu</h1>
    <p class="text-muted mb-4">Tạo mật khẩu mới cho tài khoản của bạn.</p>
    <form method="POST" action="{{ route('password.update') }}" class="d-grid gap-3">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div>
            <label class="form-label" for="email">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $email) }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="password">Mật khẩu mới</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="new-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="form-label" for="password_confirmation">Nhập lại mật khẩu mới</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>
        <button class="btn btn-primary btn-lg">Đặt lại mật khẩu</button>
    </form>
@endsection
