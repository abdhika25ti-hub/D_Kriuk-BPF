<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'customer_name',
        'payment_method',
        'total_price',
        'payment_status',
        'order_status',
    ];

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }
}
