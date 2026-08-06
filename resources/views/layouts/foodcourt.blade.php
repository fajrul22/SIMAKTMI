<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Web Kantin') – SIMAK Foodcourt</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .foodcourt-nav-link {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #94A3B8;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .foodcourt-nav-link:hover {
            color: #F8FAFC;
            background: rgba(255, 255, 255, 0.05);
        }
        .foodcourt-nav-link.active {
            color: #F59E0B;
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.3);
        }
    </style>
</head>
<body>
<div class="scanner-layout">
    {{-- Topbar --}}
    <header class="scanner-topbar" style="background:#0F172A;border-bottom:1px solid #1E293B;padding:12px 24px;">
        <div style="display:flex;align-items:center;gap:24px;">
            <div class="scanner-brand" style="display:flex;align-items:center;gap:10px;">
                <img src="{{ asset('images/logo-tmi.png') }}" alt="Logo TMI" style="height:32px;width:32px;object-fit:contain;background:#fff;padding:3px;border-radius:6px;">
                <div>
                    <div style="font-weight:800;color:#F8FAFC;font-size:15px;line-height:1.2;">SIMAK Foodcourt</div>
                    <div style="font-size:11px;color:#F59E0B;font-weight:600;letter-spacing:0.04em;">PORTAL WEB KANTIN</div>
                </div>
            </div>

            {{-- Nav Menu Links --}}
            <nav style="display:flex;align-items:center;gap:8px;">
                <a href="{{ route('foodcourt.dashboard') }}" class="foodcourt-nav-link {{ request()->routeIs('foodcourt.dashboard') ? 'active' : '' }}">
                    📊 Dashboard Kantin
                </a>
                <a href="{{ route('foodcourt.scan') }}" class="foodcourt-nav-link {{ request()->routeIs('foodcourt.scan') ? 'active' : '' }}">
                    📷 Scanner Kantin
                </a>
            </nav>
        </div>

        <div style="display:flex;align-items:center;gap:16px;">
            <div style="text-align:right;">
                <div style="font-size:12px;font-weight:600;color:#E2E8F0;">{{ auth()->user()->name }}</div>
                <div style="font-size:11px;color:#94A3B8;">{{ auth()->user()->role?->display_name ?? 'Staff Kantin' }}</div>
            </div>
            <div id="network-status" style="padding:4px 8px;border-radius:6px;font-size:11px;font-weight:bold;background:#10B981;color:#fff;">ONLINE</div>
            <button type="button" onclick="syncOfflineData()" id="sync-btn" style="display:none;background:#F59E0B;color:#fff;border:none;padding:6px 12px;border-radius:8px;font-size:11px;font-weight:bold;cursor:pointer;">Sync (0)</button>
            <button type="button" onclick="fetchOfflineData()" style="background:#3B82F6;color:#fff;border:none;padding:6px 12px;border-radius:8px;font-size:11px;font-weight:bold;cursor:pointer;">Update Data Offline</button>
            <span style="font-size:12px;color:#60A5FA;font-weight:700;background:#1E293B;padding:4px 10px;border-radius:6px;border:1px solid #334155;" id="fc-clock"></span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background:rgba(239,68,68,0.12);color:#F87171;border:1px solid rgba(239,68,68,0.25);padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;font-family:inherit;">
                    Logout 🚪
                </button>
            </form>
        </div>
    </header>

    {{-- Content --}}
    <div class="scanner-content" style="padding:24px;max-width:1200px;margin:0 auto;">
        @if(session('success'))
            <div class="alert" style="background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.2);color:#34D399;border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                ✅ {{ session('success') }}
            </div>
        @endif
        @if(session('info'))
            <div class="alert" style="background:rgba(59,130,246,0.1);border:1px solid rgba(59,130,246,0.2);color:#60A5FA;border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                ℹ️ {{ session('info') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert" style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);color:#F87171;border-radius:10px;padding:12px 16px;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                ❌ {{ session('error') }}
            </div>
        @endif
        @yield('content')
    </div>
</div>

<script>
function updateFcClock() {
    const el = document.getElementById('fc-clock');
    if (el) el.textContent = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
}
updateFcClock();
setInterval(updateFcClock, 1000);

// --- OFFLINE MODE LOGIC ---
const networkStatus = document.getElementById('network-status');
const syncBtn = document.getElementById('sync-btn');

function updateNetworkStatus() {
    if (navigator.onLine) {
        networkStatus.textContent = 'ONLINE';
        networkStatus.style.background = '#10B981';
        checkQueuedScans();
    } else {
        networkStatus.textContent = 'OFFLINE';
        networkStatus.style.background = '#EF4444';
        syncBtn.style.display = 'none';
    }
}

window.addEventListener('online', updateNetworkStatus);
window.addEventListener('offline', updateNetworkStatus);
updateNetworkStatus();

function checkQueuedScans() {
    const queued = JSON.parse(localStorage.getItem('queued_scans') || '[]');
    if (queued.length > 0 && navigator.onLine) {
        syncBtn.style.display = 'inline-block';
        syncBtn.textContent = `Sync (${queued.length})`;
    } else {
        syncBtn.style.display = 'none';
    }
}

async function fetchOfflineData() {
    if (!navigator.onLine) return alert('Koneksi terputus. Tidak bisa update data offline.');
    try {
        const btn = event.target;
        btn.textContent = 'Mendownload...';
        const res = await fetch("{{ route('foodcourt.offline-data') }}");
        const json = await res.json();
        localStorage.setItem('offline_employees', JSON.stringify(json.data));
        alert(`Berhasil menyimpan ${json.data.length} data karyawan untuk mode offline!`);
        btn.textContent = 'Update Data Offline';
    } catch(e) {
        alert('Gagal update data offline');
    }
}

async function syncOfflineData() {
    const queued = JSON.parse(localStorage.getItem('queued_scans') || '[]');
    if (queued.length === 0) return;
    
    syncBtn.textContent = 'Menyinkronkan...';
    try {
        const res = await fetch("{{ route('foodcourt.sync') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ scans: queued })
        });
        const json = await res.json();
        if (json.status === 'success') {
            localStorage.removeItem('queued_scans');
            checkQueuedScans();
            alert(json.message);
        }
    } catch(e) {
        alert('Gagal sinkronisasi. Coba lagi nanti.');
        checkQueuedScans();
    }
}

checkQueuedScans();
</script>
@stack('scripts')
</body>
</html>
