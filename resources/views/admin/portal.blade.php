@extends('layouts.admin')

@section('title', 'Portal Akses Sistem')
@section('page-title', 'Portal Akses Sistem')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Portal Akses</span>
@endsection

@section('content')

{{-- Intro Banner --}}
<div style="background:linear-gradient(135deg,#1E3A5F 0%,#1E293B 100%);border:1px solid #1D4ED8;border-radius:16px;padding:28px 32px;margin-bottom:28px;position:relative;overflow:hidden;">
    <div style="position:absolute;top:-30px;right:-30px;width:160px;height:160px;background:rgba(99,102,241,0.08);border-radius:50%;"></div>
    <div style="position:absolute;bottom:-20px;right:80px;width:100px;height:100px;background:rgba(59,130,246,0.06);border-radius:50%;"></div>
    <div style="font-size:12px;color:#60A5FA;font-weight:600;text-transform:uppercase;letter-spacing:0.1em;margin-bottom:8px;">SIMAK TMI – Sistem Manajemen Akses Karyawan</div>
    <div style="font-size:24px;font-weight:800;color:#F8FAFC;margin-bottom:6px;">Portal Akses Web Berdasarkan Role</div>
    <div style="font-size:14px;color:#94A3B8;">Panduan akses web sistem untuk setiap role pengguna. Setiap role memiliki URL, fitur, dan hak akses yang berbeda.</div>
</div>

{{-- Stats Row --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px;">
    @php
    $statItems = [
        ['label'=>'Admin/HR','count'=>$portalStats['admin'],'color'=>'#6366F1','icon'=>'🛡️','desc'=>'Super User'],
        ['label'=>'Security Gate','count'=>$portalStats['scanner'],'color'=>'#F59E0B','icon'=>'🚪','desc'=>'Scanner Petugas'],
        ['label'=>'Staff Kantin','count'=>$portalStats['foodcourt'],'color'=>'#10B981','icon'=>'🍽️','desc'=>'Kantin/Foodcourt'],
        ['label'=>'Karyawan','count'=>$portalStats['employee'],'color'=>'#3B82F6','icon'=>'👷','desc'=>'App Karyawan'],
    ];
    @endphp
    @foreach($statItems as $s)
    <div style="background:#1E293B;border:1px solid #334155;border-radius:14px;padding:20px;text-align:center;border-top:3px solid {{ $s['color'] }};">
        <div style="font-size:28px;margin-bottom:4px;">{{ $s['icon'] }}</div>
        <div style="font-size:28px;font-weight:900;color:{{ $s['color'] }};">{{ $s['count'] }}</div>
        <div style="font-size:13px;font-weight:600;color:#E2E8F0;margin-top:2px;">{{ $s['label'] }}</div>
        <div style="font-size:11px;color:#64748B;">{{ $s['desc'] }}</div>
    </div>
    @endforeach
</div>

{{-- Portal Cards --}}
<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:20px;">

    {{-- 1. Admin / HR --}}
    <div style="background:#1E293B;border:1px solid #334155;border-radius:16px;overflow:hidden;">
        <div style="background:linear-gradient(135deg,#4F46E5,#6366F1);padding:20px 24px;display:flex;align-items:center;gap:14px;">
            <div style="font-size:36px;">🛡️</div>
            <div>
                <div style="font-size:18px;font-weight:800;color:#fff;">Admin / HR Panel</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.7);">Full access management system</div>
            </div>
        </div>
        <div style="padding:20px 24px;">
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:6px;">URL Akses</div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <code style="background:#0F172A;border:1px solid #334155;color:#60A5FA;padding:6px 14px;border-radius:8px;font-size:13px;flex:1;">{{ url('/login') }}</code>
                    <a href="{{ url('/login') }}" target="_blank" style="background:#4F46E5;color:#fff;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;">Buka ↗</a>
                </div>
            </div>
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Fitur yang Tersedia</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                    @foreach(['Dashboard Admin','Master Karyawan','Master Data','Monitoring','Laporan','User & Role Management','Pengaturan Sistem','Audit Log'] as $f)
                    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#94A3B8;">
                        <span style="color:#10B981;font-weight:700;">✓</span> {{ $f }}
                    </div>
                    @endforeach
                </div>
            </div>
            <div>
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Role yang Dapat Mengakses</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    @foreach($roles->get('admin', collect()) as $role)
                    <span style="background:rgba(99,102,241,0.15);border:1px solid rgba(99,102,241,0.3);color:#A5B4FC;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                        {{ $role->display_name }} ({{ $role->users_count }} user)
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Monitoring Center --}}
    <div style="background:#1E293B;border:1px solid #334155;border-radius:16px;overflow:hidden;">
        <div style="background:linear-gradient(135deg,#0F766E,#14B8A6);padding:20px 24px;display:flex;align-items:center;gap:14px;">
            <div style="font-size:36px;">📊</div>
            <div>
                <div style="font-size:18px;font-weight:800;color:#fff;">Monitoring Center</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.7);">Pantau aktivitas real-time seluruh sistem</div>
            </div>
        </div>
        <div style="padding:20px 24px;">
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:6px;">URL Akses</div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <code style="background:#0F172A;border:1px solid #334155;color:#2DD4BF;padding:6px 14px;border-radius:8px;font-size:13px;flex:1;">{{ url('/monitoring/dashboard') }}</code>
                    <a href="{{ route('monitoring.dashboard') }}" target="_blank" style="background:#0F766E;color:#fff;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;">Buka ↗</a>
                </div>
            </div>
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Fitur yang Tersedia</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                    @foreach(['Total Manpower Real-time','Gate IN / OUT','Foodcourt Scan','Belum Makan','Visitor','No Activity','Tren 7 Hari','Top Departemen Foodcourt'] as $f)
                    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#94A3B8;">
                        <span style="color:#10B981;font-weight:700;">✓</span> {{ $f }}
                    </div>
                    @endforeach
                </div>
            </div>
            <div>
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Akses</div>
                <span style="background:rgba(20,184,166,0.15);border:1px solid rgba(20,184,166,0.3);color:#5EEAD4;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                    🌐 Publik (Tanpa Login) – untuk layar kontrol
                </span>
            </div>
        </div>
    </div>

    {{-- 3. Scanner Gate --}}
    <div style="background:#1E293B;border:1px solid #334155;border-radius:16px;overflow:hidden;">
        <div style="background:linear-gradient(135deg,#B45309,#F59E0B);padding:20px 24px;display:flex;align-items:center;gap:14px;">
            <div style="font-size:36px;">🚪</div>
            <div>
                <div style="font-size:18px;font-weight:800;color:#fff;">Scanner Security Gate</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.7);">Scanner gate untuk petugas keamanan</div>
            </div>
        </div>
        <div style="padding:20px 24px;">
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:6px;">URL Akses</div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <code style="background:#0F172A;border:1px solid #334155;color:#FCD34D;padding:6px 14px;border-radius:8px;font-size:13px;flex:1;">{{ url('/login') }} → /scanner/dashboard</code>
                    <a href="{{ url('/login') }}" target="_blank" style="background:#B45309;color:#fff;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;">Buka ↗</a>
                </div>
            </div>
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Fitur yang Tersedia</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                    @foreach(['Gate IN Scanner','Gate OUT Scanner','Visitor Scanner','Scan QR Karyawan','Rekap Harian','Statistik Gate'] as $f)
                    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#94A3B8;">
                        <span style="color:#10B981;font-weight:700;">✓</span> {{ $f }}
                    </div>
                    @endforeach
                </div>
            </div>
            <div>
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Role yang Dapat Mengakses</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    @foreach($roles->get('scanner', collect()) as $role)
                    <span style="background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.3);color:#FCD34D;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                        {{ $role->display_name }} ({{ $role->users_count }} user)
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- 4. Kantin / Foodcourt --}}
    <div style="background:#1E293B;border:1px solid #334155;border-radius:16px;overflow:hidden;">
        <div style="background:linear-gradient(135deg,#065F46,#10B981);padding:20px 24px;display:flex;align-items:center;gap:14px;">
            <div style="font-size:36px;">🍽️</div>
            <div>
                <div style="font-size:18px;font-weight:800;color:#fff;">Web Kantin / Foodcourt</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.7);">Khusus staff kantin untuk scan makan</div>
            </div>
        </div>
        <div style="padding:20px 24px;">
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:6px;">URL Akses</div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <code style="background:#0F172A;border:1px solid #334155;color:#34D399;padding:6px 14px;border-radius:8px;font-size:13px;flex:1;">{{ url('/login') }} → /foodcourt/dashboard</code>
                    <a href="{{ url('/login') }}" target="_blank" style="background:#065F46;color:#fff;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;">Buka ↗</a>
                </div>
            </div>
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Fitur yang Tersedia</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;">
                    @foreach(['Dashboard Kantin','Scan QR Makan','Rekap Porsi Harian','Sesi Makan (Pagi/Siang/Malam)','Status Real-time','Riwayat Scan'] as $f)
                    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#94A3B8;">
                        <span style="color:#10B981;font-weight:700;">✓</span> {{ $f }}
                    </div>
                    @endforeach
                </div>
            </div>
            <div>
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Role yang Dapat Mengakses</div>
                <div style="display:flex;flex-wrap:wrap;gap:6px;">
                    @foreach($roles->get('scanner', collect())->where('name', 'scanner_foodcourt') as $role)
                    <span style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#6EE7B7;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                        {{ $role->display_name }} ({{ $role->users_count }} user)
                    </span>
                    @endforeach
                    @foreach($roles->get('foodcourt', collect()) as $role)
                    <span style="background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);color:#6EE7B7;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:600;">
                        {{ $role->display_name }} ({{ $role->users_count }} user)
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- 5. App Karyawan --}}
    <div style="background:#1E293B;border:1px solid #334155;border-radius:16px;overflow:hidden;grid-column:span 2;">
        <div style="background:linear-gradient(135deg,#1D4ED8,#3B82F6);padding:20px 24px;display:flex;align-items:center;gap:14px;">
            <div style="font-size:36px;">👷</div>
            <div>
                <div style="font-size:18px;font-weight:800;color:#fff;">App Karyawan (Mobile Web)</div>
                <div style="font-size:12px;color:rgba(255,255,255,0.7);">Akses QR Code, profil, dan riwayat untuk seluruh karyawan</div>
            </div>
            <div style="margin-left:auto;text-align:right;">
                <div style="font-size:28px;font-weight:900;color:#fff;">{{ $portalStats['employee'] }}</div>
                <div style="font-size:11px;color:rgba(255,255,255,0.6);">karyawan terdaftar</div>
            </div>
        </div>
        <div style="padding:20px 24px;display:grid;grid-template-columns:1fr 1fr 1fr;gap:24px;">
            <div>
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:6px;">URL Akses</div>
                <div style="display:flex;flex-direction:column;gap:8px;">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <code style="background:#0F172A;border:1px solid #334155;color:#93C5FD;padding:6px 14px;border-radius:8px;font-size:12px;flex:1;">{{ url('/login') }} → /employee/dashboard</code>
                    </div>
                    <a href="{{ url('/login') }}" target="_blank" style="background:#1D4ED8;color:#fff;padding:7px 16px;border-radius:8px;font-size:12px;font-weight:600;text-decoration:none;text-align:center;display:block;">Buka Halaman Login ↗</a>
                </div>
            </div>
            <div>
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Fitur yang Tersedia</div>
                <div style="display:grid;grid-template-columns:1fr;gap:5px;">
                    @foreach(['Dashboard & Statistik Pribadi','QR Code untuk Scan','Profil Karyawan','Riwayat Scan Gate','Riwayat Makan','Notifikasi & Pengumuman'] as $f)
                    <div style="display:flex;align-items:center;gap:6px;font-size:12px;color:#94A3B8;">
                        <span style="color:#10B981;font-weight:700;">✓</span> {{ $f }}
                    </div>
                    @endforeach
                </div>
            </div>
            <div>
                <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:8px;">Info Login Karyawan</div>
                <div style="background:#0F172A;border:1px solid #1E3A5F;border-radius:10px;padding:14px;">
                    <div style="font-size:12px;color:#94A3B8;margin-bottom:8px;">Password default saat akun dibuat:</div>
                    <div style="font-size:13px;color:#E2E8F0;margin-bottom:4px;">📧 <strong>Email:</strong> Email karyawan</div>
                    <div style="font-size:13px;color:#E2E8F0;margin-bottom:4px;">🔑 <strong>Password:</strong> NRP karyawan</div>
                    <div style="font-size:11px;color:#64748B;margin-top:8px;border-top:1px solid #1E293B;padding-top:8px;">Akun dibuat otomatis saat admin menambahkan karyawan baru</div>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- Quick Actions --}}
<div style="background:#1E293B;border:1px solid #334155;border-radius:16px;padding:20px 24px;margin-top:20px;">
    <div style="font-size:14px;font-weight:700;color:#E2E8F0;margin-bottom:14px;">⚡ Quick Actions</div>
    <div style="display:flex;flex-wrap:wrap;gap:10px;">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-sm">👥 Kelola Semua User</a>
        <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary btn-sm">🎭 Kelola Role</a>
        <a href="{{ route('admin.employees.index') }}" class="btn btn-secondary btn-sm">👷 Kelola Karyawan</a>
        <a href="{{ route('monitoring.dashboard') }}" target="_blank" class="btn btn-secondary btn-sm">📊 Monitoring Center ↗</a>
        <a href="{{ url('/login') }}" target="_blank" class="btn btn-primary btn-sm">🔗 Halaman Login ↗</a>
    </div>
</div>

@endsection
