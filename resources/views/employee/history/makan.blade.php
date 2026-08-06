@extends('layouts.employee')

@section('title', 'Riwayat Makan')

@section('content')
<div class="card mb-6" style="max-width:700px;margin:0 auto;">
    <div class="card-header">
        <div class="card-title">Riwayat Scan Foodcourt / Makan</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal & Waktu</th>
                    <th>Lokasi Kantin</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->scanned_at->format('d M Y H:i:s') }}</td>
                        <td>{{ $log->scan_location ?? 'Kantin Utama' }}</td>
                        <td><span class="badge badge-success">BERHASIL MAKAN</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">Belum ada riwayat makan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
