@php
    $flow = ['pending' => ['bi-hourglass-split', 'Chờ duyệt'], 'shipping' => ['bi-truck', 'Đang giao'], 'delivered' => ['bi-house-check', 'Đã giao']];
    $order_ = array_keys($flow);
    $reached = array_search($order->status, $order_, true);
@endphp
<div class="kk-steps {{ $order->status === 'cancelled' ? 'cancelled' : '' }}" id="orderSteps" data-status="{{ $order->status }}">
    @foreach ($flow as $key => [$icon, $label])
        <div class="step {{ $reached !== false && array_search($key, $order_, true) <= $reached ? 'done' : '' }}" data-step="{{ $key }}">
            <div class="dot"><i class="bi {{ $icon }}"></i></div>{{ $label }}
        </div>
    @endforeach
</div>
