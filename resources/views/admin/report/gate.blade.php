@extends('layouts.admin')

@section('title', 'Gate Report')
@section('page-title', 'Menu Report - Gate Report')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Gate Report</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Laporan Transaksi Scan Gate (In / Out)</div>
        <div class="flex gap-2">
            <a href="{{ route('admin.report.export.excel', 'gate') }}" class="btn btn-success btn-sm">📊 Export Excel</a>
            <a href="{{ route('admin.report.export.pdf', 'gate') }}" class="btn btn-danger btn-sm">📄 Export PDF</a>
        </div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu Tap Gate</th>
                    <th>NRP</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Tipe (Gate In / Out)</th>
                    <th>Gate Location</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->scanned_at ? $log->scanned_at->format('Y-m-d H:i:s') : '-' }}</td>
                        <td><strong>{{ $log->employee?->nrp ?? '-' }}</strong></td>
                        <td>{{ $log->employee?->name ?? '-' }}</td>
                        <td>{{ $log->employee?->department?->name ?? '-' }}</td>
                        <td>
                            @if($log->scan_type === 'gate_in')
                                <span class="badge badge-success">GATE IN</span>
                            @else
                                <span class="badge badge-warning">GATE OUT</span>
                            @endif
                        </td>
                        <td>{{ $log->scan_location ?? 'Gate Utama' }}</td>
                        <td>
                            @if($log->status === 'success')
                                <span class="badge badge-primary">AUTHORIZED</span>
                            @else
                                <span class="badge badge-danger">DENIED</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada log transaksi gate.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div class="p-4">
            {{ $logs->links() }}
        </div>
    @endif
</div>

@endsection
