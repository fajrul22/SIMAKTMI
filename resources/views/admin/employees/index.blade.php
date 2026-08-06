@extends('layouts.admin')

@section('title', 'Master Karyawan')
@section('page-title', 'Master Data Karyawan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master Karyawan</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header">
        <div class="card-title">Daftar Karyawan Terdaftar</div>
        <div style="display:flex;gap:8px;">
            <a href="{{ route('admin.employees.template') }}" class="btn btn-secondary btn-sm" target="_blank">Unduh Template</a>
            <button type="button" class="btn btn-success btn-sm" onclick="document.getElementById('modal-import').style.display='flex'">Import Excel</button>
            <a href="{{ route('admin.employees.create') }}" class="btn btn-primary btn-sm">+ Tambah Karyawan</a>
        </div>
    </div>
    
    <div class="card-body">
        {{-- Search & Filters --}}
        <form method="GET" action="{{ route('admin.employees.index') }}" class="filter-bar">
            <div class="search-input">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama, NRP, Email...">
            </div>
            <select name="department_id" class="form-control" style="width:auto;" onchange="this.form.submit()">
                <option value="">-- Semua Departemen --</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary btn-sm">Filter</button>
        </form>

        {{-- Table --}}
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>NRP</th>
                        <th>Nama Karyawan</th>
                        <th>Departemen</th>
                        <th>Posisi</th>

                        <th>Status</th>
                        <th>Akun</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td><strong>{{ $emp->nrp }}</strong></td>
                            <td>
                                <div style="font-weight:600;">{{ $emp->name }}</div>
                                <div class="text-xs text-muted">{{ $emp->email ?? '-' }}</div>
                            </td>
                            <td>{{ $emp->department?->name ?? '-' }}</td>
                            <td>{{ $emp->position?->name ?? '-' }}</td>

                            <td>
                                @if($emp->status === 'active')
                                    <span class="badge badge-success">AKTIF</span>
                                @else
                                    <span class="badge badge-danger">NON-AKTIF</span>
                                @endif
                            </td>
                            <td>
                                @if($emp->relationLoaded('user') ? $emp->user : $emp->user)
                                    <span class="badge badge-success" title="{{ $emp->user->email }}">✓ Ada</span>
                                @else
                                    <span class="badge badge-warning">✗ Belum</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <a href="{{ route('admin.employees.edit', $emp->id) }}" class="btn btn-secondary btn-sm">Edit</a>
                                <form method="POST" action="{{ route('admin.employees.destroy', $emp->id) }}" onsubmit="return confirm('Hapus karyawan dan akun login-nya?')" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Belum ada data karyawan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $employees->links() }}
        </div>
    </div>
    </div>
</div>

{{-- Modal Import --}}
<div id="modal-import" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#1E293B;padding:24px;border-radius:12px;width:100%;max-width:500px;border:1px solid #334155;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
            <h3 style="margin:0;font-size:16px;font-weight:600;">Import Karyawan via Excel</h3>
            <button type="button" onclick="document.getElementById('modal-import').style.display='none'" style="background:none;border:none;color:#94A3B8;cursor:pointer;font-size:20px;">&times;</button>
        </div>
        <form action="{{ route('admin.employees.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-group mb-4">
                <label class="form-label">Pilih File Excel (.xlsx, .xls, .csv)</label>
                <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                <small class="text-muted mt-1 display-block">Format harus sesuai dengan Template Karyawan.</small>
            </div>
            <div style="text-align:right;">
                <button type="button" onclick="document.getElementById('modal-import').style.display='none'" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Import Data</button>
            </div>
        </form>
    </div>
</div>

@endsection
