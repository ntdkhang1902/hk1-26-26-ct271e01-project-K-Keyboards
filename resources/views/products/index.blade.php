@extends('layouts.app')

@php
    $activeCategory = $categories->firstWhere('slug', $filters['category'] ?? null);
    $title = $activeCategory?->name ?? 'Tất cả bàn phím';
@endphp

@section('title', $title)

@section('content')
<div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active">{{ $title }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">{{ $title }}</h1>
            <p class="text-muted mb-0">
                Tìm thấy <strong class="text-body">{{ $products->total() }}</strong> mẫu bàn phím
                @if (! empty($filters['q'])) cho “<strong class="text-body">{{ $filters['q'] }}</strong>”@endif
            </p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-light-soft d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterPanel"><i class="bi bi-funnel"></i> Bộ lọc</button>
            <form method="GET" action="{{ route('products.index') }}" id="sortForm">
                @foreach (request()->except(['sort', 'page']) as $key => $value)
                    @foreach ((array) $value as $v)
                        <input type="hidden" name="{{ is_array($value) ? $key.'[]' : $key }}" value="{{ $v }}">
                    @endforeach
                @endforeach
                <select name="sort" class="form-select" onchange="this.form.submit()" aria-label="Sắp xếp">
                    @foreach ($sorts as $key => $label)
                        <option value="{{ $key }}" @selected(($filters['sort'] ?? 'newest') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <div class="row g-4">
        {{-- ---------- BỘ LỌC ---------- --}}
        <aside class="col-lg-3">
            <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="filterPanel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">Bộ lọc</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#filterPanel"></button>
                </div>
                <div class="offcanvas-body">
                    <form method="GET" action="{{ route('products.index') }}" class="kk-panel kk-filter w-100">
                        <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}">

                        <h6>Từ khóa</h6>
                        <input type="search" name="q" class="form-control" value="{{ $filters['q'] ?? '' }}" placeholder="Tên hoặc mã…" maxlength="100">

                        <h6>Danh mục</h6>
                        <div class="kk-toggle-group">
                            <input type="radio" class="btn-check" name="category" id="cat-all" value="" @checked(empty($filters['category']))>
                            <label for="cat-all">Tất cả</label>
                            @foreach ($categories as $cat)
                                <input type="radio" class="btn-check" name="category" id="cat-{{ $cat->id }}" value="{{ $cat->slug }}" @checked(($filters['category'] ?? '') === $cat->slug)>
                                <label for="cat-{{ $cat->id }}">{{ $cat->name }}</label>
                            @endforeach
                        </div>

                        <h6>Thương hiệu</h6>
                        <div class="d-grid gap-1">
                            @foreach ($brands as $b)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="brand[]" value="{{ $b->slug }}" id="brand-{{ $b->id }}" @checked(in_array($b->slug, $filters['brand'] ?? [], true))>
                                    <label class="form-check-label" for="brand-{{ $b->id }}">{{ $b->name }}</label>
                                </div>
                            @endforeach
                        </div>

                        <h6>Layout</h6>
                        <div class="kk-toggle-group">
                            @foreach ($layouts as $i => $layout)
                                <input type="checkbox" class="btn-check" name="layout[]" id="layout-{{ $i }}" value="{{ $layout }}" @checked(in_array($layout, $filters['layout'] ?? [], true))>
                                <label for="layout-{{ $i }}">{{ $layout }}</label>
                            @endforeach
                        </div>

                        <h6>Khoảng giá</h6>
                        <div class="kk-toggle-group mb-2">
                            @foreach ([[null, 1000000, 'Dưới 1tr'], [1000000, 2000000, '1–2tr'], [2000000, 3000000, '2–3tr'], [3000000, null, 'Trên 3tr']] as [$min, $max, $label])
                                <a href="{{ request()->fullUrlWithQuery(['price_min' => $min, 'price_max' => $max, 'page' => null]) }}"
                                   class="btn btn-sm {{ (string) ($filters['price_min'] ?? '') === (string) $min && (string) ($filters['price_max'] ?? '') === (string) $max ? 'btn-primary' : 'btn-light-soft' }}">{{ $label }}</a>
                            @endforeach
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" name="price_min" class="form-control form-control-sm" placeholder="Từ" min="0" step="50000" value="{{ $filters['price_min'] ?? '' }}">
                            <span>–</span>
                            <input type="number" name="price_max" class="form-control form-control-sm" placeholder="Đến" min="0" step="50000" value="{{ $filters['price_max'] ?? '' }}">
                        </div>

                        <h6>Khác</h6>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="in_stock" value="1" id="f-stock" @checked(! empty($filters['in_stock']))>
                            <label class="form-check-label" for="f-stock">Chỉ hiện còn hàng</label>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button class="btn btn-primary"><i class="bi bi-funnel"></i> Áp dụng bộ lọc</button>
                            <a href="{{ route('products.index') }}" class="btn btn-light-soft">Xóa bộ lọc</a>
                        </div>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ---------- DANH SÁCH ---------- --}}
        <div class="col-lg-9">
            @if ($products->isEmpty())
                <div class="kk-panel kk-empty">
                    <i class="bi bi-search-heart"></i>
                    <h4 class="mt-3">Không tìm thấy bàn phím phù hợp</h4>
                    <p class="text-muted">Hãy thử bỏ bớt điều kiện lọc hoặc dùng từ khóa khác nhé.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-primary">Xem tất cả sản phẩm</a>
                </div>
            @else
                <div class="row g-3 g-lg-4">
                    @foreach ($products as $product)
                        <div class="col-6 col-md-4">@include('partials.product-card')</div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center mt-5">
                    {{ $products->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
