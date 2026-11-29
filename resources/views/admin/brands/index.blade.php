@extends('layouts.admin')

@section('title', 'Hãng bàn phím')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.brands.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Thêm hãng</a>
</div>
<div class="kk-table">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Tên hãng</th><th>Slug</th><th>Quốc gia</th><th>Số sản phẩm</th><th></th></tr></thead>
            <tbody>
                @foreach ($brands as $b)
                    <tr>
                        <td class="fw-semibold">{{ $b->name }}</td>
                        <td><code>{{ $b->slug }}</code></td>
                        <td>{{ $b->country ?? '—' }}</td>
                        <td>{{ $b->products_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.brands.edit', $b) }}" class="btn btn-light-soft btn-sm"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.brands.destroy', $b) }}" class="d-inline" data-confirm="Xóa hãng {{ $b->name }}?">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" @disabled($b->products_count > 0) title="{{ $b->products_count ? 'Còn sản phẩm, không thể xóa' : 'Xóa' }}"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
