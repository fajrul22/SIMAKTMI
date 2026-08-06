<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gate;
use Illuminate\Http\Request;

class GateController extends Controller
{
    public function index(Request $request)
    {
        $query = Gate::latest();
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }
        $gates = $query->paginate(15)->withQueryString();
        
        return view('admin.gates.index', compact('gates'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'      => 'required|string|max:20|unique:gates,code',
            'name'      => 'required|string|max:255',
            'location'  => 'nullable|string|max:255',
            'type'      => 'nullable|string|in:in,out,inout',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        Gate::create($validated);
        return redirect()->route('admin.gates.index')->with('success', 'Gate berhasil ditambahkan!');
    }

    public function update(Request $request, Gate $gate)
    {
        $validated = $request->validate([
            'code'      => 'required|string|max:20|unique:gates,code,'.$gate->id,
            'name'      => 'required|string|max:255',
            'location'  => 'nullable|string|max:255',
            'type'      => 'nullable|string|in:in,out,inout',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $gate->update($validated);
        return redirect()->route('admin.gates.index')->with('success', 'Gate berhasil diperbarui!');
    }

    public function destroy(Gate $gate)
    {
        $gate->delete();
        return redirect()->route('admin.gates.index')->with('success', 'Gate berhasil dihapus!');
    }
}
