<?php

namespace App\Services;

use App\Exceptions\InsufficientStockException;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Satu-satunya pintu perubahan stok. Setiap perubahan:
 *  - berjalan dalam transaksi database,
 *  - mengunci baris barang (anti klik ganda / proses bersamaan),
 *  - menolak stok negatif,
 *  - menulis riwayat (sebelum, sesudah, petugas, keterangan).
 */
class StockService
{
    public const AYAM_CODE = 'AYM-0001';

    /** Barang "Ayam Matang". Dibuat otomatis jika belum ada. */
    public function ayam(): StockItem
    {
        return StockItem::firstOrCreate(
            ['type' => StockItem::TYPE_AYAM, 'name' => 'Ayam Matang'],
            [
                'code' => self::AYAM_CODE,
                'category' => 'Ayam',
                'unit' => 'Potong',
                'quantity' => 0,
                'min_stock' => 10,
                'is_active' => true,
            ]
        );
    }

    /** Buat barang baru. Stok awal dicatat sebagai pergerakan "masuk". */
    public function createItem(array $data, ?User $user, float $initialStock = 0): StockItem
    {
        return DB::transaction(function () use ($data, $user, $initialStock) {
            $item = StockItem::create($data + ['quantity' => 0]);

            $item->update([
                'code' => StockItem::PREFIX[$item->type].'-'.str_pad((string) $item->id, 4, '0', STR_PAD_LEFT),
            ]);

            if ($initialStock > 0) {
                $this->masuk($item, $initialStock, 'Stok awal', $user);
            }

            return $item->refresh();
        });
    }

    public function masuk(StockItem $item, float $amount, ?string $note, ?User $user, ?CarbonInterface $at = null): StockMovement
    {
        $this->assertPositive($amount);

        return $this->apply($item, StockMovement::MASUK, $amount, $note, $user, $at);
    }

    public function keluar(
        StockItem $item,
        float $amount,
        ?string $note,
        ?User $user,
        ?CarbonInterface $at = null,
        ?int $orderId = null,
    ): StockMovement {
        $this->assertPositive($amount);

        return $this->apply($item, StockMovement::KELUAR, -$amount, $note, $user, $at, $orderId);
    }

    /** Koreksi: stok diubah ke angka sebenarnya, wajib dengan alasan. */
    public function koreksi(StockItem $item, float $target, string $reason, ?User $user): StockMovement
    {
        if ($target < 0) {
            throw new InvalidArgumentException('Stok hasil koreksi tidak boleh negatif.');
        }

        return DB::transaction(function () use ($item, $target, $reason, $user) {
            $locked = StockItem::whereKey($item->getKey())->lockForUpdate()->firstOrFail();
            $delta = round($target - (float) $locked->quantity, 2);

            return $this->write($locked, StockMovement::KOREKSI, $delta, $reason, $user, null, null, null);
        });
    }

    /** Batalkan catatan masuk/keluar manual dengan catatan lawannya. */
    public function batalkan(StockMovement $movement, string $reason, ?User $user): StockMovement
    {
        return DB::transaction(function () use ($movement, $reason, $user) {
            $locked = StockMovement::whereKey($movement->getKey())->lockForUpdate()->firstOrFail();

            if (! $locked->canBeCancelled()) {
                throw new InvalidArgumentException('Catatan ini tidak bisa dibatalkan.');
            }

            $item = StockItem::whereKey($locked->stock_item_id)->lockForUpdate()->firstOrFail();

            return $this->write(
                $item,
                StockMovement::PEMBATALAN,
                -1 * (float) $locked->quantity_change,
                $reason,
                $user,
                null,
                null,
                $locked->id
            );
        });
    }

    private function apply(
        StockItem $item,
        string $type,
        float $delta,
        ?string $note,
        ?User $user,
        ?CarbonInterface $at,
        ?int $orderId = null,
    ): StockMovement {
        return DB::transaction(function () use ($item, $type, $delta, $note, $user, $at, $orderId) {
            $locked = StockItem::whereKey($item->getKey())->lockForUpdate()->firstOrFail();

            return $this->write($locked, $type, round($delta, 2), $note, $user, $at, $orderId, null);
        });
    }

    /** Harus dipanggil dengan baris barang yang sudah dikunci, di dalam transaksi. */
    private function write(
        StockItem $locked,
        string $type,
        float $delta,
        ?string $note,
        ?User $user,
        ?CarbonInterface $at,
        ?int $orderId,
        ?int $reversalOfId,
    ): StockMovement {
        $before = (float) $locked->quantity;
        $after = round($before + $delta, 2);

        if ($after < 0) {
            throw new InsufficientStockException($locked->name, $before, abs($delta), $locked->unit);
        }

        $locked->update(['quantity' => $after]);

        return StockMovement::create([
            'stock_item_id' => $locked->id,
            'type' => $type,
            'quantity_change' => $delta,
            'stock_before' => $before,
            'stock_after' => $after,
            'note' => $note,
            'user_id' => $user?->id,
            'order_id' => $orderId,
            'reversal_of_id' => $reversalOfId,
            'occurred_at' => $at ?? now(),
        ]);
    }

    private function assertPositive(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Jumlah harus lebih dari nol.');
        }
    }
}
