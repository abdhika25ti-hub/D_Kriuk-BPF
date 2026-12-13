<?php

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Services\StockService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    /** Tab di dashboard kasir. */
    public const TABS = [
        'semua' => 'Semua',
        'menunggu' => 'Menunggu Pembayaran',
        'disiapkan' => 'Sedang Disiapkan',
        'siap' => 'Siap Diambil',
        'selesai' => 'Selesai',
    ];

    public function __construct(private StockService $stock)
    {
    }

    public function index(Request $request)
    {
        $tab = array_key_exists($request->query('status'), self::TABS)
            ? $request->query('status')
            : 'semua';

        $orders = $this->forTab(Order::query(), $tab)
            ->with('details')
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $counts = [];
        foreach (array_keys(self::TABS) as $key) {
            $counts[$key] = $this->forTab(Order::query(), $key)->count();
        }

        $tabs = self::TABS;
        $ayam = $this->stock->ayam();

        return view('kasir.index', compact('orders', 'tabs', 'tab', 'counts', 'ayam'));
    }

    public function detail($id)
    {
        $order = Order::with('details')->findOrFail($id);
        $ayam = $this->stock->ayam();

        return view('kasir.detail', compact('order', 'ayam'));
    }

    /**
     * Konfirmasi pembayaran. Stok ayam berkurang tepat satu kali, di sini saja.
     * Baris pesanan dikunci supaya klik ganda tidak memotong stok dua kali.
     */
    public function konfirmasiPembayaran(Request $request, $id)
    {
        try {
            DB::transaction(function () use ($request, $id) {
                $order = Order::whereKey($id)->lockForUpdate()->firstOrFail();

                if ($order->payment_status !== Order::PAY_PENDING) {
                    throw new DomainException('Pembayaran sudah dikonfirmasi.');
                }

                $chicken = $order->chickenQuantity();

                if ($chicken > 0) {
                    $this->stock->keluar(
                        $this->stock->ayam(),
                        $chicken,
                        'Pesanan '.$order->order_code,
                        $request->user(),
                        null,
                        $order->id
                    );
                }

                $order->update([
                    'payment_status' => Order::PAY_PAID,
                    'order_status' => Order::ST_PREP,
                    'paid_at' => now(),
                    'confirmed_by' => $request->user()->id,
                ]);
            });
        } catch (InsufficientStockException $e) {
            return redirect()
                ->route('kasir.detail', $id)
                ->with('error', $e->getMessage().' Minta petugas dapur menambah stok ayam, lalu konfirmasi lagi.');
        } catch (DomainException $e) {
            return redirect()->route('kasir.detail', $id)->with('error', $e->getMessage());
        }

        return redirect()
            ->route('kasir.detail', $id)
            ->with('success', 'Pembayaran berhasil dikonfirmasi!');
    }

    public function siapDiambil($id)
    {
        return $this->moveStatus($id, Order::ST_PREP, Order::ST_READY, 'Pesanan siap diambil.');
    }

    public function selesai($id)
    {
        return $this->moveStatus($id, Order::ST_READY, Order::ST_DONE, 'Pesanan selesai.');
    }

    /** Ubah status pesanan hanya dari status yang benar dan sudah lunas. */
    private function moveStatus($id, string $from, string $to, string $message)
    {
        $moved = DB::transaction(function () use ($id, $from, $to) {
            $order = Order::whereKey($id)->lockForUpdate()->firstOrFail();

            if (! $order->isPaid() || $order->order_status !== $from) {
                return false;
            }

            $order->update(['order_status' => $to]);

            return true;
        });

        return redirect()
            ->route('kasir.detail', $id)
            ->with($moved ? 'success' : 'error', $moved ? $message : 'Status pesanan tidak bisa diubah dari kondisi sekarang.');
    }

    private function forTab($query, string $tab)
    {
        return match ($tab) {
            'menunggu' => $query->where('payment_status', Order::PAY_PENDING),
            'disiapkan' => $query->where('order_status', Order::ST_PREP),
            'siap' => $query->where('order_status', Order::ST_READY),
            'selesai' => $query->where('order_status', Order::ST_DONE),
            default => $query,
        };
    }
}
