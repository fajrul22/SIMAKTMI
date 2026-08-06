<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIMAK') – Karyawan</title>
    <meta name="theme-color" content="#1D4ED8">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background:#F1F5F9;">
<div class="employee-layout">

    {{-- Top Header --}}
    <div class="emp-topbar">
        <div class="emp-topbar-inner">
            <div style="display:flex;align-items:center;gap:10px;">
                <img src="{{ asset('images/logo-tmi.png') }}" alt="Logo TMI" style="height:32px;width:32px;object-fit:contain;background:#fff;padding:3px;border-radius:6px;">
                <div>
                    <div class="emp-greeting">Selamat datang,</div>
                    <div class="emp-name-header">{{ auth()->user()->employee?->name ?? auth()->user()->name }}</div>
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:12px;">
                <a href="{{ route('employee.notifications') }}" style="color:rgba(255,255,255,0.8);display:flex;align-items:center;">
                    <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" style="background:rgba(239,68,68,0.2);border:1px solid rgba(239,68,68,0.4);color:#FCA5A5;padding:5px 12px;border-radius:8px;font-size:12px;font-weight:600;display:flex;align-items:center;gap:6px;cursor:pointer;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="emp-content">
        @yield('content')
    </div>

    {{-- Bottom Navigation --}}
    <nav class="emp-bottom-nav">
        <a href="{{ route('employee.dashboard') }}" class="emp-nav-item {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
            <span class="emp-nav-icon">🏠</span>
            <span>Beranda</span>
        </a>
        <a href="{{ route('employee.qr-code') }}" class="emp-nav-item {{ request()->routeIs('employee.qr-code') ? 'active' : '' }}">
            <span class="emp-nav-icon">🔲</span>
            <span>QR Code</span>
        </a>

        <a href="{{ route('employee.profile') }}" class="emp-nav-item {{ request()->routeIs('employee.profile') ? 'active' : '' }}">
            <span class="emp-nav-icon">👤</span>
            <span>Profil</span>
        </a>
    </nav>

</div>
@stack('scripts')
</body>
</html>
