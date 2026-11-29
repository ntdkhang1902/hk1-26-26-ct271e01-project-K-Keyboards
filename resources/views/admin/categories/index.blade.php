@extends('layouts.admin')

@section('title', 'Danh mục')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm danh mục</a>
</div>
<div class="kk-table">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Danh mục</th><th>Slug</th><th>Mô tả</th><th>Số sản phẩm</th><th></th></tr></thead>
            <tbody>
                @foreach ($categories as $c)
                    <tr>
                        <td class="fw-semibold"><i class="bi {{ $c->icon ?? 'bi-keyboard' }} text-primary me-2"></i>{{ $c->name }}</td>
                        <td><code>{{ $c->slug }}</code></td>
                        <td class="small text-muted">{{ \Illuminate\Support\Str::limit($c->description, 60) }}</td>
                        <td>{{ $c->products_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-light-soft btn-sm"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline" data-confirm="Xóa danh mục {{ $c->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" @disabled($c->products_count > 0) title="{{ $c->products_count ? 'Còn sản phẩm, không thể xóa' : 'Xóa' }}"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
