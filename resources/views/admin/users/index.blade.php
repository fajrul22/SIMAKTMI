@extends('layouts.admin')

@section('title', 'Master Data User')
@section('page-title', 'Master Data User')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master User</span>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger mb-4">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="alert alert-danger mb-4" style="background-color: #fee2e2; border: 1px solid #ef4444; color: #b91c1c; padding: 12px; border-radius: 6px;">
        <ul style="margin: 0; padding-left: 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Daftar Master User Sistem</div>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-add')">+ Tambah User</button>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Guard / Akses</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td style="font-weight:600;">{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role)
                                <span class="badge badge-primary">{{ $user->role->display_name ?? $user->role->name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($user->guard === 'admin')
                                <span class="badge badge-indigo">Admin</span>
                            @elseif($user->guard === 'foodcourt' || $user->role?->name === 'scanner_foodcourt')
                                <span class="badge badge-warning">Foodcourt</span>
                            @elseif($user->guard === 'scanner')
                                <span class="badge badge-cyan">Scanner</span>
                            @else
                                <span class="badge badge-slate">Employee</span>
                            @endif
                        </td>
                        <td>
                            @if($user->is_active)
                                <span class="badge badge-success">AKTIF</span>
                            @else
                                <span class="badge badge-slate">NON-AKTIF</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-xs btn-outline" onclick="editUser({{ json_encode(['id'=>$user->id,'name'=>$user->name,'email'=>$user->email,'role_id'=>$user->role_id,'guard'=>$user->guard,'is_active'=>$user->is_active]) }})">Edit</button>
                                @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user->id) }}" onsubmit="return confirm('Yakin hapus user ini?')" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="p-4">{{ $users->links() }}</div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="modal-add" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:500px;max-height:90vh;overflow-y:auto;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Tambah User Baru</div>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="form-group mb-3">
                <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="name" class="form-control" required placeholder="John Doe">
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Email <span class="required">*</span></label>
                <input type="email" name="email" class="form-control" required placeholder="user@email.com">
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password <span class="required">*</span></label>
                    <input type="password" name="password" class="form-control" required placeholder="Min. 6 karakter">
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password <span class="required">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Role <span class="required">*</span></label>
                    <select name="role_id" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->display_name ?? $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Guard / Akses <span class="required">*</span></label>
                    <select name="guard" class="form-control" required>
                        <option value="admin">Admin Panel</option>
                        <option value="foodcourt">Foodcourt / Kantin</option>
                        <option value="scanner">Scanner Gate Security</option>
                        <option value="employee">Employee App</option>
                    </select>
                </div>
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
                <button type="submit" class="btn btn-primary">Simpan User</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modal-edit" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:500px;max-height:90vh;overflow-y:auto;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Edit User</div>
        <form method="POST" id="form-edit-user">
            @csrf @method('PUT')
            <div class="form-group mb-3">
                <label class="form-label">Nama Lengkap <span class="required">*</span></label>
                <input type="text" name="name" id="edit-name" class="form-control" required>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Email <span class="required">*</span></label>
                <input type="email" name="email" id="edit-email" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Password Baru <small class="text-muted">(kosongkan jika tidak ganti)</small></label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter">
                </div>
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Role <span class="required">*</span></label>
                    <select name="role_id" id="edit-role_id" class="form-control" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}">{{ $role->display_name ?? $role->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Guard / Akses <span class="required">*</span></label>
                    <select name="guard" id="edit-guard" class="form-control" required>
                        <option value="admin">Admin Panel</option>
                        <option value="foodcourt">Foodcourt / Kantin</option>
                        <option value="scanner">Scanner Gate Security</option>
                        <option value="employee">Employee App</option>
                    </select>
                </div>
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
                <button type="submit" class="btn btn-primary">Update User</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
function editUser(u) {
    document.getElementById('form-edit-user').action  = '/admin/users/' + u.id;
    document.getElementById('edit-name').value         = u.name ?? '';
    document.getElementById('edit-email').value        = u.email ?? '';
    document.getElementById('edit-role_id').value      = u.role_id ?? '';
    document.getElementById('edit-guard').value        = u.guard ?? 'admin';
    document.getElementById('edit-is_active').value    = u.is_active ? '1' : '0';
    openModal('modal-edit');
}
</script>

@endsection
