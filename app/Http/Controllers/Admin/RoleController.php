<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount('users')->latest()->paginate(15);
        return view('admin.roles.index', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100|unique:roles,name',
            'display_name' => 'required|string|max:255',
            'guard'        => 'required|string|in:admin,scanner,employee',
        ]);
        Role::create($validated);
        return redirect()->route('admin.roles.index')->with('success', 'Role berhasil ditambahkan!');
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:100|unique:roles,name,'.$role->id,
            'display_name' => 'required|string|max:255',
            'guard'        => 'required|string|in:admin,scanner,employee',
        ]);
        $role->update($validated);
        return redirect()->route('admin.roles.index')->with('success', 'Role berhasil diperbarui!');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->count() > 0) {
            return redirect()->route('admin.roles.index')->with('error', 'Role tidak dapat dihapus karena masih digunakan oleh '.$role->users()->count().' user!');
        }
        $role->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Role berhasil dihapus!');
    }
}
