@extends('layouts.admin')

@section('title', 'Bàn phím')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
    <form class="d-flex flex-wrap gap-2" method="GET">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" style="max-width: 240px" placeholder="Tên hoặc mã…">
        <select name="brand" class="form-select" style="max-width: 170px">
            <option value="">Mọi hãng</option>
            @foreach ($brands as $b)<option value="{{ $b->id }}" @selected(request('brand') == $b->id)>{{ $b->name }}</option>@endforeach
        </select>
        <select name="category" class="form-select" style="max-width: 170px">
            <option value="">Mọi danh mục</option>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
        </select>
        <select name="status" class="form-select" style="max-width: 150px">
            <option value="">Mọi trạng thái</option>
            <option value="active" @selected(request('status') === 'active')>Đang bán</option>
            <option value="hidden" @selected(request('status') === 'hidden')>Đang ẩn</option>
        </select>
        <button class="btn btn-light-soft"><i class="bi bi-funnel"></i> Lọc</button>
    </form>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm bàn phím</a>
</div>

<div class="kk-table">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Sản phẩm</th><th>Hãng / Danh mục</th><th>Phiên bản</th><th>Tồn kho</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
                @foreach ($products as $p)
                    <tr class="{{ $p->is_active ? '' : 'opacity-50' }}">
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="kk-thumb-sm"><img src="{{ $p->imageUrl() }}" alt=""></div>
                                <div>
                                    <div class="fw-semibold">{{ $p->name }} @if ($p->is_featured)<i class="bi bi-fire text-warning" title="Nổi bật"></i>@endif</div>
                                    <div class="small text-muted">{{ $p->code }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small">{{ $p->brand->name }}<br><span class="text-muted">{{ $p->category->name }}</span></td>
                        <td>{{ $p->variants_count }}</td>
                        <td><span class="{{ (int) $p->stock_total === 0 ? 'text-danger fw-semibold' : '' }}">{{ (int) $p->stock_total }}</span></td>
                        <td><span class="badge {{ $p->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $p->is_active ? 'Đang bán' : 'Đang ẩn' }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('products.show', $p) }}" target="_blank" class="btn btn-light-soft btn-sm" title="Xem"><i class="bi bi-box-arrow-up-right"></i></a>
                            <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-light-soft btn-sm" title="Sửa"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.products.toggle', $p) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-light-soft btn-sm" title="{{ $p->is_active ? 'Ẩn' : 'Hiện' }}"><i class="bi {{ $p->is_active ? 'bi-eye-slash' : 'bi-eye' }}"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
