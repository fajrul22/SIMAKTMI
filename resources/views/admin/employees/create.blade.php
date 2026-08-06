@extends('layouts.admin')

@section('title', 'Tambah Karyawan')
@section('page-title', 'Tambah Karyawan Baru')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <a href="{{ route('admin.employees.index') }}">Master Karyawan</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Tambah</span>
@endsection

@section('content')

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <div class="card-title">Form Input Karyawan</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.employees.store') }}">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">NRP (Nomor Register Pegawai) <span class="required">*</span></label>
                    <input type="text" name="nrp" value="{{ old('nrp') }}" class="form-control @error('nrp') is-invalid @enderror" required placeholder="Contoh: NRP10015">
                    @error('nrp')<div class="text-xs text-danger mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required placeholder="Nama Karyawan">
                    @error('name')<div class="text-xs text-danger mt-1">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email Karyawan</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="karyawan@simak.test">
                    @error('email')<div class="text-xs text-danger mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Departemen <span class="required">*</span></label>
                    <select name="department_id" class="form-control" required>
                        <option value="">-- Pilih Departemen --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Posisi / Jabatan <span class="required">*</span></label>
                    <select name="position_id" class="form-control" required>
                        <option value="">-- Pilih Posisi --</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos->id }}">{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex gap-2 justify-end mt-4">
                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Karyawan</button>
            </div>
        </form>
    </div>
</div>

@endsection
