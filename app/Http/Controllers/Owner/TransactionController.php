<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['q', 'dari', 'sampai', 'pembayaran', 'status']);

        $orders = Order::query()
            ->withSum('details as item_count', 'quantity')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->query('q').'%';
                $q->where(fn ($w) => $w->where('order_code', 'like', $term)->orWhere('customer_name', 'like', $term));
            })
            ->when($request->filled('dari'), fn ($q) => $q->where('created_at', '>=', $request->query('dari').' 00:00:00'))
            ->when($request->filled('sampai'), fn ($q) => $q->where('created_at', '<=', $request->query('sampai').' 23:59:59'))
            ->when($request->filled('pembayaran'), fn ($q) => $q->where('payment_status', $request->query('pembayaran')))
            ->when($request->filled('status'), fn ($q) => $q->where('order_status', $request->query('status')))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('owner.transactions', [
            'orders' => $orders,
            'filters' => $filters,
            'paymentStatuses' => [Order::PAY_PENDING, Order::PAY_PAID],
            'orderStatuses' => [Order::ST_NEW, Order::ST_PREP, Order::ST_READY, Order::ST_DONE],
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['details', 'confirmer']);

        return view('owner.transaction-show', compact('order'));
    }
}
