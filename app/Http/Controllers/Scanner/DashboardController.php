<?php

namespace App\Http\Controllers\Scanner;

use App\Http\Controllers\Controller;
use App\Models\ScanLog;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();

        $totalScan = ScanLog::whereDate('scanned_at', $today)->count();
        $totalBerhasil = ScanLog::whereDate('scanned_at', $today)->where('status', 'success')->count();
        $totalDitolak = ScanLog::whereDate('scanned_at', $today)->where('status', 'rejected')->count();

        $recentScans = ScanLog::with(['employee.department'])
            ->latest('scanned_at')
            ->take(6)
            ->get();

        return view('scanner.dashboard', compact('totalScan', 'totalBerhasil', 'totalDitolak', 'recentScans'));
    }
}
