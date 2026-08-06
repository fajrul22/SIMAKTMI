@extends('layouts.admin')

@section('title', 'Setting Jam Scan')
@section('page-title', 'Menu Setting - Jam Scan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Setting Jam Scan</span>
@endsection

@section('content')

<div class="card" style="max-width:650px;">
    <div class="card-header">
        <div class="card-title">Konfigurasi Aturan & Toleransi Jam Scan Gate</div>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.setting.jam-scan.update') }}">
            @csrf

            <div class="form-group mb-4">
                <label class="form-label">Toleransi Scan Masuk (Menit Sebelum Shift)</label>
                <input type="number" name="early_scan_tolerance" value="60" class="form-control" style="width:160px;">
                <div class="text-xs text-muted mt-1">Karyawan diperbolehkan tap gate in berapa menit sebelum shift dimulai.</div>
            </div>

            <div class="form-group mb-4">
                <label class="form-label">Toleransi Scan Telat (Menit)</label>
                <input type="number" name="late_scan_tolerance" value="15" class="form-control" style="width:160px;">
                <div class="text-xs text-muted mt-1">Batas menit dianggap terlambat saat tap in.</div>
            </div>

            <div class="form-group mb-4">
                <label class="form-label">Batas Anti-Passback Scan Ulang (Menit)</label>
                <input type="number" name="cooldown_minutes" value="5" class="form-control" style="width:160px;">
                <div class="text-xs text-muted mt-1">Cooldown time agar QR Code/Card tidak bisa ditap 2x berturut-turut dalam rentang singkat.</div>
            </div>

            <div class="flex justify-end gap-2">
                <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>

@endsection
