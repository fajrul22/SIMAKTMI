@extends('layouts.admin')

@section('title', 'Daily Report')
@section('page-title', 'Laporan Harian (Daily Report)')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Daily Report</span>
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <div class="card-title">Filter & Export Laporan Harian</div>
        <div class="flex gap-2">
            <a href="{{ route('admin.report.export.excel', 'daily') }}" class="btn btn-success btn-sm">📊 Export Excel</a>
            <a href="{{ route('admin.report.export.pdf', 'daily') }}" class="btn btn-danger btn-sm">📄 Export PDF</a>
        </div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Jam</th>
                    <th>Karyawan</th>
                    <th>Aktivitas</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->scanned_at->format('H:i:s') }}</td>
                        <td>{{ $log->employee?->name ?? 'Guest' }}</td>
                        <td><span class="badge badge-primary">{{ strtoupper($log->scan_type) }}</span></td>
                        <td>{{ $log->scan_location ?? 'Gate' }}</td>
                        <td>
                            @if($log->status === 'success')
                                <span class="badge badge-success">BERHASIL</span>
                            @else
                                <span class="badge badge-danger">DITOLAK</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada log aktivitas harian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
