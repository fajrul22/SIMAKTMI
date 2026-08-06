@extends('layouts.employee')

@section('title', 'Riwayat Gate OUT')

@section('content')
<div class="card mb-6" style="max-width:700px;margin:0 auto;">
    <div class="card-header">
        <div class="card-title">Riwayat Scan Gate OUT</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th>Lokasi Gate</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->scanned_at->format('d M Y H:i:s') }}</td>
                        <td>{{ $log->scan_location ?? 'Gate Utama' }}</td>
                        <td><span class="badge badge-success">BERHASIL KELUAR</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Belum ada riwayat gate out.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
