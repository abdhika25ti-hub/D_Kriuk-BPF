<?php

namespace App\Http\Controllers\Dapur;

use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use InvalidArgumentException;

class MovementController extends Controller
{
    public function __construct(private StockService $stock)
    {
    }

    /** Form barang masuk atau barang keluar. */
    public function form(Request $request, string $mode)
    {
        $items = StockItem::active()
            ->whereIn('type', [StockItem::TYPE_BAHAN, StockItem::TYPE_PERLENGKAPAN])
            ->orderBy('type')->orderBy('name')
            ->get();

        $recent = StockMovement::with(['item', 'user'])
            ->where('type', $mode === 'masuk' ? StockMovement::MASUK : StockMovement::KELUAR)
            ->whereHas('item', fn ($q) => $q->where('type', '!=', StockItem::TYPE_AYAM))
            ->latest('occurred_at')->latest('id')
            ->limit(8)
            ->get();

        $selected = (int) $request->query('item');

        return view('dapur.movement', compact('mode', 'items', 'recent', 'selected'));
    }

    public function store(Request $request, string $mode)
    {
        $data = $request->validate([
            'stock_item_id' => [
                'required',
                Rule::exists('stock_items', 'id')
                    ->whereIn('type', [StockItem::TYPE_BAHAN, StockItem::TYPE_PERLENGKAPAN])
                    ->where('is_active', true),
            ],
            'jumlah' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'tanggal' => ['nullable', 'date', 'before_or_equal:today'],
            'keterangan' => ['required', 'string', 'min:3', 'max:255'],
        ]);

        $item = StockItem::findOrFail($data['stock_item_id']);
        $at = Carbon::parse($data['tanggal'] ?? now()->toDateString())->setTimeFrom(now());
        $amount = (float) $data['jumlah'];

        try {
            if ($mode === 'masuk') {
                $this->stock->masuk($item, $amount, $data['keterangan'], $request->user(), $at);
                $message = 'Barang masuk dicatat: '.$item->name.' +'.StockItem::formatNumber($amount).' '.$item->unit.'.';
            } else {
                $this->stock->keluar($item, $amount, $data['keterangan'], $request->user(), $at);
                $message = 'Barang keluar dicatat: '.$item->name.' -'.StockItem::formatNumber($amount).' '.$item->unit.'.';
            }
        } catch (InsufficientStockException $e) {
            return back()->withInput()->withErrors(['jumlah' => $e->getMessage()]);
        }

        return redirect()->route("dapur.$mode")->with('success', $message);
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

        return view('dapur.history', compact('movements', 'items', 'filters'));
    }

    public function batal(Request $request, StockMovement $movement)
    {
        $data = $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        try {
            $this->stock->batalkan($movement, $data['alasan'], $request->user());
        } catch (InsufficientStockException $e) {
            return back()->with('error', 'Tidak bisa dibatalkan. '.$e->getMessage());
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Catatan stok dibatalkan.');
    }
}
