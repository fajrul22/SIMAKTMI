<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ScanLog;
use App\Models\MealLog;
use Illuminate\Http\Request;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    public function gateHistory(Request $request)
    {
        $user = $request->user();
        if (!$user->employee) {
            return response()->json(['status' => 'error', 'message' => 'Not an employee'], 403);
        }

        $query = ScanLog::with(['gate'])
            ->where('employee_id', $user->employee->id);

        if ($request->has('date')) {
            $query->whereDate('scan_time', $request->date);
        }

        $logs = $query->orderBy('scan_time', 'desc')->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $logs
        ]);
    }

    public function mealHistory(Request $request)
    {
        $user = $request->user();
        if (!$user->employee) {
            return response()->json(['status' => 'error', 'message' => 'Not an employee'], 403);
        }

        // Simak uses scan_logs for foodcourt with scan_type = 'foodcourt'
        $query = ScanLog::with(['foodcourt'])
            ->where('employee_id', $user->employee->id)
            ->where('scan_type', 'foodcourt');

        if ($request->has('date')) {
            $query->whereDate('scan_time', $request->date);
        }

        $logs = $query->orderBy('scan_time', 'desc')->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $logs
        ]);
    }
}
