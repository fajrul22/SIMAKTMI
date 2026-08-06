<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\Department;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions   = Position::with('department')->latest()->paginate(15);
        $departments = Department::where('status', 'active')->orWhereNull('status')->orderBy('name')->get();
        return view('admin.positions.index', compact('positions', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'          => 'required|string|max:20|unique:positions,code',
            'name'          => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'level'         => 'nullable|string|max:100',
            'is_active'     => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        Position::create($validated);
        return redirect()->route('admin.positions.index')->with('success', 'Posisi berhasil ditambahkan!');
    }

    public function update(Request $request, Position $position)
    {
        $validated = $request->validate([
            'code'          => 'required|string|max:20|unique:positions,code,' . $position->id,
            'name'          => 'required|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'level'         => 'nullable|string|max:100',
            'is_active'     => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $position->update($validated);
        return redirect()->route('admin.positions.index')->with('success', 'Posisi berhasil diperbarui!');
    }

    public function destroy(Position $position)
    {
        if ($position->employees()->count() > 0) {
            return redirect()->route('admin.positions.index')
                ->with('error', 'Posisi tidak dapat dihapus karena masih digunakan oleh ' . $position->employees()->count() . ' karyawan!');
        }
        $position->delete();
        return redirect()->route('admin.positions.index')->with('success', 'Posisi berhasil dihapus!');
    }
}
