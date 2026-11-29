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
            ->with(['tenant:id,name,slug', 'payment'])
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', [
            'orders' => $orders,
        ]);
    }
}
