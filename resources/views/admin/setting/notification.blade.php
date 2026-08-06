@extends('layouts.admin')

@section('title', 'Notifikasi')
@section('page-title', 'Menu Setting - Notifikasi')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Notifikasi</span>
@endsection

@section('content')

<div class="card" style="max-width:650px;">
    <div class="card-header">
        <div class="card-title">Konfigurasi Broadcast Notifikasi System</div>
    </div>
    <div class="card-body">
        <form method="POST" action="#">
            @csrf

            <div class="form-group mb-4">
                <label class="form-label">Notifikasi Telegram / Whatsapp Alert</label>
                <div style="display:flex;align-items:center;gap:10px;">
                    <input type="checkbox" checked id="tg_alert">
                    <label for="tg_alert" style="font-size:13px;">Kirim Notifikasi saat terjadi percobaan akses Ditolak di Gate</label>
                </div>
            </div>

            <div class="form-group mb-4">
                <label class="form-label">Target Telegram Chat ID / Channel</label>
                <input type="text" name="telegram_chat_id" value="-100123456789" class="form-control">
            </div>

            <div class="form-group mb-4">
                <label class="form-label">Pesan Pengumuman Karyawan (Mobile App / Web)</label>
                <textarea name="announcement" class="form-control" rows="3" placeholder="Tulis pesan pengumuman untuk seluruh karyawan..."></textarea>
            </div>

            <div class="flex justify-end gap-2">
                <button type="submit" class="btn btn-primary">Simpan Notifikasi</button>
            </div>
        </form>
    </div>
</div>

@endsection
