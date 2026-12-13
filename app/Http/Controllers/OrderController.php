<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
            'payment_method' => 'required|in:Tunai,QRIS',
            'items' => 'required|array|min:1|max:60',
            'items.*.product_name' => 'required|string|max:255',
            'items.*.variant' => 'nullable|string|max:100',
            'items.*.quantity' => 'required|integer|min:1|max:99',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        try {
            $order = DB::transaction(function () use ($request) {

                $total = 0;

                foreach ($request->items as $item) {
                    $total += $item['quantity'] * $item['unit_price'];
                }

                $order = Order::create([
                    'order_code' => $this->newOrderCode(),
                    'customer_name' => $request->customer_name,
                    'payment_method' => $request->payment_method,
                    'total_price' => $total,
                    'payment_status' => Order::PAY_PENDING,
                    'order_status' => Order::ST_NEW,
                ]);

                foreach ($request->items as $item) {
                    OrderDetail::create([
                        'order_id' => $order->id,
                        'product_name' => $item['product_name'],
                        'variant' => $item['variant'] ?? null,
                        'category' => OrderDetail::categoryFor($item['product_name']),
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['quantity'] * $item['unit_price'],
                    ]);
                }

                return $order;
            });

            return response()->json([
                'success' => true,
                'message' => 'Pesanan berhasil disimpan.',
                'order_code' => $order->order_code,
            ], 201);

        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Pesanan gagal disimpan.',
            ], 500);
        }
    }

    private function newOrderCode(): string
    {
        do {
            $code = 'DK-'.strtoupper(Str::random(6));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }
}
