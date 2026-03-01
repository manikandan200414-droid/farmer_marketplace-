<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\DeliveryPartner;

class DeliveryController extends Controller
{
    public function index($type = 'tracking')
    {
        $validTypes = ['tracking', 'delayed', 'partners'];
        if (!in_array($type, $validTypes)) {
            $type = 'tracking';
        }

        if ($type == 'tracking') {
            $orders = Order::whereNotNull('delivery_partner_id')
                ->where('delivery_status', '!=', 'delivered')
                ->with(['customer', 'deliveryPartner'])
                ->latest()
                ->get();
            $title = 'Active Delivery Tracking';
        } elseif ($type == 'delayed') {
            $orders = Order::where('delivery_status', 'delayed')
                ->with(['customer', 'deliveryPartner'])
                ->latest()
                ->get();
            $title = 'Delayed Orders (Escalated)';
        } else {
            $partners = DeliveryPartner::withCount(['orders' => function($q) {
                $q->where('delivery_status', '!=', 'delivered');
            }])->get();
            return view('admin.delivery.partners', compact('partners'));
        }

        return view('admin.delivery.index', compact('orders', 'title', 'type'));
    }

    public function assignView($orderId)
    {
        $order = Order::with('customer')->findOrFail($orderId);
        $partners = DeliveryPartner::where('status', 'active')->get();
        return view('admin.delivery.assign', compact('order', 'partners'));
    }

    public function assignPartner(Request $request, $orderId)
    {
        $request->validate([
            'delivery_partner_id' => 'required|exists:delivery_partners,id'
        ]);

        $order = Order::findOrFail($orderId);
        $order->update([
            'delivery_partner_id' => $request->delivery_partner_id,
            'delivery_status' => 'assigned'
        ]);

        return redirect()->route('admin.delivery', 'tracking')->with('success', 'Delivery partner assigned successfully!');
    }

    public function updateStatus(Request $request, $orderId)
    {
        $request->validate([
            'delivery_status' => 'required|in:assigned,in_transit,delivered,delayed'
        ]);

        $order = Order::findOrFail($orderId);
        $updateData = ['delivery_status' => $request->delivery_status];
        
        if ($request->delivery_status == 'delivered') {
            $updateData['delivered_at'] = now();
            $updateData['status'] = 'delivered'; // Sync with main order status
        }

        $order->update($updateData);

        return back()->with('success', 'Delivery status updated successfully!');
    }

    public function storePartner(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'vehicle_type' => 'nullable|string',
            'vehicle_number' => 'nullable|string'
        ]);

        DeliveryPartner::create($request->all());

        return back()->with('success', 'Delivery partner added successfully!');
    }
}
