<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $sites = Site::latest()->paginate(15);
        return view('admin.sites.index', compact('sites'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'      => 'required|string|max:20|unique:sites,code',
            'name'      => 'required|string|max:255',
            'location'  => 'nullable|string|max:255',
            'address'   => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        Site::create($validated);
        return redirect()->route('admin.sites.index')->with('success', 'Site berhasil ditambahkan!');
    }

    public function update(Request $request, Site $site)
    {
        $validated = $request->validate([
            'code'      => 'required|string|max:20|unique:sites,code,'.$site->id,
            'name'      => 'required|string|max:255',
            'location'  => 'nullable|string|max:255',
            'address'   => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $site->update($validated);
        return redirect()->route('admin.sites.index')->with('success', 'Site berhasil diperbarui!');
    }

    public function destroy(Site $site)
    {
        $site->delete();
        return redirect()->route('admin.sites.index')->with('success', 'Site berhasil dihapus!');
    }
}
