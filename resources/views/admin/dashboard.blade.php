@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Utama')

@section('breadcrumb')
    <span class="bc-current">Dashboard</span>
@endsection

@section('content')

{{-- 10 Stat Cards Required by Specification --}}
<div class="stat-grid mb-6">
    {{-- 1. Total Manpower --}}
    <div class="stat-card blue">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
            <div class="stat-label">1. Total Manpower</div>
            <div class="stat-value">{{ number_format($totalManpower) }}</div>
            <div class="stat-sub">Karyawan Aktif</div>
        </div>
    </div>

    {{-- 4. Total OFF --}}
    <div class="stat-card slate">
        <div class="stat-icon">🏖️</div>
        <div class="stat-info">
            <div class="stat-label">4. Total OFF</div>
            <div class="stat-value">{{ number_format($totalOff) }}</div>
            <div class="stat-sub">Libur Roster</div>
        </div>
    </div>

    {{-- 5. Total Cuti --}}
    <div class="stat-card purple">
        <div class="stat-icon">📝</div>
        <div class="stat-info">
            <div class="stat-label">5. Total Cuti</div>
            <div class="stat-value">{{ number_format($totalCuti) }}</div>
            <div class="stat-sub">Izin / Cuti Resmi</div>
        </div>
    </div>

    {{-- 6. Total Visitor --}}
    <div class="stat-card orange">
        <div class="stat-icon">🪪</div>
        <div class="stat-info">
            <div class="stat-label">6. Total Visitor</div>
            <div class="stat-value">{{ number_format($totalVisitor) }}</div>
            <div class="stat-sub">Tamu Hari Ini</div>
        </div>
    </div>

    {{-- 7. Total Sudah Makan --}}
    <div class="stat-card green">
        <div class="stat-icon">🍱</div>
        <div class="stat-info">
            <div class="stat-label">7. Sudah Makan</div>
            <div class="stat-value">{{ number_format($totalSudahMakan) }}</div>
            <div class="stat-sub">Karyawan</div>
        </div>
    </div>

    {{-- 8. Total Belum Makan --}}
    <div class="stat-card rose">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
            <div class="stat-label">8. Belum Makan</div>
            <div class="stat-value">{{ number_format($totalBelumMakan) }}</div>
            <div class="stat-sub">Karyawan</div>
        </div>
    </div>

    {{-- 9. Total Gate OUT --}}
    <div class="stat-card teal">
        <div class="stat-icon">🚪</div>
        <div class="stat-info">
            <div class="stat-label">9. Gate OUT</div>
            <div class="stat-value">{{ number_format($totalGateOut) }}</div>
            <div class="stat-sub">Keluar Area</div>
        </div>
    </div>

    {{-- 10. Total No Activity --}}
    <div class="stat-card red">
        <div class="stat-icon">⚠️</div>
        <div class="stat-info">
            <div class="stat-label">10. No Activity</div>
            <div class="stat-value">{{ number_format($totalNoActivity) }}</div>
            <div class="stat-sub">> 4 Jam Tanpa Scan</div>
        </div>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header">
        <div class="card-title">Aktivitas Scan Terakhir (Live Monitoring)</div>
        <a href="{{ route('admin.monitoring.manpower') }}" class="btn btn-sm btn-outline">Lihat Semua</a>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu Scan</th>
                    <th>Karyawan</th>
                    <th>Departemen / Posisi</th>
                    <th>Tipe Scan</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentScans as $scan)
                    <tr>
                        <td>{{ $scan->scanned_at->format('H:i:s') }} <span class="text-xs text-muted">({{ $scan->scanned_at->diffForHumans() }})</span></td>
                        <td>
                            <div style="font-weight:600;">{{ $scan->employee?->name ?? 'Guest / Visitor' }}</div>
                            <div class="text-xs text-muted">{{ $scan->employee?->nrp ?? '-' }}</div>
                        </td>
                        <td>
                            <div>{{ $scan->employee?->department?->name ?? '-' }}</div>
                            <div class="text-xs text-muted">{{ $scan->employee?->position?->name ?? '-' }}</div>
                        </td>
                        <td>
                            <span class="badge badge-primary">{{ strtoupper(str_replace('_', ' ', $scan->scan_type)) }}</span>
                        </td>
                        <td>{{ $scan->scan_location ?? 'Gate / Terminal' }}</td>
                        <td>
                            @if($scan->status === 'success')
                                <span class="badge badge-success">BERHASIL</span>
                            @else
                                <span class="badge badge-danger">DITOLAK: {{ strtoupper(str_replace('_', ' ', $scan->reject_reason)) }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada aktivitas scan hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
