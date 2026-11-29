@extends('layouts.admin')

@section('title', 'Banner trang chủ')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted mb-0">Các banner <strong>đang bật</strong> sẽ trượt trên trang chủ theo thứ tự bên dưới. Kích thước ảnh khuyến nghị <strong>1600 × 600 px</strong>, phần chữ nằm bên trái.</p>
    <div class="d-flex gap-2">
        <a href="{{ route('home') }}" target="_blank" class="btn btn-light-soft"><i class="bi bi-eye"></i> Xem trang chủ</a>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm banner</a>
    </div>
</div>

<div class="kk-table">
    @forelse ($banners as $i => $banner)
        <div class="d-flex flex-wrap flex-md-nowrap align-items-center gap-3 p-3 {{ $loop->last ? '' : 'border-bottom' }} {{ $banner->is_active ? '' : 'opacity-50' }}">
            <div class="d-flex flex-md-column gap-1">
                <form method="POST" action="{{ route('admin.banners.move', $banner) }}">@csrf @method('PATCH')<input type="hidden" name="direction" value="up"><button class="btn btn-light-soft btn-sm" @disabled($loop->first) title="Lên"><i class="bi bi-chevron-up"></i></button></form>
                <form method="POST" action="{{ route('admin.banners.move', $banner) }}">@csrf @method('PATCH')<input type="hidden" name="direction" value="down"><button class="btn btn-light-soft btn-sm" @disabled($loop->last) title="Xuống"><i class="bi bi-chevron-down"></i></button></form>
            </div>
            <div class="kk-banner-thumb"><img src="{{ $banner->imageUrl() }}" alt=""></div>
            <div class="flex-grow-1 min-w-0">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="kk-chip">#{{ $i + 1 }}</span>
                    <span class="badge {{ $banner->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $banner->is_active ? 'Đang hiển thị' : 'Đã tắt' }}</span>
                </div>
                <div class="fw-bold">{{ $banner->title }}</div>
                <div class="small text-muted text-truncate">{{ $banner->subtitle }}</div>
                @if ($banner->link)<div class="small"><i class="bi bi-link-45deg"></i> {{ $banner->button_text ?: 'Xem ngay' }} → <code>{{ $banner->link }}</code></div>@endif
            </div>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">@csrf @method('PATCH')
                    <button class="btn btn-light-soft btn-sm" title="{{ $banner->is_active ? 'Tắt' : 'Bật' }}"><i class="bi {{ $banner->is_active ? 'bi-eye-slash' : 'bi-eye' }}"></i></button>
                </form>
                <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-light-soft btn-sm"><i class="bi bi-pencil"></i> Sửa / đổi ảnh</a>
                <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" data-confirm="Xóa banner này?">@csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm" title="Xóa"><i class="bi bi-trash3"></i></button>
                </form>
            </div>
        </div>
    @empty
        <div class="kk-empty"><i class="bi bi-images"></i><p class="mt-2">Chưa có banner nào.</p></div>
    @endforelse
</div>
@endsection
