@extends('layouts.admin')

@section('title', 'Master Data Site')
@section('page-title', 'Master Data Site')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master Site</span>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Daftar Master Site / Lokasi Kerja</div>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-add')">+ Tambah Site</button>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Site</th>
                    <th>Lokasi</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sites as $site)
                    <tr>
                        <td><span class="badge badge-primary">{{ $site->code }}</span></td>
                        <td style="font-weight:600;">{{ $site->name }}</td>
                        <td>{{ $site->location ?? '-' }}</td>
                        <td>{{ $site->address ? Str::limit($site->address, 40) : '-' }}</td>
                        <td>
                            @if($site->is_active)
                                <span class="badge badge-success">AKTIF</span>
                            @else
                                <span class="badge badge-slate">NON-AKTIF</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-xs btn-outline" onclick="editSite({{ json_encode($site) }})">Edit</button>
                                <form method="POST" action="{{ route('admin.sites.destroy', $site->id) }}" onsubmit="return confirm('Yakin hapus site ini?')" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data site.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sites->hasPages())
        <div class="p-4">{{ $sites->links() }}</div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="modal-add" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:500px;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Tambah Site Baru</div>
        <form method="POST" action="{{ route('admin.sites.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode <span class="required">*</span></label>
                    <input type="text" name="code" class="form-control" required placeholder="ST-001">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Site <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Plant A - Jakarta">
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" class="form-control" placeholder="Jakarta Timur">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Jl. Industri No. 1..."></textarea>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-control">
                    <option value="1">Aktif</option>
                    <option value="0">Non-Aktif</option>
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-add')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Site</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modal-edit" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:500px;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Edit Site</div>
        <form method="POST" id="form-edit-site">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode <span class="required">*</span></label>
                    <input type="text" name="code" id="edit-code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Site <span class="required">*</span></label>
                    <input type="text" name="name" id="edit-name" class="form-control" required>
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Lokasi</label>
                <input type="text" name="location" id="edit-location" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="address" id="edit-address" class="form-control" rows="2"></textarea>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Status</label>
                <select name="is_active" id="edit-is_active" class="form-control">
                    <option value="1">Aktif</option>
                    <option value="0">Non-Aktif</option>
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="btn btn-primary">Update Site</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
function editSite(s) {
    document.getElementById('form-edit-site').action = '/admin/sites/' + s.id;
    document.getElementById('edit-code').value      = s.code ?? '';
    document.getElementById('edit-name').value      = s.name ?? '';
    document.getElementById('edit-location').value  = s.location ?? '';
    document.getElementById('edit-address').value   = s.address ?? '';
    document.getElementById('edit-is_active').value = s.is_active ? '1' : '0';
    openModal('modal-edit');
}
</script>

@endsection
