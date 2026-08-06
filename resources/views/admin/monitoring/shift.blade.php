@extends('layouts.admin')

@section('title', 'Monitoring Shift')
@section('page-title', 'Monitoring Shift')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Monitoring Shift</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header">
        <div class="card-title">Real-Time Distribution Shift Kerja</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>NRP</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Shift Hari Ini</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    <tr>
                        <td><strong>{{ $emp->nrp }}</strong></td>
                        <td>{{ $emp->name }}</td>
                        <td>{{ $emp->department?->name ?? '-' }}</td>
                        <td><span class="badge badge-info">{{ $emp->shift?->name ?? 'DAY SHIFT' }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
