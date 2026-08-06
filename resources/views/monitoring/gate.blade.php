@extends('layouts.light-monitoring')

@section('content')
<div style="padding:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h2 style="color:#0F172A;font-size:22px;font-weight:800;letter-spacing:-0.02em;">🚪 Live Gate Access Monitoring</h2>
        <div style="display:flex;gap:12px;">
            <span style="background:#059669;color:#fff;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;">Gate IN: {{ $stats['gate_in'] }}</span>
            <span style="background:#0284C7;color:#fff;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;">Gate OUT: {{ $stats['gate_out'] }}</span>
        </div>
    </div>

    <div style="background:rgba(255,255,255,0.9);backdrop-filter:blur(20px);border-radius:16px;border:1px solid rgba(255,255,255,0.4);box-shadow:0 4px 20px rgba(0,0,0,0.03);overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;color:#1E293B;font-size:14px;">
            <thead>
                <tr style="background:#F8FAFC;color:#475569;text-align:left;border-bottom:2px solid #E2E8F0;">
                    <th style="padding:12px 16px;">Waktu Tap</th>
                    <th style="padding:12px 16px;">NRP / ID</th>
                    <th style="padding:12px 16px;">Nama</th>
                    <th style="padding:12px 16px;">Departemen</th>
                    <th style="padding:12px 16px;">Aksi Gate</th>
                    <th style="padding:12px 16px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr style="border-bottom:1px solid #F1F5F9;transition:background 0.2s;" onmouseover="this.style.background='#F8FAFC'" onmouseout="this.style.background='transparent'">
                        <td style="padding:12px 16px;color:#64748B;">{{ $log->scanned_at ? $log->scanned_at->format('H:i:s') : $log->created_at->format('H:i:s') }}</td>
                        <td style="padding:12px 16px;font-family:monospace;font-weight:600;color:#2563EB;">{{ $log->employee?->nrp ?? '-' }}</td>
                        <td style="padding:12px 16px;font-weight:600;">{{ $log->employee?->name ?? 'Pengunjung / Gate' }}</td>
                        <td style="padding:12px 16px;">{{ $log->employee?->department?->name ?? '-' }}</td>
                        <td style="padding:12px 16px;">
                            @if($log->scan_type === 'gate_in')
                                <span style="background:#059669;color:#fff;padding:4px 8px;border-radius:6px;font-size:12px;font-weight:600;">GATE IN</span>
                            @else
                                <span style="background:#0284C7;color:#fff;padding:4px 8px;border-radius:6px;font-size:12px;font-weight:600;">GATE OUT</span>
                            @endif
                        </td>
                        <td style="padding:12px 16px;">
                            @if($log->status === 'success')
                                <span style="color:#34D399;font-weight:600;">BERHASIL</span>
                            @else
                                <span style="color:#F87171;font-weight:600;">DITOLAK ({{ $log->reject_reason }})</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding:24px;text-align:center;color:#64748B;">Belum ada log aktivitas scan gate hari ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($logs->hasPages())
        <div style="margin-top:16px;">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
