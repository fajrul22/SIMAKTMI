@extends('layouts.admin')

@section('title', 'Approval Roster')
@section('page-title', 'Approval Upload Roster')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Approval Roster</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header">
        <div class="card-title">Daftar Roster Menunggu Approval</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Tanggal Upload</th>
                    <th>Nama File</th>
                    <th>Periode</th>
                    <th>Total Baris</th>
                    <th>Diupload Oleh</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingUploads as $item)
                    <tr>
                        <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                        <td><strong>{{ $item->original_filename }}</strong></td>
                        <td><span class="badge badge-info">{{ $item->period }}</span></td>
                        <td>{{ number_format($item->total_rows) }} Data</td>
                        <td>{{ $item->uploadedBy?->name ?? 'Admin' }}</td>
                        <td><span class="badge badge-warning">PENDING</span></td>
                        <td class="text-right flex gap-2 justify-end">
                            <form method="POST" action="{{ route('admin.roster.approve', $item->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">✅ Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.roster.reject', $item->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">❌ Reject</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada roster yang menunggu approval.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
