<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StockItem extends Model
{
    public const TYPE_AYAM = 'ayam_matang';
    public const TYPE_BAHAN = 'bahan_baku';
    public const TYPE_PERLENGKAPAN = 'perlengkapan';

    public const TYPES = [
        self::TYPE_AYAM => 'Ayam Matang',
        self::TYPE_BAHAN => 'Bahan Baku',
        self::TYPE_PERLENGKAPAN => 'Perlengkapan',
    ];

    public const PREFIX = [
        self::TYPE_AYAM => 'AYM',
        self::TYPE_BAHAN => 'BB',
        self::TYPE_PERLENGKAPAN => 'PL',
    ];

    public const UNITS = ['Kg', 'Gram', 'Liter', 'Mililiter', 'Pcs', 'Pack'];

    protected $fillable = [
        'code',
        'type',
        'name',
        'category',
        'unit',
        'quantity',
        'min_stock',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'min_stock' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Stok di bawah atau sama dengan batas minimum (termasuk habis). */
    public function scopeLow(Builder $query): Builder
    {
        return $query->whereColumn('quantity', '<=', 'min_stock');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function isOut(): bool
    {
        return (float) $this->quantity <= 0;
    }

    public function isLow(): bool
    {
        return (float) $this->quantity <= (float) $this->min_stock;
    }

    /** habis | menipis | aman */
    public function statusKey(): string
    {
        if ($this->isOut()) {
            return 'habis';
        }

        return $this->isLow() ? 'menipis' : 'aman';
    }

    public function statusLabel(): string
    {
        return match ($this->statusKey()) {
            'habis' => 'Habis',
            'menipis' => 'Menipis',
            default => 'Aman',
        };
    }

    /** Persentase isi stok terhadap dua kali batas minimum, untuk bar. */
    public function fillPercent(): int
    {
        $ceiling = max((float) $this->min_stock * 2, 1);

        return (int) min(100, round(((float) $this->quantity / $ceiling) * 100));
    }

    /** Angka tanpa nol di belakang koma yang tidak perlu. */
    public function formatQuantity(): string
    {
        return self::formatNumber($this->quantity);
    }

    public static function formatNumber(float|string|null $value): string
    {
        $value = (float) $value;

        return rtrim(rtrim(number_format($value, 2, ',', '.'), '0'), ',') ?: '0';
    }
}
