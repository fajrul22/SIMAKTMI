<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function jamMakan()
    {
        $settings = [
            'breakfast_start' => Setting::get('breakfast_start', '06:00'),
            'breakfast_end'   => Setting::get('breakfast_end', '08:30'),
            'lunch_start'     => Setting::get('lunch_start', '11:30'),
            'lunch_end'       => Setting::get('lunch_end', '13:30'),
            'dinner_start'    => Setting::get('dinner_start', '18:30'),
            'dinner_end'      => Setting::get('dinner_end', '20:30'),
            'meal_quota'      => Setting::get('meal_quota', '3'),
        ];
        return view('admin.setting.jam-makan', compact('settings'));
    }

    public function updateJamMakan(Request $request)
    {
        $request->validate([
            'breakfast_start' => 'required',
            'breakfast_end'   => 'required',
            'lunch_start'     => 'required',
            'lunch_end'       => 'required',
            'dinner_start'    => 'required',
            'dinner_end'      => 'required',
            'meal_quota'      => 'required|numeric|min:1|max:5',
        ]);

        Setting::set('breakfast_start', $request->breakfast_start);
        Setting::set('breakfast_end', $request->breakfast_end);
        Setting::set('lunch_start', $request->lunch_start);
        Setting::set('lunch_end', $request->lunch_end);
        Setting::set('dinner_start', $request->dinner_start);
        Setting::set('dinner_end', $request->dinner_end);
        Setting::set('meal_quota', $request->meal_quota);

        return redirect()->back()->with('success', 'Pengaturan 3x Jam Makan (Pagi, Siang, Malam) berhasil diperbarui!');
    }

    public function jamScan()
    {
        return view('admin.setting.jam-scan');
    }

    public function updateJamScan(Request $request)
    {
        return redirect()->back()->with('success', 'Pengaturan Jam Scan berhasil diperbarui!');
    }

    public function backup()
    {
        $backupDir = storage_path('app/backups');
        if (!\File::exists($backupDir)) {
            \File::makeDirectory($backupDir, 0755, true);
        }

        $files = \File::files($backupDir);
        $backups = collect($files)->map(function ($file) {
            return [
                'name' => $file->getFilename(),
                'size' => number_format($file->getSize() / 1048576, 2) . ' MB',
                'date' => date('Y-m-d H:i', $file->getMTime()),
                'timestamp' => $file->getMTime()
            ];
        })->sortByDesc('timestamp')->values();

        return view('admin.setting.backup', compact('backups'));
    }

    public function runBackup(Request $request)
    {
        $backupDir = storage_path('app/backups');
        if (!\File::exists($backupDir)) {
            \File::makeDirectory($backupDir, 0755, true);
        }

        $dbPath = database_path('database.sqlite');
        if (\File::exists($dbPath)) {
            $filename = 'simak-backup-' . date('Y-m-d-His') . '.sqlite';
            \File::copy($dbPath, $backupDir . '/' . $filename);
            return redirect()->back()->with('success', 'Database Backup berhasil dibuat: ' . $filename);
        }

        return redirect()->back()->with('error', 'Database gagal di-backup (file tidak ditemukan).');
    }

    public function downloadBackup($file)
    {
        $filePath = storage_path('app/backups/' . $file);
        if (\File::exists($filePath)) {
            return response()->download($filePath);
        }
        return redirect()->back()->with('error', 'File backup tidak ditemukan.');
    }

    public function notification()
    {
        return view('admin.setting.notification');
    }

    public function auditLog()
    {
        $logs = AuditLog::with('user')->latest()->paginate(20);
        return view('admin.setting.audit-log', compact('logs'));
    }
}
