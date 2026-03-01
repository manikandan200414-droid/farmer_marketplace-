<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_farmers' => Customer::where('type', 'farmer')->count(),
            'total_customers' => Customer::where('type', 'customer')->count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'todays_orders' => Order::whereDate('created_at', now()->toDateString())->count(),
        ];

        $recent_activity = Order::with('customer')->latest()->take(4)->get();

        return view('admin.farmer_dashboard', compact('stats', 'recent_activity'));
    }
}
