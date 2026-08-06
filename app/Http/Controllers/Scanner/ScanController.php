<?php

namespace App\Http\Controllers\Scanner;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Foodcourt;
use App\Models\Gate;
use App\Models\ScanLog;
use App\Models\Setting;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ScanController extends Controller
{
    public function foodcourt()
    {
        $foodcourts = Foodcourt::where('is_active', true)->get();
        return view('scanner.foodcourt', compact('foodcourts'));
    }

    public function gateIn()
    {
        $gates = Gate::where('is_active', true)->get();
        return view('scanner.gate-in', compact('gates'));
    }

    public function gateOut()
    {
        $gates = Gate::where('is_active', true)->get();
        return view('scanner.gate-out', compact('gates'));
    }

    public function visitor()
    {
        $recentVisitors = Visitor::latest()->take(10)->get();
        $employees = Employee::orderBy('name')->get();
        return view('scanner.visitor', compact('recentVisitors', 'employees'));
    }

    public function storeVisitor(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'identity_number' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
            'host_employee_id' => 'nullable|exists:employees,id',
            'purpose' => 'nullable|string',
        ]);

        $qrToken = 'VIS-' . strtoupper(Str::random(8));

        $hostName = null;
        $deptId = null;
        if ($request->host_employee_id) {
            $hostEmp = Employee::find($request->host_employee_id);
            if ($hostEmp) {
                $hostName = $hostEmp->name;
                $deptId = $hostEmp->department_id;
            }
        }

        $visitor = Visitor::create([
            'name' => $request->name,
            'company' => $request->company ?? '-',
            'id_number' => $request->identity_number ?? '-',
            'phone' => $request->phone ?? '-',
            'host_name' => $hostName,
            'department_id' => $deptId,
            'purpose' => $request->purpose ?? 'Kunjungan Kerja',
            'qr_token' => $qrToken,
            'check_in' => now(),
            'status' => 'checked_in',
            'created_by' => auth()->id(),
        ]);

        // Log scan for visitor entry
        ScanLog::create([
            'qr_token' => $qrToken,
            'scan_type' => 'visitor',
            'status' => 'success',
            'scan_location' => $request->location ?? 'Visitor Station',
            'scanned_by' => auth()->user()->name,
            'scanned_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Visitor ' . $visitor->name . ' berhasil terdaftar! Token QR: ' . $qrToken);
    }

    public function process(Request $request)
    {
        $request->validate([
            'qr_token' => 'required',
            'scan_type' => 'required', // foodcourt, gate_in, gate_out, emergency, visitor
        ]);

        // Check if visitor QR token
        if (str_starts_with($request->qr_token, 'VIS-')) {
            $visitor = Visitor::where('qr_token', $request->qr_token)->first();
            if ($visitor) {
                ScanLog::create([
                    'qr_token' => $request->qr_token,
                    'scan_type' => $request->scan_type,
                    'status' => 'success',
                    'scan_location' => $request->location ?? 'Scanner Station',
                    'scanned_by' => auth()->user()->name,
                    'scanned_at' => now(),
                ]);

                return response()->json([
                    'status' => 'BERHASIL',
                    'reason' => null,
                    'employee' => [
                        'name' => '[VISITOR] ' . $visitor->name,
                        'nrp' => 'Instansi: ' . $visitor->company,
                        'department' => 'Keperluan: ' . $visitor->purpose,
                        'position' => 'Visitor Pass',
                        'photo' => asset('images/default-avatar.png'),
                        'scan_location' => $request->location ?? 'Scanner Station',
                        'scan_time' => now()->format('H:i:s'),
                    ],
                ]);
            }
        }

        $employee = Employee::with(['department', 'position'])->where('qr_token', $request->qr_token)->first();

        if (!$employee) {
            ScanLog::create([
                'qr_token' => $request->qr_token,
                'scan_type' => $request->scan_type,
                'status' => 'rejected',
                'reject_reason' => 'KARYAWAN TIDAK DITEMUKAN',
                'scan_location' => $request->location ?? 'Scanner Station',
                'scanned_by' => auth()->user()->name,
                'scanned_at' => now(),
            ]);

            return response()->json([
                'status' => 'DITOLAK',
                'reason' => 'KARYAWAN TIDAK DITEMUKAN',
                'message' => 'QR Code Tidak Terdaftar di Sistem!',
                'employee' => null,
            ]);
        }

        $isRejected = false;
        $rejectReason = '';

        if ($employee->status !== 'active') {
            $isRejected = true;
            $rejectReason = 'KARYAWAN NON-AKTIF';
        }

        // ─── Foodcourt (3x Makan: Pagi, Siang, Malam) ───────────────
        if ($request->scan_type === 'foodcourt' && !$isRejected) {

            // Load jam makan dari Setting (sesuai pengaturan Admin / HR)
            $breakfastStart = Setting::get('breakfast_start', '06:00');
            $breakfastEnd   = Setting::get('breakfast_end', '08:30');
            $lunchStart     = Setting::get('lunch_start', '11:30');
            $lunchEnd       = Setting::get('lunch_end', '13:30');
            $dinnerStart    = Setting::get('dinner_start', '18:30');
            $dinnerEnd      = Setting::get('dinner_end', '20:30');
            $maxQuota       = (int) Setting::get('meal_quota', 3);

            $now = now()->format('H:i');

            // Tentukan sesi yang aktif saat ini
            $currentSession = null;
            $sessionLabel   = '';
            $sessStart      = null;
            $sessEnd        = null;

            if ($now >= $breakfastStart && $now <= $breakfastEnd) {
                $currentSession = 'breakfast';
                $sessionLabel   = 'PAGI';
                $sessStart      = $breakfastStart;
                $sessEnd        = $breakfastEnd;
            } elseif ($now >= $lunchStart && $now <= $lunchEnd) {
                $currentSession = 'lunch';
                $sessionLabel   = 'SIANG';
                $sessStart      = $lunchStart;
                $sessEnd        = $lunchEnd;
            } elseif ($now >= $dinnerStart && $now <= $dinnerEnd) {
                $currentSession = 'dinner';
                $sessionLabel   = 'MALAM';
                $sessStart      = $dinnerStart;
                $sessEnd        = $dinnerEnd;
            }

            // Jika di luar jam makan → tolak langsung
            if (!$currentSession) {
                $isRejected    = true;
                $rejectReason  = sprintf(
                    'DI LUAR JAM MAKAN (Pagi: %s-%s | Siang: %s-%s | Malam: %s-%s)',
                    $breakfastStart, $breakfastEnd,
                    $lunchStart, $lunchEnd,
                    $dinnerStart, $dinnerEnd
                );
            } else {
                // Cek apakah sudah makan pada sesi yang SAMA hari ini (1x per sesi)
                $alreadyAteSession = ScanLog::where('employee_id', $employee->id)
                    ->where('scan_type', 'foodcourt')
                    ->whereDate('scanned_at', today())
                    ->whereTime('scanned_at', '>=', $sessStart . ':00')
                    ->whereTime('scanned_at', '<=', $sessEnd . ':59')
                    ->where('status', 'success')
                    ->exists();

                if ($alreadyAteSession) {
                    $isRejected   = true;
                    $rejectReason = 'SUDAH MAKAN SESI ' . $sessionLabel . ' (' . $sessStart . ' – ' . $sessEnd . ')';
                }

                // Cek total makan hari ini (tidak boleh melebihi kuota maks)
                if (!$isRejected) {
                    $todayMealCount = ScanLog::where('employee_id', $employee->id)
                        ->where('scan_type', 'foodcourt')
                        ->whereDate('scanned_at', today())
                        ->where('status', 'success')
                        ->count();

                    if ($todayMealCount >= $maxQuota) {
                        $isRejected   = true;
                        $rejectReason = 'KUOTA MAKAN HARIAN HABIS (' . $maxQuota . 'X / HARI)';
                    }
                }
            }

            // Hitung sisa kuota makan hari ini untuk ditampilkan
            $mealCountToday = ScanLog::where('employee_id', $employee->id)
                ->where('scan_type', 'foodcourt')
                ->whereDate('scanned_at', today())
                ->where('status', 'success')
                ->count();

            // Sertakan info sesi dalam response
            $extraData = [
                'meal_session'      => $sessionLabel ?: 'DI LUAR JAM MAKAN',
                'meal_session_time' => $currentSession ? ($sessStart . ' – ' . $sessEnd) : '-',
                'meal_count_today'  => $mealCountToday,
                'meal_quota'        => $maxQuota,
            ];
        } elseif (in_array($request->scan_type, ['gate_in', 'gate_out']) && !$isRejected) {
            // Cek apakah sudah scan gate hari ini
            $alreadyScannedGate = ScanLog::where('employee_id', $employee->id)
                ->where('scan_type', $request->scan_type)
                ->whereDate('scanned_at', today())
                ->where('status', 'success')
                ->exists();

            if ($alreadyScannedGate) {
                $isRejected = true;
                $gateLabel = $request->scan_type === 'gate_in' ? 'MASUK (GATE IN)' : 'KELUAR (GATE OUT)';
                $rejectReason = 'SUDAH SCAN ' . $gateLabel . ' HARI INI';
            }
            $extraData = [];
        } else {
            $extraData = [];
        }

        // Log scan
        ScanLog::create([
            'employee_id'   => $employee->id,
            'qr_token'      => $request->qr_token,
            'scan_type'     => $request->scan_type,
            'scan_location' => $request->location ?? 'Scanner Station',
            'status'        => $isRejected ? 'rejected' : 'success',
            'reject_reason' => $isRejected ? $rejectReason : null,
            'scanned_by'    => auth()->user()->name,
            'scanned_at'    => now(),
        ]);

        return response()->json(array_merge([
            'status'   => $isRejected ? 'DITOLAK' : 'BERHASIL',
            'reason'   => $rejectReason,
            'employee' => [
                'name'          => $employee->name,
                'nrp'           => $employee->nrp,
                'department'    => $employee->department?->name ?? '-',
                'position'      => $employee->position?->name ?? '-',
                'photo'         => $employee->photo_url,
                'scan_location' => $request->location ?? 'Scanner Station',
                'scan_time'     => now()->format('H:i:s'),
            ],
        ], $extraData));
    }
    public function offlineData()
    {
        $employees = Employee::with(['department', 'position'])
            ->where('status', 'active')
            ->get()
            ->map(function ($emp) {
                return [
                    'qr_token' => $emp->qr_token,
                    'name' => $emp->name,
                    'nrp' => $emp->nrp,
                    'department' => $emp->department?->name ?? '-',
                    'position' => $emp->position?->name ?? '-',
                    'photo' => $emp->photo_url,
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $employees,
            'timestamp' => now()->toIso8601String()
        ]);
    }

    public function sync(Request $request)
    {
        $request->validate([
            'scans' => 'required|array',
        ]);

        $syncedCount = 0;

        foreach ($request->scans as $scan) {
            $employee = Employee::where('qr_token', $scan['qr_token'])->first();
            $visitor = null;

            if (str_starts_with($scan['qr_token'], 'VIS-')) {
                $visitor = Visitor::where('qr_token', $scan['qr_token'])->first();
            }

            if ($employee || $visitor) {
                ScanLog::create([
                    'employee_id' => $employee ? $employee->id : null,
                    'qr_token' => $scan['qr_token'],
                    'scan_type' => $scan['scan_type'],
                    'scan_location' => $scan['location'] ?? 'Scanner Station Offline',
                    'status' => 'success',
                    'reject_reason' => null,
                    'scanned_by' => auth()->user()->name . ' (Offline Sync)',
                    'created_at' => $scan['scan_time'],
                    'updated_at' => $scan['scan_time'],
                ]);
                $syncedCount++;
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => "$syncedCount data berhasil disinkronisasi."
        ]);
    }
}

