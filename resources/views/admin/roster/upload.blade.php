@extends('layouts.admin')

@section('title', 'Upload Roster')
@section('page-title', 'Menu Roster - Upload')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}">Home</a>
    <span class="bc-sep">›</span>
    <span class="bc-current">Upload Roster</span>
@endsection

@section('content')

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:1100px;">
    {{-- Upload Form --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Upload File Roster Excel</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.roster.upload.post') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-group mb-4">
                    <label class="form-label">Periode Roster <span class="required">*</span></label>
                    <input type="month" name="period" value="{{ date('Y-m') }}" class="form-control" required style="width:220px;">
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Pilih File Excel (.xlsx / .xls / .csv) <span class="required">*</span></label>
                    <div class="dropzone" onclick="document.getElementById('roster_file').click()">
                        <div class="dz-icon">📄</div>
                        <div class="dz-text">Klik di sini untuk memilih file Excel Roster</div>
                        <div class="dz-subtext">Format file wajib berisi kolom: Nama, NIK, Departemen, Posisi, Site</div>
                        <input type="file" id="roster_file" name="roster_file" style="display:none;" required onchange="showFileName(this)">
                    </div>
                    <div id="file-name-display" style="font-size:13px;font-weight:600;color:var(--primary);margin-top:10px;text-align:center;"></div>
                </div>

                <div class="flex gap-2 justify-end">
                    <button type="submit" class="btn btn-primary">Upload Data Roster</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Format Rules Card --}}
    <div class="card">
        <div class="card-header">
            <div class="card-title">Format Kolom Excel Roster</div>
        </div>
        <div class="card-body">
            <p style="font-size:13px;color:#64748B;margin-bottom:15px;">
                Pastikan file Excel yang diupload memiliki struktur header kolom berikut secara persis:
            </p>
            <div class="table-container mb-4">
                <table class="data-table" style="font-size:12px;">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kolom</th>
                            <th>Tipe Data</th>
                            <th>Contoh Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>1</td><td><strong>Nama</strong></td><td>Text</td><td>Ahmad Fauzi</td></tr>
                        <tr><td>2</td><td><strong>NIK</strong></td><td>Text / Angka</td><td>NIK100123</td></tr>
                        <tr><td>3</td><td><strong>Departemen</strong></td><td>Text</td><td>OPERATIONAL</td></tr>
                        <tr><td>4</td><td><strong>Posisi</strong></td><td>Text</td><td>SUPERVISOR</td></tr>
                        <tr><td>5</td><td><strong>Site</strong></td><td>Text</td><td>SITE UTAMA</td></tr>
                    </tbody>
                </table>
            </div>

            <div style="background:#F8FAFC;padding:12px 16px;border-radius:8px;border:1px solid #E2E8F0;font-size:12px;color:#475569;">
                💡 <strong>Petunjuk Tambahan:</strong><br>
                - Baris pertama harus berisi judul header kolom.<br>
                - Kolom Nama, NIK, Departemen, Posisi, dan Site bersifat mandatory (wajib diisi).
            </div>
        </div>
    </div>
</div>

<script>
function showFileName(input) {
    if (input.files && input.files[0]) {
        document.getElementById('file-name-display').textContent = 'File terpilih: ' + input.files[0].name;
    }
}
</script>

@endsection
