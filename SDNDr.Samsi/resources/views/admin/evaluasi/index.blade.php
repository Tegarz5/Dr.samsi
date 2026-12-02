@extends('layouts.Admin.app')

@section('title', 'Form Evaluasi')
@section('page-title', 'Form Evaluasi')

@section('content')
{{-- Page Header --}}
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-clipboard" style="color:#CC0000; margin-right:8px;"></i>Form Evaluasi</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &rsaquo; Form Evaluasi
        </div>
    </div>
    <button type="button" class="btn-admin-primary" onclick="document.getElementById('modalTambahEvaluasi').style.display='flex';">
        <i class="fa fa-plus-circle"></i> Tambah Form Evaluasi
    </button>
</div>

{{-- Statistik Ringkas --}}
<div class="row" style="margin-bottom:4px;">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="stat-card">
            <div class="stat-card-label">Total Form Evaluasi</div>
            <div class="stat-card-value">{{ $totalSemua }}</div>
            <div class="stat-card-desc">Tercatat di database</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="stat-card" style="border-left-color:#f57f17;">
            <div class="stat-card-label">Menunggu Tindak Lanjut</div>
            <div class="stat-card-value" style="color:#f57f17;">{{ $totalMenunggu }}</div>
            <div class="stat-card-desc">Form belum disetujui</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="stat-card" style="border-left-color:#2e7d32;">
            <div class="stat-card-label">Disetujui</div>
            <div class="stat-card-value" style="color:#2e7d32;">{{ $totalDisetujui }}</div>
            <div class="stat-card-desc">Form sudah disetujui</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="padding:18px 24px;">
    <form method="GET" action="{{ route('admin.evaluasi') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:140px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Filter Kelas</label>
            <select name="kelas" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelasFilter as $k)
                    <option value="{{ $k }}" {{ request('kelas') === $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1; min-width:140px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Filter Status</label>
            <select name="status" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
            </select>
        </div>
        <div style="flex:1; min-width:160px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Filter Jenis Evaluasi</label>
            <select name="jenis" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Jenis</option>
                @foreach($daftarJenis as $j)
                    <option value="{{ $j }}" {{ request('jenis') === $j ? 'selected' : '' }}>{{ $j }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1.4; min-width:180px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Cari Evaluasi</label>
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Guru, mapel, kelas..."
                   class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Filter
            </button>
            @if(request()->anyFilled(['kelas', 'status', 'jenis', 'cari']))
                <a href="{{ route('admin.evaluasi') }}" class="btn-admin-secondary" style="height:38px; display:inline-flex; align-items:center;">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Evaluasi --}}
<div class="admin-card">
    <h4 class="admin-card-title"><i class="fa fa-list"></i> Daftar Form Evaluasi</h4>
    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guru</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Jenis Evaluasi</th>
                    <th>Semester</th>
                    <th style="text-align:center;">Jml Siswa</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarEvaluasi as $ev)
                @php
                    $idCode    = 'EVL-' . str_pad($ev->id, 3, '0', STR_PAD_LEFT);
                    $namaGuru  = $ev->guru->nama ?? 'Guru';
                    $tglLabel  = $ev->created_at ? $ev->created_at->locale('id')->translatedFormat('d M Y') : '-';
                    $isMenunggu = $ev->status === 'menunggu';
                @endphp
                <tr>
                    <td style="font-weight:700; color:#CC0000; font-size:12px;">{{ $idCode }}</td>
                    <td style="font-weight:600; color:#1a1a1a;">{{ $namaGuru }}</td>
                    <td>
                        <span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:12px; font-weight:700; font-size:12px;">
                            {{ $ev->kelas }}
                        </span>
                    </td>
                    <td>{{ $ev->mata_pelajaran }}</td>
                    <td style="font-size:12px; color:#555;">{{ $ev->jenis_evaluasi }}</td>
                    <td style="font-size:12px; color:#666;">{{ $ev->semester }}</td>
                    <td style="text-align:center; font-weight:700;">{{ $ev->jumlah_siswa }}</td>
                    <td style="color:#888; font-size:12px;">{{ $tglLabel }}</td>
                    <td>
                        <span class="badge-status {{ $ev->status_class }}">
                            {{ $ev->label_status }}
                        </span>
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        {{-- Tombol Detail --}}
                        <button type="button"
                                onclick="showModalEvaluasi(this)"
                                data-id="{{ $ev->id }}"
                                data-code="{{ $idCode }}"
                                data-guru="{{ $namaGuru }}"
                                data-kelas="{{ $ev->kelas }}"
                                data-mapel="{{ $ev->mata_pelajaran }}"
                                data-jenis="{{ $ev->jenis_evaluasi }}"
                                data-semester="{{ $ev->semester }}"
                                data-siswa="{{ $ev->jumlah_siswa }}"
                                data-status="{{ $ev->status }}"
                                data-status-label="{{ $ev->label_status }}"
                                data-deskripsi="{{ $ev->deskripsi ?? '' }}"
                                data-catatan="{{ $ev->catatan_admin ?? '' }}"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;" title="Lihat Detail">
                            <i class="fa fa-eye"></i>
                        </button>

                        {{-- Tombol Edit --}}
                        <button type="button"
                                onclick="showEditEvaluasi(this)"
                                data-id="{{ $ev->id }}"
                                data-guru-id="{{ $ev->guru_id }}"
                                data-kelas="{{ $ev->kelas }}"
                                data-mapel="{{ $ev->mata_pelajaran }}"
                                data-jenis="{{ $ev->jenis_evaluasi }}"
                                data-semester="{{ $ev->semester }}"
                                data-siswa="{{ $ev->jumlah_siswa }}"
                                data-deskripsi="{{ $ev->deskripsi ?? '' }}"
                                data-status="{{ $ev->status }}"
                                data-catatan="{{ $ev->catatan_admin ?? '' }}"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#FFF8E1; color:#8B0000; border-color:#FFE082;" title="Edit Form">
                            <i class="fa fa-pencil"></i>
                        </button>

                        {{-- Tombol Hapus --}}
                        <button type="button"
                                onclick="hapusEvaluasiAction(this)"
                                data-id="{{ $ev->id }}"
                                data-code="{{ $idCode }}"
                                data-mapel="{{ $ev->mata_pelajaran }}"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#ffebee; color:#c62828; border-color:#FFCDD2;" title="Hapus Form">
                            <i class="fa fa-trash"></i>
                        </button>

                        {{-- Aksi Cepat: Hanya Setujui --}}
                        @if ($isMenunggu)
                        <button type="button"
                                onclick="setujuiEvaluasi('{{ $ev->id }}', '{{ $idCode }}')"
                                class="btn-admin-gold" style="padding:5px 10px; font-size:11px; border-radius:6px;" title="Setujui Form Evaluasi">
                            <i class="fa fa-check"></i> Setujui
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center; padding:36px 14px; color:#999;">
                        <i class="fa fa-clipboard" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                        Belum ada form evaluasi di database. Klik <strong>"Tambah Form Evaluasi"</strong> untuk membuat baru.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($daftarEvaluasi->hasPages())
        <div style="margin-top:20px;">
            {{ $daftarEvaluasi->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>

{{-- Hidden Form: Approve Only --}}
<form id="formStatusEvaluasi" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="status" value="disetujui">
    <input type="hidden" name="catatan_admin" id="inputCatatanEvaluasi">
</form>

{{-- Hidden Form: Delete Evaluasi --}}
<form id="formHapusEvaluasi" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Tambah Evaluasi Baru --}}
<div id="modalTambahEvaluasi" onclick="if(event.target===this)this.style.display='none';" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:560px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-plus-circle" style="margin-right:8px;"></i>Buat Form Evaluasi Baru
            </h4>
            <button type="button" onclick="document.getElementById('modalTambahEvaluasi').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form action="{{ route('admin.evaluasi.store') }}" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Guru Pengampu *</label>
                <select name="guru_id" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    <option value="">-- Pilih Guru --</option>
                    @foreach($daftarGuru as $g)
                        <option value="{{ $g->id_user }}" {{ old('guru_id') == $g->id_user ? 'selected' : '' }}>
                            {{ $g->nama }}{{ $g->kelas_jabatan ? ' (' . $g->kelas_jabatan . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas *</label>
                    <select name="kelas" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($daftarKelasForm as $kf)
                            <option value="{{ $kf }}" {{ old('kelas') === $kf ? 'selected' : '' }}>{{ $kf }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Mata Pelajaran *</label>
                    <select name="mata_pelajaran" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($daftarMapel as $m)
                            <option value="{{ $m }}" {{ old('mata_pelajaran') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jenis Evaluasi *</label>
                    <select name="jenis_evaluasi" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        @foreach($daftarJenis as $j)
                            <option value="{{ $j }}" {{ old('jenis_evaluasi') === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jumlah Siswa *</label>
                    <input type="number" name="jumlah_siswa" value="{{ old('jumlah_siswa', 30) }}" min="1" max="200" required class="form-control"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester *</label>
                <input type="text" name="semester" value="{{ old('semester', 'Ganjil 2026/2027') }}" required maxlength="50" class="form-control"
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Deskripsi / Materi Evaluasi</label>
                <textarea name="deskripsi" rows="3" maxlength="1000" class="form-control" placeholder="Contoh: Evaluasi capaian kompetensi dasar materi bangun ruang..."
                          style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalTambahEvaluasi').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan Form Evaluasi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Evaluasi --}}
<div id="modalEditEvaluasi" onclick="if(event.target===this)this.style.display='none';" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:560px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square" style="margin-right:8px;"></i>Edit Form Evaluasi
            </h4>
            <button type="button" onclick="document.getElementById('modalEditEvaluasi').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditEvaluasiAction" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Guru Pengampu *</label>
                <select name="guru_id" id="editGuruId" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    @foreach($daftarGuru as $g)
                        <option value="{{ $g->id_user }}">{{ $g->nama }}{{ $g->kelas_jabatan ? ' (' . $g->kelas_jabatan . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas *</label>
                    <input type="text" name="kelas" id="editKelas" required maxlength="50" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1; min-width:180px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Mata Pelajaran *</label>
                    <select name="mata_pelajaran" id="editMapel" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        @foreach($daftarMapel as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:160px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jenis Evaluasi *</label>
                    <select name="jenis_evaluasi" id="editJenis" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        @foreach($daftarJenis as $j)
                            <option value="{{ $j }}">{{ $j }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester *</label>
                    <input type="text" name="semester" id="editSemester" required maxlength="50" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:0.7; min-width:110px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jml Siswa *</label>
                    <input type="number" name="jumlah_siswa" id="editSiswa" min="1" max="200" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Deskripsi / Catatan Materi</label>
                <textarea name="deskripsi" id="editDeskripsi" rows="2" maxlength="1000" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:160px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status</label>
                    <select name="status" id="editStatus" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="menunggu">Menunggu</option>
                        <option value="disetujui">Disetujui</option>
                    </select>
                </div>
                <div style="flex:1.5; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Catatan Admin</label>
                    <input type="text" name="catatan_admin" id="editCatatanAdmin" maxlength="500" class="form-control" placeholder="Catatan untuk guru..." style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:20px;">
                <button type="button" onclick="document.getElementById('modalEditEvaluasi').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Detail Evaluasi --}}
<div id="modalEvaluasi" onclick="if(event.target===this)this.style.display='none';" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; padding:16px;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:520px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-clipboard" style="margin-right:8px;"></i>Detail Form Evaluasi
            </h4>
            <button type="button" onclick="document.getElementById('modalEvaluasi').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>
        <div style="display:grid; grid-template-columns:130px 1fr; gap:8px 12px; font-size:14px; color:#444; line-height:1.8;">
            <span style="color:#888; font-weight:600;">ID Formulir</span><span id="detIdCode" style="font-weight:700; color:#CC0000;"></span>
            <span style="color:#888; font-weight:600;">Nama Guru</span><span id="detGuru" style="font-weight:700;"></span>
            <span style="color:#888; font-weight:600;">Kelas</span><span><span id="detKelas" style="background:#FFF5F5; color:#CC0000; padding:2px 10px; border-radius:12px; font-weight:700; font-size:12px;"></span></span>
            <span style="color:#888; font-weight:600;">Mata Pelajaran</span><span id="detMapel"></span>
            <span style="color:#888; font-weight:600;">Jenis Evaluasi</span><span id="detJenis"></span>
            <span style="color:#888; font-weight:600;">Semester</span><span id="detSemester"></span>
            <span style="color:#888; font-weight:600;">Jumlah Siswa</span><span id="detSiswa"></span>
            <span style="color:#888; font-weight:600;">Status</span><span id="detStatus" style="font-weight:700;"></span>
            <span style="color:#888; font-weight:600;">Deskripsi</span><span id="detDeskripsi" style="font-size:13px; color:#555;"></span>
            <span style="color:#888; font-weight:600;">Catatan Admin</span><span id="detCatatan" style="font-size:13px; color:#555;"></span>
        </div>
        <div style="margin-top:20px; display:flex; gap:10px; justify-content:flex-end;" id="modalEvaluasiActions"></div>
    </div>
</div>

<script>
function showModalEvaluasi(btn) {
    var rawId      = btn.getAttribute('data-id');
    var idCode     = btn.getAttribute('data-code') || '';
    var guru       = btn.getAttribute('data-guru') || '';
    var kelas      = btn.getAttribute('data-kelas') || '';
    var mapel      = btn.getAttribute('data-mapel') || '';
    var jenis      = btn.getAttribute('data-jenis') || '';
    var semester   = btn.getAttribute('data-semester') || '';
    var siswa      = btn.getAttribute('data-siswa') || '';
    var status     = btn.getAttribute('data-status') || '';
    var statusLbl  = btn.getAttribute('data-status-label') || '';
    var deskripsi  = btn.getAttribute('data-deskripsi') || '';
    var catatan    = btn.getAttribute('data-catatan') || '';

    document.getElementById('detIdCode').textContent    = idCode;
    document.getElementById('detGuru').textContent      = guru;
    document.getElementById('detKelas').textContent     = kelas;
    document.getElementById('detMapel').textContent     = mapel;
    document.getElementById('detJenis').textContent     = jenis;
    document.getElementById('detSemester').textContent  = semester;
    document.getElementById('detSiswa').textContent     = siswa + ' siswa';
    document.getElementById('detStatus').textContent    = statusLbl;
    document.getElementById('detDeskripsi').textContent = deskripsi || '—';
    document.getElementById('detCatatan').textContent   = catatan || '—';

    var actions = document.getElementById('modalEvaluasiActions');
    actions.innerHTML = '';

    if (status === 'menunggu') {
        var btnApprove = document.createElement('button');
        btnApprove.type = 'button';
        btnApprove.className = 'btn-admin-gold';
        btnApprove.innerHTML = '<i class="fa fa-check"></i> Setujui';
        btnApprove.onclick = function() { setujuiEvaluasi(rawId, idCode); };
        actions.appendChild(btnApprove);
    }

    var btnClose = document.createElement('button');
    btnClose.type = 'button';
    btnClose.className = 'btn-admin-secondary';
    btnClose.textContent = 'Tutup';
    btnClose.onclick = function() { document.getElementById('modalEvaluasi').style.display = 'none'; };
    actions.appendChild(btnClose);

    document.getElementById('modalEvaluasi').style.display = 'flex';
}

function showEditEvaluasi(btn) {
    var rawId     = btn.getAttribute('data-id');
    var guruId    = btn.getAttribute('data-guru-id') || '';
    var kelas     = btn.getAttribute('data-kelas') || '';
    var mapel     = btn.getAttribute('data-mapel') || '';
    var jenis     = btn.getAttribute('data-jenis') || '';
    var semester  = btn.getAttribute('data-semester') || '';
    var siswa     = btn.getAttribute('data-siswa') || '';
    var deskripsi = btn.getAttribute('data-deskripsi') || '';
    var status    = btn.getAttribute('data-status') || 'menunggu';
    var catatan   = btn.getAttribute('data-catatan') || '';

    document.getElementById('formEditEvaluasiAction').action = '{{ url("admin/evaluasi") }}/' + rawId;
    document.getElementById('editGuruId').value = guruId;
    document.getElementById('editKelas').value = kelas;

    var mapelSel = document.getElementById('editMapel');
    if (mapel && !Array.from(mapelSel.options).some(function(o){ return o.value === mapel; })) {
        mapelSel.add(new Option(mapel, mapel));
    }
    mapelSel.value = mapel;

    var jenisSel = document.getElementById('editJenis');
    if (jenis && !Array.from(jenisSel.options).some(function(o){ return o.value === jenis; })) {
        jenisSel.add(new Option(jenis, jenis));
    }
    jenisSel.value = jenis;

    document.getElementById('editSemester').value = semester;
    document.getElementById('editSiswa').value = siswa;
    document.getElementById('editDeskripsi').value = deskripsi;
    document.getElementById('editStatus').value = status === 'disetujui' ? 'disetujui' : 'menunggu';
    document.getElementById('editCatatanAdmin').value = catatan;
    document.getElementById('modalEditEvaluasi').style.display = 'flex';
}

function setujuiEvaluasi(rawId, idCode) {
    adminConfirm({
        title: 'Setujui Form Evaluasi',
        message: 'Setujui form evaluasi ' + idCode + '?',
        confirmText: 'Ya, Setujui',
        type: 'gold',
        onConfirm: function() {
            var form = document.getElementById('formStatusEvaluasi');
            form.action = '{{ url("admin/evaluasi") }}/' + rawId + '/status';
            form.submit();
        }
    });
}

function hapusEvaluasiAction(btn) {
    var rawId  = btn.getAttribute('data-id');
    var idCode = btn.getAttribute('data-code') || '';
    var mapel  = btn.getAttribute('data-mapel') || '';

    adminConfirm({
        title: 'Hapus Form Evaluasi',
        message: 'Yakin ingin menghapus form evaluasi ' + idCode + ' (' + mapel + ')?',
        confirmText: 'Ya, Hapus',
        type: 'danger',
        onConfirm: function() {
            var form = document.getElementById('formHapusEvaluasi');
            form.action = '{{ url("admin/evaluasi") }}/' + rawId;
            form.submit();
        }
    });
}
</script>
@endsection
