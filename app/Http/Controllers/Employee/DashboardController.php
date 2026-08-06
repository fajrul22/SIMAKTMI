<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Notification;
use App\Models\ScanLog;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DashboardController extends Controller
{
    public function index()
    {
        $employee = auth()->user()->employee;
        
        $recentAnnouncements = Announcement::active()->latest()->take(3)->get();

        return view('employee.dashboard', compact('employee', 'recentAnnouncements'));
    }

    public function qrCode()
    {
        $employee = auth()->user()->employee;
        
        // Generate QR code SVG string safely
        $qrCodeSvg = QrCode::size(220)->generate($employee?->qr_token ?? 'INVALID_TOKEN');

        return view('employee.qr-code', compact('employee', 'qrCodeSvg'));
    }

    public function notifications()
    {
        $notifications = Notification::where('target_guard', 'all')
            ->orWhere('target_guard', 'employee')
            ->orWhere('target_user_id', auth()->id())
            ->latest()
            ->get();

        return view('employee.notifications', compact('notifications'));
    }

    public function announcements()
    {
        $announcements = Announcement::active()->latest()->get();
        return view('employee.announcements', compact('announcements'));
    }
}
