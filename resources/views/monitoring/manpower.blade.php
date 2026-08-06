@extends('layouts.monitoring')

@section('content')
<div style="padding:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
        <h2 style="color:#F8FAFC;font-size:20px;font-weight:700;">📊 Live Monitoring Manpower</h2>
        <span class="badge badge-primary">Total: {{ $stats['total_manpower'] }} Karyawan</span>
    </div>

    <div style="background:#1E293B;border-radius:12px;border:1px solid #334155;overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;color:#F8FAFC;font-size:14px;">
            <thead>
                <tr style="background:#0F172A;text-align:left;border-bottom:1px solid #334155;">
                    <th style="padding:12px 16px;">NRP</th>
                    <th style="padding:12px 16px;">Nama Karyawan</th>
                    <th style="padding:12px 16px;">Departemen</th>
                    <th style="padding:12px 16px;">Posisi / Jabatan</th>
                    <th style="padding:12px 16px;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $emp)
                    <tr style="border-bottom:1px solid #334155;">
                        <td style="padding:12px 16px;font-family:monospace;font-weight:600;color:#60A5FA;">{{ $emp->nrp }}</td>
                        <td style="padding:12px 16px;font-weight:600;">{{ $emp->name }}</td>
                        <td style="padding:12px 16px;">{{ $emp->department?->name ?? '-' }}</td>
                        <td style="padding:12px 16px;">{{ $emp->position?->name ?? '-' }}</td>
                        <td style="padding:12px 16px;">
                            <span style="background:#059669;color:#ECFDF5;padding:4px 10px;border-radius:9999px;font-size:12px;font-weight:600;">AKTIF</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:24px;text-align:center;color:#94A3B8;">Belum ada data karyawan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($employees->hasPages())
        <div style="margin-top:16px;">
            {{ $employees->links() }}
        </div>
    @endif
</div>
@endsection
