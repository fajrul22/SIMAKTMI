@extends('layouts.admin')

@section('title', 'Monitoring Foodcourt')
@section('page-title', 'Menu Monitoring - Foodcourt')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Monitoring Foodcourt</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header">
        <div class="card-title">Real-Time Scan Foodcourt (Kantin & Makan Karyawan)</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu Scan</th>
                    <th>NRP</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Kantin / Foodcourt</th>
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
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data scan foodcourt.</td>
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
