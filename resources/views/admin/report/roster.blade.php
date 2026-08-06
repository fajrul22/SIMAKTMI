@extends('layouts.admin')

@section('title', 'Roster Report')
@section('page-title', 'Roster Report')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Roster Report</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Laporan Schedule Roster Kerja</div>
        <div class="flex gap-2">
            <a href="{{ route('admin.report.export.excel', 'roster') }}" class="btn btn-success btn-sm">📊 Export Excel</a>
            <a href="{{ route('admin.report.export.pdf', 'roster') }}" class="btn btn-danger btn-sm">📄 Export PDF</a>
        </div>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:#64748B;">Laporan jadwal roster kerja karyawan bulanan.</p>
    </div>
</div>

@endsection
