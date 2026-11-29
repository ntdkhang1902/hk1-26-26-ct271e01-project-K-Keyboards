<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Server-Sent Events /sse/orders
 *  - Khach hang: nhan su kien "order-status" khi don cua minh doi trang thai.
 *  - Admin: nhan them su kien "new-order" khi co don moi.
 *
 * Moc thoi gian da gui duoc luu trong "id" cua su kien; trinh duyet tu gui lai qua header
 * Last-Event-ID khi ket noi lai nen khong bo sot su kien.
 * SSE_HOLD_SECONDS = so giay giu ket noi (0 = tra ngay roi de trinh duyet tu ket noi lai,
 * phu hop voi "php artisan serve" chi xu ly 1 request mot luc).
 */
class SseController extends Controller
{
    public function orders(Request $request): StreamedResponse
    {
        $user = $request->user();
        $hold = (int) config('shop.sse_hold_seconds');
        $lastId = $request->header('Last-Event-ID', $request->query('since'));
        // Lam viec theo giay tron (cot timestamp trong CSDL khong luu mili-giay)
        $since = is_numeric($lastId) ? Carbon::createFromTimestamp((int) $lastId, config('app.timezone')) : now()->subSecond()->startOfSecond();

        // Giai phong session de khong chan cac request khac cua cung nguoi dung
        $request->session()->save();

        return response()->stream(function () use ($user, $hold, $since) {
            $cursor = $since->copy();
            $deadline = microtime(true) + $hold;

            echo "retry: 3000\n\n";
            do {
                $now = now()->subSecond()->startOfSecond(); // chi xet cac giay da troi qua tron ven
                foreach ($this->collect($user->id, $user->isAdmin(), $cursor, $now) as [$event, $data]) {
                    echo "event: {$event}\n";
                    echo 'data: '.json_encode($data, JSON_UNESCAPED_UNICODE)."\n\n";
                }
                $cursor = $now;
                echo 'id: '.$cursor->getTimestamp()."\n\n";

                if (ob_get_level() > 0) {
                    ob_flush();
                }
                flush();

                if (connection_aborted() || microtime(true) >= $deadline) {
                    break;
                }
                sleep(2);
            } while (true);
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache, no-transform',
            'X-Accel-Buffering' => 'no', // tat buffer cua Nginx
            'Connection' => 'keep-alive',
        ]);
    }

    /** @return array<int, array{0: string, 1: array}> */
    private function collect(int $userId, bool $isAdmin, Carbon $from, Carbon $to): array
    {
        $events = [];

        $mine = Order::where('user_id', $userId)
            ->where('updated_at', '>', $from)->where('updated_at', '<=', $to)
            ->whereColumn('updated_at', '>', 'created_at')
            ->get(['id', 'code', 'status', 'updated_at']);
        foreach ($mine as $o) {
            $events[] = ['order-status', [
                'id' => $o->id,
                'code' => $o->code,
                'status' => $o->status,
                'label' => $o->statusLabel(),
                'color' => $o->statusColor(),
                'url' => route('orders.show', $o),
            ]];
        }

        if ($isAdmin) {
            $new = Order::with('user:id,name')
                ->where('created_at', '>', $from)->where('created_at', '<=', $to)
                ->get(['id', 'code', 'user_id', 'total', 'created_at']);
            foreach ($new as $o) {
                $events[] = ['new-order', [
                    'id' => $o->id,
                    'code' => $o->code,
                    'customer' => $o->user->name,
                    'total' => vnd($o->total),
                    'url' => route('admin.orders.show', $o),
                ]];
            }
        }

        return $events;
    }
}
