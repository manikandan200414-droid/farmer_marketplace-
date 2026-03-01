<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->status;
        $query = Customer::where('type', 'customer');

        if ($status == 'active') {
            $query->where('status', 'approved');
        } elseif ($status == 'blocked') {
            $query->where('status', 'blocked');
        }

        $customers = $query->latest()->get();
        $title = $status ? ucfirst($status) . ' Customers' : 'All Customers';
        
        return view('admin.customers.index', compact('customers', 'title', 'status'));
    }

    public function show($id)
    {
        // Buyers only
        $customer = Customer::where('type', 'customer')->with('orders')->findOrFail($id);
        return view('admin.customers.show', compact('customer'));
    }

    public function block($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update(['status' => 'blocked']);
        return back()->with('success', 'User has been blocked successfully.');
    }

    public function unblock($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update(['status' => 'approved']);
        return back()->with('success', 'User has been unblocked successfully.');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:customers,email,'.$id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('admin.customer')->with('success', 'Customer updated successfully!');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();
        return redirect()->route('admin.customer')->with('success', 'Customer deleted successfully!');
    }
}
