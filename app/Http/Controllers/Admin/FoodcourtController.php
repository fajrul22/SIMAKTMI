<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Foodcourt;
use Illuminate\Http\Request;

class FoodcourtController extends Controller
{
    public function index()
    {
        $foodcourts = Foodcourt::latest()->paginate(15);
        return view('admin.foodcourts.index', compact('foodcourts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'      => 'required|string|max:20|unique:foodcourts,code',
            'name'      => 'required|string|max:255',
            'location'  => 'nullable|string|max:255',
            'pic_name'  => 'nullable|string|max:255',
            'capacity'  => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        Foodcourt::create($validated);
        return redirect()->route('admin.foodcourts.index')->with('success', 'Foodcourt berhasil ditambahkan!');
    }

    public function update(Request $request, Foodcourt $foodcourt)
    {
        $validated = $request->validate([
            'code'      => 'required|string|max:20|unique:foodcourts,code,'.$foodcourt->id,
            'name'      => 'required|string|max:255',
            'location'  => 'nullable|string|max:255',
            'pic_name'  => 'nullable|string|max:255',
            'capacity'  => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $foodcourt->update($validated);
        return redirect()->route('admin.foodcourts.index')->with('success', 'Foodcourt berhasil diperbarui!');
    }

    public function destroy(Foodcourt $foodcourt)
    {
        $foodcourt->delete();
        return redirect()->route('admin.foodcourts.index')->with('success', 'Foodcourt berhasil dihapus!');
    }
}
