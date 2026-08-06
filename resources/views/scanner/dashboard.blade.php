@extends('layouts.scanner')

@section('title', 'Dashboard Scanner')

@section('content')
<div style="max-width:800px;margin:0 auto;">

    {{-- Top Stat Summary --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
        <div style="background:#1E293B;padding:20px;border-radius:14px;border:1px solid #334155;text-align:center;">
            <div style="font-size:12px;color:#94A3B8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Total Scan (Hari Ini)</div>
            <div style="font-size:32px;font-weight:900;color:#60A5FA;">{{ number_format($totalScan) }}</div>
        </div>
        <div style="background:#1E293B;padding:20px;border-radius:14px;border:1px solid #334155;text-align:center;">
            <div style="font-size:12px;color:#94A3B8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Total Berhasil</div>
            <div style="font-size:32px;font-weight:900;color:#34D399;">{{ number_format($totalBerhasil) }}</div>
        </div>
        <div style="background:#1E293B;padding:20px;border-radius:14px;border:1px solid #334155;text-align:center;">
            <div style="font-size:12px;color:#94A3B8;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:4px;">Total Ditolak</div>
            <div style="font-size:32px;font-weight:900;color:#F87171;">{{ number_format($totalDitolak) }}</div>
        </div>
    </div>

    {{-- Security Gate Scanner Menu Selection --}}
    <h3 style="font-size:16px;font-weight:700;margin-bottom:12px;color:#CBD5E1;">Pilih Menu Scanner Security Gate</h3>
    <div class="scanner-nav" style="margin-top:0;">
        <a href="{{ route('scanner.gate-in') }}" class="scanner-nav-item">
            <div class="nav-icon">🚪⬅️</div>
            <div class="nav-label">Gate IN Scanner</div>
        </a>
        <a href="{{ route('scanner.gate-out') }}" class="scanner-nav-item">
            <div class="nav-icon">🚪➡️</div>
            <div class="nav-label">Gate OUT Scanner</div>
        </a>

        <a href="{{ route('scanner.visitor') }}" class="scanner-nav-item">
            <div class="nav-icon">🪪</div>
            <div class="nav-label">Visitor Scanner</div>
        </a>
        {{-- Emergency Scanner removed --}}
    </div>

</div>
@endsection
