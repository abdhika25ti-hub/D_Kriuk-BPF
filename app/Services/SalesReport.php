<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderDetail;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Semua angka penjualan dihitung dari pesanan yang pembayarannya sudah
 * dikonfirmasi kasir (payment_status = Lunas), berdasarkan waktu konfirmasi.
 */
class SalesReport
{
    public const PERIODS = [
        'harian' => 'Harian',
        'mingguan' => 'Mingguan',
        'bulanan' => 'Bulanan',
    ];

    /** @return array{0:Carbon,1:Carbon} */
    public function range(string $period, CarbonInterface $date): array
    {
        $date = Carbon::instance($date);

        return match ($period) {
            'mingguan' => [$date->copy()->startOfWeek(Carbon::MONDAY), $date->copy()->endOfWeek(Carbon::SUNDAY)],
            'bulanan' => [$date->copy()->startOfMonth(), $date->copy()->endOfMonth()],
            default => [$date->copy()->startOfDay(), $date->copy()->endOfDay()],
        };
    }

    /** @return array{transactions:int,revenue:float,items:int,chicken:int} */
    public function summary(CarbonInterface $from, CarbonInterface $to): array
    {
        $orders = Order::paid()->whereBetween('paid_at', [$from, $to]);

        $lines = OrderDetail::query()
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->where('orders.payment_status', Order::PAY_PAID)
            ->whereBetween('orders.paid_at', [$from, $to]);

        return [
            'transactions' => (clone $orders)->count(),
            'revenue' => (float) (clone $orders)->sum('total_price'),
            'items' => (int) (clone $lines)->sum('order_details.quantity'),
            'chicken' => (int) (clone $lines)->where('order_details.category', OrderDetail::CAT_AYAM)->sum('order_details.quantity'),
        ];
    }

    /**
     * Satu baris per hari di rentang (hari tanpa penjualan tetap muncul, bernilai 0).
     *
     * @return array<int, array{date:Carbon,transactions:int,revenue:float}>
     */
    public function daily(CarbonInterface $from, CarbonInterface $to): array
    {
        $byDay = Order::paid()
            ->whereBetween('paid_at', [$from, $to])
            ->get(['id', 'total_price', 'paid_at'])
            ->groupBy(fn ($o) => $o->paid_at->format('Y-m-d'));

        $rows = [];
        for ($d = Carbon::instance($from)->startOfDay(); $d->lte($to); $d->addDay()) {
            $orders = $byDay->get($d->format('Y-m-d'), collect());

            $rows[] = [
                'date' => $d->copy(),
                'transactions' => $orders->count(),
                'revenue' => (float) $orders->sum('total_price'),
            ];
        }

        return $rows;
    }

    /** Produk terlaris berdasarkan jumlah terjual. */
    public function topProducts(CarbonInterface $from, CarbonInterface $to, int $limit = 10)
    {
        return OrderDetail::query()
            ->join('orders', 'orders.id', '=', 'order_details.order_id')
            ->where('orders.payment_status', Order::PAY_PAID)
            ->whereBetween('orders.paid_at', [$from, $to])
            ->select(
                'order_details.product_name',
                'order_details.category',
                DB::raw('SUM(order_details.quantity) as qty'),
                DB::raw('SUM(order_details.subtotal) as revenue')
            )
            ->groupBy('order_details.product_name', 'order_details.category')
            ->orderByDesc('qty')
            ->orderBy('order_details.product_name')
            ->limit($limit)
            ->get();
    }
}
