@extends('layouts.admin')

@section('title', 'Monitoring No Activity')
@section('page-title', 'Monitoring No Activity')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Monitoring No Activity</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header">
        <div class="card-title">Daftar Karyawan Tanpa Aktivitas Scan (> 4 Jam)</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>NRP</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Posisi</th>
                    <th>Status Alert</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    <tr>
                        <td><strong>{{ $emp->nrp }}</strong></td>
                        <td>{{ $emp->name }}</td>
                        <td>{{ $emp->department?->name ?? '-' }}</td>
                        <td>{{ $emp->position?->name ?? '-' }}</td>
                        <td><span class="badge badge-danger">⚠️ TANPA SCAN > 4 JAM</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Tidak ada indikasi no activity.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
