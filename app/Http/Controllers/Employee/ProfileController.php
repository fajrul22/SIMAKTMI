<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $employee = auth()->user()->employee;
        return view('employee.profile', compact('employee'));
    }

    public function update(Request $request)
    {
        $employee = auth()->user()->employee;
        
        if ($employee) {
            $validated = $request->validate([
                'phone' => 'nullable|string',
                'address' => 'nullable|string',
            ]);
            $employee->update($validated);
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
