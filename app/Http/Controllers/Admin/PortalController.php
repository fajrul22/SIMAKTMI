<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;

class PortalController extends Controller
{
    public function index()
    {
        // Hitung jumlah user per guard/role
        $portalStats = [
            'admin'     => User::where('guard', 'admin')->where('is_active', true)->count(),
            'scanner'   => User::where('guard', 'scanner')->where('is_active', true)->count(),
            'foodcourt' => User::where('guard', 'foodcourt')->where('is_active', true)->count(),
            'employee'  => User::where('guard', 'employee')->where('is_active', true)->count(),
        ];

        $roles = Role::withCount(['users' => fn($q) => $q->where('is_active', true)])->get()->groupBy('guard');

        return view('admin.portal', compact('portalStats', 'roles'));
    }
}
