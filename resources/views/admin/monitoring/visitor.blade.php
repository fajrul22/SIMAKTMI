@extends('layouts.admin')

@section('title', 'Monitoring Visitor')
@section('page-title', 'Menu Monitoring - Visitor')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Monitoring Visitor</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header">
        <div class="card-title">Real-Time Visitor Access Logs</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Visitor</th>
                    <th>No Identitas</th>
                    <th>Instansi / Company</th>
                    <th>Tujuan & Host</th>
                    <th>Waktu Masuk (Check-In)</th>
                    <th>Waktu Keluar (Check-Out)</th>
                    <th>Status Presensi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitors as $visitor)
                    <tr>
                        <td><strong>{{ $visitor->name }}</strong></td>
                        <td>{{ $visitor->id_number ?? '-' }}</td>
                        <td>{{ $visitor->company ?? '-' }}</td>
                        <td>
                            <div>{{ $visitor->purpose ?? 'Tamu / Visitor' }}</div>
                            <div class="text-xs text-muted">Host: {{ $visitor->host_name ?? '-' }}</div>
                        </td>
                        <td>{{ $visitor->check_in ? $visitor->check_in->format('Y-m-d H:i:s') : '-' }}</td>
                        <td>{{ $visitor->check_out ? $visitor->check_out->format('Y-m-d H:i:s') : '-' }}</td>
                        <td>
                            @if($visitor->status === 'checked_in')
                                <span class="badge badge-success">DI DALAM AREA</span>
                            @else
                                <span class="badge badge-slate">SUDAH KELUAR</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada aktivitas visitor hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($visitors->hasPages())
        <div class="p-4">
            {{ $visitors->links() }}
        </div>
    @endif
</div>

@endsection
