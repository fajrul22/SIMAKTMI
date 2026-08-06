<?php

namespace App\Imports;

use App\Models\Employee;
use App\Models\User;
use App\Models\Department;
use App\Models\Position;
use App\Models\Site;
use App\Models\Role;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EmployeesImport implements ToCollection, WithHeadingRow
{
    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        $employeeRole = Role::where('name', 'employee')->first();
        $defaultDept = Department::first();
        $defaultPos = Position::first();
        $defaultSite = Site::first();

        foreach ($rows as $row) {
            // Skip empty rows
            if (!isset($row['nrp']) || empty($row['nrp'])) {
                continue;
            }

            // Find relationships or fallback to defaults
            $department = Department::where('code', $row['kode_departemen'] ?? '')->first() ?? $defaultDept;
            $position = Position::where('code', $row['kode_posisi'] ?? '')->first() ?? $defaultPos;
            $site = Site::where('code', $row['kode_site'] ?? '')->first() ?? $defaultSite;

            $nrp = strtoupper(trim($row['nrp']));
            $email = strtolower(trim($row['email'] ?? $nrp . '@simak.test'));
            $name = trim($row['nama'] ?? 'Unknown');
            
            // Create or update Employee
            $employee = Employee::updateOrCreate(
                ['nrp' => $nrp],
                [
                    'name' => $name,
                    'department_id' => $department ? $department->id : null,
                    'position_id' => $position ? $position->id : null,
                    'site_id' => $site ? $site->id : null,
                    'join_date' => now(),
                    'id_card_expiry' => now()->addYears(2),
                    'qr_token' => Str::random(32),
                ]
            );

            // Create User account if it doesn't exist
            $user = User::where('email', $email)->first();
            if (!$user) {
                User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make($nrp), // Default password is their NRP
                    'role_id' => $employeeRole ? $employeeRole->id : null,
                    'guard' => 'web',
                    'is_active' => true,
                ]);
            }
        }
    }
}
