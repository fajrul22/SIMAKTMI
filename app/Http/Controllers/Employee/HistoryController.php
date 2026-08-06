<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\ScanLog;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function scan()
    {
        $employee = auth()->user()->employee;
        $logs = $employee ? ScanLog::where('employee_id', $employee->id)->latest('scanned_at')->paginate(15) : collect();

        return view('employee.history.scan', compact('logs'));
    }

    public function makan()
    {
        $employee = auth()->user()->employee;
        $logs = $employee ? ScanLog::where('employee_id', $employee->id)->where('scan_type', 'foodcourt')->latest('scanned_at')->paginate(15) : collect();

        return view('employee.history.makan', compact('logs'));
    }

    public function gateOut()
    {
        $employee = auth()->user()->employee;
        $logs = $employee ? ScanLog::where('employee_id', $employee->id)->where('scan_type', 'gate_out')->latest('scanned_at')->paginate(15) : collect();

        return view('employee.history.gate-out', compact('logs'));
    }

}
