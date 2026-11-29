@extends('layouts.admin')

@section('title', $banner->exists ? 'Sửa banner' : 'Thêm banner')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}" class="row g-4">
    @csrf
    @if ($banner->exists) @method('PUT') @endif

    <div class="col-lg-7">
        <div class="kk-panel">
            <label class="form-label">Ảnh banner {{ $banner->exists ? '(để trống nếu giữ ảnh cũ)' : '' }}</label>
            <label class="kk-dropzone mb-2" for="image">
                <img id="bannerPreview" src="{{ $banner->exists ? $banner->imageUrl() : '' }}" class="{{ $banner->exists ? '' : 'd-none' }} mb-2" alt="">
                <div><i class="bi bi-cloud-arrow-up fs-3 text-primary"></i></div>
                <div class="fw-semibold">Bấm để chọn ảnh mới</div>
                <div class="small text-muted">JPG, PNG, WEBP · tối đa 2 MB · khuyến nghị 1600 × 600 px</div>
            </label>
            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept=".jpg,.jpeg,.png,.webp" data-preview-input="#bannerPreview" @required(! $banner->exists)>
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="col-lg-5">
        <div class="kk-panel d-grid gap-3">
            <div>
                <label class="form-label" for="title">Tiêu đề</label>
                <input class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $banner->title) }}" required maxlength="120">
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div>
                <label class="form-label" for="subtitle">Mô tả ngắn</label>
                <textarea class="form-control" id="subtitle" name="subtitle" rows="2" maxlength="255">{{ old('subtitle', $banner->subtitle) }}</textarea>
            </div>
            <div class="row g-2">
                <div class="col-5">
                    <label class="form-label" for="button_text">Chữ trên nút</label>
                    <input class="form-control" id="button_text" name="button_text" value="{{ old('button_text', $banner->button_text) }}" maxlength="40" placeholder="Xem ngay">
                </div>
                <div class="col-7">
                    <label class="form-label" for="link">Liên kết</label>
                    <input class="form-control @error('link') is-invalid @enderror" id="link" name="link" value="{{ old('link', $banner->link) }}" placeholder="/products?sale=1">
                    @error('link')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="row g-2 align-items-end">
                <div class="col-5">
                    <label class="form-label" for="position">Thứ tự</label>
                    <input type="number" class="form-control" id="position" name="position" value="{{ old('position', $banner->position) }}" min="0" max="999" required>
                </div>
                <div class="col-7">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $banner->is_active))>
                        <label class="form-check-label" for="is_active">Hiển thị trên trang chủ</label>
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-primary flex-grow-1">Lưu banner</button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-light-soft">Hủy</a>
            </div>
        </div>
    </div>
</form>
@endsection
