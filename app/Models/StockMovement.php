<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class StockMovement extends Model
{
    public const MASUK = 'masuk';
    public const KELUAR = 'keluar';
    public const KOREKSI = 'koreksi';
    public const PEMBATALAN = 'pembatalan';

    public const TYPES = [
        self::MASUK => 'Masuk',
        self::KELUAR => 'Keluar',
        self::KOREKSI => 'Koreksi',
        self::PEMBATALAN => 'Pembatalan',
    ];

    protected $fillable = [
        'stock_item_id',
        'type',
        'quantity_change',
        'stock_before',
        'stock_after',
        'note',
        'user_id',
        'order_id',
        'reversal_of_id',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity_change' => 'decimal:2',
            'stock_before' => 'decimal:2',
            'stock_after' => 'decimal:2',
            'occurred_at' => 'datetime',
        ];
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(StockItem::class, 'stock_item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function reversalOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reversal_of_id');
    }

    public function reversal(): HasOne
    {
        return $this->hasOne(self::class, 'reversal_of_id');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /**
     * Pembatalan hanya untuk catatan masuk/keluar manual yang belum dibatalkan.
     * Pengurangan stok akibat pesanan tidak bisa dibatalkan dari sini.
     */
    public function canBeCancelled(): bool
    {
        if (! in_array($this->type, [self::MASUK, self::KELUAR], true) || $this->order_id !== null) {
            return false;
        }

        return $this->relationLoaded('reversal')
            ? $this->reversal === null
            : ! $this->reversal()->exists();
    }

    /**
     * Filter bersama untuk halaman riwayat dapur dan owner.
     *
     * @param  array{tipe?:string,jenis?:string,item?:int|string,dari?:string,sampai?:string,q?:string}  $f
     */
    public function scopeFilter(Builder $query, array $f): Builder
    {
        return $query
            ->when(! empty($f['tipe']), fn ($q) => $q->whereHas('item', fn ($i) => $i->where('type', $f['tipe'])))
            ->when(! empty($f['jenis']), fn ($q) => $q->where('type', $f['jenis']))
            ->when(! empty($f['item']), fn ($q) => $q->where('stock_item_id', $f['item']))
            ->when(! empty($f['dari']), fn ($q) => $q->where('occurred_at', '>=', $f['dari'].' 00:00:00'))
            ->when(! empty($f['sampai']), fn ($q) => $q->where('occurred_at', '<=', $f['sampai'].' 23:59:59'))
            ->when(! empty($f['q']), function ($q) use ($f) {
                $term = '%'.$f['q'].'%';
                $q->where(function ($w) use ($term) {
                    $w->where('note', 'like', $term)
                      ->orWhereHas('item', fn ($i) => $i->where('name', 'like', $term)->orWhere('code', 'like', $term));
                });
            });
    }
}
