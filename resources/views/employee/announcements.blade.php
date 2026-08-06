@extends('layouts.employee')

@section('title', 'Pengumuman Perusahaan')

@section('content')
<div class="card mb-6" style="max-width:700px;margin:0 auto;">
    <div class="card-header">
        <div class="card-title">Pengumuman Perusahaan</div>
    </div>
    <div class="card-body">
        @forelse($announcements as $anc)
            <div style="padding:14px;background:var(--bg-main);border-radius:10px;margin-bottom:12px;border:1px solid var(--border);">
                <div style="font-weight:700;font-size:15px;color:var(--primary);">{{ $anc->title }}</div>
                <div style="font-size:13px;color:var(--text-primary);margin-top:6px;line-height:1.5;">{{ $anc->content }}</div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:8px;">Dipublikasikan: {{ $anc->created_at->format('d M Y') }}</div>
            </div>
        @empty
            <div class="text-center text-muted py-4">Belum ada pengumuman terbaru.</div>
        @endforelse
    </div>
</div>
@endsection
