@extends('layouts.admin')

@section('title', 'Master Data Foodcourt')
@section('page-title', 'Master Data Foodcourt')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Master Foodcourt</span>
@endsection

@section('content')

@if(session('success'))
    <div class="alert alert-success mb-4">{{ session('success') }}</div>
@endif

<div class="card mb-6">
    <div class="card-header flex justify-between items-center">
        <div class="card-title">Daftar Master Foodcourt</div>
        <button class="btn btn-primary btn-sm" onclick="openModal('modal-add')">+ Tambah Foodcourt</button>
    </div>
    <div class="table-container">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Foodcourt</th>
                    <th>Lokasi</th>
                    <th>PIC</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th class="text-right">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($foodcourts as $fc)
                    <tr>
                        <td><span class="badge badge-success">{{ $fc->code }}</span></td>
                        <td style="font-weight:600;">{{ $fc->name }}</td>
                        <td>{{ $fc->location ?? '-' }}</td>
                        <td>{{ $fc->pic_name ?? '-' }}</td>
                        <td>{{ $fc->capacity ? number_format($fc->capacity).' orang' : '-' }}</td>
                        <td>
                            @if($fc->is_active)
                                <span class="badge badge-success">AKTIF</span>
                            @else
                                <span class="badge badge-slate">NON-AKTIF</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="flex gap-2 justify-end">
                                <button class="btn btn-xs btn-outline" onclick="editFoodcourt({{ json_encode($fc) }})">Edit</button>
                                <form method="POST" action="{{ route('admin.foodcourts.destroy', $fc->id) }}" onsubmit="return confirm('Yakin hapus foodcourt ini?')" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data foodcourt.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($foodcourts->hasPages())
        <div class="p-4">{{ $foodcourts->links() }}</div>
    @endif
</div>

{{-- Modal Tambah --}}
<div id="modal-add" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:500px;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Tambah Foodcourt Baru</div>
        <form method="POST" action="{{ route('admin.foodcourts.store') }}">
            @csrf
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode <span class="required">*</span></label>
                    <input type="text" name="code" class="form-control" required placeholder="FC-A">
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Foodcourt <span class="required">*</span></label>
                    <input type="text" name="name" class="form-control" required placeholder="Kantin Utama A">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="location" class="form-control" placeholder="Gedung A Lt.1">
                </div>
                <div class="form-group">
                    <label class="form-label">Kapasitas (orang)</label>
                    <input type="number" name="capacity" class="form-control" placeholder="200" min="1">
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Nama PIC</label>
                <input type="text" name="pic_name" class="form-control" placeholder="Nama Penanggung Jawab">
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
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit --}}
<div id="modal-edit" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center;">
    <div style="background:#fff;padding:24px;border-radius:12px;width:100%;max-width:500px;">
        <div style="font-weight:700;font-size:16px;margin-bottom:16px;">Edit Foodcourt</div>
        <form method="POST" id="form-edit-fc">
            @csrf @method('PUT')
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Kode <span class="required">*</span></label>
                    <input type="text" name="code" id="edit-code" class="form-control" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Nama Foodcourt <span class="required">*</span></label>
                    <input type="text" name="name" id="edit-name" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="location" id="edit-location" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Kapasitas</label>
                    <input type="number" name="capacity" id="edit-capacity" class="form-control" min="1">
                </div>
            </div>
            <div class="form-group mb-3">
                <label class="form-label">Nama PIC</label>
                <input type="text" name="pic_name" id="edit-pic_name" class="form-control">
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
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }
function editFoodcourt(fc) {
    document.getElementById('form-edit-fc').action   = '/admin/foodcourts/' + fc.id;
    document.getElementById('edit-code').value       = fc.code ?? '';
    document.getElementById('edit-name').value       = fc.name ?? '';
    document.getElementById('edit-location').value   = fc.location ?? '';
    document.getElementById('edit-capacity').value   = fc.capacity ?? '';
    document.getElementById('edit-pic_name').value   = fc.pic_name ?? '';
    document.getElementById('edit-is_active').value  = fc.is_active ? '1' : '0';
    openModal('modal-edit');
}
</script>

@endsection
