@extends('layouts.employee')

@section('title', 'My QR Code')

@section('content')

<div class="qr-container animate-fade-in">
    <h3 style="font-size:18px;font-weight:700;margin-bottom:4px;">QR Code Karyawan</h3>
    <p style="font-size:12px;color:var(--text-muted);margin-bottom:16px;">Tunjukkan QR Code ini ke Scanner Station</p>

    {{-- Rendered QR Code SVG --}}
    <div class="qr-code-wrapper">
        {!! $qrCodeSvg !!}
    </div>

    <div style="margin-top:16px;">
        <div style="font-size:16px;font-weight:700;">{{ $employee?->name ?? auth()->user()->name }}</div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:2px;">NRP: {{ $employee?->nrp ?? '-' }}</div>
        <div style="font-size:13px;color:var(--text-secondary);margin-top:2px;">{{ $employee?->department?->name ?? 'Departemen' }}</div>
    </div>

    <div class="qr-expiry" style="margin-top:20px;padding-top:12px;border-top:1px solid var(--border);">
        Masa Berlaku ID Card: <strong style="color:var(--text-primary);">{{ $employee?->id_card_expiry?->format('d M Y') ?? 'Seumur Hidup' }}</strong>
    </div>
</div>

@endsection
