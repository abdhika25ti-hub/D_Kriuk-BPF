<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;

/** Owner hanya memantau stok dan mengatur batas minimum. */
class StockController extends Controller
{
    public function index(Request $request, StockService $stock)
    {
        $stock->ayam(); // pastikan barang ayam matang ada

        $tipe = array_key_exists($request->query('tipe'), StockItem::TYPES) ? $request->query('tipe') : null;

        $items = StockItem::query()
            ->when($tipe, fn ($q) => $q->where('type', $tipe))
            ->when($request->boolean('menipis'), fn ($q) => $q->active()->low())
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->query('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('code', 'like', $term)->orWhere('category', 'like', $term));
            })
            ->orderBy('type')->orderBy('name')
            ->get();

        $lowCount = StockItem::active()->low()->count();

        return view('owner.stock', compact('items', 'tipe', 'lowCount'));
    }

    public function updateMinimum(Request $request, StockItem $item)
    {
        $data = $request->validate([
            'min_stock' => ['required', 'numeric', 'min:0', 'max:999999'],
        ]);

        $item->update($data);

        return back()->with('success', 'Batas minimum '.$item->name.' diubah menjadi '.StockItem::formatNumber($data['min_stock']).' '.$item->unit.'.');
    }

    public function riwayat(Request $request)
    {
        $filters = $request->only(['tipe', 'jenis', 'item', 'dari', 'sampai', 'q']);

        $movements = StockMovement::with(['item', 'user', 'order', 'reversal'])
            ->filter($filters)
            ->latest('occurred_at')->latest('id')
            ->paginate(25)
            ->withQueryString();

        $items = StockItem::orderBy('type')->orderBy('name')->get(['id', 'name', 'type']);

        return view('owner.stock-history', compact('movements', 'items', 'filters'));
    }
}
