@extends('layouts.Admin.app')

@section('title', 'Kelas & Wali Kelas')
@section('page-title', 'Kelas & Wali Kelas')

@section('content')
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-building-o" style="color:#CC0000; margin-right:8px;"></i>Kelas &amp; Wali Kelas</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> &rsaquo; Kelas &amp; Wali Kelas
        </div>
    </div>
    <div style="font-size:13px; color:#888;">
        Total: <strong style="color:#CC0000;">{{ $daftarKelas->count() }}</strong> Kelas
    </div>
</div>

<div class="row">
    {{-- Kiri: Tambah Kelas --}}
    <div class="col-lg-4 col-md-5 col-sm-12">
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-plus-circle"></i> Tambah Kelas</h4>

            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nama Kelas (mis. 1A, 5B) *</label>
                    <input type="text" name="nama_kelas" value="{{ old('nama_kelas') }}" required
                           class="form-control" placeholder="Contoh: 1A"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; text-transform:uppercase;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tingkat (1-6) *</label>
                    <input type="number" name="tingkat" value="{{ old('tingkat') }}" required min="1" max="6"
                           class="form-control" placeholder="1 sampai 6"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', '2026/2027') }}" required
                           class="form-control" placeholder="2026/2027"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Wali Kelas</label>
                    <select name="wali_kelas_id" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="">-- Pilih Guru --</option>
                        @foreach($daftarGuru as $g)
                            <option value="{{ $g->id }}" {{ old('wali_kelas_id') == $g->id ? 'selected' : '' }}>
                                {{ $g->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn-admin-primary" style="width:100%; justify-content:center;">
                    <i class="fa fa-save"></i> Simpan Kelas
                </button>
            </form>
        </div>
    </div>

    {{-- Kanan: Daftar Kelas --}}
    <div class="col-lg-8 col-md-7 col-sm-12">
        <div class="admin-card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
                <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
                    <i class="fa fa-list"></i> Daftar Kelas
                </h4>
                <form action="{{ route('admin.kelas') }}" method="GET" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <select name="tahun_ajaran" onchange="this.form.submit()" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12px; height:34px; width:175px;">
                        <option value="semua">Semua Tahun Ajaran</option>
                        @foreach($daftarTahunAjaran as $ta)
                            <option value="{{ $ta }}" {{ request('tahun_ajaran') === $ta ? 'selected' : '' }}>
                                TA {{ $ta }}
                            </option>
                        @endforeach
                    </select>
                    @if(request()->filled('tahun_ajaran') && request('tahun_ajaran') !== 'semua')
                        <a href="{{ route('admin.kelas') }}" class="btn-admin-secondary" style="padding:6px 10px; font-size:12px;">Reset</a>
                    @endif
                </form>
            </div>

            <div class="table-responsive">
                <table class="table admin-table" style="margin:0;">
                    <thead>
                        <tr>
                            <th>Kelas</th>
                            <th>Tingkat</th>
                            <th>Tahun Ajaran</th>
                            <th>Wali Kelas</th>
                            <th style="text-align:center;">Murid</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarKelas as $kelas)
                            <tr>
                                <td style="font-weight:800; color:#CC0000;">{{ $kelas->nama_kelas }}</td>
                                <td>Kelas {{ $kelas->tingkat }}</td>
                                <td style="color:#666;">{{ $kelas->tahun_ajaran }}</td>
                                <td style="font-weight:600; color:#1a1a1a;">{{ $kelas->waliKelas->name ?? 'Belum Ditentukan' }}</td>
                                <td style="text-align:center;">
                                    <span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:12px; font-weight:700; font-size:12px;">
                                        {{ $kelas->siswa_count }}
                                    </span>
                                </td>
                                <td style="text-align:center; white-space:nowrap;">
                                    <button type="button"
                                            onclick="bukaModalEditKelas(this)"
                                            data-id="{{ $kelas->id }}"
                                            data-nama="{{ $kelas->nama_kelas }}"
                                            data-tingkat="{{ $kelas->tingkat }}"
                                            data-tahun="{{ $kelas->tahun_ajaran }}"
                                            data-wali="{{ $kelas->wali_kelas_id ?? '' }}"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;">
                                        <i class="fa fa-pencil"></i> Edit / Ganti Wali
                                    </button>
                                    <button type="button"
                                            data-id="{{ $kelas->id }}"
                                            data-nama="{{ $kelas->nama_kelas }}"
                                            onclick="hapusKelas(this.dataset.id, this.dataset.nama)"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding:36px 14px; color:#999;">
                                    <i class="fa fa-building-o" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                                    Belum ada data kelas terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Hidden Form Delete --}}
<form id="formHapusKelas" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Edit Kelas / Ganti Wali --}}
<div id="modalEditKelas" onclick="if(event.target===this)this.style.display='none';" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:480px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:17px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square-o" style="margin-right:8px;"></i>Edit Kelas &amp; Wali Kelas
            </h4>
            <button type="button" onclick="document.getElementById('modalEditKelas').style.display='none';"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditKelas" method="POST">
            @csrf
            @method('PUT')
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Nama Kelas *</label>
                <input type="text" name="nama_kelas" id="editKelasNama" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; text-transform:uppercase;">
            </div>
            <div style="display:flex; gap:10px; margin-bottom:12px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Tingkat (1-6) *</label>
                    <input type="number" name="tingkat" id="editKelasTingkat" required min="1" max="6" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" id="editKelasTahun" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>
            <div style="margin-bottom:18px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Wali Kelas</label>
                <select name="wali_kelas_id" id="editKelasWali" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                    <option value="">-- Pilih Guru --</option>
                    @foreach($daftarGuru as $g)
                        <option value="{{ $g->id }}">{{ $g->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="document.getElementById('modalEditKelas').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaModalEditKelas(btn) {
        var id = btn.getAttribute('data-id');
        document.getElementById('formEditKelas').action = '{{ url("/admin/kelas") }}/' + id;
        document.getElementById('editKelasNama').value = btn.getAttribute('data-nama') || '';
        document.getElementById('editKelasTingkat').value = btn.getAttribute('data-tingkat') || '1';
        document.getElementById('editKelasTahun').value = btn.getAttribute('data-tahun') || '2026/2027';
        document.getElementById('editKelasWali').value = btn.getAttribute('data-wali') || '';
        document.getElementById('modalEditKelas').style.display = 'flex';
    }

    function hapusKelas(id, nama) {
        showAdminConfirm({
            title: 'Hapus Kelas',
            message: 'Yakin ingin menghapus kelas "' + nama + '"?',
            confirmText: 'Ya, Hapus',
            type: 'danger',
            onConfirm: function() {
                var form = document.getElementById('formHapusKelas');
                form.action = '{{ url("/admin/kelas") }}/' + id;
                form.submit();
            }
        });
    }
</script>
@endpush
