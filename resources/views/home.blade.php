@extends('layouts.app')

@section('title', 'Trang chủ')

@section('content')
<div class="container">

    {{-- ================= BANNER TRƯỢT (quản lý tại Admin › Banner) ================= --}}
    @if ($banners->isNotEmpty())
        <section id="heroCarousel" class="carousel slide kk-hero mb-4" data-bs-ride="carousel" data-bs-interval="5000" data-bs-touch="true" style="--kk-interval: 5000ms" aria-label="Banner khuyến mãi">
            @if ($banners->count() > 1)
                <div class="carousel-indicators">
                    @foreach ($banners as $i => $banner)
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}" @class(['active' => $i === 0]) @if ($i === 0) aria-current="true" @endif aria-label="Banner {{ $i + 1 }}"></button>
                    @endforeach
                </div>
            @endif

            <div class="carousel-inner">
                @foreach ($banners as $i => $banner)
                    <div @class(['carousel-item', 'active' => $i === 0])>
                        <img src="{{ $banner->imageUrl() }}" alt="{{ $banner->title }}" @if ($i > 0) loading="lazy" @endif>
                        <div class="kk-caption">
                            <h2>{{ $banner->title }}</h2>
                            @if ($banner->subtitle)<p>{{ $banner->subtitle }}</p>@endif
                            @if ($banner->link)
                                <div><a href="{{ $banner->link }}" class="btn btn-white btn-lg">{{ $banner->button_text ?: 'Xem ngay' }} <i class="bi bi-arrow-right ms-1"></i></a></div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($banners->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span><span class="visually-hidden">Trước</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span><span class="visually-hidden">Sau</span>
                </button>
                <div class="kk-counter"><span id="heroIndex">01</span> / {{ str_pad($banners->count(), 2, '0', STR_PAD_LEFT) }}</div>
            @endif
        </section>
    @endif

    {{-- ================= ƯU ĐIỂM ================= --}}
    <section class="row g-3 mb-5">
        @foreach ([
            ['bi-truck', 'Miễn phí giao hàng', 'Cho đơn từ 1 triệu đồng', 'linear-gradient(135deg,#0f172a,#1e3a8a)'],
            ['bi-shield-check', 'Chính hãng 100%', 'Bảo hành 12 tháng', 'linear-gradient(135deg,#1d4ed8,#3b82f6)'],
            ['bi-arrow-repeat', 'Đổi trả 7 ngày', '1 đổi 1 nếu lỗi NSX', 'linear-gradient(135deg,#0891b2,#22d3ee)'],
            ['bi-headset', 'Tư vấn tận tâm', 'Hỗ trợ chọn switch, layout', 'linear-gradient(135deg,#15803d,#84cc16)'],
        ] as [$icon, $title, $sub, $bg])
            <div class="col-6 col-lg-3">
                <div class="kk-perk">
                    <span class="ico" style="background: {{ $bg }}"><i class="bi {{ $icon }}"></i></span>
                    <div><h6>{{ $title }}</h6><small>{{ $sub }}</small></div>
                </div>
            </div>
        @endforeach
    </section>

    {{-- ================= DANH MỤC ================= --}}
    <section class="mb-5">
        <div class="kk-section-title">
            <div><div class="kicker">Khám phá</div><h2>Chọn phím theo nhu cầu</h2></div>
        </div>
        <div class="row g-3">
            @foreach ($categories as $i => $cat)
                <div class="col-6 col-lg-3">
                    <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="kk-cat kk-cat-{{ $i % 4 }}">
                        <i class="bi {{ $cat->icon ?? 'bi-keyboard' }}"></i>
                        <h5>{{ $cat->name }}</h5>
                        <small>{{ $cat->products_count }} sản phẩm</small>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= NỔI BẬT ================= --}}
    @if ($featured->isNotEmpty())
        <section class="mb-5">
            <div class="kk-section-title">
                <div><div class="kicker">Bán chạy nhất</div><h2>Bàn phím <span class="text-gradient">nổi bật</span></h2></div>
                <a href="{{ route('products.index') }}" class="btn btn-light-soft btn-sm">Xem tất cả <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="row g-3 g-lg-4">
                @foreach ($featured as $product)
                    <div class="col-6 col-md-4 col-lg-3">@include('partials.product-card')</div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- ================= MỚI NHẤT ================= --}}
    <section class="mb-5">
        <div class="kk-section-title">
            <div><div class="kicker">Vừa cập bến</div><h2>Hàng <span class="text-gradient">mới về</span></h2></div>
            <a href="{{ route('products.index', ['sort' => 'newest']) }}" class="btn btn-light-soft btn-sm">Xem thêm <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-3 g-lg-4">
            @foreach ($newest as $product)
                <div class="col-6 col-md-4 col-lg-3">@include('partials.product-card')</div>
            @endforeach
        </div>
    </section>

    {{-- ================= THƯƠNG HIỆU ================= --}}
    <section>
        <div class="kk-section-title">
            <div><div class="kicker">Đối tác</div><h2>Thương hiệu chính hãng</h2></div>
        </div>
        <div class="row g-3">
            @foreach ($brands as $b)
                <div class="col-6 col-md-3 col-xl">
                    <a href="{{ route('products.index', ['brand' => [$b->slug]]) }}" class="kk-brand-pill">
                        {{ $b->name }}<small>{{ $b->products_count }} mẫu</small>
                    </a>
                </div>
            @endforeach
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    // Banner: bộ đếm slide + tạm dừng thanh tiến trình khi rê chuột
    (function () {
        const hero = document.getElementById('heroCarousel');
        if (!hero) return;
        const idx = document.getElementById('heroIndex');
        hero.addEventListener('slide.bs.carousel', (e) => {
            if (idx) idx.textContent = String(e.to + 1).padStart(2, '0');
        });
        hero.addEventListener('mouseenter', () => hero.classList.add('is-paused'));
        hero.addEventListener('mouseleave', () => hero.classList.remove('is-paused'));
    })();
</script>
@endpush
