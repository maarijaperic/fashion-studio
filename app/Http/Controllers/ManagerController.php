<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderStatus;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    /**
     * Display the manager dashboard.
     */
    public function index()
    {
        $orders = Order::with(['user', 'status', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $orderStatuses = OrderStatus::where('is_active', true)->get();

        return view('manager.dashboard', compact('orders', 'orderStatuses'));
    }

    /**
     * Display the specified order.
     */
    public function showOrder(Order $order)
    {
        $order->load(['user', 'status', 'orderItems.product']);
        $orderStatuses = OrderStatus::where('is_active', true)->get();

        return view('manager.order-details', compact('order', 'orderStatuses'));
    }

    /**
     * Update the order status.
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status_id' => 'required|exists:order_statuses,id',
        ]);

        $order->update([
            'status_id' => $request->status_id,
        ]);

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }
}
