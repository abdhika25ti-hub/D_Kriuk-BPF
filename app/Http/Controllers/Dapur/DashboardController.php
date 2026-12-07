<?php

namespace App\Http\Controllers\Dapur;

use App\Http\Controllers\Controller;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Services\StockService;

class DashboardController extends Controller
{
    public function __invoke(StockService $stock)
    {
        $ayam = $stock->ayam();

        $lowItems = StockItem::active()
            ->whereIn('type', [StockItem::TYPE_BAHAN, StockItem::TYPE_PERLENGKAPAN])
            ->low()
            ->orderBy('quantity')
            ->limit(10)
            ->get();

        $counts = [
            'bahan' => StockItem::active()->ofType(StockItem::TYPE_BAHAN)->count(),
            'bahan_low' => StockItem::active()->ofType(StockItem::TYPE_BAHAN)->low()->count(),
            'perlengkapan' => StockItem::active()->ofType(StockItem::TYPE_PERLENGKAPAN)->count(),
            'perlengkapan_low' => StockItem::active()->ofType(StockItem::TYPE_PERLENGKAPAN)->low()->count(),
        ];

        $today = [
            'masak' => (float) StockMovement::where('stock_item_id', $ayam->id)
                ->where('type', StockMovement::MASUK)
                ->where('occurred_at', '>=', now()->startOfDay())
                ->sum('quantity_change'),
            'terjual' => abs((float) StockMovement::where('stock_item_id', $ayam->id)
                ->where('type', StockMovement::KELUAR)
                ->whereNotNull('order_id')
                ->where('occurred_at', '>=', now()->startOfDay())
                ->sum('quantity_change')),
        ];

        $recent = StockMovement::with(['item', 'user'])
            ->latest('occurred_at')->latest('id')
            ->limit(8)
            ->get();

        return view('dapur.dashboard', compact('ayam', 'lowItems', 'counts', 'today', 'recent'));
    }
}
