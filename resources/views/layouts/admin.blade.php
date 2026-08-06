<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') – SIMAK Admin</title>
    <meta name="description" content="SIMAK – Sistem Manajemen Akses Karyawan">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<div class="admin-layout">
    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="sidebar" id="sidebar">

        {{-- Brand --}}
        <div class="sidebar-brand">
            <div class="brand-logo" style="display:flex;align-items:center;gap:10px;">
                <img src="{{ asset('images/logo-tmi.png') }}" alt="Logo TMI" style="height:36px;width:36px;object-fit:contain;background:#fff;padding:4px;border-radius:8px;">
                <div class="brand-text">
                    <div class="brand-name" style="font-weight:800;color:#F8FAFC;">SIMAK TMI</div>
                    <div class="brand-subtitle" style="font-size:9px;color:#94A3B8;text-transform:uppercase;letter-spacing:0.05em;">PT Tempopress Mining</div>
                </div>
            </div>
        </div>

        {{-- User info --}}
        <div class="sidebar-user">
            <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role?->display_name ?? 'Admin' }}</div>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="sidebar-nav">

            {{-- Dashboard --}}
            <div class="sidebar-group">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg class="item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
                    <span>Dashboard</span>
                </a>
            </div>

            {{-- Portal Akses Sistem --}}
            <div class="sidebar-group">
                <a href="{{ route('admin.portal') }}" class="sidebar-item {{ request()->routeIs('admin.portal') ? 'active' : '' }}" style="{{ request()->routeIs('admin.portal') ? '' : '' }}">
                    <svg class="item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>Portal Akses</span>
                    <span style="margin-left:auto;background:linear-gradient(135deg,#6366F1,#8B5CF6);color:#fff;font-size:9px;font-weight:700;padding:2px 7px;border-radius:20px;letter-spacing:0.05em;">BARU</span>
                </a>
            </div>

            {{-- Master Data --}}
            <div class="sidebar-group">
                <div class="sidebar-group-label">Master Data</div>
                <div class="sidebar-item {{ request()->routeIs('admin.employees.*','admin.departments.*','admin.positions.*','admin.vendors.*','admin.sites.*','admin.foodcourts.*','admin.gates.*','admin.visitors.*','admin.users.*','admin.roles.*') ? 'active' : '' }}" onclick="toggleSubmenu('sub-master')">
                    <svg class="item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    <span>Master Data</span>
                    <svg style="width:14px;height:14px;margin-left:auto;transition:transform 0.2s" id="icon-sub-master" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.employees.*','admin.departments.*','admin.positions.*','admin.vendors.*','admin.sites.*','admin.foodcourts.*','admin.gates.*','admin.visitors.*','admin.users.*','admin.roles.*') ? 'open' : '' }}" id="sub-master">
                    <a href="{{ route('admin.employees.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">Karyawan</a>
                    <a href="{{ route('admin.departments.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">Departemen</a>
                    <a href="{{ route('admin.positions.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.positions.*') ? 'active' : '' }}">Posisi</a>
                    <a href="{{ route('admin.vendors.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.vendors.*') ? 'active' : '' }}">Vendor</a>
                    <a href="{{ route('admin.sites.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.sites.*') ? 'active' : '' }}">Site</a>
                    <a href="{{ route('admin.foodcourts.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.foodcourts.*') ? 'active' : '' }}">Foodcourt</a>
                    <a href="{{ route('admin.gates.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.gates.*') ? 'active' : '' }}">Gate</a>

                    <a href="{{ route('admin.visitors.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.visitors.*') ? 'active' : '' }}">Visitor</a>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">User</a>
                    <a href="{{ route('admin.roles.index') }}" class="sidebar-subitem {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">Role User</a>
                </div>
            </div>

            {{-- Menu Monitoring --}}
            <div class="sidebar-group">
                <div class="sidebar-group-label">Monitoring</div>
                <div class="sidebar-item" onclick="toggleSubmenu('sub-monitoring')">
                    <svg class="item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span>Monitoring</span>
                    <svg style="width:14px;height:14px;margin-left:auto;transition:transform 0.2s" id="icon-sub-monitoring" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.monitoring.*') ? 'open' : '' }}" id="sub-monitoring">
                    <a href="{{ route('admin.monitoring.manpower') }}" class="sidebar-subitem {{ request()->routeIs('admin.monitoring.manpower') ? 'active' : '' }}">Manpower</a>
                    <a href="{{ route('admin.monitoring.foodcourt') }}" class="sidebar-subitem {{ request()->routeIs('admin.monitoring.foodcourt') ? 'active' : '' }}">Foodcourt</a>
                    <a href="{{ route('admin.monitoring.gate') }}" class="sidebar-subitem {{ request()->routeIs('admin.monitoring.gate') ? 'active' : '' }}">Gate</a>
                    <a href="{{ route('admin.monitoring.visitor') }}" class="sidebar-subitem {{ request()->routeIs('admin.monitoring.visitor') ? 'active' : '' }}">Visitor</a>

                    <a href="{{ route('admin.monitoring.no-activity') }}" class="sidebar-subitem {{ request()->routeIs('admin.monitoring.no-activity') ? 'active' : '' }}">No Activity</a>
                </div>
            </div>

            {{-- Menu Report --}}
            <div class="sidebar-group">
                <div class="sidebar-group-label">Report</div>
                <div class="sidebar-item" onclick="toggleSubmenu('sub-report')">
                    <svg class="item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span>Report</span>
                    <svg style="width:14px;height:14px;margin-left:auto;transition:transform 0.2s" id="icon-sub-report" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.report.*') ? 'open' : '' }}" id="sub-report">
                    <a href="{{ route('admin.report.daily') }}" class="sidebar-subitem {{ request()->routeIs('admin.report.daily') ? 'active' : '' }}">Daily Report</a>
                    <a href="{{ route('admin.report.monthly') }}" class="sidebar-subitem {{ request()->routeIs('admin.report.monthly') ? 'active' : '' }}">Monthly Report</a>
                    <a href="{{ route('admin.report.foodcourt') }}" class="sidebar-subitem {{ request()->routeIs('admin.report.foodcourt') ? 'active' : '' }}">Foodcourt Report</a>
                    <a href="{{ route('admin.report.gate') }}" class="sidebar-subitem {{ request()->routeIs('admin.report.gate') ? 'active' : '' }}">Gate Report</a>
                    <a href="{{ route('admin.report.visitor') }}" class="sidebar-subitem {{ request()->routeIs('admin.report.visitor') ? 'active' : '' }}">Visitor Report</a>

                </div>
            </div>

            {{-- Menu Setting --}}
            <div class="sidebar-group">
                <div class="sidebar-group-label">Setting</div>
                <div class="sidebar-item" onclick="toggleSubmenu('sub-setting')">
                    <svg class="item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Setting</span>
                    <svg style="width:14px;height:14px;margin-left:auto;transition:transform 0.2s" id="icon-sub-setting" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </div>
                <div class="sidebar-submenu {{ request()->routeIs('admin.setting.*') ? 'open' : '' }}" id="sub-setting">
                    <a href="{{ route('admin.setting.jam-makan') }}" class="sidebar-subitem {{ request()->routeIs('admin.setting.jam-makan') ? 'active' : '' }}">Jam Makan</a>
                    <a href="{{ route('admin.setting.jam-scan') }}" class="sidebar-subitem {{ request()->routeIs('admin.setting.jam-scan') ? 'active' : '' }}">Jam Scan</a>
                    <a href="{{ route('admin.setting.backup') }}" class="sidebar-subitem {{ request()->routeIs('admin.setting.backup') ? 'active' : '' }}">Backup Database</a>
                    <a href="{{ route('admin.setting.notification') }}" class="sidebar-subitem {{ request()->routeIs('admin.setting.notification') ? 'active' : '' }}">Notifikasi</a>
                    <a href="{{ route('admin.setting.audit-log') }}" class="sidebar-subitem {{ request()->routeIs('admin.setting.audit-log') ? 'active' : '' }}">Audit Log</a>
                </div>
            </div>

            {{-- Monitoring Center link --}}
            <div class="sidebar-group">
                <a href="{{ route('monitoring.dashboard') }}" target="_blank" class="sidebar-item">
                    <svg class="item-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2h-2"/></svg>
                    <span>Monitoring Center</span>
                </a>
            </div>

        </nav>

        {{-- Logout --}}
        <div class="sidebar-footer">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="sidebar-logout">
                    <svg style="width:16px;height:16px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </button>
            </form>
        </div>

    </aside>

    {{-- ═══ MAIN CONTENT ═══ --}}
    <div class="main-content">

        {{-- Topbar --}}
        <header class="topbar">
            <div class="topbar-left">
                <button class="topbar-btn" onclick="toggleSidebar()" title="Toggle Sidebar">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <div class="page-title">@yield('page-title', 'Dashboard')</div>
                    @hasSection('breadcrumb')
                        <div class="breadcrumb">
                            <a href="{{ route('admin.dashboard') }}">Home</a>
                            <span class="bc-sep">›</span>
                            @yield('breadcrumb')
                        </div>
                    @endif
                </div>
            </div>
            <div class="topbar-right">
                {{-- Notifications --}}
                <button class="topbar-btn has-notif" title="Notifikasi">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </button>
                {{-- Profile --}}
                <div style="display:flex;align-items:center;gap:8px;padding:6px 12px;background:#F8FAFC;border-radius:10px;border:1px solid var(--border);">
                    <div style="width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg,#6366F1,#8B5CF6);display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;color:#fff;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <span style="font-size:13px;font-weight:500;">{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="page-content animate-fade-in">
            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success mb-4">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger mb-4">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </main>

    </div>
</div>

<script>
function toggleSubmenu(id) {
    const sub = document.getElementById(id);
    const icon = document.getElementById('icon-' + id);
    sub.classList.toggle('open');
    if (icon) icon.style.transform = sub.classList.contains('open') ? 'rotate(180deg)' : '';
}

function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('mobile-open');
}

// Auto-open active submenus
document.querySelectorAll('.sidebar-submenu').forEach(sub => {
    if (sub.querySelector('.active')) {
        sub.classList.add('open');
        const icon = document.getElementById('icon-' + sub.id);
        if (icon) icon.style.transform = 'rotate(180deg)';
    }
});
</script>

@stack('scripts')

</body>
</html>
