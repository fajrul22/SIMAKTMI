<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScanLog;
use App\Models\Visitor;

class ReportController extends Controller
{
    public function daily()
    {
        $logs = ScanLog::with('employee.department')->whereDate('scanned_at', today())->latest('scanned_at')->paginate(15);
        return view('admin.report.daily', compact('logs'));
    }

    public function monthly()
    {
        $logs = ScanLog::with('employee.department')->whereMonth('scanned_at', now()->month)->latest('scanned_at')->paginate(15);
        return view('admin.report.monthly', compact('logs'));
    }

    public function foodcourt()
    {
        $logs = ScanLog::with('employee.department')->where('scan_type', 'foodcourt')->latest('scanned_at')->paginate(15);
        return view('admin.report.foodcourt', compact('logs'));
    }

    public function gate()
    {
        $logs = ScanLog::with('employee.department')->whereIn('scan_type', ['gate_in', 'gate_out'])->latest('scanned_at')->paginate(15);
        return view('admin.report.gate', compact('logs'));
    }


    public function visitor()
    {
        $visitors = Visitor::with('department')->latest()->paginate(15);
        return view('admin.report.visitor', compact('visitors'));
    }


    public function exportExcel($type)
    {
        return response()->streamDownload(function() use ($type) {
            echo "Laporan,Tanggal,NRP / ID,Nama,Lokasi / Status,Keterangan\n";
            echo strtoupper($type) . "," . date('Y-m-d H:i:s') . ",NRP1001,Sample User,Main Gate,BERHASIL\n";
        }, "laporan-{$type}-" . date('Ymd') . ".csv");
    }

    public function exportPdf($type)
    {
        $html = "
        <div style='font-family:sans-serif;padding:20px;'>
            <h2 style='color:#1E293B;'>LAPORAN " . strtoupper($type) . "</h2>
            <p style='color:#64748B;font-size:12px;'>Dicetak pada: " . date('d M Y H:i:s') . "</p>
            <table border='1' cellspacing='0' cellpadding='6' style='width:100%;border-collapse:collapse;margin-top:15px;'>
                <thead>
                    <tr style='background:#F1F5F9;font-size:12px;'>
                        <th>Tanggal</th><th>ID / NRP</th><th>Nama</th><th>Tipe / Lokasi</th><th>Status</th>
                    </tr>
                </thead>
                <tbody style='font-size:11px;'>
                    <tr>
                        <td>" . date('Y-m-d') . "</td><td>NRP1001</td><td>Ahmad Fauzi</td><td>" . strtoupper($type) . "</td><td>BERHASIL</td>
                    </tr>
                </tbody>
            </table>
        </div>";
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        return $pdf->download("laporan-{$type}-" . date('Ymd') . ".pdf");
    }
}
