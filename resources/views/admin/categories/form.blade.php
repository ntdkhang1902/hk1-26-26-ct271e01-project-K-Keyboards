@extends('layouts.admin')

@section('title', $category->exists ? 'Sửa danh mục '.$category->name : 'Thêm danh mục')

@section('content')
<div class="kk-panel" style="max-width: 720px">
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="row g-3">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <div class="col-md-6">
            <label class="form-label" for="name">Tên danh mục</label>
            <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="100">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="slug">Slug <span class="text-muted fw-normal">(tự sinh nếu để trống)</span></label>
            <input class="form-control @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" maxlength="120">
            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label" for="icon">Biểu tượng (Bootstrap Icons)</label>
            <input class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon" value="{{ old('icon', $category->icon) }}" placeholder="bi-keyboard">
            @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12">
            <label class="form-label" for="description">Mô tả</label>
            <textarea class="form-control" id="description" name="description" rows="3" maxlength="2000">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary">Lưu</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-light-soft">Hủy</a>
        </div>
    </form>
</div>
@endsection
