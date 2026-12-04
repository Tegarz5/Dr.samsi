@extends('layouts.Admin.app')

@section('title', 'Arsip Sekolah')
@section('page-title', 'Arsip Sekolah')

@section('content')
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-archive" style="color:#CC0000; margin-right:8px;"></i>Arsip Dokumen Sekolah</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> &rsaquo; Arsip Sekolah
        </div>
    </div>
    <div style="font-size:13px; color:#888;">
        Total: <strong style="color:#CC0000;">{{ $daftarArsip->total() }}</strong> Dokumen
    </div>
</div>

<div class="row">
    {{-- Kiri: Upload Dokumen Arsip --}}
    <div class="col-lg-4 col-md-5 col-sm-12">
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-upload"></i> Upload Dokumen Arsip</h4>

            <form action="{{ route('admin.arsip.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Judul Dokumen *</label>
                    <input type="text" name="judul" value="{{ old('judul') }}" required
                           class="form-control" placeholder="Contoh: Undangan Rapat Wali Murid"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kategori *</label>
                    <select name="jenis" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        @foreach(['Rapor', 'PPDB', 'Surat', 'Nilai', 'Absensi', 'Lainnya'] as $j)
                            <option value="{{ $j }}" {{ old('jenis') === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', '2026/2027') }}" required
                           class="form-control" placeholder="2026/2027"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>

                <div style="margin-bottom:14px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">File (PDF/Excel/Word/Gambar, max 10MB) *</label>
                    <input type="file" name="file" required accept=".pdf,.xlsx,.xls,.doc,.docx,.zip,.jpg,.jpeg,.png"
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12.5px; padding:7px 10px;">
                </div>

                <div style="margin-bottom:18px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Keterangan</label>
                    <textarea name="keterangan" rows="3" maxlength="500" class="form-control" placeholder="Keterangan tambahan (opsional)..."
                              style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">{{ old('keterangan') }}</textarea>
                </div>

                <button type="submit" class="btn-admin-primary" style="width:100%; justify-content:center;">
                    <i class="fa fa-cloud-upload"></i> Upload Arsip
                </button>
            </form>
        </div>
    </div>

    {{-- Kanan: Daftar Arsip --}}
    <div class="col-lg-8 col-md-7 col-sm-12">
        <div class="admin-card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
                <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
                    <i class="fa fa-folder-open"></i> Daftar Arsip
                </h4>
                <form action="{{ route('admin.arsip') }}" method="GET" style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari judul dokumen..."
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12px; height:34px; width:170px;">
                    <select name="jenis" onchange="this.form.submit()" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12px; height:34px; width:130px;">
                        <option value="">Semua Kategori</option>
                        @foreach(['Rapor', 'PPDB', 'Surat', 'Nilai', 'Absensi', 'Lainnya'] as $j)
                            <option value="{{ $j }}" {{ request('jenis') === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn-admin-primary" style="padding:6px 10px; font-size:12px;">
                        <i class="fa fa-search"></i>
                    </button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table admin-table" style="margin:0;">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Tahun</th>
                            <th>Ukuran</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($daftarArsip as $arsip)
                            <tr>
                                <td>
                                    <div style="font-weight:700; color:#1a1a1a;">{{ $arsip->judul }}</div>
                                    <div style="font-size:11.5px; color:#888;">
                                        <i class="fa {{ $arsip->ikon_format }}" style="color:{{ $arsip->warna_format }}; margin-right:4px;"></i>
                                        {{ $arsip->nama_file }}
                                    </div>
                                </td>
                                <td>
                                    <span style="background:#FFF5F5; color:#CC0000; border:1px solid #FFE5E5; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700;">
                                        {{ $arsip->jenis }}
                                    </span>
                                </td>
                                <td style="color:#555; font-size:12.5px;">{{ $arsip->tahun_ajaran ?: '-' }}</td>
                                <td style="color:#666; font-size:12.5px;">{{ $arsip->ukuran_file ?: '-' }}</td>
                                <td style="text-align:center; white-space:nowrap;">
                                    <a href="{{ route('admin.arsip.download', $arsip->id) }}"
                                       class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;">
                                        <i class="fa fa-download"></i> Unduh
                                    </a>
                                    <button type="button"
                                            onclick="bukaModalEditArsip(this)"
                                            data-id="{{ $arsip->id }}"
                                            data-judul="{{ $arsip->judul }}"
                                            data-jenis="{{ $arsip->jenis }}"
                                            data-tahun="{{ $arsip->tahun_ajaran ?? '' }}"
                                            data-keterangan="{{ $arsip->keterangan ?? '' }}"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#FFF8E1; color:#8B0000; border-color:#FFE082;">
                                        <i class="fa fa-pencil"></i> Edit
                                    </button>
                                    <button type="button"
                                            data-id="{{ $arsip->id }}"
                                            data-judul="{{ $arsip->judul }}"
                                            onclick="hapusArsip(this.dataset.id, this.dataset.judul)"
                                            class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align:center; padding:36px 14px; color:#999;">
                                    <i class="fa fa-archive" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                                    Belum ada dokumen arsip sekolah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($daftarArsip->hasPages())
                <div style="margin-top:16px;">
                    {{ $daftarArsip->appends(request()->query())->links('pagination::bootstrap-4') }}
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Hidden Form Delete --}}
<form id="formHapusArsip" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Edit Arsip --}}
<div id="modalEditArsip" onclick="if(event.target===this)this.style.display='none';" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55); z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;">
    <div style="background:#FFFFFF; border-radius:16px; padding:28px 32px; width:100%; max-width:500px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:17px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square-o" style="margin-right:8px;"></i>Edit Dokumen Arsip
            </h4>
            <button type="button" onclick="document.getElementById('modalEditArsip').style.display='none';"
                    style="background:none; border:none; font-size:22px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditArsip" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Judul Dokumen *</label>
                <input type="text" name="judul" id="editArsipJudul" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
            </div>
            <div style="display:flex; gap:10px; margin-bottom:12px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Kategori *</label>
                    <select name="jenis" id="editArsipJenis" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                        @foreach(['Rapor', 'PPDB', 'Surat', 'Nilai', 'Absensi', 'Lainnya'] as $j)
                            <option value="{{ $j }}">{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" id="editArsipTahun" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Ganti File <span style="font-weight:400; color:#999;">(Opsional)</span></label>
                <input type="file" name="file" accept=".pdf,.xlsx,.xls,.doc,.docx,.zip,.jpg,.jpeg,.png" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:12.5px; padding:7px 10px;">
            </div>
            <div style="margin-bottom:18px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:5px;">Keterangan</label>
                <textarea name="keterangan" id="editArsipKeterangan" rows="3" maxlength="500" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="document.getElementById('modalEditArsip').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function bukaModalEditArsip(btn) {
        var id = btn.getAttribute('data-id');
        document.getElementById('formEditArsip').action = '{{ url("/admin/arsip") }}/' + id;
        document.getElementById('editArsipJudul').value = btn.getAttribute('data-judul') || '';
        document.getElementById('editArsipJenis').value = btn.getAttribute('data-jenis') || 'Surat';
        document.getElementById('editArsipTahun').value = btn.getAttribute('data-tahun') || '';
        document.getElementById('editArsipKeterangan').value = btn.getAttribute('data-keterangan') || '';
        document.getElementById('modalEditArsip').style.display = 'flex';
    }

    function hapusArsip(id, judul) {
        showAdminConfirm({
            title: 'Hapus Dokumen Arsip',
            message: 'Yakin ingin menghapus dokumen "' + judul + '"?',
            confirmText: 'Ya, Hapus',
            type: 'danger',
            onConfirm: function() {
                var form = document.getElementById('formHapusArsip');
                form.action = '{{ url("/admin/arsip") }}/' + id;
                form.submit();
            }
        });
    }
</script>
@endpush
