<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /** List the latest orders with a status dropdown on each. */
    public function index()
    {
        $orders = Order::withCount('items')
            ->latest()
            ->limit(100)
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    /** One order with its items. */
    public function show(Order $order)
    {
        $order->load('items.menuItem');

        return view('admin.orders.show', compact('order'));
    }

    /** Change the status of an order. */
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        $order->update($data);

        return back()->with('success', 'Order ' . $order->reference_no . ' is now ' . $order->status . '.');
    }
}
