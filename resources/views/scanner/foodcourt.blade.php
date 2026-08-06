@extends('layouts.scanner')

@section('title', 'Foodcourt Scanner')

@section('content')
<div style="max-width:640px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h2 style="font-size:20px;font-weight:700;display:flex;align-items:center;gap:8px;">
            <span>🍱</span> Foodcourt Scanner
        </h2>
        <a href="{{ route('scanner.dashboard') }}" style="color:#94A3B8;font-size:13px;text-decoration:none;background:#1E293B;padding:6px 12px;border-radius:8px;border:1px solid #334155;">Kembali</a>
    </div>

    {{-- Jadwal Sesi Makan Aktif --}}
    @php
        $bStart = \App\Models\Setting::get('breakfast_start', '06:00');
        $bEnd   = \App\Models\Setting::get('breakfast_end', '08:30');
        $lStart = \App\Models\Setting::get('lunch_start', '11:30');
        $lEnd   = \App\Models\Setting::get('lunch_end', '13:30');
        $dStart = \App\Models\Setting::get('dinner_start', '18:30');
        $dEnd   = \App\Models\Setting::get('dinner_end', '20:30');
        $now    = now()->format('H:i');
        $activeSesi = null;
        if ($now >= $bStart && $now <= $bEnd) $activeSesi = 'pagi';
        elseif ($now >= $lStart && $now <= $lEnd) $activeSesi = 'siang';
        elseif ($now >= $dStart && $now <= $dEnd) $activeSesi = 'malam';
    @endphp

    <div style="background:#1E293B;border-radius:14px;padding:16px 20px;border:1px solid #334155;margin-bottom:20px;">
        <div style="font-size:11px;color:#64748B;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:10px;font-weight:600;">Jadwal Sesi Makan (dari Pengaturan Sistem)</div>
        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:10px;">
            <div style="padding:10px 12px;border-radius:10px;border:1px solid {{ $activeSesi === 'pagi' ? '#F59E0B' : '#334155' }};background:{{ $activeSesi === 'pagi' ? 'rgba(245,158,11,0.12)' : '#0F172A' }};text-align:center;">
                <div style="font-size:16px;margin-bottom:3px;">🌅</div>
                <div style="font-size:11px;font-weight:700;color:{{ $activeSesi === 'pagi' ? '#FBBF24' : '#CBD5E1' }};margin-bottom:2px;">PAGI {{ $activeSesi === 'pagi' ? '🟢 AKTIF' : '' }}</div>
                <div style="font-size:10px;color:#64748B;">{{ $bStart }} – {{ $bEnd }}</div>
            </div>
            <div style="padding:10px 12px;border-radius:10px;border:1px solid {{ $activeSesi === 'siang' ? '#10B981' : '#334155' }};background:{{ $activeSesi === 'siang' ? 'rgba(16,185,129,0.12)' : '#0F172A' }};text-align:center;">
                <div style="font-size:16px;margin-bottom:3px;">☀️</div>
                <div style="font-size:11px;font-weight:700;color:{{ $activeSesi === 'siang' ? '#34D399' : '#CBD5E1' }};margin-bottom:2px;">SIANG {{ $activeSesi === 'siang' ? '🟢 AKTIF' : '' }}</div>
                <div style="font-size:10px;color:#64748B;">{{ $lStart }} – {{ $lEnd }}</div>
            </div>
            <div style="padding:10px 12px;border-radius:10px;border:1px solid {{ $activeSesi === 'malam' ? '#6366F1' : '#334155' }};background:{{ $activeSesi === 'malam' ? 'rgba(99,102,241,0.12)' : '#0F172A' }};text-align:center;">
                <div style="font-size:16px;margin-bottom:3px;">🌙</div>
                <div style="font-size:11px;font-weight:700;color:{{ $activeSesi === 'malam' ? '#818CF8' : '#CBD5E1' }};margin-bottom:2px;">MALAM {{ $activeSesi === 'malam' ? '🟢 AKTIF' : '' }}</div>
                <div style="font-size:10px;color:#64748B;">{{ $dStart }} – {{ $dEnd }}</div>
            </div>
        </div>
        @if (!$activeSesi)
            <div style="margin-top:10px;padding:8px 12px;background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);border-radius:8px;text-align:center;font-size:12px;color:#F87171;font-weight:600;">
                ⛔ Saat ini DI LUAR JAM MAKAN – Scan akan otomatis ditolak
            </div>
        @endif
    </div>

    {{-- Scanner Input Box --}}
    <div style="background:#1E293B;border-radius:16px;padding:24px;border:1px solid #334155;margin-bottom:20px;text-align:center;">
        <div style="display:flex;gap:10px;margin-bottom:20px;justify-content:center;">
            <button type="button" id="btn-usb" onclick="switchScanner('usb')" style="padding:8px 16px;border-radius:8px;border:none;background:#2563EB;color:#fff;font-weight:600;cursor:pointer;flex:1;">🔌 Scanner USB/Manual</button>
            <button type="button" id="btn-cam" onclick="switchScanner('cam')" style="padding:8px 16px;border-radius:8px;border:1px solid #334155;background:#0F172A;color:#94A3B8;font-weight:600;cursor:pointer;flex:1;">📸 Scan Kamera (Webcam/HP)</button>
        </div>

        <div id="cam-container" style="display:none;margin-bottom:15px;background:#000;border-radius:10px;overflow:hidden;">
            <div id="reader" style="width:100%; border:none;"></div>
        </div>

        <div id="usb-container">
            <div style="font-size:13px;color:#94A3B8;margin-bottom:8px;">Scan atau Tempelkan Token QR Code Karyawan</div>
            <form id="scan-form" onsubmit="handleScan(event)">
                <input type="text" id="qr_token" autofocus placeholder="Scan QR Code di sini..." style="width:100%;padding:14px;background:#0F172A;border:2px solid {{ $activeSesi ? '#2563EB' : '#EF4444' }};border-radius:10px;color:#fff;font-size:16px;text-align:center;outline:none;" required>

            <button type="submit" style="margin-top:12px;width:100%;padding:12px;background:{{ $activeSesi ? 'linear-gradient(135deg,#2563EB,#1D4ED8)' : '#374151' }};color:#fff;border:none;border-radius:10px;font-weight:700;cursor:pointer;font-size:14px;">
                {{ $activeSesi ? '🍱 PROSES SCAN MAKAN ' . strtoupper($activeSesi) : '⛔ DI LUAR JAM MAKAN' }}
            </button>
            </form>
        </div>
    </div>

    {{-- Scan Result Box --}}
    <div id="scan-result-container" style="display:none;" class="scan-result animate-fade-in">
        <div class="scan-result-header">
            <img id="res-photo" src="" class="scan-result-photo" alt="Foto">
            <div class="scan-result-info">
                <div id="res-name" class="emp-name"></div>
                <div id="res-nrp" class="emp-nrp"></div>
                <div id="res-dept" class="emp-dept"></div>
            </div>
        </div>

        <div class="scan-result-body">
            <div class="scan-detail-row">
                <span class="scan-detail-label">Posisi</span>
                <span id="res-position" class="scan-detail-value"></span>
            </div>

            <div class="scan-detail-row">
                <span class="scan-detail-label">Sesi Makan</span>
                <span id="res-session" class="scan-detail-value" style="font-weight:700;"></span>
            </div>
            <div class="scan-detail-row">
                <span class="scan-detail-label">Jam Sesi</span>
                <span id="res-session-time" class="scan-detail-value"></span>
            </div>
            <div class="scan-detail-row">
                <span class="scan-detail-label">Makan Hari Ini</span>
                <span id="res-meal-count" class="scan-detail-value"></span>
            </div>
            <div class="scan-detail-row">
                <span class="scan-detail-label">Jam Scan</span>
                <span id="res-time" class="scan-detail-value"></span>
            </div>
        </div>

        <div id="res-banner" class="scan-status-banner"></div>
    </div>

</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
let html5QrcodeScanner = null;

function switchScanner(type) {
    const btnUsb = document.getElementById('btn-usb');
    const btnCam = document.getElementById('btn-cam');
    const usbContainer = document.getElementById('usb-container');
    const camContainer = document.getElementById('cam-container');
    
    if(type === 'usb') {
        btnUsb.style.background = '#2563EB';
        btnUsb.style.color = '#fff';
        btnUsb.style.border = 'none';
        
        btnCam.style.background = '#0F172A';
        btnCam.style.color = '#94A3B8';
        btnCam.style.border = '1px solid #334155';
        
        usbContainer.style.display = 'block';
        camContainer.style.display = 'none';
        
        if (html5QrcodeScanner) {
            html5QrcodeScanner.clear();
            html5QrcodeScanner = null;
        }
        document.getElementById('qr_token').focus();
    } else {
        btnCam.style.background = '#2563EB';
        btnCam.style.color = '#fff';
        btnCam.style.border = 'none';
        
        btnUsb.style.background = '#0F172A';
        btnUsb.style.color = '#94A3B8';
        btnUsb.style.border = '1px solid #334155';
        
        usbContainer.style.display = 'none';
        camContainer.style.display = 'block';
        
        if (!html5QrcodeScanner) {
            html5QrcodeScanner = new Html5QrcodeScanner(
                "reader",
                { fps: 10, qrbox: {width: 250, height: 250} },
                /* verbose= */ false
            );
            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        }
    }
}

function onScanSuccess(decodedText, decodedResult) {
    // hentikan scan sejenak agar tidak berulang kali submit
    html5QrcodeScanner.pause(true);
    
    document.getElementById('qr_token').value = decodedText;
    processToken(decodedText).then(() => {
        // resume setelah 2 detik
        setTimeout(() => {
            if (html5QrcodeScanner) html5QrcodeScanner.resume();
        }, 2000);
    });
}

function onScanFailure(error) {
    // handle scan failure, usually better to ignore and keep scanning
}

async function handleScan(e) {
    e.preventDefault();
    const tokenInput = document.getElementById('qr_token');
    const token = tokenInput.value.trim();
    if (!token) return;

    // Visual loading state
    const btn = e.target.querySelector('button[type=submit]');
    const origText = btn.textContent;
    btn.textContent = '⏳ Memproses...';
    btn.disabled = true;

    await processToken(token);

    tokenInput.value = '';
    tokenInput.focus();
    btn.textContent = origText;
    btn.disabled = false;
}

async function processToken(token) {

    if (navigator.onLine) {
        try {
            const response = await fetch("{{ route('scanner.process') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    qr_token: token,
                    scan_type: 'foodcourt',
                    location: '{{ $foodcourts->first()?->name ?? "Foodcourt Utama" }}'
                })
            });

            const data = await response.json();
            renderResult(data);
        } catch (err) {
            processOfflineScan(token, 'foodcourt', '{{ $foodcourts->first()?->name ?? "Foodcourt Utama" }}');
        }
    } else {
        processOfflineScan(token, 'foodcourt', '{{ $foodcourts->first()?->name ?? "Foodcourt Utama" }}');
    }
}

function processOfflineScan(token, type, location) {
    const offlineData = JSON.parse(localStorage.getItem('offline_employees') || '[]');
    const employee = offlineData.find(emp => emp.qr_token === token);
    
    if (employee) {
        // Record scan
        const scanData = {
            qr_token: token,
            scan_type: type,
            location: location,
            scan_time: new Date().toISOString().slice(0, 19).replace('T', ' ')
        };
        const queued = JSON.parse(localStorage.getItem('queued_scans') || '[]');
        queued.push(scanData);
        localStorage.setItem('queued_scans', JSON.stringify(queued));
        if (typeof checkQueuedScans === 'function') checkQueuedScans();

        renderResult({
            status: 'BERHASIL',
            reason: '(Mode Offline)',
            employee: {
                name: employee.name,
                nrp: employee.nrp,
                department: employee.department,
                position: employee.position,
                photo: employee.photo,
                scan_location: location,
                scan_time: scanData.scan_time.split(' ')[1]
            },
            meal_session: 'OFFLINE',
            meal_session_time: '-',
            meal_count_today: '?',
            meal_quota: '?'
        });
    } else {
        renderResult({
            status: 'DITOLAK',
            reason: 'Data Tidak Ditemukan di Cache Offline',
            employee: null
        });
    }
}

function renderResult(data) {
    const container = document.getElementById('scan-result-container');
    container.style.display = 'block';

    if (data.employee) {
        document.getElementById('res-photo').src = data.employee.photo || "{{ asset('images/default-avatar.png') }}";
        document.getElementById('res-name').textContent = data.employee.name;
        document.getElementById('res-nrp').textContent = 'NRP: ' + data.employee.nrp;
        document.getElementById('res-dept').textContent = data.employee.department;
        document.getElementById('res-position').textContent = data.employee.position;
        document.getElementById('res-time').textContent = data.employee.scan_time;
    } else {
        document.getElementById('res-name').textContent = 'Karyawan Tidak Ditemukan';
        document.getElementById('res-nrp').textContent = '-';
        document.getElementById('res-dept').textContent = '-';
    }

    // Info sesi makan dari server
    const sessionEl = document.getElementById('res-session');
    const sessionMap = { 'PAGI': '🌅 PAGI', 'SIANG': '☀️ SIANG', 'MALAM': '🌙 MALAM' };
    sessionEl.textContent = sessionMap[data.meal_session] || (data.meal_session || '-');
    document.getElementById('res-session-time').textContent = data.meal_session_time || '-';

    if (data.meal_count_today !== undefined) {
        const remaining = (data.meal_quota || 3) - (data.meal_count_today || 0);
        document.getElementById('res-meal-count').textContent =
            (data.meal_count_today || 0) + 'x dari ' + (data.meal_quota || 3) + 'x (sisa: ' + Math.max(0, remaining) + 'x)';
    }

    const banner = document.getElementById('res-banner');
    if (data.status === 'BERHASIL') {
        banner.className = 'scan-status-banner success';
        banner.innerHTML = '✅ MAKAN ' + (data.meal_session || '') + ' – BERHASIL TERCATAT';
    } else {
        banner.className = 'scan-status-banner rejected';
        banner.innerHTML = '❌ DITOLAK: ' + (data.reason || 'GAGAL SCAN');
    }

    // Auto-scroll ke hasil
    container.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}
</script>
@endpush
@endsection
