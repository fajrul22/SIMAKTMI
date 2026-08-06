<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Foodcourt;
use App\Models\Gate;
use App\Models\Roster;
use App\Models\ScanLog;
use App\Models\Visitor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        $totalManpower = Employee::where('status', 'active')->count();

        // Shifts & Rosters Today
        $rostersToday = Roster::where('roster_date', $today)->get();
        
        $totalOff = $rostersToday->where('status', 'off')->count();
        $totalCuti = $rostersToday->where('status', 'cuti')->count();

        // Visitor
        $totalVisitor = Visitor::whereDate('created_at', $today)->count();

        // Foodcourt Scans Today
        $mealScans = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->pluck('employee_id')
            ->unique();
        
        $totalSudahMakan = $mealScans->count();
        $workingCount = $totalManpower - ($totalOff + $totalCuti);
        $totalBelumMakan = max(0, $workingCount - $totalSudahMakan);

        // Gate Out Scans Today
        $totalGateOut = ScanLog::where('scan_type', 'gate_out')
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->count();

        // No Activity (employees working today with no scan logs in last 4 hours)
        $recentScanEmpIds = ScanLog::where('scanned_at', '>=', now()->subHours(4))
            ->pluck('employee_id')
            ->filter()
            ->unique();

        $totalNoActivity = max(0, $workingCount - $recentScanEmpIds->count());

        $recentScans = ScanLog::with(['employee.department', 'employee.position', 'gate', 'foodcourt'])
            ->latest('scanned_at')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalManpower',
            'totalOff',
            'totalCuti',
            'totalVisitor',
            'totalSudahMakan',
            'totalBelumMakan',
            'totalGateOut',
            'totalNoActivity',
            'recentScans'
        ));
    }
}
