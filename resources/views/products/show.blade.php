@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', $product->short_description)

@php
    $first = $variants->firstWhere('stock', '>', 0) ?? $variants->first();
    $colors = $variants->unique('color')->values();
    $layoutOptions = $variants->pluck('layout')->unique()->values();
    $connectionOptions = $variants->pluck('connection')->unique()->values();
@endphp

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item"><a href="{{ route('products.index', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    @unless ($product->is_active)
        <div class="alert alert-warning"><i class="bi bi-eye-slash"></i> Sản phẩm đang bị ẩn – chỉ quản trị viên nhìn thấy trang này.</div>
    @endunless

    <div class="row g-4 g-lg-5 mb-5">
        <div class="col-lg-6">
            <div class="kk-gallery">
                <div class="kk-badges">
                    @if ($product->is_featured)<span class="kk-badge hot"><i class="bi bi-fire"></i> Bán chạy</span>@endif
                </div>
                <img src="{{ $first['image'] ?? $product->imageUrl() }}" alt="{{ $product->name }}" id="vImage" width="640" height="260">
            </div>
        </div>

        <div class="col-lg-6">
            <a href="{{ route('products.index', ['brand' => [$product->brand->slug]]) }}" class="kk-chip mb-2">{{ $product->brand->name }}</a>
            <h1 class="h2 mb-2">{{ $product->name }}</h1>
            <div class="text-muted small mb-3">
                Mã: <strong class="text-body">{{ $product->code }}</strong>
                · SKU: <strong class="text-body" id="vSku">{{ $first['sku'] ?? '—' }}</strong>
            </div>
            @if ($product->short_description)
                <p class="text-muted">{{ $product->short_description }}</p>
            @endif

            @if ($first)
                <div class="kk-panel mb-3 bg-soft border-0">
                    <span class="kk-price fs-2" id="vPrice">{{ vnd($first['price']) }}</span>
                    <div class="kk-stock mt-1" id="vStock"></div>
                </div>

                <form method="POST" action="{{ route('cart.store') }}" id="buyForm">
                    @csrf
                    <input type="hidden" name="variant_id" id="vId" value="{{ $first['id'] }}">

                    <div class="mb-3">
                        <div class="form-label">Màu sắc: <span class="text-primary" id="vColorName">{{ $first['color'] }}</span></div>
                        <div class="kk-option-group d-flex flex-wrap gap-2">
                            @foreach ($colors as $i => $c)
                                <input type="radio" class="btn-check" name="opt_color" id="color-{{ $i }}" value="{{ $c['color'] }}" @checked($c['color'] === $first['color'])>
                                <label for="color-{{ $i }}"><span class="kk-swatch" style="background: {{ $c['color_hex'] }}"></span>{{ $c['color'] }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <div class="form-label">Layout</div>
                            <div class="kk-option-group d-flex flex-wrap gap-2">
                                @foreach ($layoutOptions as $i => $layout)
                                    <input type="radio" class="btn-check" name="opt_layout" id="layout-{{ $i }}" value="{{ $layout }}" @checked($layout === $first['layout'])>
                                    <label for="layout-{{ $i }}"><i class="bi bi-grid-3x3-gap"></i>{{ $layout }}</label>
                                @endforeach
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-label">Kết nối</div>
                            <div class="kk-option-group d-flex flex-wrap gap-2">
                                @foreach ($connectionOptions as $i => $conn)
                                    <input type="radio" class="btn-check" name="opt_connection" id="conn-{{ $i }}" value="{{ $conn }}" @checked($conn === $first['connection'])>
                                    <label for="conn-{{ $i }}"><i class="bi {{ $conn === '3 Mode' ? 'bi-wifi' : 'bi-usb-symbol' }}"></i>{{ $conn }}</label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 align-items-center mb-4">
                        <div class="kk-qty">
                            <button type="button" data-qty="-1" aria-label="Giảm">−</button>
                            <input type="number" name="quantity" id="vQty" value="1" min="1" max="{{ max(1, $first['stock']) }}" aria-label="Số lượng">
                            <button type="button" data-qty="1" aria-label="Tăng">+</button>
                        </div>
                        <button class="btn btn-light-soft btn-lg flex-grow-1" id="btnAdd"><i class="bi bi-bag-plus"></i> Thêm vào giỏ</button>
                        <button class="btn btn-primary btn-lg flex-grow-1" name="buy_now" value="1" id="btnBuy">Mua ngay</button>
                    </div>
                </form>
            @else
                <div class="alert alert-secondary">Sản phẩm hiện chưa có phiên bản nào được bán.</div>
            @endif

            <div class="row g-2 small">
                <div class="col-6"><div class="kk-perk py-2"><i class="bi bi-truck text-primary fs-5"></i>Miễn phí giao hàng từ 1 triệu</div></div>
                <div class="col-6"><div class="kk-perk py-2"><i class="bi bi-shield-check text-primary fs-5"></i>Bảo hành 12 tháng</div></div>
                <div class="col-6"><div class="kk-perk py-2"><i class="bi bi-arrow-repeat text-primary fs-5"></i>Đổi trả 7 ngày</div></div>
                <div class="col-6"><div class="kk-perk py-2"><i class="bi bi-gift text-primary fs-5"></i>Tặng keycap puller</div></div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-7">
            <div class="kk-panel h-100">
                <h4 class="mb-3">Mô tả sản phẩm</h4>
                <div class="text-muted" style="white-space: pre-line">{{ $product->description }}</div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="kk-panel h-100">
                <h4 class="mb-3">Thông số kỹ thuật</h4>
                <table class="table kk-spec-table mb-0">
                    <tbody id="vSpecs">
                        <tr><td>Hãng</td><td>{{ $product->brand->name }}</td></tr>
                        @foreach ($first['specs'] ?? [] as $s)
                            <tr><td>{{ $s['label'] }}</td><td>{{ $s['value'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <section>
            <div class="kk-section-title"><div><div class="kicker">Có thể bạn thích</div><h2>Sản phẩm tương tự</h2></div></div>
            <div class="row g-3 g-lg-4">
                @foreach ($related as $item)
                    <div class="col-6 col-lg-3">@include('partials.product-card', ['product' => $item])</div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@if ($first)
@push('scripts')
<script>
(function () {
    // Danh sách phiên bản (json được Laravel escape an toàn)
    const variants = @json($variants);
    const brandName = @json($product->brand->name);
    const fmt = (n) => new Intl.NumberFormat('vi-VN').format(n) + '₫';
    const $ = (id) => document.getElementById(id);
    const form = $('buyForm');

    function selected(name) {
        const el = form.querySelector('input[name="' + name + '"]:checked');
        return el ? el.value : null;
    }

    function findVariant(color, layout, conn) {
        return variants.find(v => v.color === color && v.layout === layout && v.connection === conn);
    }

    // Vô hiệu hóa lựa chọn không tồn tại với các lựa chọn còn lại
    function refreshAvailability() {
        const color = selected('opt_color'), layout = selected('opt_layout'), conn = selected('opt_connection');
        form.querySelectorAll('input[name="opt_layout"]').forEach(i => i.disabled = !variants.some(v => v.color === color && v.layout === i.value));
        form.querySelectorAll('input[name="opt_connection"]').forEach(i => i.disabled = !variants.some(v => v.color === color && v.layout === layout && v.connection === i.value));
    }

    function render(v) {
        $('vId').value = v.id;
        $('vSku').textContent = v.sku;
        $('vColorName').textContent = v.color;
        $('vPrice').textContent = fmt(v.price);

        const stock = $('vStock');
        if (v.stock <= 0) {
            stock.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle"></i> Hết hàng</span>';
        } else if (v.stock <= 5) {
            stock.innerHTML = '<span class="text-warning-emphasis"><i class="bi bi-hourglass-split"></i> Chỉ còn ' + v.stock + ' sản phẩm</span>';
        } else {
            stock.innerHTML = '<span class="text-success"><i class="bi bi-check-circle"></i> Còn hàng (' + v.stock + ')</span>';
        }
        const qty = $('vQty');
        qty.max = Math.max(1, v.stock);
        if (+qty.value > v.stock) qty.value = Math.max(1, v.stock);
        $('btnAdd').disabled = $('btnBuy').disabled = v.stock <= 0;

        const img = $('vImage');
        if (img.getAttribute('src') !== v.image) {
            img.classList.add('is-switching');
            setTimeout(() => { img.src = v.image; img.classList.remove('is-switching'); }, 180);
        }

        const tbody = $('vSpecs');
        tbody.replaceChildren();
        [{ label: 'Hãng', value: brandName }, ...v.specs].forEach(s => {
            const tr = document.createElement('tr');
            const a = document.createElement('td'); a.textContent = s.label;
            const b = document.createElement('td'); b.textContent = s.value;
            tr.append(a, b);
            tbody.appendChild(tr);
        });
    }

    form.addEventListener('change', (e) => {
        if (!e.target.name || !e.target.name.startsWith('opt_')) return;
        refreshAvailability();
        // Nếu tổ hợp không tồn tại thì chọn tổ hợp gần nhất cùng màu
        let v = findVariant(selected('opt_color'), selected('opt_layout'), selected('opt_connection'));
        if (!v) {
            v = variants.find(x => x.color === selected('opt_color') && x.layout === selected('opt_layout'))
                || variants.find(x => x.color === selected('opt_color'));
            form.querySelector('input[name="opt_layout"][value="' + v.layout + '"]').checked = true;
            form.querySelector('input[name="opt_connection"][value="' + v.connection + '"]').checked = true;
            refreshAvailability();
        }
        render(v);
    });

    refreshAvailability();
    render(variants.find(v => v.id === +$('vId').value));
})();
</script>
@endpush
@endif
