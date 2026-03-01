<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index($status = 'new')
    {
        $validStatuses = ['new', 'processing', 'delivered', 'cancelled'];
        if (!in_array($status, $validStatuses)) {
            $status = 'new';
        }

        $orders = Order::where('status', $status)
            ->with('customer')
            ->latest()
            ->get();

        $titles = [
            'new' => 'New Orders',
            'processing' => 'Processing Orders',
            'delivered' => 'Delivered Orders',
            'cancelled' => 'Cancelled Orders'
        ];

        return view('admin.orders.index', [
            'orders' => $orders,
            'status' => $status,
            'title' => $titles[$status]
        ]);
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,processing,delivered,cancelled'
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Order status updated successfully!');
    }
}
