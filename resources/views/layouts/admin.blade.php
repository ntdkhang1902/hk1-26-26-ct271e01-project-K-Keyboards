<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Quản trị') · Admin K Keyboards</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='9' fill='%230a0f1f'/><text x='16' y='22' font-size='16' text-anchor='middle' fill='white' font-family='Arial' font-weight='bold'>K</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">
</head>
<body class="kk-admin kk-mono" data-sse-url="{{ route('sse.orders') }}">

@php
    $menu = [
        'Tổng quan' => [
            ['admin.dashboard', 'bi-grid-1x2', 'Dashboard', 'admin.dashboard'],
            ['admin.reports.index', 'bi-graph-up-arrow', 'Thống kê', 'admin.reports.*'],
        ],
        'Bán hàng' => [
            ['admin.orders.index', 'bi-receipt', 'Đơn hàng', 'admin.orders.*'],
            ['admin.users.index', 'bi-people', 'Khách hàng', 'admin.users.*'],
        ],
        'Sản phẩm' => [
            ['admin.products.index', 'bi-keyboard', 'Bàn phím', 'admin.products.*'],
            ['admin.brands.index', 'bi-award', 'Hãng', 'admin.brands.*'],
            ['admin.categories.index', 'bi-tags', 'Danh mục', 'admin.categories.*'],
            ['admin.inventory.index', 'bi-box-seam', 'Kho hàng', 'admin.inventory.*'],
        ],
        'Giao diện' => [
            ['admin.banners.index', 'bi-images', 'Banner trang chủ', 'admin.banners.*'],
        ],
    ];
@endphp

<aside class="kk-sidebar" id="sidebar">
    <a class="kk-brand" href="{{ route('admin.dashboard') }}">
        <span>K Keyboards<small>Admin panel</small></span>
    </a>
    @foreach ($menu as $group => $items)
        <div class="label">{{ $group }}</div>
        <nav class="nav flex-column gap-1">
            @foreach ($items as [$route, $icon, $label, $pattern])
                <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}"><i class="bi {{ $icon }}"></i>{{ $label }}</a>
            @endforeach
        </nav>
    @endforeach
    <div class="label">Khác</div>
    <nav class="nav flex-column gap-1">
        <a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="bi bi-shop"></i>Xem cửa hàng</a>
    </nav>
</aside>

<div class="kk-main">
    <header class="kk-admin-top">
        <div class="d-flex align-items-center gap-3 px-3 px-lg-4 py-2">
            <button class="kk-icon-btn d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')" aria-label="Menu"><i class="bi bi-list"></i></button>
            <h1 class="h5 mb-0 fw-bold">@yield('title', 'Quản trị')</h1>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="kk-icon-btn" title="Đơn mới">
                    <i class="bi bi-bell"></i>
                    <span class="badge rounded-pill d-none" id="kkBellCount">0</span>
                </a>
                <div class="dropdown">
                    <button class="btn p-0 border-0 d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <span class="kk-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="d-none d-md-inline fw-semibold small">{{ auth()->user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Tài khoản</a></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">@csrf<button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button></form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <div class="kk-toast-wrap" id="toastWrap" aria-live="polite">
        @foreach (['success' => 'bi-check-circle-fill', 'error' => 'bi-exclamation-octagon-fill'] as $type => $icon)
            @if (session($type))
                <div class="kk-toast {{ $type }}" data-autohide><i class="bi {{ $icon }}"></i><div class="flex-grow-1">{{ session($type) }}</div><button type="button" class="btn-close btn-sm" data-dismiss-toast></button></div>
            @endif
        @endforeach
        @if ($errors->any())
            <div class="kk-toast error"><i class="bi bi-exclamation-octagon-fill"></i><div class="flex-grow-1">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div><button type="button" class="btn-close btn-sm" data-dismiss-toast></button></div>
        @endif
    </div>

    <main class="p-3 p-lg-4">
        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
@stack('scripts')
</body>
</html>
