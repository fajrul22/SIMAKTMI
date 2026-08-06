@extends('layouts.light-monitoring')

@section('content')
<style>
    .dense-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
    .light-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03), inset 0 2px 0 rgba(255, 255, 255, 0.6);
        padding: 24px;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .light-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08), inset 0 2px 0 rgba(255, 255, 255, 0.8);
        border-color: rgba(255, 255, 255, 0.8);
    }
    .card-header {
        font-size: 16px;
        font-weight: 800;
        color: #0F172A;
        margin-bottom: 20px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        padding-bottom: 12px;
        letter-spacing: -0.01em;
    }
    .metric-value { 
        font-size: 38px; 
        font-weight: 800; 
        line-height: 1; 
        margin-bottom: 6px; 
        background: linear-gradient(135deg, #06B6D4 0%, #3B82F6 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        letter-spacing: -0.02em;
    }
    .metric-label { font-size: 11px; color: #6B7280; text-transform: uppercase; font-weight: 600; letter-spacing: 0.05em; }
    
    .data-table-light { width: 100%; border-collapse: collapse; font-size: 12px; }
    .data-table-light th { text-align: left; padding: 8px; color: #111827; font-weight: 700; border-bottom: 2px solid #E5E7EB; }
    .data-table-light td { padding: 8px; color: #4B5563; border-bottom: 1px solid #F3F4F6; }
    
    .progress-track { width: 100%; height: 8px; background: #F1F5F9; border-radius: 4px; overflow: hidden; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05); }
    .progress-fill { height: 100%; background: linear-gradient(90deg, #06B6D4 0%, #3B82F6 100%); border-radius: 4px; transition: width 1s ease-in-out; }
</style>

<div class="dense-grid">
    
    {{-- Top Left: Foodcourt Departemen --}}
    <div class="light-card">
        <div class="card-header">Foodcourt Top Departemen</div>
        <table class="data-table-light">
            <thead>
                <tr>
                    <th>Departemen</th>
                    <th style="text-align:center;">Total</th>
                    <th style="text-align:center;">Makan</th>
                    <th>Progress</th>
                </tr>
            </thead>
            <tbody>
                @foreach(array_slice($departmentStats, 0, 4) as $dept)
                <tr>
                    <td style="font-weight:600;">{{ $dept['name'] }}</td>
                    <td style="text-align:center;">{{ $dept['total_manpower'] }}</td>
                    <td style="text-align:center;">{{ $dept['sudah_makan'] }}</td>
                    <td style="width:80px;vertical-align:middle;">
                        <div class="progress-track">
                            <div class="progress-fill" style="width:{{ $dept['percentage'] }}%;"></div>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Top Center: Key Metrics & Chart --}}
    <div class="light-card">
        <div style="display:flex;gap:20px;height:100%;">
            <div style="flex:1;display:flex;flex-direction:column;gap:15px;justify-content:center;">
                <div>
                    <div class="metric-value">{{ number_format($totalManpower) }}</div>
                    <div class="metric-label">Total Manpower</div>
                </div>
                <div>
                    <div class="metric-value" style="color:#10B981;">{{ number_format($gateInToday) }}</div>
                    <div class="metric-label">Gate In Hari Ini</div>
                </div>
            </div>
            <div style="flex:1;display:flex;flex-direction:column;gap:15px;justify-content:center;">
                <div>
                    <div class="metric-value" style="color:#3B82F6;">{{ number_format($gateOutToday) }}</div>
                    <div class="metric-label">Gate Out Hari Ini</div>
                </div>
                <div>
                    <div class="metric-value" style="color:#F59E0B;">{{ number_format($visitorToday) }}</div>
                    <div class="metric-label">Total Visitor</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Top Right: Summary --}}
    <div class="light-card">
        <div class="card-header">Foodcourt Summary</div>
        <table class="data-table-light">
            <thead>
                <tr>
                    <th>Metric</th>
                    <th style="text-align:right;">Actual</th>
                    <th style="text-align:right;">Target (Manpower)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="font-weight:600;">Sudah Makan</td>
                    <td style="text-align:right;">{{ number_format($foodcourtSudah) }}</td>
                    <td style="text-align:right;">{{ number_format($totalManpower) }}</td>
                </tr>
                <tr>
                    <td style="font-weight:600;">Belum Makan</td>
                    <td style="text-align:right;">{{ number_format($foodcourtBelum) }}</td>
                    <td style="text-align:right;">-</td>
                </tr>
                <tr>
                    <td style="font-weight:600;">No Activity</td>
                    <td style="text-align:right;">{{ number_format($noActivity) }}</td>
                    <td style="text-align:right;">-</td>
                </tr>
            </tbody>
        </table>
        <div style="margin-top:20px;">
            <div class="metric-label" style="margin-bottom:6px;">Foodcourt Service Progress</div>
            <div class="progress-track" style="height:10px;">
                <div class="progress-fill" style="width:{{ $totalManpower > 0 ? ($foodcourtSudah / $totalManpower * 100) : 0 }}%;"></div>
            </div>
        </div>
    </div>

    {{-- Middle Left: Gate Access Trend --}}
    <div class="light-card">
        <div class="card-header">Gate Access Trend (7 Hari)</div>
        <div style="height:200px;position:relative;">
            <canvas id="gateChart"></canvas>
        </div>
    </div>

    {{-- Middle Center: Circular Progress --}}
    <div class="light-card" style="justify-content:center;align-items:center;">
        <div class="card-header" style="width:100%;">Completion Rates</div>
        <div style="display:flex;justify-content:space-around;width:100%;padding:20px 0;">
            <div style="text-align:center;">
                <div style="width:70px;height:70px;border-radius:50%;border:6px solid #E5E7EB;border-top-color:#06B6D4;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:16px;color:#111827;margin-bottom:10px;transform:rotate(-45deg);">
                    <span style="transform:rotate(45deg);">
                        {{ $totalManpower > 0 ? round(($gateInToday/$totalManpower)*100) : 0 }}%
                    </span>
                </div>
                <div class="metric-label">Gate In</div>
            </div>
            <div style="text-align:center;">
                <div style="width:70px;height:70px;border-radius:50%;border:6px solid #E5E7EB;border-top-color:#10B981;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:16px;color:#111827;margin-bottom:10px;transform:rotate(20deg);">
                    <span style="transform:rotate(-20deg);">
                        {{ $totalManpower > 0 ? round(($foodcourtSudah/$totalManpower)*100) : 0 }}%
                    </span>
                </div>
                <div class="metric-label">Foodcourt</div>
            </div>
        </div>
    </div>

    {{-- Middle Right: Foodcourt Trend --}}
    <div class="light-card">
        <div class="card-header">Foodcourt Session Trend (7 Hari)</div>
        <div style="height:200px;position:relative;">
            <canvas id="foodcourtChart"></canvas>
        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function() {
    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: '#4B5563', font: { family: 'Inter', size: 11 } }, position: 'top' }
        },
        scales: {
            x: { ticks: { color: '#6B7280', font: {size: 10} }, grid: { display: false } },
            y: { ticks: { color: '#6B7280', font: {size: 10}, precision: 0 }, grid: { color: '#F3F4F6', drawBorder: false }, beginAtZero: true }
        }
    };

    const gateData = @json($gateTrend);
    new Chart(document.getElementById('gateChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: gateData.labels,
            datasets: [
                {
                    label: 'Gate IN',
                    data: gateData.in,
                    backgroundColor: '#06B6D4',
                    borderRadius: 4,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8
                },
                {
                    label: 'Gate OUT',
                    data: gateData.out,
                    backgroundColor: '#3B82F6',
                    borderRadius: 4,
                    barPercentage: 0.6,
                    categoryPercentage: 0.8
                }
            ]
        },
        options: commonOptions
    });

    const fcData = @json($foodcourtTrend);
    new Chart(document.getElementById('foodcourtChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: fcData.labels,
            datasets: [
                {
                    label: 'Pagi',
                    data: fcData.pagi,
                    backgroundColor: '#F59E0B',
                    borderRadius: 4
                },
                {
                    label: 'Siang',
                    data: fcData.siang,
                    backgroundColor: '#10B981',
                    borderRadius: 4
                },
                {
                    label: 'Malam',
                    data: fcData.malam,
                    backgroundColor: '#6366F1',
                    borderRadius: 4
                }
            ]
        },
        options: commonOptions
    });
});
</script>
@endpush
