@extends('layouts.admin')

@section('title', 'Master Data Vendor')
@section('page-title', 'Master Data Vendor')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master Vendor</span>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger mb-4">{{ session('error') }}</div>
@endif

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Daftar Master Vendor</div>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-add')">+ Tambah Vendor</button>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Vendor</th>
                    <th>Contact Person</th>
                    <th>Phone / Email</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vendors as $vendor)
                    <tr>
                        <td><span class="badge badge-primary">{{ $vendor->code }}</span></td>
                        <td>
                            <div style="font-weight:600;">{{ $vendor->name }}</div>
                            @if($vendor->address)
                                <div class="text-xs text-muted">{{ Str::limit($vendor->address, 50) }}</div>
                            @endif
                        </td>
                        <td>{{ $vendor->contact_person ?? '-' }}</td>
                        <td>
                            <div>{{ $vendor->phone ?? '-' }}</div>
                            @if($vendor->email)
                                <div class="text-xs text-muted">{{ $vendor->email }}</div>
                            @endif
                        </td>
                        <td>
                            @if($vendor->is_active)
                                <span class="badge badge-success">AKTIF</span>
                            @else
                                <span class="badge badge-slate">NON-AKTIF</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-xs btn-outline" onclick="editVendor({{ json_encode($vendor) }})">Edit</button>
                                <form method="POST" action="{{ route('admin.vendors.destroy', $vendor->id) }}" onsubmit="return confirm('Yakin hapus vendor ini?')" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data vendor.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($vendors->hasPages())
        <div class="p-4">{{ $vendors->links() }}</div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="modal-add" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Tambah Vendor Baru</div>
        <form method="POST" action="{{ route('admin.vendors.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode <span class="required">*</span></label>
                    <input type="text" name="code" class="form-control" required placeholder="VND-001">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Vendor <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="PT Vendor Jaya">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Contact Person</label>
                    <input type="text" name="contact_person" class="form-control" placeholder="Nama PIC">
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="phone" class="form-control" placeholder="0812xxxx">
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="vendor@email.com">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="address" class="form-control" rows="2" placeholder="Alamat lengkap vendor"></textarea>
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
                <button type="submit" class="btn btn-primary">Simpan Vendor</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modal-edit" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:520px;max-height:90vh;overflow-y:auto;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Edit Vendor</div>
        <form method="POST" id="form-edit-vendor">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode <span class="required">*</span></label>
                    <input type="text" name="code" id="edit-code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Vendor <span class="required">*</span></label>
                    <input type="text" name="name" id="edit-name" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Contact Person</label>
                    <input type="text" name="contact_person" id="edit-contact_person" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="phone" id="edit-phone" class="form-control">
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" id="edit-email" class="form-control">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Alamat</label>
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
                <button type="submit" class="btn btn-primary">Update Vendor</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
function editVendor(v) {
    document.getElementById('form-edit-vendor').action = '/admin/vendors/' + v.id;
    document.getElementById('edit-code').value           = v.code ?? '';
    document.getElementById('edit-name').value           = v.name ?? '';
    document.getElementById('edit-contact_person').value = v.contact_person ?? '';
    document.getElementById('edit-phone').value          = v.phone ?? '';
    document.getElementById('edit-email').value          = v.email ?? '';
    document.getElementById('edit-address').value        = v.address ?? '';
    document.getElementById('edit-is_active').value      = v.is_active ? '1' : '0';
    openModal('modal-edit');
}
</script>

@endsection
