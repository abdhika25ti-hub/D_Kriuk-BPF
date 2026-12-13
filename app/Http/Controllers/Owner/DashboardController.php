<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\StockItem;
use App\Services\SalesReport;
use App\Services\StockService;

class DashboardController extends Controller
{
    public function __invoke(SalesReport $report, StockService $stock)
    {
        [$todayFrom, $todayTo] = $report->range('harian', now());
        [$weekFrom, $weekTo] = $report->range('mingguan', now());
        [$monthFrom, $monthTo] = $report->range('bulanan', now());

        $today = $report->summary($todayFrom, $todayTo);
        $today['completed'] = Order::paid()
            ->whereBetween('paid_at', [$todayFrom, $todayTo])
            ->where('order_status', Order::ST_DONE)
            ->count();

        $periods = [
            'Hari ini' => $today,
            'Minggu ini' => $report->summary($weekFrom, $weekTo),
            'Bulan ini' => $report->summary($monthFrom, $monthTo),
        ];

        $chart = $report->daily(now()->subDays(6)->startOfDay(), now()->endOfDay());
        $chartMax = max(1, collect($chart)->max('revenue'));

        $top = $report->topProducts($monthFrom, $monthTo, 5);

        $lowItems = StockItem::active()->low()->orderBy('quantity')->limit(8)->get();
        $ayam = $stock->ayam();

        $recent = Order::withSum('details as item_count', 'quantity')->latest()->limit(6)->get();

        return view('owner.dashboard', compact('today', 'periods', 'chart', 'chartMax', 'top', 'lowItems', 'ayam', 'recent'));
    }
}
