@extends('layouts.admin')

@section('title', 'Master Data Visitor')
@section('page-title', 'Master Data Visitor')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master Data Visitor</span>
@endsection

@section('content')

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Daftar Master Data Visitor</div>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-add-visitor')">+ Tambah Visitor</button>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Visitor</th>
                    <th>No Identitas (KTP/SIM)</th>
                    <th>No Telepon</th>
                    <th>Instansi / Perusahaan</th>
                    <th>Tujuan & Host</th>
                    <th>No Badge</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($visitors as $visitor)
                    <tr>
                        <td>
                            <div style="font-weight:600;">{{ $visitor->name }}</div>
                            <div class="text-xs text-muted">Dibuat: {{ $visitor->created_at->format('d M Y H:i') }}</div>
                        </td>
                        <td>{{ $visitor->id_number ?? '-' }}</td>
                        <td>{{ $visitor->phone ?? '-' }}</td>
                        <td>{{ $visitor->company ?? '-' }}</td>
                        <td>
                            <div>{{ $visitor->purpose ?? 'Kunjungan' }}</div>
                            <div class="text-xs text-muted">Host: {{ $visitor->host_name ?? '-' }} ({{ $visitor->department?->name ?? '-' }})</div>
                        </td>
                        <td><span class="badge badge-primary">{{ $visitor->badge_number ?? 'V-'.$visitor->id }}</span></td>
                        <td>
                            @if($visitor->status === 'checked_in')
                                <span class="badge badge-success">CHECKED IN</span>
                            @else
                                <span class="badge badge-slate">CHECKED OUT</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex gap-2">
                                <button class="btn btn-xs btn-outline" onclick="editVisitor({{ json_encode($visitor) }})">Edit</button>
                                <form method="POST" action="{{ route('admin.visitors.destroy', $visitor->id) }}" onsubmit="return confirm('Yakin hapus data visitor ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada data visitor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($visitors->hasPages())
        <div class="p-4">
            {{ $visitors->links() }}
        </div>
    @endif
</div>

{{-- Modal Add Visitor --}}
<div id="modal-add-visitor" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:500px;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Tambah Master Visitor</div>
        <form method="POST" action="{{ route('admin.visitors.store') }}">
            @csrf
            <div class="form-group mb-3">
                <label class="form-label">Nama Visitor <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" required placeholder="Nama lengkap visitor">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">No. Identitas (KTP / SIM)</label>
                <input type="text" name="id_number" class="form-control" placeholder="3201xxxx">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">No. Telepon / HP</label>
                <input type="text" name="phone" class="form-control" placeholder="0812xxxx">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Perusahaan / Instansi</label>
                <input type="text" name="company" class="form-control" placeholder="PT Vendor / Instansi">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Keperluan / Tujuan</label>
                <input type="text" name="purpose" class="form-control" placeholder="Meeting / Inspection">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Nama Host / Yang Ditemui</label>
                <input type="text" name="host_name" class="form-control" placeholder="Nama karyawan host">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Departemen Tujuan</label>
                <select name="department_id" class="form-control">
                    <option value="">-- Pilih Departemen --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">No. Badge / Card Visitor</label>
                <input type="text" name="badge_number" class="form-control" placeholder="VIS-001">
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-add-visitor')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Visitor</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) {
    document.getElementById(id).style.display = 'flex';
}
function closeModal(id) {
    document.getElementById(id).style.display = 'none';
}
function editVisitor(visitor) {
    alert('Edit visitor: ' + visitor.name);
}
</script>

@endsection
