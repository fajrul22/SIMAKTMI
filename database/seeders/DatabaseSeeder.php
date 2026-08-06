<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Gate;
use App\Models\Foodcourt;
use App\Models\MealSchedule;
use App\Models\Position;
use App\Models\Role;
use App\Models\Setting;
use App\Models\Site;
use App\Models\Transport;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ─── Roles ───────────────────────────────────────────────
        $roles = [
            ['name' => 'admin',               'display_name' => 'Administrator',         'guard' => 'admin'],
            ['name' => 'hr',                  'display_name' => 'HR Manager',             'guard' => 'admin'],
            ['name' => 'security_supervisor', 'display_name' => 'Security Supervisor',    'guard' => 'admin'],
            ['name' => 'control_room',        'display_name' => 'Control Room Supervisor','guard' => 'admin'],
            ['name' => 'it_admin',            'display_name' => 'IT Administrator',       'guard' => 'admin'],
            ['name' => 'scanner_foodcourt',   'display_name' => 'Foodcourt Scanner',      'guard' => 'scanner'],
            ['name' => 'scanner_gate',        'display_name' => 'Security Gate',          'guard' => 'scanner'],
            ['name' => 'scanner_transport',   'display_name' => 'Transport Officer',      'guard' => 'scanner'],
            ['name' => 'scanner_visitor',     'display_name' => 'Visitor Officer',        'guard' => 'scanner'],
            ['name' => 'employee',            'display_name' => 'Karyawan',               'guard' => 'employee'],
        ];
        foreach ($roles as $role) {
            Role::create($role);
        }

        // ─── Departments ─────────────────────────────────────────
        $departments = [
            ['code' => 'PROD',  'name' => 'Produksi'],
            ['code' => 'MAINT', 'name' => 'Maintenance'],
            ['code' => 'HR',    'name' => 'Human Resource'],
            ['code' => 'FIN',   'name' => 'Finance'],
            ['code' => 'IT',    'name' => 'Information Technology'],
            ['code' => 'SEC',   'name' => 'Security'],
            ['code' => 'LOG',   'name' => 'Logistik'],
            ['code' => 'QC',    'name' => 'Quality Control'],
            ['code' => 'MKT',   'name' => 'Marketing'],
            ['code' => 'HSE',   'name' => 'HSE'],
        ];
        foreach ($departments as $dept) {
            Department::create($dept);
        }

        // ─── Positions ───────────────────────────────────────────
        $positions = [
            ['code' => 'OPR',   'name' => 'Operator',       'level' => 'staff'],
            ['code' => 'SPV',   'name' => 'Supervisor',     'level' => 'supervisor'],
            ['code' => 'MGR',   'name' => 'Manager',        'level' => 'manager'],
            ['code' => 'TECH',  'name' => 'Teknisi',        'level' => 'staff'],
            ['code' => 'STAFF', 'name' => 'Staff',          'level' => 'staff'],
            ['code' => 'SEC',   'name' => 'Security Guard', 'level' => 'staff'],
            ['code' => 'DR',    'name' => 'Driver',         'level' => 'staff'],
        ];
        foreach ($positions as $pos) {
            Position::create($pos);
        }

        // ─── Vendors ─────────────────────────────────────────────
        $vendors = [
            ['code' => 'VND001', 'name' => 'PT. Mitra Jaya Abadi'],
            ['code' => 'VND002', 'name' => 'PT. Karya Mandiri'],
            ['code' => 'VND003', 'name' => 'PT. Sumber Sejahtera'],
        ];
        foreach ($vendors as $vendor) {
            Vendor::create($vendor);
        }

        // ─── Sites ───────────────────────────────────────────────
        $sites = [
            ['code' => 'SITE-A', 'name' => 'Site A - Plant Utama', 'location' => 'Kawasan Industri'],
            ['code' => 'SITE-B', 'name' => 'Site B - Gudang',      'location' => 'Kawasan Industri'],
            ['code' => 'SITE-C', 'name' => 'Site C - Kantor',      'location' => 'Pusat Kota'],
        ];
        foreach ($sites as $site) {
            Site::create($site);
        }

        // ─── Foodcourts ──────────────────────────────────────────
        $fc1 = Foodcourt::create(['code' => 'FC-01', 'name' => 'Kantin Utama',   'location' => 'Gedung A Lt.1', 'capacity' => 500]);
        $fc2 = Foodcourt::create(['code' => 'FC-02', 'name' => 'Kantin Malam',   'location' => 'Gedung B Lt.1', 'capacity' => 300]);

        MealSchedule::create(['foodcourt_id' => $fc1->id, 'meal_type' => 'breakfast', 'start_time' => '06:00', 'end_time' => '08:00']);
        MealSchedule::create(['foodcourt_id' => $fc1->id, 'meal_type' => 'lunch',     'start_time' => '11:30', 'end_time' => '13:30']);
        MealSchedule::create(['foodcourt_id' => $fc2->id, 'meal_type' => 'dinner',    'start_time' => '18:00', 'end_time' => '20:00']);

        // ─── Gates ───────────────────────────────────────────────
        Gate::create(['code' => 'GATE-01', 'name' => 'Gate Utama',  'location' => 'Pintu Utara', 'type' => 'in_out']);
        Gate::create(['code' => 'GATE-02', 'name' => 'Gate Selatan','location' => 'Pintu Selatan','type' => 'in_out']);
        Gate::create(['code' => 'GATE-03', 'name' => 'Gate VIP',    'location' => 'Pintu VIP',   'type' => 'in_out']);

        // ─── Transports ──────────────────────────────────────────
        Transport::create(['code' => 'BUS-01', 'name' => 'Bus 01', 'plate_number' => 'B 1234 AB', 'type' => 'bus', 'capacity' => 40, 'route' => 'Rute A']);
        Transport::create(['code' => 'BUS-02', 'name' => 'Bus 02', 'plate_number' => 'B 5678 CD', 'type' => 'bus', 'capacity' => 40, 'route' => 'Rute B']);

        // ─── Admin & Staff Users ─────────────────────────────────
        $adminRole     = Role::where('name', 'admin')->first();
        $hrRole        = Role::where('name', 'hr')->first();
        $scanRole      = Role::where('name', 'scanner_gate')->first();
        $foodcourtRole = Role::where('name', 'scanner_foodcourt')->first();

        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@simak.test',
            'password' => Hash::make('password'),
            'role_id'  => $adminRole->id,
            'guard'    => 'admin',
            'is_active'=> true,
        ]);
        User::create([
            'name'     => 'HR Manager',
            'email'    => 'hr@simak.test',
            'password' => Hash::make('password'),
            'role_id'  => $hrRole->id,
            'guard'    => 'admin',
            'is_active'=> true,
        ]);
        User::create([
            'name'     => 'Scanner Gate',
            'email'    => 'scanner@simak.test',
            'password' => Hash::make('password'),
            'role_id'  => $scanRole->id,
            'guard'    => 'scanner',
            'is_active'=> true,
        ]);
        User::create([
            'name'     => 'Staff Kantin',
            'email'    => 'kantin@simak.test',
            'password' => Hash::make('password'),
            'role_id'  => $foodcourtRole->id,
            'guard'    => 'foodcourt',
            'is_active'=> true,
        ]);

        // ─── Demo Employees ──────────────────────────────────────
        $deptProd = Department::where('code', 'PROD')->first();
        $deptHR   = Department::where('code', 'HR')->first();
        $siteA    = Site::where('code', 'SITE-A')->first();
        $posOpr   = Position::where('code', 'OPR')->first();
        $empRole  = Role::where('name', 'employee')->first();

        $names = [
            'Ahmad Fauzi','Siti Rahayu','Budi Santoso','Dewi Lestari','Eko Prasetyo',
            'Fitri Handayani','Gunawan Wijaya','Hana Permata','Irfan Setiawan','Joko Susilo',
            'Kartika Sari','Lukman Hakim','Maya Indah','Nanda Pratama','Okta Wibowo',
        ];

        foreach ($names as $i => $name) {
            $nrp = 'NRP' . str_pad($i + 1001, 6, '0', STR_PAD_LEFT);
            $emp = Employee::create([
                'nrp'          => $nrp,
                'name'         => $name,
                'email'        => strtolower(str_replace(' ', '.', $name)) . '@simak.test',
                'department_id'=> $i < 8 ? $deptProd->id : $deptHR->id,
                'position_id'  => $posOpr->id,
                'site_id'      => $siteA->id,
                'join_date'    => now()->subYears(rand(1,5)),
                'id_card_expiry'=> now()->addYears(2),
                'qr_token'     => Str::random(32) . $i,
            ]);

            // Create employee user
            User::create([
                'name'        => $name,
                'email'       => strtolower(str_replace(' ', '.', $name)) . '@simak.test',
                'password'    => Hash::make('password'),
                'role_id'     => $empRole->id,
                'employee_id' => $emp->id,
                'guard'       => 'employee',
                'is_active'   => true,
            ]);
        }

        // ─── Settings ────────────────────────────────────────────
        $settings = [
            ['key' => 'app_name',           'value' => 'SIMAK',           'group' => 'system',  'label' => 'Nama Aplikasi',      'type' => 'text'],
            ['key' => 'company_name',        'value' => 'PT. Industri Nusantara', 'group' => 'system', 'label' => 'Nama Perusahaan', 'type' => 'text'],
            ['key' => 'meal_tolerance_min',  'value' => '15',              'group' => 'meal',    'label' => 'Toleransi Makan (menit)', 'type' => 'number'],
            ['key' => 'scan_duplicate_min',  'value' => '60',              'group' => 'scan',    'label' => 'Duplikat Scan (menit)', 'type' => 'number'],
            ['key' => 'no_activity_hour',    'value' => '4',               'group' => 'system',  'label' => 'No Activity (jam)',  'type' => 'number'],
        ];
        foreach ($settings as $s) {
            Setting::create($s);
        }
    }
}
