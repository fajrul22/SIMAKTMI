@extends('layouts.employee')

@section('title', 'Notifikasi')

@section('content')
<div class="card mb-6" style="max-width:700px;margin:0 auto;">
    <div class="card-header">
        <div class="card-title">Notifikasi Saya</div>
    </div>
    <div class="card-body">
        @forelse($notifications as $notif)
            <div style="padding:12px;border-bottom:1px solid var(--border);">
                <div style="font-weight:700;font-size:14px;">{{ $notif->title }}</div>
                <div style="font-size:13px;color:var(--text-secondary);margin-top:2px;">{{ $notif->message }}</div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:4px;">{{ $notif->created_at->diffForHumans() }}</div>
            </div>
        @empty
            <div class="text-center text-muted py-4">Belum ada notifikasi baru.</div>
        @endforelse
    </div>
</div>
@endsection
