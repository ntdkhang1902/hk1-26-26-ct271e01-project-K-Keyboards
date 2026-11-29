@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @foreach ([
        ['Doanh thu tháng này', vnd($stats['revenue_month']), 'bi-cash-stack', 'linear-gradient(135deg,#0f172a,#1e3a8a)', 'Tính theo đơn đã giao'],
        ['Đơn chờ duyệt', $stats['orders_pending'], 'bi-hourglass-split', 'linear-gradient(135deg,#ea580c,#f43f1e)', $stats['orders_shipping'].' đơn đang giao'],
        ['Đơn hôm nay', $stats['orders_today'], 'bi-bag-check', 'linear-gradient(135deg,#1d4ed8,#3b82f6)', $stats['customers'].' khách hàng'],
        ['Sắp hết hàng', $stats['low_stock'], 'bi-exclamation-triangle', 'linear-gradient(135deg,#0891b2,#22d3ee)', $stats['products'].' sản phẩm đang bán'],
    ] as [$label, $value, $icon, $bg, $sub])
        <div class="col-sm-6 col-xl-3">
            <div class="kk-stat">
                <span class="ico" style="background: {{ $bg }}"><i class="bi {{ $icon }}"></i></span>
                <div>
                    <div class="label">{{ $label }}</div>
                    <div class="value">{{ $value }}</div>
                    <div class="small text-muted">{{ $sub }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="kk-panel h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0 fw-bold">Giá trị đơn đặt 14 ngày gần nhất</h6>
                <a href="{{ route('admin.reports.index') }}" class="small">Xem thống kê chi tiết →</a>
            </div>
            <div style="height: 280px"><canvas id="chart14" aria-label="Biểu đồ giá trị đơn 14 ngày" role="img"></canvas></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="kk-panel h-100">
            <h6 class="fw-bold mb-3">Tồn kho thấp</h6>
            @foreach ($lowStock as $v)
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="flex-grow-1 small">
                        <div class="fw-semibold">{{ $v->product->name }}</div>
                        <div class="text-muted">{{ $v->label() }}</div>
                    </div>
                    <span class="badge {{ $v->stock === 0 ? 'text-bg-secondary' : 'text-bg-warning' }}">{{ $v->stock === 0 ? 'Hết hàng' : 'Còn '.$v->stock }}</span>
                </div>
            @endforeach
            <a href="{{ route('admin.inventory.index') }}" class="btn btn-light-soft btn-sm w-100">Nhập kho</a>
        </div>
    </div>
    <div class="col-12">
        <div class="kk-table">
            <div class="d-flex justify-content-between align-items-center p-3">
                <h6 class="fw-bold mb-0">Đơn hàng mới nhất</h6>
                <a href="{{ route('admin.orders.index') }}" class="small">Tất cả đơn →</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Mã</th><th>Khách hàng</th><th>Ngày</th><th>Tổng</th><th>Trạng thái</th></tr></thead>
                    <tbody>
                        @foreach ($latestOrders as $o)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $o) }}" class="fw-bold">{{ $o->code }}</a></td>
                                <td>{{ $o->user->name }}</td>
                                <td>{{ $o->created_at->format('d/m H:i') }}</td>
                                <td>{{ vnd($o->total) }}</td>
                                <td><span class="badge text-bg-{{ $o->statusColor() }}">{{ $o->statusLabel() }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('chart14'), {
        type: 'bar',
        data: {
            labels: @json(array_keys($chart)),
            datasets: [{ label: 'Giá trị đơn', data: @json(array_values($chart)), backgroundColor: '#000000', borderRadius: { topLeft: 4, topRight: 4 }, borderSkipped: 'bottom', maxBarThickness: 28 }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (c) => new Intl.NumberFormat('vi-VN').format(c.raw) + '₫' } }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#000000' } },
                y: { border: { display: false }, grid: { color: '#e4e4e7' }, ticks: { color: '#000000', callback: (v) => (v / 1e6) + 'tr' } }
            }
        }
    });
</script>
@endpush
