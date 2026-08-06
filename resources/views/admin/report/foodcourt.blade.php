@extends('layouts.admin')

@section('title', 'Foodcourt Report')
@section('page-title', 'Menu Report - Foodcourt Report')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Foodcourt Report</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Laporan Scan Transaksi Foodcourt / Makan</div>
        <div class="flex gap-2">
            <a href="{{ route('admin.report.export.excel', 'foodcourt') }}" class="btn btn-success btn-sm">📊 Export Excel</a>
            <a href="{{ route('admin.report.export.pdf', 'foodcourt') }}" class="btn btn-danger btn-sm">📄 Export PDF</a>
        </div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu Tap Makan</th>
                    <th>NRP</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Lokasi Foodcourt</th>
                    <th>Status Tap</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->scanned_at ? $log->scanned_at->format('Y-m-d H:i:s') : '-' }}</td>
                        <td><strong>{{ $log->employee?->nrp ?? '-' }}</strong></td>
                        <td>{{ $log->employee?->name ?? '-' }}</td>
                        <td>{{ $log->employee?->department?->name ?? '-' }}</td>
                        <td>{{ $log->scan_location ?? 'Foodcourt Utama' }}</td>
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
                        <td colspan="6" class="text-center text-muted py-4">Belum ada log transaksi foodcourt.</td>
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
