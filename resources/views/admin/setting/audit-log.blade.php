@extends('layouts.admin')

@section('title', 'Audit Log')
@section('page-title', 'Audit Log Sistem')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Audit Log</span>
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <div class="card-title">Aktivitas & Log User</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Aksi</th>
                    <th>IP Address</th>
                    <th>User Agent</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d M Y H:i:s') }}</td>
                        <td><strong>{{ $log->user?->name ?? 'System' }}</strong></td>
                        <td><span class="badge badge-info">{{ strtoupper($log->action) }}</span></td>
                        <td>{{ $log->ip_address }}</td>
                        <td class="text-xs text-muted">{{ Str::limit($log->user_agent, 40) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
