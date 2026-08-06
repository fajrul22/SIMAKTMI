<?php

namespace App\Http\Controllers\Monitoring;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Foodcourt;
use App\Models\Gate;
use App\Models\ScanLog;
use App\Models\Setting;
use App\Models\Visitor;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = $this->calculateStats();
        $charts = $this->calculateChartData();
        $departmentStats = $this->calculateDepartmentStats();

        $totalManpower = $stats['total_manpower'];
        $gateInToday = $stats['gate_in'];
        $gateOutToday = $stats['gate_out'];
        $visitorToday = $stats['visitor'];
        $foodcourtSudah = $stats['foodcourt'];
        $foodcourtBelum = $stats['belum_makan'];
        $noActivity = $stats['no_activity'];
        
        $gateTrend = [
            'labels' => $charts['labels'],
            'in' => $charts['gate_in'],
            'out' => $charts['gate_out'],
        ];

        $foodcourtTrend = [
            'labels' => $charts['labels'],
            'pagi' => $charts['foodcourt_pagi'],
            'siang' => $charts['foodcourt_siang'],
            'malam' => $charts['foodcourt_malam'],
        ];

        return view('monitoring.dashboard', compact(
            'stats', 'charts', 'departmentStats',
            'totalManpower', 'gateInToday', 'gateOutToday', 'visitorToday',
            'foodcourtSudah', 'foodcourtBelum', 'noActivity',
            'gateTrend', 'foodcourtTrend'
        ));
    }

    public function manpower()
    {
        $stats = $this->calculateStats();
        $employees = Employee::with(['department', 'position'])->paginate(15);
        return view('monitoring.manpower', compact('stats', 'employees'));
    }

    public function foodcourt()
    {
        $stats = $this->calculateStats();
        $foodcourts = Foodcourt::where('is_active', true)->get();
        $logs = ScanLog::with('employee.department')->where('scan_type', 'foodcourt')->latest()->paginate(15);
        $departmentStats = $this->calculateDepartmentStats();
        return view('monitoring.foodcourt', compact('stats', 'foodcourts', 'logs', 'departmentStats'));
    }

    public function gate()
    {
        $stats = $this->calculateStats();
        $gates = Gate::where('is_active', true)->get();
        $logs = ScanLog::with('employee.department')->whereIn('scan_type', ['gate_in', 'gate_out'])->latest()->paginate(15);
        return view('monitoring.gate', compact('stats', 'gates', 'logs'));
    }

    public function visitor()
    {
        $stats = $this->calculateStats();
        $visitors = Visitor::latest()->paginate(15);
        return view('monitoring.visitor', compact('stats', 'visitors'));
    }

    public function stats()
    {
        return response()->json([
            'stats' => $this->calculateStats(),
            'charts' => $this->calculateChartData(),
            'department_stats' => $this->calculateDepartmentStats(),
        ]);
    }

    private function calculateStats(): array
    {
        $today = today();
        $totalManpower = Employee::where('status', 'active')->orWhereNull('status')->count();

        $gateIn = ScanLog::where('scan_type', 'gate_in')->whereDate('scanned_at', $today)->where('status', 'success')->count();
        $gateOut = ScanLog::where('scan_type', 'gate_out')->whereDate('scanned_at', $today)->where('status', 'success')->count();

        $foodcourtScanCount = ScanLog::where('scan_type', 'foodcourt')->whereDate('scanned_at', $today)->where('status', 'success')->pluck('employee_id')->unique()->count();
        $belumMakan = max(0, $totalManpower - $foodcourtScanCount);

        $visitor = Visitor::whereDate('created_at', $today)->count();

        $recentActiveScanEmpIds = ScanLog::where('scanned_at', '>=', now()->subHours(4))->pluck('employee_id')->filter()->unique();
        $noActivity = max(0, $totalManpower - $recentActiveScanEmpIds->count());

        // Meal Session breakdown
        $bStart = Setting::get('breakfast_start', '06:00');
        $bEnd   = Setting::get('breakfast_end', '08:30');
        $lStart = Setting::get('lunch_start', '11:30');
        $lEnd   = Setting::get('lunch_end', '13:30');
        $dStart = Setting::get('dinner_start', '18:30');
        $dEnd   = Setting::get('dinner_end', '20:30');

        $breakfast = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)->where('status', 'success')
            ->whereTime('scanned_at', '>=', $bStart . ':00')->whereTime('scanned_at', '<=', $bEnd . ':59')
            ->count();

        $lunch = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)->where('status', 'success')
            ->whereTime('scanned_at', '>=', $lStart . ':00')->whereTime('scanned_at', '<=', $lEnd . ':59')
            ->count();

        $dinner = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)->where('status', 'success')
            ->whereTime('scanned_at', '>=', $dStart . ':00')->whereTime('scanned_at', '<=', $dEnd . ':59')
            ->count();

        return [
            'total_manpower'    => $totalManpower,
            'gate_in'           => $gateIn,
            'gate_out'          => $gateOut,
            'foodcourt'         => $foodcourtScanCount,
            'belum_makan'       => $belumMakan,
            'visitor'           => $visitor,
            'no_activity'       => $noActivity,
            'breakfast'         => $breakfast,
            'lunch'             => $lunch,
            'dinner'            => $dinner,
            'b_time'            => $bStart . ' - ' . $bEnd,
            'l_time'            => $lStart . ' - ' . $lEnd,
            'd_time'            => $dStart . ' - ' . $dEnd,
        ];
    }

    private function calculateDepartmentStats(): array
    {
        $today = today();
        $departments = Department::withCount('employees')->get();
        $result = [];

        foreach ($departments as $dept) {
            $empCount = $dept->employees_count;
            if ($empCount === 0) continue;

            $empIds = Employee::where('department_id', $dept->id)->pluck('id');
            $sudahMakan = ScanLog::where('scan_type', 'foodcourt')
                ->whereDate('scanned_at', $today)
                ->where('status', 'success')
                ->whereIn('employee_id', $empIds)
                ->pluck('employee_id')
                ->unique()
                ->count();

            $belumMakan = max(0, $empCount - $sudahMakan);
            $percentage = $empCount > 0 ? round(($sudahMakan / $empCount) * 100, 1) : 0;

            $result[] = [
                'name'           => $dept->name . ' (' . $dept->code . ')',
                'total_manpower' => $empCount,
                'sudah_makan'    => $sudahMakan,
                'belum_makan'    => $belumMakan,
                'percentage'     => $percentage,
            ];
        }

        usort($result, fn($a, $b) => $b['total_manpower'] <=> $a['total_manpower']);
        return $result;
    }

    private function calculateChartData(): array
    {
        $bStart = Setting::get('breakfast_start', '06:00');
        $bEnd   = Setting::get('breakfast_end', '08:30');
        $lStart = Setting::get('lunch_start', '11:30');
        $lEnd   = Setting::get('lunch_end', '13:30');
        $dStart = Setting::get('dinner_start', '18:30');
        $dEnd   = Setting::get('dinner_end', '20:30');

        $labels = [];
        $gateInTrend = [];
        $gateOutTrend = [];
        $fcPagiTrend = [];
        $fcSiangTrend = [];
        $fcMalamTrend = [];

        for ($i = 6; $i >= 0; $i--) {
            $dt = now()->subDays($i);
            $dateStr = $dt->format('Y-m-d');
            $labels[] = $dt->format('d M');

            $gateInTrend[] = ScanLog::where('scan_type', 'gate_in')
                ->whereDate('scanned_at', $dateStr)
                ->where('status', 'success')
                ->count();

            $gateOutTrend[] = ScanLog::where('scan_type', 'gate_out')
                ->whereDate('scanned_at', $dateStr)
                ->where('status', 'success')
                ->count();

            $fcPagiTrend[] = ScanLog::where('scan_type', 'foodcourt')
                ->whereDate('scanned_at', $dateStr)
                ->whereTime('scanned_at', '>=', $bStart)
                ->whereTime('scanned_at', '<=', $bEnd)
                ->where('status', 'success')
                ->count();

            $fcSiangTrend[] = ScanLog::where('scan_type', 'foodcourt')
                ->whereDate('scanned_at', $dateStr)
                ->whereTime('scanned_at', '>=', $lStart)
                ->whereTime('scanned_at', '<=', $lEnd)
                ->where('status', 'success')
                ->count();

            $fcMalamTrend[] = ScanLog::where('scan_type', 'foodcourt')
                ->whereDate('scanned_at', $dateStr)
                ->whereTime('scanned_at', '>=', $dStart)
                ->whereTime('scanned_at', '<=', $dEnd)
                ->where('status', 'success')
                ->count();
        }

        return [
            'labels'          => $labels,
            'gate_in'         => $gateInTrend,
            'gate_out'        => $gateOutTrend,
            'foodcourt_pagi'  => $fcPagiTrend,
            'foodcourt_siang' => $fcSiangTrend,
            'foodcourt_malam' => $fcMalamTrend,
        ];
    }
}
