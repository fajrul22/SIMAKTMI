@extends('layouts.admin')

@section('title', 'Visitor Report')
@section('page-title', 'Menu Report - Visitor Report')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Visitor Report</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Laporan Riwayat Visitor & Tamu</div>
        <div class="flex gap-2">
            <a href="{{ route('admin.report.export.excel', 'visitor') }}" class="btn btn-success btn-sm">📊 Export Excel</a>
            <a href="{{ route('admin.report.export.pdf', 'visitor') }}" class="btn btn-danger btn-sm">📄 Export PDF</a>
        </div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Visitor</th>
                    <th>No Identitas</th>
                    <th>Instansi / Perusahaan</th>
                    <th>Host & Departemen</th>
                    <th>Jam Check-In</th>
                    <th>Jam Check-Out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitors as $visitor)
                    <tr>
                        <td><strong>{{ $visitor->name }}</strong></td>
                        <td>{{ $visitor->id_number ?? '-' }}</td>
                        <td>{{ $visitor->company ?? '-' }}</td>
                        <td>
                            <div>{{ $visitor->host_name ?? '-' }}</div>
                            <div class="text-xs text-muted">{{ $visitor->department?->name ?? '-' }}</div>
                        </td>
                        <td>{{ $visitor->check_in ? $visitor->check_in->format('Y-m-d H:i') : '-' }}</td>
                        <td>{{ $visitor->check_out ? $visitor->check_out->format('Y-m-d H:i') : '-' }}</td>
                        <td>
                            @if($visitor->status === 'checked_in')
                                <span class="badge badge-success">CHECKED IN</span>
                            @else
                                <span class="badge badge-slate">CHECKED OUT</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data laporan visitor.</td>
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
