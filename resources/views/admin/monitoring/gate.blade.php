@extends('layouts.admin')

@section('title', 'Monitoring Gate')
@section('page-title', 'Menu Monitoring - Gate')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Monitoring Gate</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header">
        <div class="card-title">Real-Time Monitoring Access Gate (In / Out)</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu Scan</th>
                    <th>NRP</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Arah Tap (In / Out)</th>
                    <th>Gate Location</th>
                    <th>Status Access</th>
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
                                <span class="badge badge-success">GATE IN 🟢</span>
                            @else
                                <span class="badge badge-warning">GATE OUT 🔴</span>
                            @endif
                        </td>
                        <td>{{ $log->scan_location ?? 'Main Entrance Gate' }}</td>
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
                        <td colspan="7" class="text-center text-muted py-4">Belum ada aktivitas gate scan.</td>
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
