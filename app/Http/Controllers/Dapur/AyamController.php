<?php

namespace App\Http\Controllers\Dapur;

use App\Exceptions\InsufficientStockException;
use App\Http\Controllers\Controller;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;

class AyamController extends Controller
{
    public function __construct(private StockService $stock)
    {
    }

    public function index(Request $request)
    {
        $ayam = $this->stock->ayam();

        $jenis = array_key_exists($request->query('jenis'), StockMovement::TYPES)
            ? $request->query('jenis')
            : null;

        $movements = StockMovement::with(['user', 'order', 'reversal', 'reversalOf'])
            ->where('stock_item_id', $ayam->id)
            ->when($jenis, fn ($q) => $q->where('type', $jenis))
            ->latest('occurred_at')->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('dapur.ayam', compact('ayam', 'movements', 'jenis'));
    }

    public function tambah(Request $request)
    {
        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1', 'max:9999'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $this->stock->masuk(
            $this->stock->ayam(),
            (float) $data['jumlah'],
            $data['keterangan'] ?: 'Hasil memasak',
            $request->user()
        );

        return back()->with('success', $data['jumlah'].' potong ayam matang ditambahkan.');
    }

    public function koreksi(Request $request)
    {
        $data = $request->validate([
            'stok_baru' => ['required', 'integer', 'min:0', 'max:99999'],
            'alasan' => ['required', 'string', 'min:5', 'max:255'],
        ]);

        $this->stock->koreksi(
            $this->stock->ayam(),
            (float) $data['stok_baru'],
            $data['alasan'],
            $request->user()
        );

        return back()->with('success', 'Stok ayam dikoreksi menjadi '.$data['stok_baru'].' potong.');
    }
}
