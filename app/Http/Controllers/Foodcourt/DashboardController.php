<?php

namespace App\Http\Controllers\Foodcourt;

use App\Http\Controllers\Controller;
use App\Models\Foodcourt;
use App\Models\ScanLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        $totalScan = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)
            ->count();

        $totalBerhasil = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->count();

        $totalDitolak = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)
            ->where('status', 'rejected')
            ->count();

        // Meal Session Schedule Settings
        $bStart = Setting::get('breakfast_start', '06:00');
        $bEnd   = Setting::get('breakfast_end', '08:30');
        $lStart = Setting::get('lunch_start', '11:30');
        $lEnd   = Setting::get('lunch_end', '13:30');
        $dStart = Setting::get('dinner_start', '18:30');
        $dEnd   = Setting::get('dinner_end', '20:30');

        // Session breakdown counts today
        $pagiCount = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->whereTime('scanned_at', '>=', $bStart . ':00')
            ->whereTime('scanned_at', '<=', $bEnd . ':59')
            ->count();

        $siangCount = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->whereTime('scanned_at', '>=', $lStart . ':00')
            ->whereTime('scanned_at', '<=', $lEnd . ':59')
            ->count();

        $malamCount = ScanLog::where('scan_type', 'foodcourt')
            ->whereDate('scanned_at', $today)
            ->where('status', 'success')
            ->whereTime('scanned_at', '>=', $dStart . ':00')
            ->whereTime('scanned_at', '<=', $dEnd . ':59')
            ->count();

        $recentScans = ScanLog::with(['employee.department', 'employee.position'])
            ->where('scan_type', 'foodcourt')
            ->latest('scanned_at')
            ->take(12)
            ->get();

        return view('foodcourt.dashboard', compact(
            'totalScan',
            'totalBerhasil',
            'totalDitolak',
            'pagiCount',
            'siangCount',
            'malamCount',
            'bStart', 'bEnd',
            'lStart', 'lEnd',
            'dStart', 'dEnd',
            'recentScans'
        ));
    }

    public function scan()
    {
        $foodcourts = Foodcourt::where('is_active', true)->get();
        return view('foodcourt.scan', compact('foodcourts'));
    }
}
