@extends('layouts.admin')

@section('title', 'Master Departemen')
@section('page-title', 'Master Departemen')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master Departemen</span>
@endsection

@section('content')

<div class="card mb-6" style="max-width:800px;">
    <div class="card-header">
        <div class="card-title">Tambah Departemen Baru</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.departments.store') }}" class="form-row">
            @csrf
            <div class="form-group">
                <label class="form-label">Kode Departemen <span class="required">*</span></label>
                <input type="text" name="code" required class="form-control" placeholder="Contoh: HR, PROD">
            </div>
            <div class="form-group">
                <label class="form-label">Nama Departemen <span class="required">*</span></label>
                <input type="text" name="name" required class="form-control" placeholder="Human Resource">
            </div>
            <div class="form-group" style="display:flex;align-items:flex-end;">
                <button type="submit" class="btn btn-primary w-full">+ Tambah</button>
            </div>
        </form>
    </div>
</div>

<div class="card" style="max-width:800px;">
    <div class="card-header">
        <div class="card-title">Daftar Departemen</div>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Departemen</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($departments as $dept)
                    <tr>
                        <td><strong>{{ $dept->code }}</strong></td>
                        <td>{{ $dept->name }}</td>
                        <td><span class="badge badge-success">AKTIF</span></td>
                        <td class="text-right">
                            <form method="POST" action="{{ route('admin.departments.destroy', $dept->id) }}" onsubmit="return confirm('Hapus departemen?')" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
