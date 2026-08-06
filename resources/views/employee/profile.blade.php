@extends('layouts.employee')

@section('title', 'My Profile')

@section('content')
<div class="card mb-6" style="max-width:600px;margin:0 auto;">
    <div class="card-header">
        <div class="card-title">Profil Saya</div>
    </div>
    <div class="card-body">
        <div style="text-align:center;margin-bottom:20px;">
            <img src="{{ $employee?->photo_url ?? asset('images/default-avatar.png') }}" style="width:90px;height:90px;border-radius:20px;object-fit:cover;margin:0 auto 12px;border:3px solid var(--primary-light);" alt="Foto">
            <h3 style="font-size:18px;font-weight:700;">{{ $employee?->name ?? auth()->user()->name }}</h3>
            <div style="font-size:13px;color:var(--text-muted);">NRP: {{ $employee?->nrp ?? '-' }}</div>
        </div>

        <form method="POST" action="{{ route('employee.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Departemen</label>
                <input type="text" class="form-control" value="{{ $employee?->department?->name ?? '-' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label">Posisi</label>
                <input type="text" class="form-control" value="{{ $employee?->position?->name ?? '-' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label">Site</label>
                <input type="text" class="form-control" value="{{ $employee?->site?->name ?? 'Site Utama' }}" disabled>
            </div>

            <div class="form-group">
                <label class="form-label">No. Telepon / WhatsApp</label>
                <input type="text" name="phone" value="{{ old('phone', $employee?->phone) }}" class="form-control" placeholder="0812xxxx">
            </div>

            <div class="form-group">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="3">{{ old('address', $employee?->address) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary w-full">Simpan Perubahan</button>
        </form>

        <form method="POST" action="{{ route('logout') }}" style="margin-top:16px;">
            @csrf
            <button type="submit" class="btn btn-danger w-full" style="display:flex;align-items:center;justify-content:center;gap:8px;background:#EF4444;border-color:#EF4444;color:#fff;font-weight:600;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                <span>Keluar dari Akun</span>
            </button>
        </form>
    </div>
</div>
@endsection
