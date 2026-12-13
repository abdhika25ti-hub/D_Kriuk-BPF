<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    public const PAY_PENDING = 'Menunggu Pembayaran';
    public const PAY_PAID = 'Lunas';

    public const ST_NEW = 'Pesanan Masuk';
    public const ST_PREP = 'Sedang Disiapkan';
    public const ST_READY = 'Siap Diambil';
    public const ST_DONE = 'Selesai';

    protected $fillable = [
        'order_code',
        'customer_name',
        'payment_method',
        'total_price',
        'payment_status',
        'order_status',
        'paid_at',
        'confirmed_by',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
            'total_price' => 'decimal:2',
        ];
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    /** Hanya pesanan yang pembayarannya sudah dikonfirmasi kasir. */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('payment_status', self::PAY_PAID);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === self::PAY_PAID;
    }

    /** Jumlah potong ayam di pesanan ini (dasar pengurangan stok). */
    public function chickenQuantity(): int
    {
        return (int) $this->details()->where('category', OrderDetail::CAT_AYAM)->sum('quantity');
    }
}
