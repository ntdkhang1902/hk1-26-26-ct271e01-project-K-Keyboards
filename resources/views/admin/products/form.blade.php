@extends('layouts.admin')

@section('title', $product->exists ? 'Sửa: '.$product->name : 'Thêm bàn phím')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="row g-4 mb-4">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <div class="col-xl-8">
        <div class="kk-panel">
            <h6 class="fw-bold mb-3">Thông tin chung</h6>
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label" for="name">Tên bàn phím</label>
                    <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="150">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="code">Mã sản phẩm</label>
                    <input class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $product->code) }}" required maxlength="50">
                    @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="brand_id">Hãng</label>
                    <select class="form-select" id="brand_id" name="brand_id" required>
                        @foreach ($brands as $b)<option value="{{ $b->id }}" @selected(old('brand_id', $product->brand_id) == $b->id)>{{ $b->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="category_id">Danh mục</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="slug">Slug <span class="text-muted fw-normal small">(tự sinh)</span></label>
                    <input class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" maxlength="180">
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="short_description">Mô tả ngắn</label>
                    <input class="form-control" id="short_description" name="short_description" value="{{ old('short_description', $product->short_description) }}" maxlength="255">
                </div>
                <div class="col-12">
                    <label class="form-label" for="description">Mô tả chi tiết</label>
                    <textarea class="form-control" id="description" name="description" rows="5" maxlength="10000">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>

            <h6 class="fw-bold mt-4 mb-3">Thông số kỹ thuật chung</h6>
            <div class="row g-3">
                @foreach ($specLabels as $key => $label)
                    @continue($key === 'connection_standard')
                    <div class="col-md-4">
                        <label class="form-label small" for="spec-{{ $key }}">{{ $label }}</label>
                        <input class="form-control form-control-sm" id="spec-{{ $key }}" name="specs[{{ $key }}]" value="{{ old('specs.'.$key, $product->specs[$key] ?? '') }}" maxlength="150">
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="kk-panel mb-4">
            <h6 class="fw-bold mb-3">Ảnh đại diện</h6>
            <div class="kk-gallery mb-2" style="aspect-ratio: 16/9; padding: 1rem">
                <img id="productPreview" src="{{ $product->exists ? $product->imageUrl() : asset('images/placeholder.svg') }}" alt="">
            </div>
            <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept=".jpg,.jpeg,.png,.webp" data-preview-input="#productPreview">
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <div class="form-text">JPG, PNG, WEBP – tối đa 2 MB. Bỏ trống để dùng ảnh minh họa tự sinh theo màu phiên bản.</div>
            @if ($product->image)
                <div class="form-check mt-2">
                    <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                    <label class="form-check-label small" for="remove_image">Xóa ảnh đã upload</label>
                </div>
            @endif
        </div>
        <div class="kk-panel">
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" @checked(old('is_active', $product->is_active))>
                <label class="form-check-label" for="is_active">Hiển thị trên cửa hàng</label>
            </div>
            <div class="form-check form-switch mb-3">
                <input class="form-check-input" type="checkbox" role="switch" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $product->is_featured))>
                <label class="form-check-label" for="is_featured">Sản phẩm nổi bật</label>
            </div>
            <button class="btn btn-primary w-100">{{ $product->exists ? 'Lưu thay đổi' : 'Tạo sản phẩm' }}</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-link w-100">Quay lại danh sách</a>
        </div>
    </div>
</form>

@if ($product->exists)
    <div class="kk-panel">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Phiên bản ({{ $product->variants->count() }})</h6>
            <button class="btn btn-light-soft btn-sm" data-bs-toggle="collapse" data-bs-target="#newVariant"><i class="bi bi-plus-lg"></i> Thêm phiên bản</button>
        </div>

        <div class="collapse {{ $product->variants->isEmpty() ? 'show' : '' }}" id="newVariant">
            <form method="POST" enctype="multipart/form-data" action="{{ route('admin.variants.store', $product) }}" class="bg-soft rounded-4 p-3 mb-3">
                @csrf
                @include('admin.products._variant-fields', ['v' => new \App\Models\KeyboardVariant(['sku' => $product->code.'-'.($product->variants->count() + 1), 'is_active' => true])])
            </form>
        </div>

        <div class="kk-table">
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Phiên bản</th><th>SKU</th><th>Giá bán</th><th>Giá vốn</th><th>Tồn</th><th>Trạng thái</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($product->variants as $v)
                            <tr class="{{ $v->is_active ? '' : 'opacity-50' }}">
                                <td><span class="kk-swatch me-1" style="background: {{ $v->color_hex }}"></span>{{ $v->label() }}</td>
                                <td><code>{{ $v->sku }}</code></td>
                                <td>{{ vnd($v->price) }}</td>
                                <td>{{ vnd($v->cost_price) }}</td>
                                <td>{{ $v->stock }}</td>
                                <td><span class="badge {{ $v->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $v->is_active ? 'Đang bán' : 'Ngừng bán' }}</span></td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.inventory.index', ['variant' => $v->id]) }}" class="btn btn-light-soft btn-sm" title="Nhập/xuất kho"><i class="bi bi-box-seam"></i></a>
                                    <button class="btn btn-light-soft btn-sm" data-bs-toggle="collapse" data-bs-target="#v-{{ $v->id }}" title="Sửa"><i class="bi bi-pencil"></i></button>
                                </td>
                            </tr>
                            <tr class="collapse" id="v-{{ $v->id }}">
                                <td colspan="7" class="bg-soft">
                                    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.variants.update', $v) }}">
                                        @csrf @method('PUT')
                                        @include('admin.products._variant-fields', ['v' => $v])
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
