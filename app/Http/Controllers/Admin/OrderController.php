<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // Pending Order List
    public function orders()
    {
        $order_data = Order::with([
            'user',
            'payment'
        ])
        ->where('status', 'Pending')
        ->latest()
        ->get();

        return view('admin.orders.index', compact('order_data'));
    }

    // Accepted Order List
    public function orderAccept()
    {
        $order_data = Order::with([
            'user',
            'payment'
        ])
        ->where('status', 'Accept')
        ->latest()
        ->get();

        return view('admin.orders.index', compact('order_data'));
    }

    // Completed Order List
    public function ordercomplete()
    {
        $order_data = Order::with([
            'user',
            'payment'
        ])
        ->where('status', 'Complete')
        ->latest()
        ->get();

        return view('admin.orders.index', compact('order_data'));
    }

    // Order Detail
    public function orderDetail($voucher)
    {
        // Get main order information
        $order_first = Order::with([
            'user',
            'payment'
        ])
        ->where('voucher_no', $voucher)
        ->firstOrFail();

        // Get all products belonging to this order
        $orders = $order_first->items()
            ->with('item')
            ->get();

        return view('admin.orders.detail', compact(
            'order_first',
            'orders'
        ));
    }

    // Update Order Status
    public function status(Request $request, $voucher)
    {
        // Validate status
        $request->validate([
            'status' => 'required|in:Accept,Complete',
        ]);

        // Find order
        $order = Order::where('voucher_no', $voucher)
            ->firstOrFail();

        // Check valid status transition
        if (
            $request->status === 'Accept' &&
            $order->status !== 'Pending'
        ) {
            return back()->with(
                'error',
                'Only Pending orders can be accepted!'
            );
        }

        if (
            $request->status === 'Complete' &&
            $order->status !== 'Accept'
        ) {
            return back()->with(
                'error',
                'Only Accepted orders can be completed!'
            );
        }

        // Update order status
        $order->update([
            'status' => $request->status,
            'order_status' => $request->status,
        ]);

        return back()->with(
            'success',
            'Order status updated successfully!'
        );
    }
}