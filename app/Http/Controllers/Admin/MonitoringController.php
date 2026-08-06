<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Foodcourt;
use App\Models\Gate;
use App\Models\ScanLog;
use App\Models\Visitor;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function manpower()
    {
        $employees = Employee::with(['department', 'position'])->paginate(15);
        return view('admin.monitoring.manpower', compact('employees'));
    }


    public function foodcourt()
    {
        $logs = ScanLog::with(['employee.department'])->where('scan_type', 'foodcourt')->latest()->paginate(15);
        return view('admin.monitoring.foodcourt', compact('logs'));
    }

    public function gate()
    {
        $logs = ScanLog::with(['employee.department'])->whereIn('scan_type', ['gate_in', 'gate_out'])->latest()->paginate(15);
        return view('admin.monitoring.gate', compact('logs'));
    }

    public function visitor()
    {
        $visitors = Visitor::latest()->paginate(15);
        return view('admin.monitoring.visitor', compact('visitors'));
    }


    public function noActivity()
    {
        $employees = Employee::with(['department', 'position'])->paginate(15);
        return view('admin.monitoring.no-activity', compact('employees'));
    }
}
