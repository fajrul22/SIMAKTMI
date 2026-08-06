@extends('layouts.admin')

@section('title', 'Backup Database')
@section('page-title', 'Menu Setting - Backup Database')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Backup Database</span>
@endsection

@section('content')

<div class="card mb-6" style="max-width:800px;">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Manajemen Backup & Restore Database</div>
        <form method="POST" action="{{ route('admin.setting.backup.run') }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm">⚡ Buat Backup Sekarang</button>
        </form>
    </div>
    <div class="card-body">
        <p style="font-size:13px;color:#64748B;margin-bottom:15px;">
            Daftar berkas cadangan (backup database) yang telah dibuat secara otomatis atau manual.
        </p>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama File Backup</th>
                        <th>Ukuran File</th>
                        <th>Tanggal Dibuat</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $backup)
                    <tr>
                        <td><strong>{{ $backup['name'] }}</strong></td>
                        <td>{{ $backup['size'] }}</td>
                        <td>{{ $backup['date'] }}</td>
                        <td><span class="badge badge-success">READY</span></td>
                        <td>
                            <a href="{{ route('admin.setting.backup.download', $backup['name']) }}" class="btn btn-xs btn-outline">Download</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center;color:#64748B;">Belum ada file backup.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
