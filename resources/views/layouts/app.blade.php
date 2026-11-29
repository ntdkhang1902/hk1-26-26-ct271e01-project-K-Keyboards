<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Bàn phím cơ chính hãng') · K Keyboards</title>
    <meta name="description" content="@yield('meta_description', 'K Keyboards – cửa hàng bàn phím cơ chính hãng Keychron, Akko, Aula, Leopold… tại Cần Thơ. Giao hàng toàn quốc.')">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='9' fill='%230a0f1f'/><text x='16' y='22' font-size='16' text-anchor='middle' fill='white' font-family='Arial' font-weight='bold'>K</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
    @stack('head')
</head>
<body class="kk-store kk-mono" @auth data-sse-url="{{ route('sse.orders') }}" @endauth>

<nav class="navbar navbar-expand-lg kk-navbar sticky-top py-2">
    <div class="container">
        <a class="kk-brand me-lg-4" href="{{ route('home') }}">
            <span>K Keyboards</span>
        </a>

        <div class="d-flex align-items-center gap-2 order-lg-3 ms-auto ms-lg-0">
            <a href="{{ route('cart.index') }}" class="kk-icon-btn" title="Giỏ hàng">
                <i class="bi bi-bag"></i>
                @if ($cartCount > 0)
                    <span class="badge rounded-pill">{{ $cartCount }}</span>
                @endif
            </a>
            @auth
                <div class="dropdown">
                    <button class="btn p-0 border-0 d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="kk-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="d-none d-xl-inline fw-semibold small">{{ \Illuminate\Support\Str::limit(auth()->user()->name, 16) }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li class="px-3 py-2 small text-muted">Xin chào, <strong class="text-body">{{ auth()->user()->name }}</strong></li>
                        @if (auth()->user()->isAdmin())
                            <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Trang quản trị</a></li>
                        @endif
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Tài khoản của tôi</a></li>
                        <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-receipt me-2"></i>Đơn hàng của tôi</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-light-soft btn-sm d-none d-sm-inline-flex">Đăng nhập</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Đăng ký</a>
            @endauth
            <button class="kk-icon-btn d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Mở menu">
                <i class="bi bi-list"></i>
            </button>
        </div>

        <div class="collapse navbar-collapse order-lg-2" id="mainNav">
            <ul class="navbar-nav gap-lg-1 mt-3 mt-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Trang chủ</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('products.*') && ! request('category') ? 'active' : '' }}" href="{{ route('products.index') }}">Sản phẩm</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request('category') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Danh mục</a>
                    <ul class="dropdown-menu">
                        @foreach ($navCategories as $cat)
                            <li><a class="dropdown-item" href="{{ route('products.index', ['category' => $cat->slug]) }}"><i class="bi {{ $cat->icon ?? 'bi-keyboard' }} me-2 text-primary"></i>{{ $cat->name }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request('brand') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Thương hiệu</a>
                    <ul class="dropdown-menu">
                        @foreach ($navBrands as $b)
                            <li><a class="dropdown-item" href="{{ route('products.index', ['brand' => [$b->slug]]) }}">{{ $b->name }}</a></li>
                        @endforeach
                    </ul>
                </li>
            </ul>
            <form class="kk-search ms-lg-auto me-lg-3 my-3 my-lg-0" action="{{ route('products.index') }}" method="GET" role="search">
                <i class="bi bi-search"></i>
                <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="Tìm tên bàn phím…" aria-label="Tìm kiếm" maxlength="100">
            </form>
        </div>
    </div>
</nav>

<div class="kk-toast-wrap" id="toastWrap" aria-live="polite">
    @foreach (['success' => 'bi-check-circle-fill', 'error' => 'bi-exclamation-octagon-fill', 'info' => 'bi-info-circle-fill'] as $type => $icon)
        @if (session($type))
            <div class="kk-toast {{ $type }}" data-autohide><i class="bi {{ $icon }}"></i><div class="flex-grow-1">{{ session($type) }}</div><button type="button" class="btn-close btn-sm" data-dismiss-toast></button></div>
        @endif
    @endforeach
</div>

<main class="py-4">
    @yield('content')
</main>

<footer class="kk-footer pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <a class="kk-brand mb-3 text-white" href="{{ route('home') }}">
                                        <span class="text-white">K Keyboards</span>
                </a>
                <p class="small mb-3">Chuyên bàn phím cơ chính hãng. Tư vấn tận tâm. Giao nhanh toàn quốc. Bảo hành uy tín.</p>
                <div class="social">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                    
                </div>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Danh mục</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    @foreach ($navCategories as $cat)
                        <li><a href="{{ route('products.index', ['category' => $cat->slug]) }}">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-6 col-lg-2">
                <h6>Hỗ trợ</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="{{ route('orders.index') }}">Tra cứu đơn hàng</a></li>
                    <li><a href="#">Chính sách bảo hành</a></li>
                    <li><a href="#">Đổi trả trong 7 ngày</a></li>
                    <li><a href="#">Hướng dẫn chọn switch</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h6>Liên hệ</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><i class="bi bi-geo-alt me-2"></i>{{ config('shop.address') }}</li>
                    <li><i class="bi bi-telephone me-2"></i>{{ config('shop.hotline') }}</li>
                    <li><i class="bi bi-envelope me-2"></i>{{ config('shop.email') }}</li>
                    <li><i class="bi bi-clock me-2"></i>8:00 – 21:30, tất cả các ngày</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary-subtle my-4">
        <div class="d-flex flex-wrap justify-content-between small gap-2">
            <span>© {{ date('Y') }} K Keyboards.</span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
@stack('scripts')
</body>
</html>
