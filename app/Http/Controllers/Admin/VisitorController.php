<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use App\Models\Department;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    public function index()
    {
        $visitors = Visitor::with('department')->latest()->paginate(15);
        $departments = Department::where('status', 'active')->get();
        return view('admin.visitors.index', compact('visitors', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'id_number' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'purpose' => 'nullable|string|max:255',
            'host_name' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'badge_number' => 'nullable|string|max:50',
        ]);

        $validated['check_in'] = now();
        $validated['status'] = 'checked_in';
        $validated['created_by'] = auth()->id();

        Visitor::create($validated);

        return redirect()->route('admin.visitors.index')->with('success', 'Data Visitor berhasil ditambahkan!');
    }

    public function update(Request $request, string $id)
    {
        $visitor = Visitor::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'id_number' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'company' => 'nullable|string|max:255',
            'purpose' => 'nullable|string|max:255',
            'host_name' => 'nullable|string|max:255',
            'department_id' => 'nullable|exists:departments,id',
            'badge_number' => 'nullable|string|max:50',
            'status' => 'required|string',
        ]);

        if ($request->status === 'checked_out' && !$visitor->check_out) {
            $validated['check_out'] = now();
        }

        $visitor->update($validated);

        return redirect()->route('admin.visitors.index')->with('success', 'Data Visitor berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $visitor = Visitor::findOrFail($id);
        $visitor->delete();

        return redirect()->route('admin.visitors.index')->with('success', 'Data Visitor berhasil dihapus!');
    }
}
