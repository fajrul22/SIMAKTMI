@extends('layouts.light-monitoring')

@section('content')
<div style="padding:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h2 style="color:#0F172A;font-size:22px;font-weight:800;letter-spacing:-0.02em;">🪪 Live Visitor Monitoring</h2>
        <span style="background:#DB2777;color:#fff;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;">Total Tamu Hari Ini: {{ $stats['visitor'] }}</span>
    </div>

    <div style="background:rgba(255,255,255,0.9);backdrop-filter:blur(20px);border-radius:16px;border:1px solid rgba(255,255,255,0.4);box-shadow:0 4px 20px rgba(0,0,0,0.03);overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;color:#1E293B;font-size:14px;">
            <thead>
                <tr style="background:#F8FAFC;color:#475569;text-align:left;border-bottom:2px solid #E2E8F0;">
                    <th style="padding:12px 16px;">Waktu Check-In</th>
                    <th style="padding:12px 16px;">Nama Visitor</th>
                    <th style="padding:12px 16px;">Perusahaan / Instansi</th>
                    <th style="padding:12px 16px;">Tujuan & Host</th>
                    <th style="padding:12px 16px;">No Badge</th>
                    <th style="padding:12px 16px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitors as $v)
                    <tr style="border-bottom:1px solid #F1F5F9;transition:background 0.2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                        <td style="padding:12px 16px;color:#64748B;">{{ $v->created_at ? $v->created_at->format('H:i:s') : '-' }}</td>
                        <td style="padding:12px 16px;font-weight:600;">{{ $v->name }}</td>
                        <td style="padding:12px 16px;">{{ $v->company ?? '-' }}</td>
                        <td style="padding:12px 16px;">
                            <div>{{ $v->purpose ?? 'Kunjungan' }}</div>
                            <div style="font-size:12px;color:#64748B;">Host: {{ $v->host_name ?? '-' }}</div>
                        </td>
                        <td style="padding:12px 16px;">
                            <span style="background:#3B82F6;color:#fff;padding:4px 8px;border-radius:6px;font-size:12px;font-weight:600;">{{ $v->badge_number ?? 'V-'.$v->id }}</span>
                        </td>
                        <td style="padding:12px 16px;">
                            @if($v->status === 'checked_in')
                                <span style="background:#059669;color:#fff;padding:4px 8px;border-radius:6px;font-size:12px;font-weight:600;">CHECKED IN</span>
                            @else
                                <span style="background:#64748B;color:#fff;padding:4px 8px;border-radius:6px;font-size:12px;font-weight:600;">CHECKED OUT</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:24px;text-align:center;color:#64748B;">Belum ada visitor masuk hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($visitors->hasPages())
        <div style="margin-top:16px;">
            {{ $visitors->links() }}
        </div>
    @endif
</div>
@endsection
