@extends('layouts.admin')

@section('title', 'Master Data Role User')
@section('page-title', 'Master Data Role User')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master Role User</span>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger mb-4">{{ session('error') }}</div>
@endif

<div class="card mb-6" style="max-width:850px;">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Daftar Role / Hak Akses User</div>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-add')">+ Tambah Role</button>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Role (Sistem)</th>
                    <th>Nama Tampilan</th>
                    <th>Guard / Panel</th>
                    <th>Jumlah User</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($roles as $role)
                    <tr>
                        <td><code style="background:#F1F5F9;padding:2px 8px;border-radius:4px;font-size:12px;">{{ $role->name }}</code></td>
                        <td style="font-weight:600;">{{ $role->display_name }}</td>
                        <td>
                            @if($role->guard === 'admin')
                                <span class="badge badge-indigo">Admin Panel</span>
                            @elseif($role->guard === 'scanner')
                                <span class="badge badge-cyan">Scanner App</span>
                            @else
                                <span class="badge badge-slate">Employee App</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge badge-primary">{{ $role->users_count }} user</span>
                        </td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-xs btn-outline" onclick="editRole({{ json_encode($role) }})">Edit</button>
                                @if($role->users_count === 0)
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role->id) }}" onsubmit="return confirm('Yakin hapus role ini?')" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                    </form>
                                @else
                                    <span class="text-xs text-muted" style="align-self:center;">Digunakan</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data role.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($roles->hasPages())
        <div class="p-4">{{ $roles->links() }}</div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="modal-add" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:460px;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Tambah Role Baru</div>
        <form method="POST" action="{{ route('admin.roles.store') }}">
            @csrf
            <div class="form-group mb-3">
                <label class="form-label">Nama Role (Sistem) <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" required placeholder="hr_manager" style="font-family:monospace;">
                <small class="text-muted">Gunakan huruf kecil dan underscore, tanpa spasi. Contoh: <code>hr_manager</code></small>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Nama Tampilan <span class="required">*</span></label>
                <input type="text" name="display_name" class="form-control" required placeholder="HR Manager">
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Guard / Panel <span class="required">*</span></label>
                <select name="guard" class="form-control" required>
                    <option value="admin">Admin Panel</option>
                    <option value="scanner">Scanner App</option>
                    <option value="employee">Employee App</option>
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-add')">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Role</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modal-edit" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:460px;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Edit Role</div>
        <form method="POST" id="form-edit-role">
            @csrf @method('PUT')
            <div class="form-group mb-3">
                <label class="form-label">Nama Role (Sistem) <span class="required">*</span></label>
                <input type="text" name="name" id="edit-name" class="form-control" required style="font-family:monospace;">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Nama Tampilan <span class="required">*</span></label>
                <input type="text" name="display_name" id="edit-display_name" class="form-control" required>
            </div>
            <div class="form-group mb-4">
                <label class="form-label">Guard / Panel <span class="required">*</span></label>
                <select name="guard" id="edit-guard" class="form-control" required>
                    <option value="admin">Admin Panel</option>
                    <option value="scanner">Scanner App</option>
                    <option value="employee">Employee App</option>
                </select>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-edit')">Batal</button>
                <button type="submit" class="btn btn-primary">Update Role</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
function editRole(r) {
    document.getElementById('form-edit-role').action      = '/admin/roles/' + r.id;
    document.getElementById('edit-name').value            = r.name ?? '';
    document.getElementById('edit-display_name').value   = r.display_name ?? '';
    document.getElementById('edit-guard').value           = r.guard ?? 'admin';
    openModal('modal-edit');
}
</script>

@endsection
