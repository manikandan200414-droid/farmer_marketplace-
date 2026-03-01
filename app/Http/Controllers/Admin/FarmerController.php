<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;

class FarmerController extends Controller
{
    public function pending()
    {
        $farmers = Customer::where('type', 'farmer')->where('status', 'pending')->latest()->get();
        return view('admin.farmers.index', [
            'farmers' => $farmers,
            'title' => 'Pending Farmers',
            'status' => 'pending'
        ]);
    }

    public function approved()
    {
        $farmers = Customer::where('type', 'farmer')->where('status', 'approved')->latest()->get();
        return view('admin.farmers.index', [
            'farmers' => $farmers,
            'title' => 'Approved Farmers',
            'status' => 'approved'
        ]);
    }

    public function blocked()
    {
        $farmers = Customer::where('type', 'farmer')->whereIn('status', ['rejected', 'blocked'])->latest()->get();
        return view('admin.farmers.index', [
            'farmers' => $farmers,
            'title' => 'Rejected / Blocked Farmers',
            'status' => 'blocked'
        ]);
    }

    public function show($id)
    {
        $farmer = Customer::where('type', 'farmer')->findOrFail($id);
        return view('admin.farmers.show', compact('farmer'));
    }

    public function verify(Request $request, $id)
    {
        $farmer = Customer::where('type', 'farmer')->findOrFail($id);
        $farmer->update([
            'status' => 'approved',
            'verified_at' => now(),
            'verification_notes' => $request->notes
        ]);

        return redirect()->route('admin.farmers.approved')->with('success', 'Farmer has been verified and approved!');
    }

    public function reject(Request $request, $id)
    {
        $farmer = Customer::where('type', 'farmer')->findOrFail($id);
        $farmer->update([
            'status' => 'rejected',
            'verification_notes' => $request->notes
        ]);

        return redirect()->route('admin.farmers.blocked')->with('success', 'Farmer has been rejected.');
    }

    public function block($id)
    {
        $farmer = Customer::where('type', 'farmer')->findOrFail($id);
        $farmer->update(['status' => 'blocked']);

        return back()->with('success', 'Farmer has been blocked.');
    }

    public function unblock($id)
    {
        $farmer = Customer::where('type', 'farmer')->findOrFail($id);
        $farmer->update(['status' => 'approved']);

        return back()->with('success', 'Farmer has been unblocked.');
    }
}
