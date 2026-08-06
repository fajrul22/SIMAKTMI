@extends('layouts.monitoring')

@section('content')
<div style="margin-bottom:20px;display:flex;align-items:center;justify-content:space-between;">
    <h2 style="font-size:20px;font-weight:800;color:#F8FAFC;">🍱 FOODCOURT MONITORING CENTER</h2>
    <div style="font-size:13px;color:#FFFFFF;">Breakfast · Lunch · Dinner</div>
</div>

<div class="monitoring-grid" style="margin-bottom:24px;">
    <div class="mon-card green">
        <div class="mon-label">BREAKFAST ({{ $stats['b_time'] }})</div>
        <div class="mon-value green">{{ number_format($stats['breakfast']) }}</div>
        <div class="mon-sub">Sudah Makan</div>
    </div>

    <div class="mon-card yellow">
        <div class="mon-label">LUNCH ({{ $stats['l_time'] }})</div>
        <div class="mon-value yellow">{{ number_format($stats['lunch']) }}</div>
        <div class="mon-sub">Sudah Makan</div>
    </div>

    <div class="mon-card indigo">
        <div class="mon-label">DINNER ({{ $stats['d_time'] }})</div>
        <div class="mon-value indigo">{{ number_format($stats['dinner']) }}</div>
        <div class="mon-sub">Sudah Makan</div>
    </div>


</div>

{{-- Top Departemen Table --}}
<div style="background:rgba(30,41,59,0.8);border:1px solid rgba(255,255,255,0.06);border-radius:16px;padding:24px;">
    <h3 style="font-size:15px;font-weight:700;color:#FFFFFF;margin-bottom:16px;">TOP DEPARTEMEN FOODCOURT</h3>
    <table style="width:100%;border-collapse:collapse;font-size:14px;color:#F8FAFC;">
        <thead>
            <tr style="border-bottom:1px solid rgba(255,255,255,0.1);color:#FFFFFF;font-size:11px;text-transform:uppercase;">
                <th style="text-align:left;padding:12px;">Departemen</th>
                <th style="text-align:center;padding:12px;">Total Manpower</th>
                <th style="text-align:center;padding:12px;">Sudah Makan</th>
                <th style="text-align:center;padding:12px;">Belum Makan</th>
                <th style="text-align:right;padding:12px;">Persentase</th>
            </tr>
        </thead>
        <tbody>
            @forelse(array_slice($departmentStats, 0, 10) as $dept)
            <tr style="border-bottom:1px solid rgba(255,255,255,0.05);">
                <td style="padding:14px 12px;font-weight:600;">{{ $dept['name'] }}</td>
                <td style="text-align:center;">{{ number_format($dept['total_manpower']) }}</td>
                <td style="text-align:center;color:#34D399;font-weight:700;">{{ number_format($dept['sudah_makan']) }}</td>
                <td style="text-align:center;color:#F87171;">{{ number_format($dept['belum_makan']) }}</td>
                <td style="text-align:right;font-weight:700;color:#60A5FA;">{{ $dept['percentage'] }}%</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center;padding:20px;color:#FFFFFF;">Belum ada data departemen.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
