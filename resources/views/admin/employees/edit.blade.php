@extends('layouts.admin')

@section('title', 'Edit Karyawan')
@section('page-title', 'Edit Data Karyawan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <a href="{{ route('admin.employees.index') }}">Master Karyawan</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Edit</span>
@endsection

@section('content')

<div class="card" style="max-width:700px;">
    <div class="card-header">
        <div class="card-title">Edit Data Karyawan</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.employees.update', $employee) }}">
            @csrf
            @method('PUT')

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">NRP (Nomor Register Pegawai) <span class="required">*</span></label>
                    <input type="text" name="nrp" value="{{ old('nrp', $employee->nrp) }}" class="form-control @error('nrp') is-invalid @enderror" required placeholder="Contoh: NRP10015">
                    @error('nrp')<div class="text-xs text-danger mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $employee->name) }}" class="form-control @error('name') is-invalid @enderror" required placeholder="Nama Karyawan">
                    @error('name')<div class="text-xs text-danger mt-1">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Email Karyawan</label>
                    <input type="email" name="email" value="{{ old('email', $employee->email) }}" class="form-control @error('email') is-invalid @enderror" placeholder="karyawan@simak.test">
                    @error('email')<div class="text-xs text-danger mt-1">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Departemen <span class="required">*</span></label>
                    <select name="department_id" class="form-control" required>
                        <option value="">-- Pilih Departemen --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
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
                            <option value="{{ $pos->id }}" {{ old('position_id', $employee->position_id) == $pos->id ? 'selected' : '' }}>{{ $pos->name }}</option>
                        @endforeach
                    </select>
                </div>


            </div>

            {{-- Akun Login Info --}}
            @if($employee->user)
            <div style="background:#0F172A;border:1px solid #1E3A5F;border-radius:10px;padding:14px 18px;margin-top:8px;">
                <div style="font-size:12px;color:#60A5FA;font-weight:600;margin-bottom:6px;">ℹ️ Akun Login Karyawan</div>
                <div style="font-size:13px;color:#94A3B8;">Email: <strong style="color:#E2E8F0;">{{ $employee->user->email }}</strong></div>
                <div style="font-size:12px;color:#64748B;margin-top:4px;">Status: <span style="color:{{ $employee->user->is_active ? '#34D399' : '#F87171' }}">{{ $employee->user->is_active ? 'Aktif' : 'Nonaktif' }}</span></div>
            </div>
            @endif

            <div class="flex gap-2 justify-end mt-4">
                <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@endsection
