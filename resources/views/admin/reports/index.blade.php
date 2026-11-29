@extends('layouts.admin')

@section('title', 'Thống kê')

@section('content')
<form method="GET" class="kk-panel d-flex flex-wrap align-items-end gap-3 mb-4">
    <div class="kk-toggle-group">
        @foreach ($periods as $key => $label)
            <input type="radio" class="btn-check" name="period" id="p-{{ $key }}" value="{{ $key }}" @checked($period === $key) onchange="this.form.from.value='';this.form.to.value='';this.form.submit()">
            <label for="p-{{ $key }}">{{ $label }}</label>
        @endforeach
    </div>
    <div>
        <label class="form-label small mb-1" for="from">Từ ngày</label>
        <input type="date" class="form-control form-control-sm" id="from" name="from" value="{{ $from->format('Y-m-d') }}">
    </div>
    <div>
        <label class="form-label small mb-1" for="to">Đến ngày</label>
        <input type="date" class="form-control form-control-sm" id="to" name="to" value="{{ $to->format('Y-m-d') }}">
    </div>
    <button class="btn btn-primary btn-sm">Xem báo cáo</button>
    <span class="small text-muted ms-auto">Tính theo đơn <strong>đã giao</strong> trong khoảng thời gian.</span>
</form>

<div class="row g-3 mb-4">
    @foreach ([
        ['Doanh thu', vnd($totals['revenue']), 'bi-cash-stack', 'linear-gradient(135deg,#0f172a,#1e3a8a)'],
        ['Lợi nhuận gộp', vnd($totals['profit']), 'bi-graph-up-arrow', 'linear-gradient(135deg,#0891b2,#22d3ee)'],
        ['Số đơn đã giao', $totals['orders'], 'bi-bag-check', 'linear-gradient(135deg,#1d4ed8,#3b82f6)'],
        ['Biên lợi nhuận', $totals['revenue'] ? round($totals['profit'] * 100 / $totals['revenue'], 1).'%' : '—', 'bi-percent', 'linear-gradient(135deg,#15803d,#84cc16)'],
    ] as [$label, $value, $icon, $bg])
        <div class="col-sm-6 col-xl-3">
            <div class="kk-stat"><span class="ico" style="background: {{ $bg }}"><i class="bi {{ $icon }}"></i></span><div><div class="label">{{ $label }}</div><div class="value">{{ $value }}</div></div></div>
        </div>
    @endforeach
</div>

<div class="kk-panel mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-bold mb-0">Doanh thu & lợi nhuận {{ mb_strtolower($periods[$period]) }}</h6>
        <div class="d-flex align-items-center gap-3 small">
            <span><span class="kk-swatch" style="background:#000"></span> Doanh thu</span>
            <span><span class="kk-swatch" style="background:#e10600"></span> Lợi nhuận</span>
            <button class="btn btn-light-soft btn-sm" data-bs-toggle="collapse" data-bs-target="#reportTable"><i class="bi bi-table"></i> Bảng số liệu</button>
        </div>
    </div>
    <div style="height: 320px"><canvas id="revenueChart" role="img" aria-label="Biểu đồ doanh thu và lợi nhuận"></canvas></div>
    <div class="collapse mt-3" id="reportTable">
        <div class="kk-table">
            <div class="table-responsive" style="max-height: 360px">
                <table class="table table-sm">
                    <thead><tr><th>Kỳ</th><th class="text-end">Số đơn</th><th class="text-end">Doanh thu</th><th class="text-end">Giá vốn</th><th class="text-end">Lợi nhuận</th></tr></thead>
                    <tbody>
                        @foreach ($rows as $r)
                            <tr><td>{{ $r['label'] }}</td><td class="text-end">{{ $r['orders'] }}</td><td class="text-end">{{ vnd($r['revenue']) }}</td><td class="text-end">{{ vnd($r['cost']) }}</td><td class="text-end fw-semibold">{{ vnd($r['profit']) }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-4">
        <div class="kk-panel h-100">
            <h6 class="fw-bold mb-3">Giá trị tồn kho hiện tại</h6>
            <div class="mb-3"><div class="text-muted small">Tổng số lượng</div><div class="fs-4 fw-bold">{{ number_format($inventory['units'], 0, ',', '.') }} chiếc</div></div>
            <div class="mb-3"><div class="text-muted small">Theo giá vốn</div><div class="fs-4 fw-bold">{{ vnd($inventory['cost_value']) }}</div></div>
            <div><div class="text-muted small">Theo giá bán</div><div class="fs-4 fw-bold text-primary">{{ vnd($inventory['retail_value']) }}</div></div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="kk-panel h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-trophy text-warning"></i> Top bán chạy</h6>
            @php $maxQty = max(1, $top->max('sold_qty') ?? 1); @endphp
            @forelse ($top as $v)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small"><span class="fw-semibold text-truncate me-2">{{ $v->product->name }} <span class="text-muted fw-normal">· {{ $v->color }} / {{ $v->connection_type }}</span></span><span>{{ $v->sold_qty }}</span></div>
                    <div class="kk-bar"><span style="width: {{ $v->sold_qty * 100 / $maxQty }}%"></span></div>
                </div>
            @empty
                <p class="text-muted small">Chưa có dữ liệu bán hàng trong kỳ.</p>
            @endforelse
        </div>
    </div>
    <div class="col-xl-4">
        <div class="kk-panel h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-snow text-info"></i> Bán chậm (tồn nhiều, bán ít)</h6>
            @foreach ($slow as $v)
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-truncate me-2">{{ $v->product->name }} <span class="text-muted">· {{ $v->color }} / {{ $v->layout }}</span></span>
                    <span class="text-nowrap">bán {{ $v->sold_qty }} · tồn {{ $v->stock }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const rows = @json($rows);
    const money = (v) => new Intl.NumberFormat('vi-VN').format(v) + '₫';
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: rows.map(r => r.label),
            datasets: [
                { label: 'Doanh thu', data: rows.map(r => r.revenue), borderColor: '#000000', backgroundColor: 'rgba(0,0,0,.05)', fill: true, borderWidth: 2, cubicInterpolationMode: 'monotone', pointRadius: 0, pointHoverRadius: 5 },
                { label: 'Lợi nhuận', data: rows.map(r => r.profit), borderColor: '#e10600', borderWidth: 2, cubicInterpolationMode: 'monotone', pointRadius: 0, pointHoverRadius: 5 },
            ]
        },
        options: {
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: (c) => ' ' + c.dataset.label + ': ' + money(c.raw), afterBody: (items) => 'Số đơn: ' + rows[items[0].dataIndex].orders } }
            },
            scales: {
                x: { grid: { display: false }, ticks: { color: '#000000', maxRotation: 0, autoSkipPadding: 12 } },
                y: { beginAtZero: true, border: { display: false }, grid: { color: '#e4e4e7' }, ticks: { color: '#000000', callback: (v) => (v / 1e6) + 'tr' } }
            }
        }
    });
</script>
@endpush
