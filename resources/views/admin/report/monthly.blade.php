@extends('layouts.admin')

@section('title', 'Monthly Report')
@section('page-title', 'Menu Report - Monthly Report')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Monthly Report</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Laporan Bulanan Scan & Presensi</div>
        <div class="flex gap-2">
            <a href="{{ route('admin.report.export.excel', 'monthly') }}" class="btn btn-success btn-sm">📊 Export Excel</a>
            <a href="{{ route('admin.report.export.pdf', 'monthly') }}" class="btn btn-danger btn-sm">📄 Export PDF</a>
        </div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th>NRP</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Tipe Scan</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->scanned_at ? $log->scanned_at->format('Y-m-d H:i:s') : '-' }}</td>
                        <td><strong>{{ $log->employee?->nrp ?? '-' }}</strong></td>
                        <td>{{ $log->employee?->name ?? 'Guest' }}</td>
                        <td>{{ $log->employee?->department?->name ?? '-' }}</td>
                        <td><span class="badge badge-primary">{{ strtoupper(str_replace('_', ' ', $log->scan_type)) }}</span></td>
                        <td>{{ $log->scan_location ?? 'Gate Utama' }}</td>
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
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data laporan bulanan.</td>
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
