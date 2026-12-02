@extends('layouts.Admin.app')

@section('title', 'Pengarsipan')
@section('page-title', 'Pengarsipan Dokumen')

@section('content')
@php
    $jenisWarna = [
        'Rapor'   => ['bg' => '#e8f5e9', 'txt' => '#2e7d32'],
        'PPDB'    => ['bg' => '#E3F2FD', 'txt' => '#1565c0'],
        'Surat'   => ['bg' => '#F3E5F5', 'txt' => '#6a1b9a'],
        'Nilai'   => ['bg' => '#FFF5F5', 'txt' => '#CC0000'],
        'Absensi' => ['bg' => '#fff8e1', 'txt' => '#f57f17'],
        'Lainnya' => ['bg' => '#F5F5F5', 'txt' => '#666666'],
    ];

    $jenisStats = ['Rapor', 'PPDB', 'Surat', 'Nilai', 'Absensi', 'Lainnya'];
@endphp

{{-- Page Header --}}
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-archive" style="color:#CC0000; margin-right:8px;"></i>Pengarsipan Dokumen</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &rsaquo; Pengarsipan
        </div>
    </div>
    <button type="button" class="btn-admin-primary" onclick="document.getElementById('modalTambahArsip').style.display='flex';">
        <i class="fa fa-plus-circle"></i> Tambah Arsip Baru
    </button>
</div>

{{-- Statistik Ringkas --}}
<div class="row" style="margin-bottom:4px;">
    @foreach ($jenisStats as $js)
    <div class="col-md-2 col-sm-4 col-xs-6" style="margin-bottom:16px;">
        <div style="background:#FFFFFF; border-radius:12px; padding:16px; text-align:center; box-shadow:0 2px 10px rgba(0,0,0,0.05); border-top:4px solid {{ $jenisWarna[$js]['txt'] }};">
            <div style="font-size:22px; font-weight:800; color:{{ $jenisWarna[$js]['txt'] }};">
                {{ $statJenis[$js] ?? 0 }}
            </div>
            <div style="font-size:11px; color:#888; font-weight:600;">{{ $js }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- Filter & Search --}}
<div class="admin-card" style="padding:18px 24px;">
    <form method="GET" action="{{ route('admin.arsip') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:140px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Jenis Arsip</label>
            <select name="jenis" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Jenis</option>
                @foreach($jenisStats as $jOpt)
                    <option value="{{ $jOpt }}" {{ request('jenis') === $jOpt ? 'selected' : '' }}>{{ $jOpt }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1; min-width:150px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Tahun Ajaran</label>
            <select name="tahun" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Tahun</option>
                @foreach($daftarTahun as $t)
                    <option value="{{ $t }}" {{ request('tahun') === $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:2; min-width:200px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Cari Dokumen</label>
            <div style="position:relative;">
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Ketik judul, nama file, kelas..."
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-left:36px;">
                <i class="fa fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#aaa; font-size:13px;"></i>
            </div>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Cari
            </button>
            @if(request()->anyFilled(['jenis', 'tahun', 'cari']))
                <a href="{{ route('admin.arsip') }}" class="btn-admin-secondary" style="height:38px; display:inline-flex; align-items:center;">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Arsip --}}
<div class="admin-card">
    <h4 class="admin-card-title"><i class="fa fa-folder-open"></i> Daftar Arsip Dokumen</h4>
    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul Dokumen</th>
                    <th>Jenis</th>
                    <th>Kelas / Sasaran</th>
                    <th>Semester / TA</th>
                    <th>Format</th>
                    <th>Ukuran</th>
                    <th>Diarsip</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarArsip as $arsip)
                @php
                    $idCode    = 'ARS-' . str_pad($arsip->id, 3, '0', STR_PAD_LEFT);
                    $pengarsip = $arsip->pengarsip->nama ?? 'Admin';
                    $tglArsip  = $arsip->created_at ? $arsip->created_at->locale('id')->translatedFormat('d M Y') : '-';
                @endphp
                <tr>
                    <td style="font-weight:700; color:#CC0000; font-size:12px;">{{ $idCode }}</td>
                    <td>
                        <div style="font-weight:600; color:#1a1a1a; font-size:13px; max-width:240px;">{{ $arsip->judul }}</div>
                        <div style="font-size:11px; color:#888; margin-top:2px;">
                            <i class="fa fa-file-o" style="margin-right:3px;"></i>{{ $arsip->nama_file }}
                            &bull; <i class="fa fa-user" style="margin-right:3px;"></i>{{ $pengarsip }}
                        </div>
                    </td>
                    <td>
                        <span style="
                            background:{{ $jenisWarna[$arsip->jenis]['bg'] ?? '#f5f5f5' }};
                            color:{{ $jenisWarna[$arsip->jenis]['txt'] ?? '#333' }};
                            padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700;
                        ">{{ $arsip->jenis }}</span>
                    </td>
                    <td style="font-size:12px; color:#555;">{{ $arsip->kelas ?: 'Semua Kelas' }}</td>
                    <td style="font-size:12px; color:#555;">
                        {{ $arsip->semester ?: '-' }}{{ $arsip->tahun_ajaran ? ' (' . $arsip->tahun_ajaran . ')' : '' }}
                    </td>
                    <td>
                        <div style="display:flex; align-items:center; gap:6px;">
                            <i class="fa {{ $arsip->ikon_format }}"
                               style="color:{{ $arsip->warna_format }}; font-size:16px;"></i>
                            <span style="font-size:12px; font-weight:600;">{{ $arsip->format_file ?: '-' }}</span>
                        </div>
                    </td>
                    <td style="font-size:12px; color:#888;">{{ $arsip->ukuran_file ?: '-' }}</td>
                    <td style="font-size:12px; color:#888;">{{ $tglArsip }}</td>
                    <td style="text-align:center; white-space:nowrap;">
                        {{-- Unduh --}}
                        <a href="{{ route('admin.arsip.download', $arsip->id) }}"
                           class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#E3F2FD; color:#1565c0; border-color:#BBDEFB;" title="Unduh File">
                            <i class="fa fa-download"></i>
                        </a>

                        {{-- Edit Metadata & File --}}
                        <button type="button"
                                onclick="showEditArsip(this)"
                                data-id="{{ $arsip->id }}"
                                data-judul="{{ $arsip->judul }}"
                                data-jenis="{{ $arsip->jenis }}"
                                data-kelas="{{ $arsip->kelas ?? '' }}"
                                data-semester="{{ $arsip->semester ?? '' }}"
                                data-tahun="{{ $arsip->tahun_ajaran ?? '' }}"
                                data-keterangan="{{ $arsip->keterangan ?? '' }}"
                                data-file="{{ $arsip->nama_file }}"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#FFF8E1; color:#8B0000; border-color:#FFE082;" title="Edit Arsip">
                            <i class="fa fa-pencil"></i>
                        </button>

                        {{-- Hapus --}}
                        <button type="button"
                                onclick="hapusArsipAction(this)"
                                data-id="{{ $arsip->id }}"
                                data-code="{{ $idCode }}"
                                data-judul="{{ $arsip->judul }}"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;" title="Hapus Dokumen">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center; padding:36px 14px; color:#999;">
                        <i class="fa fa-archive" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                        Belum ada dokumen arsip di database. Klik <strong>"Tambah Arsip Baru"</strong> untuk menambahkan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($daftarArsip->hasPages())
        <div style="margin-top:20px;">
            {{ $daftarArsip->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>

{{-- Hidden Form: Delete Archive --}}
<form id="formHapusArsip" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Tambah Arsip Baru --}}
<div id="modalTambahArsip" onclick="if(event.target===this)this.style.display='none';" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:540px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-plus-circle" style="margin-right:8px;"></i>Tambah Arsip Dokumen Baru
            </h4>
            <button type="button" onclick="document.getElementById('modalTambahArsip').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form action="{{ route('admin.arsip.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Judul Dokumen *</label>
                <input type="text" name="judul" value="{{ old('judul') }}" required maxlength="255" class="form-control"
                       placeholder="Contoh: Rapor Semester Ganjil 2026/2027 Kelas 5A"
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
            </div>
            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jenis Arsip *</label>
                    <select name="jenis" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="">-- Pilih Jenis --</option>
                        @foreach($jenisStats as $jOpt)
                            <option value="{{ $jOpt }}" {{ old('jenis') === $jOpt ? 'selected' : '' }}>{{ $jOpt }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas / Sasaran</label>
                    <select name="kelas" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        @foreach($daftarKelas as $kOpt)
                            <option value="{{ $kOpt }}" {{ old('kelas', 'Semua Kelas') === $kOpt ? 'selected' : '' }}>{{ $kOpt }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:150px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester</label>
                    <input type="text" name="semester" value="{{ old('semester', 'Ganjil') }}" maxlength="50" class="form-control" placeholder="Contoh: Ganjil"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1; min-width:150px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', '2026/2027') }}" maxlength="20" class="form-control" placeholder="Contoh: 2026/2027"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Upload Dokumen *</label>
                <input type="file" name="file" id="fileArsipInput" required accept=".pdf,.xlsx,.xls,.doc,.docx,.zip"
                       class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; padding:6px 12px;">
                <small style="color:#888; font-size:11px;">Format didukung: PDF, XLSX, XLS, DOC, DOCX, ZIP (Maks. 20 MB)</small>
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="2" maxlength="500" class="form-control" placeholder="Keterangan singkat mengenai arsip..."
                          style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">{{ old('keterangan') }}</textarea>
            </div>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalTambahArsip').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan Arsip
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Metadata Arsip --}}
<div id="modalEditArsip" onclick="if(event.target===this)this.style.display='none';" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:540px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square" style="margin-right:8px;"></i>Edit Dokumen Arsip
            </h4>
            <button type="button" onclick="document.getElementById('modalEditArsip').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditArsipAction" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Judul Dokumen *</label>
                <input type="text" name="judul" id="editJudulArsip" required maxlength="255" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jenis Arsip *</label>
                    <select name="jenis" id="editJenisArsip" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        @foreach($jenisStats as $jOpt)
                            <option value="{{ $jOpt }}">{{ $jOpt }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas / Sasaran</label>
                    <input type="text" name="kelas" id="editKelasArsip" maxlength="50" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:150px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester</label>
                    <input type="text" name="semester" id="editSemesterArsip" maxlength="50" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1; min-width:150px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" id="editTahunArsip" maxlength="20" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">
                    Ganti File Dokumen <span style="font-weight:400; color:#888;">(Opsional &mdash; saat ini: <span id="editFileSaatIni"></span>)</span>
                </label>
                <input type="file" name="file" accept=".pdf,.xlsx,.xls,.doc,.docx,.zip"
                       class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; padding:6px 12px;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Keterangan</label>
                <textarea name="keterangan" id="editKeteranganArsip" rows="2" maxlength="500" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalEditArsip').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showEditArsip(btn) {
    var rawId      = btn.getAttribute('data-id');
    var judul      = btn.getAttribute('data-judul') || '';
    var jenis      = btn.getAttribute('data-jenis') || 'Lainnya';
    var kelas      = btn.getAttribute('data-kelas') || '';
    var semester   = btn.getAttribute('data-semester') || '';
    var tahun      = btn.getAttribute('data-tahun') || '';
    var keterangan = btn.getAttribute('data-keterangan') || '';
    var namaFile   = btn.getAttribute('data-file') || '-';

    document.getElementById('formEditArsipAction').action = '{{ url("admin/arsip") }}/' + rawId;
    document.getElementById('editJudulArsip').value = judul;
    document.getElementById('editJenisArsip').value = jenis;
    document.getElementById('editKelasArsip').value = kelas;
    document.getElementById('editSemesterArsip').value = semester;
    document.getElementById('editTahunArsip').value = tahun;
    document.getElementById('editKeteranganArsip').value = keterangan;
    document.getElementById('editFileSaatIni').textContent = namaFile;
    document.getElementById('modalEditArsip').style.display = 'flex';
}

function hapusArsipAction(btn) {
    var rawId  = btn.getAttribute('data-id');
    var idCode = btn.getAttribute('data-code') || '';
    var judul  = btn.getAttribute('data-judul') || '';

    adminConfirm({
        title: 'Hapus Dokumen Arsip',
        message: 'Yakin ingin menghapus arsip ' + idCode + ' "' + judul + '"? File akan dihapus permanen dari penyimpanan.',
        confirmText: 'Ya, Hapus',
        type: 'danger',
        onConfirm: function() {
            var form = document.getElementById('formHapusArsip');
            form.action = '{{ url("admin/arsip") }}/' + rawId;
            form.submit();
        }
    });
}
</script>
@endsection
