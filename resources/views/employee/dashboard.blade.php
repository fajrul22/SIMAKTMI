@extends('layouts.employee')

@section('title', 'Dashboard Karyawan')

@section('content')

{{-- Employee Profile Card Required by Spec --}}
<div class="emp-profile-card">
    <img src="{{ $employee?->photo_url ?? asset('images/default-avatar.png') }}" class="emp-avatar" alt="Photo">
    <div class="emp-info">
        <div class="emp-fullname">{{ $employee?->name ?? auth()->user()->name }}</div>
        <div class="emp-nrp">NRP: {{ $employee?->nrp ?? '-' }}</div>
        <div class="emp-tags">
            <span class="badge badge-primary">{{ $employee?->department?->name ?? 'Dept' }}</span>
            <span class="badge badge-secondary">{{ $employee?->position?->name ?? 'Posisi' }}</span>
        </div>
    </div>
</div>

<div style="margin-top:20px;">
        </div>
    </div>

    {{-- Employee Quick Navigation Grid --}}
    <div class="emp-menu-grid mb-6">
        <a href="{{ route('employee.qr-code') }}" class="emp-menu-item">
            <span class="emp-menu-icon">🔲</span>
            <span class="emp-menu-label">My QR Code</span>
        </a>
        <a href="{{ route('employee.profile') }}" class="emp-menu-item">
            <span class="emp-menu-icon">👤</span>
            <span class="emp-menu-label">My Profile</span>
        </a>

        <a href="{{ route('employee.history.scan') }}" class="emp-menu-item">
            <span class="emp-menu-icon">📜</span>
            <span class="emp-menu-label">Riwayat Scan</span>
        </a>
        <a href="{{ route('employee.history.makan') }}" class="emp-menu-item">
            <span class="emp-menu-icon">🍱</span>
            <span class="emp-menu-label">Riwayat Makan</span>
        </a>
        <a href="{{ route('employee.history.gate-out') }}" class="emp-menu-item">
            <span class="emp-menu-icon">🚪</span>
            <span class="emp-menu-label">Riwayat Gate</span>
        </a>

        <a href="{{ route('employee.announcements') }}" class="emp-menu-item">
            <span class="emp-menu-icon">📢</span>
            <span class="emp-menu-label">Pengumuman</span>
        </a>
    </div>

</div>

@endsection
