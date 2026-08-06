@extends('layouts.foodcourt')

@section('title', 'Dashboard Web Kantin')

@section('content')
<div style="display:flex;flex-direction:column;gap:24px;">

    {{-- Page Header --}}
    <div style="display:flex;align-items:center;justify-content:space-between;background:#1E293B;padding:20px 24px;border-radius:16px;border:1px solid #334155;">
        <div>
            <h1 style="font-size:22px;font-weight:800;color:#F8FAFC;margin:0 0 4px 0;display:flex;align-items:center;gap:10px;">
                📊 Dashboard Monitoring Kantin
            </h1>
            <p style="font-size:13px;color:#94A3B8;margin:0;">
                Pemantauan real-time hasil scan transaksi makan karyawan PT Tempopress Mining Indonesia
            </p>
        </div>
        <div>
            <a href="{{ route('foodcourt.scan') }}" style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#F59E0B,#D97706);color:#FFF;padding:10px 20px;border-radius:10px;font-weight:700;font-size:14px;text-decoration:none;box-shadow:0 4px 12px rgba(245,158,11,0.25);">
                📷 Buka Scanner Kantin
            </a>
        </div>
    </div>

    {{-- Top Metrics Grid --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
        <div style="background:#1E293B;padding:20px;border-radius:14px;border:1px solid #334155;display:flex;align-items:center;gap:16px;">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(96,165,250,0.12);border:1px solid rgba(96,165,250,0.3);display:flex;align-items:center;justify-content:center;font-size:24px;">
                🍱
            </div>
            <div>
                <div style="font-size:12px;color:#94A3B8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:2px;font-weight:600;">Total Scan Hari Ini</div>
                <div style="font-size:28px;font-weight:900;color:#60A5FA;">{{ number_format($totalScan) }}</div>
            </div>
        </div>

        <div style="background:#1E293B;padding:20px;border-radius:14px;border:1px solid #334155;display:flex;align-items:center;gap:16px;">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(52,211,153,0.12);border:1px solid rgba(52,211,153,0.3);display:flex;align-items:center;justify-content:center;font-size:24px;">
                ✅
            </div>
            <div>
                <div style="font-size:12px;color:#94A3B8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:2px;font-weight:600;">Berhasil Makan</div>
                <div style="font-size:28px;font-weight:900;color:#34D399;">{{ number_format($totalBerhasil) }}</div>
            </div>
        </div>

        <div style="background:#1E293B;padding:20px;border-radius:14px;border:1px solid #334155;display:flex;align-items:center;gap:16px;">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(248,113,113,0.12);border:1px solid rgba(248,113,113,0.3);display:flex;align-items:center;justify-content:center;font-size:24px;">
                🚫
            </div>
            <div>
                <div style="font-size:12px;color:#94A3B8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:2px;font-weight:600;">Scan Ditolak</div>
                <div style="font-size:28px;font-weight:900;color:#F87171;">{{ number_format($totalDitolak) }}</div>
            </div>
        </div>
    </div>

    {{-- Sesi Makan Schedule Breakdown --}}
    @php
        $now = now()->format('H:i');
        $activeSesi = null;
        if ($now >= $bStart && $now <= $bEnd) $activeSesi = 'pagi';
        elseif ($now >= $lStart && $now <= $lEnd) $activeSesi = 'siang';
        elseif ($now >= $dStart && $now <= $dEnd) $activeSesi = 'malam';
    @endphp

    <div style="background:#1E293B;padding:20px 24px;border-radius:16px;border:1px solid #334155;">
        <div style="font-size:12px;color:#94A3B8;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:14px;font-weight:700;display:flex;align-items:center;justify-content:space-between;">
            <span>Jadwal & Rekap Sesi Makan (Hari Ini)</span>
            <span style="font-size:11px;color:#F59E0B;background:rgba(245,158,11,0.1);padding:3px 8px;border-radius:6px;">Maks 3x Makan / Hari</span>
        </div>

        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;">
            {{-- Pagi --}}
            <div style="padding:16px;border-radius:12px;border:1px solid {{ $activeSesi === 'pagi' ? '#F59E0B' : '#334155' }};background:{{ $activeSesi === 'pagi' ? 'rgba(245,158,11,0.08)' : '#0F172A' }};">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                    <span style="font-size:20px;">🌅</span>
                    @if($activeSesi === 'pagi')
                        <span style="font-size:10px;font-weight:800;color:#F59E0B;background:rgba(245,158,11,0.2);padding:2px 8px;border-radius:10px;">🟢 SESI AKTIF</span>
                    @endif
                </div>
                <div style="font-size:14px;font-weight:800;color:{{ $activeSesi === 'pagi' ? '#FBBF24' : '#E2E8F0' }};">Makan Pagi</div>
                <div style="font-size:11px;color:#94A3B8;margin-bottom:10px;">Jam {{ $bStart }} – {{ $bEnd }}</div>
                <div style="font-size:22px;font-weight:900;color:#FBBF24;">{{ number_format($pagiCount) }} <span style="font-size:12px;font-weight:500;color:#94A3B8;">porsi</span></div>
            </div>

            {{-- Siang --}}
            <div style="padding:16px;border-radius:12px;border:1px solid {{ $activeSesi === 'siang' ? '#10B981' : '#334155' }};background:{{ $activeSesi === 'siang' ? 'rgba(16,185,129,0.08)' : '#0F172A' }};">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                    <span style="font-size:20px;">☀️</span>
                    @if($activeSesi === 'siang')
                        <span style="font-size:10px;font-weight:800;color:#10B981;background:rgba(16,185,129,0.2);padding:2px 8px;border-radius:10px;">🟢 SESI AKTIF</span>
                    @endif
                </div>
                <div style="font-size:14px;font-weight:800;color:{{ $activeSesi === 'siang' ? '#34D399' : '#E2E8F0' }};">Makan Siang</div>
                <div style="font-size:11px;color:#94A3B8;margin-bottom:10px;">Jam {{ $lStart }} – {{ $lEnd }}</div>
                <div style="font-size:22px;font-weight:900;color:#34D399;">{{ number_format($siangCount) }} <span style="font-size:12px;font-weight:500;color:#94A3B8;">porsi</span></div>
            </div>

            {{-- Malam --}}
            <div style="padding:16px;border-radius:12px;border:1px solid {{ $activeSesi === 'malam' ? '#6366F1' : '#334155' }};background:{{ $activeSesi === 'malam' ? 'rgba(99,102,241,0.08)' : '#0F172A' }};">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
                    <span style="font-size:20px;">🌙</span>
                    @if($activeSesi === 'malam')
                        <span style="font-size:10px;font-weight:800;color:#6366F1;background:rgba(99,102,241,0.2);padding:2px 8px;border-radius:10px;">🟢 SESI AKTIF</span>
                    @endif
                </div>
                <div style="font-size:14px;font-weight:800;color:{{ $activeSesi === 'malam' ? '#818CF8' : '#E2E8F0' }};">Makan Malam</div>
                <div style="font-size:11px;color:#94A3B8;margin-bottom:10px;">Jam {{ $dStart }} – {{ $dEnd }}</div>
                <div style="font-size:22px;font-weight:900;color:#818CF8;">{{ number_format($malamCount) }} <span style="font-size:12px;font-weight:500;color:#94A3B8;">porsi</span></div>
            </div>
        </div>
    </div>

    {{-- Live Recent Scan Logs Table --}}
    <div style="background:#1E293B;border-radius:16px;border:1px solid #334155;overflow:hidden;">
        <div style="padding:16px 24px;border-bottom:1px solid #334155;display:flex;align-items:center;justify-content:space-between;">
            <div style="font-weight:700;font-size:15px;color:#F8FAFC;display:flex;align-items:center;gap:8px;">
                📋 Riwayat Scan Kantin Terbaru
            </div>
            <a href="{{ route('foodcourt.dashboard') }}" style="font-size:12px;color:#60A5FA;text-decoration:none;font-weight:600;">🔄 Refresh Data</a>
        </div>

        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;text-align:left;font-size:13px;color:#CBD5E1;">
                <thead>
                    <tr style="background:#0F172A;border-bottom:1px solid #334155;color:#94A3B8;font-size:11px;text-transform:uppercase;letter-spacing:0.05em;">
                        <th style="padding:12px 16px;">Waktu</th>
                        <th style="padding:12px 16px;">Karyawan</th>
                        <th style="padding:12px 16px;">Departemen & Jabatan</th>
                        <th style="padding:12px 16px;">Lokasi Scan</th>
                        <th style="padding:12px 16px;">Status</th>
                        <th style="padding:12px 16px;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentScans as $scan)
                        <tr style="border-bottom:1px solid #1E293B;transition:background 0.2s;" onmouseover="this.style.background='#0F172A'" onmouseout="this.style.background='transparent'">
                            <td style="padding:12px 16px;font-weight:600;color:#60A5FA;white-space:nowrap;">
                                {{ $scan->scanned_at ? \Carbon\Carbon::parse($scan->scanned_at)->format('H:i:s') : '-' }}
                            </td>
                            <td style="padding:12px 16px;">
                                @if($scan->employee)
                                    <div style="font-weight:700;color:#F8FAFC;">{{ $scan->employee->name }}</div>
                                    <div style="font-size:11px;color:#94A3B8;">{{ $scan->employee->nrp }}</div>
                                @else
                                    <span style="color:#94A3B8;">Anonim / Unknown</span>
                                @endif
                            </td>
                            <td style="padding:12px 16px;">
                                @if($scan->employee)
                                    <div>{{ $scan->employee->department?->name ?? '-' }}</div>
                                    <div style="font-size:11px;color:#94A3B8;">{{ $scan->employee->position?->name ?? '-' }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td style="padding:12px 16px;color:#CBD5E1;">
                                {{ $scan->scan_location ?? 'Kantin Utama' }}
                            </td>
                            <td style="padding:12px 16px;">
                                @if($scan->status === 'success')
                                    <span style="background:rgba(16,185,129,0.15);color:#34D399;border:1px solid rgba(16,185,129,0.3);padding:4px 10px;border-radius:12px;font-size:11px;font-weight:700;">
                                        ✅ BERHASIL
                                    </span>
                                @else
                                    <span style="background:rgba(239,68,68,0.15);color:#F87171;border:1px solid rgba(239,68,68,0.3);padding:4px 10px;border-radius:12px;font-size:11px;font-weight:700;">
                                        ❌ DITOLAK
                                    </span>
                                @endif
                            </td>
                            <td style="padding:12px 16px;font-size:12px;color:{{ $scan->status === 'success' ? '#34D399' : '#F87171' }};">
                                {{ $scan->reject_reason ?? 'Makan Tercatat' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:32px;text-align:center;color:#64748B;">
                                📭 Belum ada riwayat scan kantin hari ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
