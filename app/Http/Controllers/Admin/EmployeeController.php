<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Role;
use App\Models\Site;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\EmployeesImport;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with(['department', 'position', 'site', 'vendor', 'user']);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('nrp', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $employees = $query->latest()->paginate(15);
        $departments = Department::where('is_active', true)->get();
        $positions = Position::where('is_active', true)->get();

        return view('admin.employees.index', compact('employees', 'departments', 'positions'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->get();
        $positions = Position::where('is_active', true)->get();
        $sites = Site::where('is_active', true)->get();
        $vendors = Vendor::where('is_active', true)->get();

        return view('admin.employees.create', compact('departments', 'positions', 'sites', 'vendors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nrp'           => 'required|unique:employees,nrp',
            'name'          => 'required',
            'email'         => 'nullable|email|unique:employees,email',
            'department_id' => 'required|exists:departments,id',
            'position_id'   => 'required|exists:positions,id',
            'site_id'       => 'nullable|exists:sites,id',
        ]);

        $employee = Employee::create($validated);

        // ─── Auto-create User Account ─────────────────────────────────────
        $this->createUserAccount($employee);

        return redirect()->route('admin.employees.index')
            ->with('success', "Data Karyawan berhasil ditambahkan. Akun login dibuat dengan password default: <strong>{$employee->nrp}</strong>");
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'position', 'site', 'user']);
        return view('admin.employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::where('is_active', true)->get();
        $positions   = Position::where('is_active', true)->get();
        $sites       = Site::where('is_active', true)->get();
        $vendors     = Vendor::where('is_active', true)->get();

        return view('admin.employees.edit', compact('employee', 'departments', 'positions', 'sites', 'vendors'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'nrp'           => "required|unique:employees,nrp,{$employee->id}",
            'name'          => 'required',
            'email'         => "nullable|email|unique:employees,email,{$employee->id}",
            'department_id' => 'required|exists:departments,id',
            'position_id'   => 'required|exists:positions,id',
            'site_id'       => 'nullable|exists:sites,id',
        ]);

        $employee->update($validated);

        // Sync name/email on user account if it exists
        if ($employee->user) {
            $employee->user->update([
                'name'  => $employee->name,
                'email' => $employee->email ?? $employee->user->email,
            ]);
        } else {
            // Create account if somehow missing
            $this->createUserAccount($employee);
        }

        return redirect()->route('admin.employees.index')
            ->with('success', 'Data Karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        // Delete linked user account first to avoid orphan records
        $employee->user?->delete();
        $employee->delete();

        return redirect()->route('admin.employees.index')
            ->with('success', 'Data Karyawan dan akun login berhasil dihapus.');
    }

    // ─── Import & Template ───────────────────────────────────────────────────

    public function template()
    {
        $columns = ['NRP', 'Nama', 'Email', 'Kode Departemen', 'Kode Posisi', 'Kode Site'];
        $example = ['NRP1001', 'Budi Santoso', 'budi@simak.test', 'PROD', 'OPR', 'SITE-A'];

        $callback = function () use ($columns, $example) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            fputcsv($file, $example);
            fclose($file);
        };

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=Template_Karyawan.csv',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:10240',
        ]);

        try {
            Excel::import(new EmployeesImport, $request->file('file'));
            return redirect()->route('admin.employees.index')
                ->with('success', 'Data karyawan berhasil diimpor dari file.');
        } catch (\Exception $e) {
            return redirect()->route('admin.employees.index')
                ->with('error', 'Gagal mengimpor data: ' . $e->getMessage());
        }
    }

    // ─── Helper ───────────────────────────────────────────────────────────────

    /**
     * Create a User account for the given Employee.
     * Guard = 'employee', role = role with name 'employee'.
     * Default password = NRP karyawan.
     */
    private function createUserAccount(Employee $employee): void
    {
        // Skip if account already exists
        if ($employee->user) {
            return;
        }

        $employeeRole = Role::where('name', 'employee')->first();

        User::create([
            'name'        => $employee->name,
            'email'       => $employee->email ?? strtolower(str_replace(' ', '.', $employee->nrp)) . '@simak.local',
            'password'    => Hash::make($employee->nrp),   // default password = NRP
            'role_id'     => $employeeRole?->id,
            'employee_id' => $employee->id,
            'guard'       => 'employee',
            'is_active'   => true,
        ]);
    }
}

