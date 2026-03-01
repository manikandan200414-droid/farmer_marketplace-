<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    public function index()
    {
        $units = Unit::latest()->get();
        return view('admin.units.index', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'short_code' => 'required|string|max:10|unique:units',
        ]);

        Unit::create($request->all());

        return back()->with('success', 'Unit created successfully!');
    }

    public function update(Request $request, $id)
    {
        $unit = Unit::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'short_code' => 'required|string|max:10|unique:units,short_code,'.$id,
        ]);

        $unit->update($request->all());

        return back()->with('success', 'Unit updated successfully!');
    }

    public function destroy($id)
    {
        Unit::findOrFail($id)->delete();
        return back()->with('success', 'Unit deleted successfully!');
    }
}
