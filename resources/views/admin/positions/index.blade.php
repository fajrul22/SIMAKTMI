@extends('layouts.admin')

@section('title', 'Master Data Posisi')
@section('page-title', 'Master Data Posisi')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master Posisi</span>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger mb-4">{{ session('error') }}</div>
@endif

{{-- Stats Summary --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:24px;">
    <div class="card" style="padding:16px 20px;">
        <div style="font-size:12px;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;">Total Posisi</div>
        <div style="font-size:28px;font-weight:800;color:#3B82F6;margin-top:4px;">{{ $positions->total() }}</div>
    </div>
    <div class="card" style="padding:16px 20px;">
        <div style="font-size:12px;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;">Posisi Aktif</div>
        <div style="font-size:28px;font-weight:800;color:#10B981;margin-top:4px;">{{ $positions->getCollection()->where('is_active', true)->count() }}</div>
    </div>
    <div class="card" style="padding:16px 20px;">
        <div style="font-size:12px;color:#64748B;text-transform:uppercase;letter-spacing:0.05em;">Total Departemen</div>
        <div style="font-size:28px;font-weight:800;color:#8B5CF6;margin-top:4px;">{{ $departments->count() }}</div>
    </div>
</div>

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Daftar Master Posisi / Jabatan</div>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-add')">+ Tambah Posisi</button>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Posisi / Jabatan</th>
                    <th>Departemen</th>
                    <th>Level / Grade</th>
                    <th>Jml Karyawan</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($positions as $position)
                    <tr>
                        <td><span class="badge badge-primary">{{ $position->code }}</span></td>
                        <td style="font-weight:600;">{{ $position->name }}</td>
                        <td>
                            @if($position->department)
                                <span class="badge badge-indigo">{{ $position->department->code }}</span>
                                <span style="font-size:13px;"> {{ $position->department->name }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>{{ $position->level ?? '-' }}</td>
                        <td>
                            <span class="badge badge-{{ $position->employees_count > 0 ? 'success' : 'slate' }}">
                                {{ $position->employees_count ?? $position->employees()->count() }} karyawan
                            </span>
                        </td>
                        <td>
                            @if($position->is_active)
                                <span class="badge badge-success">AKTIF</span>
                            @else
                                <span class="badge badge-slate">NON-AKTIF</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-xs btn-outline" onclick="editPosition({{ json_encode(['id'=>$position->id,'code'=>$position->code,'name'=>$position->name,'department_id'=>$position->department_id,'level'=>$position->level,'is_active'=>$position->is_active]) }})">Edit</button>
                                <form method="POST" action="{{ route('admin.positions.destroy', $position->id) }}" onsubmit="return confirm('Yakin hapus posisi ini?')" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data posisi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($positions->hasPages())
        <div class="p-4">{{ $positions->links() }}</div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="modal-add" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:500px;max-height:90vh;overflow-y:auto;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Tambah Posisi / Jabatan Baru</div>
        <form method="POST" action="{{ route('admin.positions.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode Posisi <span class="required">*</span></label>
                    <input type="text" name="code" class="form-control" required placeholder="Contoh: MGR, SPV, OPR">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Posisi <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Manager Produksi">
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Departemen</label>
                <select name="department_id" class="form-control">
                    <option value="">-- Semua / Tidak Spesifik --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->code }} – {{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Level / Grade</label>
                    <input type="text" name="level" class="form-control" placeholder="Grade 5 / Senior">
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
                <button type="submit" class="btn btn-primary">Simpan Posisi</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modal-edit" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:500px;max-height:90vh;overflow-y:auto;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Edit Posisi / Jabatan</div>
        <form method="POST" id="form-edit-position">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode Posisi <span class="required">*</span></label>
                    <input type="text" name="code" id="edit-code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Posisi <span class="required">*</span></label>
                    <input type="text" name="name" id="edit-name" class="form-control" required>
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Departemen</label>
                <select name="department_id" id="edit-department_id" class="form-control">
                    <option value="">-- Semua / Tidak Spesifik --</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}">{{ $dept->code }} – {{ $dept->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Level / Grade</label>
                    <input type="text" name="level" id="edit-level" class="form-control">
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
                <button type="submit" class="btn btn-primary">Update Posisi</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id)  { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function editPosition(p) {
    document.getElementById('form-edit-position').action   = '/admin/positions/' + p.id;
    document.getElementById('edit-code').value             = p.code         ?? '';
    document.getElementById('edit-name').value             = p.name         ?? '';
    document.getElementById('edit-department_id').value    = p.department_id ?? '';
    document.getElementById('edit-level').value            = p.level        ?? '';
    document.getElementById('edit-is_active').value        = p.is_active    ? '1' : '0';
    openModal('modal-edit');
}
</script>

@endsection
