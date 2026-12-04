@extends('layouts.Admin.app')

@section('title', 'Mata Pelajaran')
@section('page-title', 'Mata Pelajaran')

@section('content')
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-book" style="color:#CC0000; margin-right:8px;"></i>Mata Pelajaran</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> &rsaquo; Mata Pelajaran
        </div>
    </div>
    <div style="font-size:13px; color:#888;">
        Total: <strong style="color:#CC0000;">{{ $totalMapel }}</strong> Mata Pelajaran ({{ $totalAktif }} Aktif)
    </div>
</div>

<div class="row">
    {{-- Kiri: Tambah Mata Pelajaran --}}
    <div class="col-lg-4 col-md-5 col-sm-12">
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-plus-circle"></i> Tambah Mata Pelajaran</h4>

            <form action="{{ route('admin.mapel.store') }}" method="POST">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kode Mapel (mis. MTK) *</label>
                    <input type="text" name="kode_mapel" value="{{ old('kode_mapel') }}" required maxlength="20"
                           class="form-control" placeholder="Contoh: MTK"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; text-transform:uppercase;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nama Mata Pelajaran *</label>
                    <input type="text" name="nama_mapel" value="{{ old('nama_mapel') }}" required maxlength="100"
                           class="form-control" placeholder="Contoh: Matematika"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">KKM *</label>
                    <input type="number" name="kkm" value="{{ old('kkm', 75) }}" required min="0" max="100"
                           class="form-control"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <button type="submit" class="btn-admin-primary" style="width:100%; justify-content:center;">
                    <i class="fa fa-save"></i> Simpan Mapel
                </button>
            </form>
        </div>
    </div>

    {{-- Kanan: Daftar Mata Pelajaran --}}
    <div class="col-lg-8 col-md-7 col-sm-12">
        <div class="admin-card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
                <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
                    <i class="fa fa-list"></i> Daftar Mata Pelajaran
                </h4>
                <form action="{{ route('admin.mapel') }}" method="GET" style="display:flex; gap:6px; align-items:center;">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode / nama mapel..."
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12px; height:34px; width:190px;">
                    <button type="submit" class="btn-admin-primary" style="padding:6px 10px; font-size:12px;">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table admin-table" style="margin:0;">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Mata Pelajaran</th>
                            <th style="text-align:center;">KKM</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarMapel as $mapel)
                            <tr>
                                <td>
                                    <span style="font-family:monospace; background:#FFF5F5; color:#CC0000; border:1px solid #FFE5E5; padding:3px 9px; border-radius:6px; font-size:12px; font-weight:800;">
                                        {{ $mapel->kode_mapel }}
                                    </span>
                                </td>
                                <td>
                                    <div style="font-weight:700; color:#1a1a1a;">{{ $mapel->nama_mapel }}</div>
                                    @if($mapel->deskripsi)
                                        <div style="font-size:11.5px; color:#888;">{{ $mapel->deskripsi }}</div>
                                    @endif
                                </td>
                                <td style="text-align:center; font-weight:800; color:#333;">{{ $mapel->kkm }}</td>
                                <td style="text-align:center; white-space:nowrap;">
                                    <button type="button"
                                            onclick="bukaModalEditMapel(this)"
                                            data-id="{{ $mapel->id }}"
                                            data-kode="{{ $mapel->kode_mapel }}"
                                            data-nama="{{ $mapel->nama_mapel }}"
                                            data-kkm="{{ $mapel->kkm }}"
                                            data-kategori="{{ $mapel->kategori }}"
                                            data-tingkat="{{ $mapel->tingkat_kelas }}"
                                            data-jam="{{ $mapel->jam_per_minggu }}"
                                            data-guru="{{ $mapel->guru_pengampu_id ?? '' }}"
                                            data-deskripsi="{{ $mapel->deskripsi ?? '' }}"
                                            data-active="{{ $mapel->is_active ? '1' : '0' }}"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;">
                                        <i class="fa fa-pencil"></i> Edit
                                    </button>
                                    <button type="button"
                                            data-id="{{ $mapel->id }}"
                                            data-nama="{{ $mapel->nama_mapel }}"
                                            onclick="hapusMapel(this.dataset.id, this.dataset.nama)"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align:center; padding:36px 14px; color:#999;">
                                    <i class="fa fa-book" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                                    Belum ada mata pelajaran terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($daftarMapel->hasPages())
                <div style="margin-top:16px;">
                    {{ $daftarMapel->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Hidden Form Delete --}}
<form id="formHapusMapel" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Edit Mata Pelajaran --}}
<div id="modalEditMapel" onclick="if(event.target===this)this.style.display='none';" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:500px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:17px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square-o" style="margin-right:8px;"></i>Edit Mata Pelajaran
            </h4>
            <button type="button" onclick="document.getElementById('modalEditMapel').style.display='none';"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditMapel" method="POST">
            @csrf
            @method('PUT')
            <div style="display:flex; gap:10px; margin-bottom:12px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Kode Mapel *</label>
                    <input type="text" name="kode_mapel" id="editMapelKode" required maxlength="20" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; text-transform:uppercase;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">KKM (0-100) *</label>
                    <input type="number" name="kkm" id="editMapelKkm" required min="0" max="100" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Nama Mata Pelajaran *</label>
                <input type="text" name="nama_mapel" id="editMapelNama" required maxlength="100" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>
            <div style="display:flex; gap:10px; margin-bottom:12px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Kategori</label>
                    <select name="kategori" id="editMapelKategori" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="Wajib">Wajib</option>
                        <option value="Muatan Lokal">Muatan Lokal</option>
                        <option value="Projek P5">Projek P5</option>
                        <option value="Ekstrakurikuler">Ekstrakurikuler</option>
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Jam / Minggu</label>
                    <input type="number" name="jam_per_minggu" id="editMapelJam" min="1" max="20" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>
            <div style="display:flex; gap:10px; margin-bottom:18px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Tingkat Kelas</label>
                    <input type="text" name="tingkat_kelas" id="editMapelTingkat" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Status</label>
                    <select name="is_active" id="editMapelActive" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        <option value="1">Aktif</option>
                        <option value="0">Nonaktif</option>
                    </select>
                </div>
            </div>
            <input type="hidden" name="guru_pengampu_id" id="editMapelGuru">
            <input type="hidden" name="deskripsi" id="editMapelDeskripsi">
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="document.getElementById('modalEditMapel').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaModalEditMapel(btn) {
        var id = btn.getAttribute('data-id');
        document.getElementById('formEditMapel').action = '{{ url("/admin/mata-pelajaran") }}/' + id;
        document.getElementById('editMapelKode').value = btn.getAttribute('data-kode') || '';
        document.getElementById('editMapelNama').value = btn.getAttribute('data-nama') || '';
        document.getElementById('editMapelKkm').value = btn.getAttribute('data-kkm') || '75';
        document.getElementById('editMapelKategori').value = btn.getAttribute('data-kategori') || 'Wajib';
        document.getElementById('editMapelTingkat').value = btn.getAttribute('data-tingkat') || 'Semua Kelas';
        document.getElementById('editMapelJam').value = btn.getAttribute('data-jam') || '2';
        document.getElementById('editMapelGuru').value = btn.getAttribute('data-guru') || '';
        document.getElementById('editMapelDeskripsi').value = btn.getAttribute('data-deskripsi') || '';
        document.getElementById('editMapelActive').value = btn.getAttribute('data-active') || '1';
        document.getElementById('modalEditMapel').style.display = 'flex';
    }

    function hapusMapel(id, nama) {
        showAdminConfirm({
            title: 'Hapus Mata Pelajaran',
            message: 'Yakin ingin menghapus mata pelajaran "' + nama + '"?',
            confirmText: 'Ya, Hapus',
            type: 'danger',
            onConfirm: function() {
                var form = document.getElementById('formHapusMapel');
                form.action = '{{ url("/admin/mata-pelajaran") }}/' + id;
                form.submit();
            }
        });
    }
</script>
@endpush
