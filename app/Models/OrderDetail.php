<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class OrderDetail extends Model
{
    public const CAT_AYAM = 'ayam';
    public const CAT_TAMBAHAN = 'tambahan';

    protected $fillable = [
        'order_id',
        'product_name',
        'variant',
        'category',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** Menu ayam selalu bernama "Ayam ...", sisanya nasi dan minuman. */
    public static function categoryFor(string $productName): string
    {
        return Str::startsWith(Str::lower(trim($productName)), 'ayam')
            ? self::CAT_AYAM
            : self::CAT_TAMBAHAN;
    }
}
