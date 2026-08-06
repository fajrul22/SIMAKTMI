@extends('layouts.scanner')

@section('title', 'Gate IN Scanner')

@section('content')
<div style="max-width:700px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h2 style="font-size:20px;font-weight:700;display:flex;align-items:center;gap:8px;">
            <span>🚪⬅️</span> Gate IN Access Scanner
        </h2>
        <a href="{{ route('scanner.dashboard') }}" style="color:#94A3B8;font-size:13px;text-decoration:none;background:#1E293B;padding:6px 12px;border-radius:8px;border:1px solid #334155;">Kembali ke Menu</a>
    </div>

    {{-- Gate Location Selector & Scan Input --}}
    <div style="background:#1E293B;border-radius:16px;padding:24px;border:1px solid #334155;margin-bottom:24px;">
        <div style="margin-bottom:16px;">
            <label style="font-size:12px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:6px;">Pilih Lokasi Gate IN</label>
            <select id="gate-location" style="width:100%;padding:10px 14px;background:#0F172A;border:1px solid #334155;border-radius:10px;color:#F8FAFC;font-size:14px;outline:none;">
                @forelse($gates as $gate)
                    <option value="{{ $gate->name }}">{{ $gate->name }} ({{ $gate->code }})</option>
                @empty
                    <option value="Gate Utama IN">Gate Utama IN (Main Gate)</option>
                    <option value="Gate 2 West IN">Gate 2 West IN</option>
                @endforelse
            </select>
        </div>

        <div style="display:flex;gap:10px;margin-bottom:20px;justify-content:center;">
            <button type="button" id="btn-usb" onclick="switchScanner('usb')" style="padding:8px 16px;border-radius:8px;border:none;background:#2563EB;color:#fff;font-weight:600;cursor:pointer;flex:1;">🔌 Scanner USB/Manual</button>
            <button type="button" id="btn-cam" onclick="switchScanner('cam')" style="padding:8px 16px;border-radius:8px;border:1px solid #334155;background:#0F172A;color:#94A3B8;font-weight:600;cursor:pointer;flex:1;">📸 Scan Kamera (Webcam/HP)</button>
        </div>

        <div id="cam-container" style="display:none;margin-bottom:15px;background:#000;border-radius:10px;overflow:hidden;">
            <div id="reader" style="width:100%; border:none;"></div>
        </div>

        <div id="usb-container">
            <form id="scan-form" onsubmit="handleScan(event)">
                <label style="font-size:12px;color:#94A3B8;font-weight:600;text-transform:uppercase;letter-spacing:0.05em;display:block;margin-bottom:6px;">Scan / Tempelkan QR Code Karyawan</label>
                <input type="text" id="qr_token" autofocus placeholder="Scan QR Code di sini..." style="width:100%;padding:14px;background:#0F172A;border:2px solid #2563EB;border-radius:10px;color:#fff;font-size:16px;text-align:center;outline:none;" required>
                <button type="submit" style="margin-top:12px;width:100%;padding:12px;background:linear-gradient(135deg,#2563EB,#1D4ED8);color:#fff;border:none;border-radius:10px;font-weight:700;cursor:pointer;font-size:14px;">PROSES GATE IN</button>
            </form>
        </div>
    </div>

    {{-- Scan Result Box --}}
    <div id="scan-result-container" style="display:none;" class="scan-result animate-fade-in mb-6">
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
                <span class="scan-detail-label">Lokasi Gate</span>
                <span id="res-location" class="scan-detail-value"></span>
            </div>
            <div class="scan-detail-row">
                <span class="scan-detail-label">Waktu Scan</span>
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
    html5QrcodeScanner.pause(true);
    document.getElementById('qr_token').value = decodedText;
    processToken(decodedText).then(() => {
        setTimeout(() => {
            if (html5QrcodeScanner) html5QrcodeScanner.resume();
        }, 2000);
    });
}

function onScanFailure(error) {
    // ignore
}

async function handleScan(e) {
    e.preventDefault();
    const tokenInput = document.getElementById('qr_token');
    const token = tokenInput.value.trim();
    if (!token) return;

    await processToken(token);

    tokenInput.value = '';
    tokenInput.focus();
}

async function processToken(token) {
    const locationSelect = document.getElementById('gate-location');
    const btn = document.querySelector('#scan-form button[type=submit]');
    let origText = '';
    if (btn) {
        origText = btn.textContent;
        btn.textContent = '⏳ Memproses...';
        btn.disabled = true;
    }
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
                    scan_type: 'gate_in',
                    location: locationSelect.value
                })
            });

            const data = await response.json();
            renderResult(data);
        } catch (err) {
            processOfflineScan(token, 'gate_in', locationSelect.value);
        }
    } else {
        processOfflineScan(token, 'gate_in', locationSelect.value);
    }
    
    if (btn) {
        btn.textContent = origText;
        btn.disabled = false;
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
            }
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
        document.getElementById('res-location').textContent = data.employee.scan_location;
        document.getElementById('res-time').textContent = data.employee.scan_time;
    } else {
        document.getElementById('res-name').textContent = 'Karyawan Tidak Ditemukan';
        document.getElementById('res-nrp').textContent = '-';
        document.getElementById('res-dept').textContent = '-';
    }

    const banner = document.getElementById('res-banner');
    if (data.status === 'BERHASIL') {
        banner.className = 'scan-status-banner success';
        banner.textContent = '🟢 ACCESS GRANTED – SELAMAT BEKERJA';
    } else {
        banner.className = 'scan-status-banner rejected';
        banner.textContent = '🔴 ACCESS DENIED: ' + (data.reason || 'DITOLAK SISTEM');
    }
}
</script>
@endpush
@endsection
