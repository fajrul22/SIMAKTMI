@extends('layouts.admin')

@section('title', 'Setting Jam Makan')
@section('page-title', 'Menu Setting - Jam Makan (3x Sehari)')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Setting Jam Makan</span>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<div class="card" style="max-width:650px;">
    <div class="card-header">
        <div class="card-title">Konfigurasi Jadwal & Toleransi 3x Makan Per Hari (Foodcourt)</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.setting.jam-makan.update') }}">
            @csrf
            
            {{-- Makan Pagi --}}
            <div class="form-group mb-4">
                <label class="form-label" style="font-weight:600;color:#1E293B;">🌅 Jam Makan Pagi / Sarapan (Mulai - Selesai)</label>
                <div class="flex gap-2">
                    <input type="time" name="breakfast_start" value="{{ $settings['breakfast_start'] ?? '06:00' }}" class="form-control" style="width:160px;" required>
                    <span style="align-self:center;">s/d</span>
                    <input type="time" name="breakfast_end" value="{{ $settings['breakfast_end'] ?? '08:30' }}" class="form-control" style="width:160px;" required>
                </div>
            </div>

            {{-- Makan Siang --}}
            <div class="form-group mb-4">
                <label class="form-label" style="font-weight:600;color:#1E293B;">☀️ Jam Makan Siang (Mulai - Selesai)</label>
                <div class="flex gap-2">
                    <input type="time" name="lunch_start" value="{{ $settings['lunch_start'] ?? '11:30' }}" class="form-control" style="width:160px;" required>
                    <span style="align-self:center;">s/d</span>
                    <input type="time" name="lunch_end" value="{{ $settings['lunch_end'] ?? '13:30' }}" class="form-control" style="width:160px;" required>
                </div>
            </div>

            {{-- Makan Malam --}}
            <div class="form-group mb-4">
                <label class="form-label" style="font-weight:600;color:#1E293B;">🌙 Jam Makan Malam (Mulai - Selesai)</label>
                <div class="flex gap-2">
                    <input type="time" name="dinner_start" value="{{ $settings['dinner_start'] ?? '18:30' }}" class="form-control" style="width:160px;" required>
                    <span style="align-self:center;">s/d</span>
                    <input type="time" name="dinner_end" value="{{ $settings['dinner_end'] ?? '20:30' }}" class="form-control" style="width:160px;" required>
                </div>
            </div>

            <hr style="border:none;border-top:1px solid #E2E8F0;margin:20px 0;">

            {{-- Batas Kuota Makan Per Hari --}}
            <div class="form-group mb-4">
                <label class="form-label" style="font-weight:600;color:#1E293B;">📊 Batas Kuota Maksimal Makan Per Karyawan / Hari</label>
                <input type="number" name="meal_quota" value="{{ $settings['meal_quota'] ?? 3 }}" class="form-control" style="width:120px;" min="1" max="5" required>
                <div class="text-xs text-muted mt-1">Maksimal berapa kali tap scan makan diperbolehkan per hari (Default: 3x untuk Pagi, Siang, Malam).</div>
            </div>

            <div class="flex justify-end gap-2">
                <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>

@endsection
