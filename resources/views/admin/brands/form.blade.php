@extends('layouts.admin')

@section('title', $brand->exists ? 'Sửa hãng '.$brand->name : 'Thêm hãng')

@section('content')
<div class="kk-panel" style="max-width: 720px">
    <form method="POST" action="{{ $brand->exists ? route('admin.brands.update', $brand) : route('admin.brands.store') }}" class="row g-3">
        @csrf
        @if ($brand->exists) @method('PUT') @endif
        <div class="col-md-6">
            <label class="form-label" for="name">Tên hãng</label>
            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $brand->name) }}" required maxlength="100">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="slug">Slug <span class="text-muted fw-normal">(tự sinh nếu để trống)</span></label>
            <input class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $brand->slug) }}" maxlength="120">
            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="country">Quốc gia</label>
            <input class="form-control" id="country" name="country" value="{{ old('country', $brand->country) }}" maxlength="100">
        </div>
        <div class="col-12">
            <label class="form-label" for="description">Mô tả</label>
            <textarea class="form-control" id="description" name="description" rows="3" maxlength="2000">{{ old('description', $brand->description) }}</textarea>
        </div>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.brands.index') }}" class="btn btn-light-soft">Hủy</a>
        </div>
    </form>
</div>
@endsection
