@extends('layouts.admin')

@section('title', 'Monitoring Manpower')
@section('page-title', 'Monitoring Real-time Manpower')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Monitoring Manpower</span>
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <div class="card-title">Real-time Presence Status</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>NRP</th>
                    <th>Nama Karyawan</th>
                    <th>Departemen</th>
                    <th>Posisi</th>
                    <th>Status Presensi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $emp)
                    <tr>
                        <td><strong>{{ $emp->nrp }}</strong></td>
                        <td>{{ $emp->name }}</td>
                        <td>{{ $emp->department?->name ?? '-' }}</td>
                        <td>{{ $emp->position?->name ?? '-' }}</td>
                        <td><span class="badge badge-success">WORKING</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $employees->links() }}
    </div>
</div>

@endsection
