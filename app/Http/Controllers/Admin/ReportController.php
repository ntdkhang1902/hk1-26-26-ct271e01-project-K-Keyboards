<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KeyboardVariant;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * Thong ke doanh thu & loi nhuan tinh theo cac don DA GIAO (theo ngay giao).
 * Gom nhom bang PHP de chay giong nhau tren SQLite / MySQL / PostgreSQL.
 */
class ReportController extends Controller
{
    public const PERIODS = ['day' => 'Theo ngày', 'week' => 'Theo tuần', 'month' => 'Theo tháng', 'year' => 'Theo năm'];

    public function index(Request $request)
    {
        $data = $request->validate([
            'period' => ['nullable', 'in:day,week,month,year'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $period = $data['period'] ?? 'day';
        $defaultFrom = match ($period) {
            'day' => now()->subDays(29),
            'week' => now()->subWeeks(11)->startOfWeek(),
            'month' => now()->subMonths(11)->startOfMonth(),
            'year' => now()->subYears(4)->startOfYear(),
        };
        $from = isset($data['from']) ? Carbon::parse($data['from'])->startOfDay() : $defaultFrom->startOfDay();
        $to = isset($data['to']) ? Carbon::parse($data['to'])->endOfDay() : now()->endOfDay();

        $orders = Order::with('items')
            ->where('status', Order::STATUS_DELIVERED)
            ->whereBetween('delivered_at', [$from, $to])
            ->get();

        $keyOf = fn (Carbon $d) => match ($period) {
            'day' => $d->format('d/m/Y'),
            'week' => 'Tuần '.$d->isoWeek().'/'.$d->isoWeekYear(),
            'month' => $d->format('m/Y'),
            'year' => $d->format('Y'),
        };

        // Tao san cac moc thoi gian de bieu do khong bi khuyet
        $rows = [];
        for ($cursor = $from->copy(); $cursor <= $to; $cursor = match ($period) {
            'day' => $cursor->addDay(), 'week' => $cursor->addWeek(), 'month' => $cursor->addMonthNoOverflow(), 'year' => $cursor->addYearNoOverflow(),
        }) {
            $rows[$keyOf($cursor)] = ['label' => $keyOf($cursor), 'orders' => 0, 'revenue' => 0, 'cost' => 0, 'profit' => 0];
        }
        $rows[$keyOf($to)] ??= ['label' => $keyOf($to), 'orders' => 0, 'revenue' => 0, 'cost' => 0, 'profit' => 0];

        foreach ($orders as $order) {
            $k = $keyOf($order->delivered_at);
            $rows[$k] ??= ['label' => $k, 'orders' => 0, 'revenue' => 0, 'cost' => 0, 'profit' => 0];
            $revenue = $order->items->sum('line_total');
            $cost = $order->items->sum(fn ($i) => $i->unit_cost * $i->quantity);
            $rows[$k]['orders']++;
            $rows[$k]['revenue'] += $revenue;
            $rows[$k]['cost'] += $cost;
            $rows[$k]['profit'] += $revenue - $cost;
        }
        $rows = array_values($rows);

        // Top ban chay / ban cham theo phien ban trong khoang thoi gian
        $sold = OrderItem::whereIn('order_id', $orders->pluck('id'))
            ->selectRaw('keyboard_variant_id, SUM(quantity) as qty, SUM(line_total) as revenue')
            ->groupBy('keyboard_variant_id')
            ->pluck('qty', 'keyboard_variant_id');
        $soldRevenue = OrderItem::whereIn('order_id', $orders->pluck('id'))
            ->selectRaw('keyboard_variant_id, SUM(line_total) as revenue')
            ->groupBy('keyboard_variant_id')
            ->pluck('revenue', 'keyboard_variant_id');

        $variants = KeyboardVariant::with('product:id,name,slug')
            ->where('is_active', true)
            ->get()
            ->map(function ($v) use ($sold, $soldRevenue) {
                $v->sold_qty = (int) ($sold[$v->id] ?? 0);
                $v->sold_revenue = (int) ($soldRevenue[$v->id] ?? 0);

                return $v;
            });

        return view('admin.reports.index', [
            'period' => $period,
            'periods' => self::PERIODS,
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'totals' => [
                'orders' => $orders->count(),
                'revenue' => array_sum(array_column($rows, 'revenue')),
                'profit' => array_sum(array_column($rows, 'profit')),
                'cost' => array_sum(array_column($rows, 'cost')),
            ],
            'top' => $variants->sortByDesc('sold_qty')->filter(fn ($v) => $v->sold_qty > 0)->take(10),
            'slow' => $variants->sortBy([['sold_qty', 'asc'], ['stock', 'desc']])->take(10),
            'inventory' => [
                'units' => KeyboardVariant::sum('stock'),
                'cost_value' => KeyboardVariant::selectRaw('SUM(stock * cost_price) as v')->value('v') ?? 0,
                'retail_value' => KeyboardVariant::selectRaw('SUM(stock * price) as v')->value('v') ?? 0,
            ],
        ]);
    }
}
