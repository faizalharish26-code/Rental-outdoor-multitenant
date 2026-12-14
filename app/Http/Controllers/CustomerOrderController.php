<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with(['tenant:id,name,slug', 'payment', 'items.product'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Request $request, Order $order): View
    {
        abort_if($order->user_id === null, 403);
        abort_unless((int) $order->user_id === (int) $request->user()->id, 403);

        $order->load(['tenant', 'payment', 'items.product', 'reviews', 'disputes']);

        return view('customer.orders.show', [
            'order' => $order,
        ]);
    }
}
