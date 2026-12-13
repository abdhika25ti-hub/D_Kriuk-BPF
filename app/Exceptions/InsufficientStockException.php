<?php

namespace App\Exceptions;

use RuntimeException;

class InsufficientStockException extends RuntimeException
{
    public function __construct(
        public readonly string $itemName,
        public readonly float $available,
        public readonly float $requested,
        public readonly string $unit = '',
    ) {
        parent::__construct(sprintf(
            'Stok %s tidak cukup. Tersedia %s, dibutuhkan %s%s.',
            $itemName,
            \App\Models\StockItem::formatNumber($available),
            \App\Models\StockItem::formatNumber($requested),
            $unit !== '' ? ' '.$unit : ''
        ));
    }
}
