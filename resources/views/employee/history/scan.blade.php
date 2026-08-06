@extends('layouts.employee')

@section('title', 'Riwayat Scan')

@section('content')
<div class="card mb-6" style="max-width:700px;margin:0 auto;">
    <div class="card-header">
        <div class="card-title">Riwayat Scan Aktivitas</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th>Aktivitas</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->scanned_at->format('d M Y H:i:s') }}</td>
                        <td><span class="badge badge-primary">{{ strtoupper($log->scan_type) }}</span></td>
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
                        <td colspan="4" class="text-center text-muted py-4">Belum ada riwayat scan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
