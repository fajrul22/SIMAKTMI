@extends('layouts.admin')

@section('title', 'Master Data Gate')
@section('page-title', 'Master Data Gate')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master Gate</span>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<div class="card mb-6">
    <div class="card-header flex justify-between items-center" style="border-bottom:1px solid #334155;padding-bottom:16px;margin-bottom:16px;">
        <div class="card-title">Daftar Master Gate / Akses Masuk</div>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-add')">+ Tambah Gate</button>
    </div>

    {{-- Search & Filters --}}
    <form method="GET" action="{{ route('admin.gates.index') }}" style="display:flex;gap:10px;margin-bottom:16px;padding:0 20px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Kode, Nama, Lokasi..." style="width:100%;max-width:300px;padding:8px 12px;background:#0F172A;border:1px solid #334155;border-radius:8px;color:#fff;font-size:13px;outline:none;">
        <button type="submit" class="btn btn-secondary btn-sm" style="height:35px;">Cari</button>
        @if(request('search'))
            <a href="{{ route('admin.gates.index') }}" class="btn btn-danger btn-sm" style="height:35px;display:flex;align-items:center;">Reset</a>
        @endif
    </form>

    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 50px; text-align:center;">No</th>
                    <th>Kode</th>
                    <th>Nama Gate</th>
                    <th>Lokasi</th>
                    <th>Tipe</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gates as $gate)
                    <tr>
                        <td class="text-center" style="text-align:center;color:#94A3B8;">{{ $gates->firstItem() + $loop->index }}</td>
                        <td><span class="badge badge-primary">{{ $gate->code }}</span></td>
                        <td style="font-weight:600;">{{ $gate->name }}</td>
                        <td>{{ $gate->location ?? '-' }}</td>
                        <td>
                            @if($gate->type === 'in')
                                <span class="badge badge-success">IN</span>
                            @elseif($gate->type === 'out')
                                <span class="badge badge-rose">OUT</span>
                            @else
                                <span class="badge badge-primary">IN/OUT</span>
                            @endif
                        </td>
                        <td>
                            @if($gate->is_active)
                                <span class="badge badge-success">AKTIF</span>
                            @else
                                <span class="badge badge-slate">NON-AKTIF</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-xs btn-outline" onclick="editGate({{ json_encode($gate) }})">Edit</button>
                                <form method="POST" action="{{ route('admin.gates.destroy', $gate->id) }}" onsubmit="return confirm('Yakin hapus gate ini?')" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data gate.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($gates->hasPages())
        <div class="p-4">{{ $gates->links() }}</div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="modal-add" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:480px;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Tambah Gate Baru</div>
        <form method="POST" action="{{ route('admin.gates.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode <span class="required">*</span></label>
                    <input type="text" name="code" class="form-control" required placeholder="GT-01">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Gate <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Gate Utama">
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" class="form-control" placeholder="Pintu Masuk Utara">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Tipe Gate</label>
                    <select name="type" class="form-control">
                        <option value="inout">IN / OUT</option>
                        <option value="in">IN Only</option>
                        <option value="out">OUT Only</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-control">
                        <option value="1">Aktif</option>
                        <option value="0">Non-Aktif</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-add')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Gate</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modal-edit" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:480px;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Edit Gate</div>
        <form method="POST" id="form-edit-gate">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode <span class="required">*</span></label>
                    <input type="text" name="code" id="edit-code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Gate <span class="required">*</span></label>
                    <input type="text" name="name" id="edit-name" class="form-control" required>
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" id="edit-location" class="form-control">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Tipe Gate</label>
                    <select name="type" id="edit-type" class="form-control">
                        <option value="inout">IN / OUT</option>
                        <option value="in">IN Only</option>
                        <option value="out">OUT Only</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <select name="is_active" id="edit-is_active" class="form-control">
                        <option value="1">Aktif</option>
                        <option value="0">Non-Aktif</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 mt-4">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="btn btn-primary">Update Gate</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
function editGate(g) {
    document.getElementById('form-edit-gate').action  = '/admin/gates/' + g.id;
    document.getElementById('edit-code').value        = g.code ?? '';
    document.getElementById('edit-name').value        = g.name ?? '';
    document.getElementById('edit-location').value    = g.location ?? '';
    document.getElementById('edit-type').value        = g.type ?? 'inout';
    document.getElementById('edit-is_active').value   = g.is_active ? '1' : '0';
    openModal('modal-edit');
}
</script>

@endsection
