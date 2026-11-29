@extends('layouts.admin')

@section('title', 'Đơn hàng')

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.orders.index', ['q' => $q]) }}" class="btn btn-sm {{ ! $status ? 'btn-primary' : 'btn-light-soft' }}">Tất cả ({{ $counts->sum() }})</a>
    @foreach (\App\Models\Order::STATUSES as $key => $label)
        <a href="{{ route('admin.orders.index', ['status' => $key, 'q' => $q]) }}" class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-light-soft' }}">{{ $label }} ({{ $counts[$key] ?? 0 }})</a>
    @endforeach
    <form class="ms-auto d-flex gap-2" method="GET">
        @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Mã đơn, tên, SĐT…">
        <button class="btn btn-light-soft btn-sm"><i class="bi bi-search"></i></button>
    </form>
</div>

<div class="kk-table">
    <div class="table-responsive">
        <table class="table table-hover" id="ordersTable">
            <thead><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày đặt</th><th>SP</th><th>Thanh toán</th><th>Tổng tiền</th><th>Trạng thái</th><th></th></tr></thead>
            <tbody>
                @foreach ($orders as $o)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $o) }}" class="fw-bold">{{ $o->code }}</a></td>
                        <td><div class="fw-semibold">{{ $o->recipient_name }}</div><div class="small text-muted">{{ $o->phone }}</div></td>
                        <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $o->items_count }}</td>
                        <td class="small">{{ $o->payment_method === 'cod' ? 'COD' : 'Chuyển khoản' }}</td>
                        <td class="fw-semibold">{{ vnd($o->total) }}</td>
                        <td><span class="badge text-bg-{{ $o->statusColor() }}">{{ $o->statusLabel() }}</span></td>
                        <td class="text-end text-nowrap">
                            @if ($next = $o->nextStatus())
                                <form method="POST" action="{{ route('admin.orders.status', $o) }}" class="d-inline">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $next }}">
                                    <button class="btn btn-sm btn-primary">{{ $next === 'shipping' ? 'Duyệt & giao' : 'Đã giao' }}</button>
                                </form>
                            @endif
                            <a href="{{ route('admin.orders.show', $o) }}" class="btn btn-light-soft btn-sm"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection

@push('scripts')
<script>
    // Có đơn mới qua SSE -> gợi ý tải lại danh sách
    document.addEventListener('kk:new-order', () => {
        if (document.getElementById('reloadHint')) return;
        const bar = document.createElement('div');
        bar.id = 'reloadHint';
        bar.className = 'alert alert-info d-flex align-items-center gap-2 mb-3';
        bar.innerHTML = '<i class="bi bi-bell-fill"></i> Có đơn hàng mới. <a href="" class="fw-semibold">Tải lại danh sách</a>';
        document.querySelector('main').prepend(bar);
    });
</script>
@endpush
