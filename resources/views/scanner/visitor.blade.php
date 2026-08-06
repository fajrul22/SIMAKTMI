@extends('layouts.scanner')

@section('title', 'Visitor Registration & Scanner')

@section('content')
<div style="max-width:800px;margin:0 auto;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
        <h2 style="font-size:20px;font-weight:700;display:flex;align-items:center;gap:8px;">
            <span>🪪</span> Visitor Access & Registration Station
        </h2>
        <a href="{{ route('scanner.dashboard') }}" style="color:#94A3B8;font-size:13px;text-decoration:none;background:#1E293B;padding:6px 12px;border-radius:8px;border:1px solid #334155;">Kembali ke Menu</a>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

        {{-- Left: Registration Form --}}
        <div style="background:#1E293B;border-radius:16px;padding:24px;border:1px solid #334155;">
            <h3 style="font-size:15px;font-weight:700;color:#F8FAFC;margin-bottom:16px;display:flex;align-items:center;gap:6px;">
                <span>📝</span> Registrasi Tamu Baru
            </h3>

            <form method="POST" action="{{ route('scanner.visitor.store') }}">
                @csrf
                <div style="margin-bottom:12px;">
                    <label style="font-size:11px;color:#94A3B8;font-weight:600;text-transform:uppercase;">Nama Lengkap Visitor <span style="color:#EF4444;">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: Budi Santoso" style="width:100%;padding:9px 12px;background:#0F172A;border:1px solid #334155;border-radius:8px;color:#fff;font-size:13px;outline:none;">
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:11px;color:#94A3B8;font-weight:600;text-transform:uppercase;">Instansi / Perusahaan</label>
                    <input type="text" name="company" placeholder="Contoh: PT Contractor Jaya" style="width:100%;padding:9px 12px;background:#0F172A;border:1px solid #334155;border-radius:8px;color:#fff;font-size:13px;outline:none;">
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:11px;color:#94A3B8;font-weight:600;text-transform:uppercase;">No. NIK / KTP / SIM</label>
                    <input type="text" name="identity_number" placeholder="3201xxxxxxx" style="width:100%;padding:9px 12px;background:#0F172A;border:1px solid #334155;border-radius:8px;color:#fff;font-size:13px;outline:none;">
                </div>

                <div style="margin-bottom:12px;">
                    <label style="font-size:11px;color:#94A3B8;font-weight:600;text-transform:uppercase;">Tuan Rumah / Host Karyawan</label>
                    <select name="host_employee_id" style="width:100%;padding:9px 12px;background:#0F172A;border:1px solid #334155;border-radius:8px;color:#fff;font-size:13px;outline:none;">
                        <option value="">-- Pilih Karyawan yang Ditemui --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->department?->name ?? 'Dept' }})</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:16px;">
                    <label style="font-size:11px;color:#94A3B8;font-weight:600;text-transform:uppercase;">Keperluan Kunjungan</label>
                    <input type="text" name="purpose" placeholder="Contoh: Meeting Proyek / Service Alat" style="width:100%;padding:9px 12px;background:#0F172A;border:1px solid #334155;border-radius:8px;color:#fff;font-size:13px;outline:none;">
                </div>

                <button type="submit" style="width:100%;padding:11px;background:linear-gradient(135deg,#10B981,#059669);color:#fff;border:none;border-radius:10px;font-weight:700;cursor:pointer;font-size:13px;">GENERATE VISITOR PASS</button>
            </form>
        </div>

        {{-- Right: Scan Visitor Pass --}}
        <div>
            <div style="background:#1E293B;border-radius:16px;padding:24px;border:1px solid #334155;margin-bottom:20px;">
                <h3 style="font-size:15px;font-weight:700;color:#F8FAFC;margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                    <span>🔍</span> Scan Token Visitor Pass
                </h3>
                <form id="scan-form" onsubmit="handleScan(event)">
                    <input type="text" id="qr_token" autofocus placeholder="Scan Token VIS-XXXX..." style="width:100%;padding:12px;background:#0F172A;border:2px solid #10B981;border-radius:10px;color:#fff;font-size:15px;text-align:center;outline:none;" required>
                    <button type="submit" style="margin-top:10px;width:100%;padding:10px;background:#10B981;color:#fff;border:none;border-radius:8px;font-weight:700;cursor:pointer;font-size:13px;">VERIFIKASI VISITOR</button>
                </form>
            </div>

            {{-- Scan Result Container --}}
            <div id="scan-result-container" style="display:none;" class="scan-result animate-fade-in">
                <div class="scan-result-header">
                    <img id="res-photo" src="{{ asset('images/default-avatar.png') }}" class="scan-result-photo" alt="Foto">
                    <div class="scan-result-info">
                        <div id="res-name" class="emp-name" style="color:#34D399;"></div>
                        <div id="res-nrp" class="emp-nrp"></div>
                        <div id="res-dept" class="emp-dept"></div>
                    </div>
                </div>
                <div id="res-banner" class="scan-status-banner"></div>
            </div>
        </div>

    </div>

    {{-- Recent Visitors Table --}}
    <div style="margin-top:24px;background:#1E293B;border-radius:16px;padding:20px;border:1px solid #334155;">
        <h3 style="font-size:14px;font-weight:700;color:#F8FAFC;margin-bottom:12px;">Daftar Visitor Aktif Hari Ini</h3>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:12px;color:#F8FAFC;">
                <thead>
                    <tr style="border-bottom:1px solid #334155;color:#94A3B8;text-align:left;">
                        <th style="padding:8px;">TOKEN QR</th>
                        <th style="padding:8px;">NAMA VISITOR</th>
                        <th style="padding:8px;">INSTANSI</th>
                        <th style="padding:8px;">KEPERLUAN</th>
                        <th style="padding:8px;">WAKTU IN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentVisitors as $vis)
                        <tr style="border-bottom:1px solid rgba(255,255,255,0.05);">
                            <td style="padding:8px;"><code style="background:#0F172A;padding:2px 6px;border-radius:4px;color:#34D399;">{{ $vis->qr_token }}</code></td>
                            <td style="padding:8px;font-weight:600;">{{ $vis->name }}</td>
                            <td style="padding:8px;color:#CBD5E1;">{{ $vis->company }}</td>
                            <td style="padding:8px;color:#94A3B8;">{{ $vis->purpose }}</td>
                            <td style="padding:8px;color:#60A5FA;">{{ $vis->created_at->format('H:i') }} WIB</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:16px;text-align:center;color:#64748B;">Belum ada data visitor terdaftar hari ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@push('scripts')
<script>
async function handleScan(e) {
    e.preventDefault();
    const tokenInput = document.getElementById('qr_token');
    const token = tokenInput.value.trim();
    if (!token) return;

    try {
        const response = await fetch("{{ route('scanner.process') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                qr_token: token,
                scan_type: 'visitor',
                location: 'Pos Satpam Visitor'
            })
        });

        const data = await response.json();
        renderResult(data);
        tokenInput.value = '';
        tokenInput.focus();
    } catch (err) {
        alert('Terjadi kesalahan jaringan.');
    }
}

function renderResult(data) {
    const container = document.getElementById('scan-result-container');
    container.style.display = 'block';

    if (data.employee) {
        document.getElementById('res-name').textContent = data.employee.name;
        document.getElementById('res-nrp').textContent = data.employee.nrp;
        document.getElementById('res-dept').textContent = data.employee.department;
    } else {
        document.getElementById('res-name').textContent = 'Visitor Tidak Terdaftar';
        document.getElementById('res-nrp').textContent = '-';
        document.getElementById('res-dept').textContent = '-';
    }

    const banner = document.getElementById('res-banner');
    if (data.status === 'BERHASIL') {
        banner.className = 'scan-status-banner success';
        banner.textContent = '🟢 VISITOR VERIFIED – AKSES DIIZINKAN';
    } else {
        banner.className = 'scan-status-banner rejected';
        banner.textContent = '🔴 VISITOR DITOLAK: ' + (data.reason || 'TOKEN INVALID');
    }
}
</script>
@endpush
@endsection
