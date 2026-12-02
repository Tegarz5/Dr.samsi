@extends('layouts.Admin.app')

@section('title', 'Pengelolaan Nilai')
@section('page-title', 'Pengelolaan Nilai')

@section('content')
{{-- Page Header --}}
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-graduation-cap" style="color:#CC0000; margin-right:8px;"></i>Pengelolaan Nilai</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &rsaquo; Pengelolaan Nilai
        </div>
    </div>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <button type="button" class="btn-admin-primary" onclick="document.getElementById('modalTambahNilai').style.display='flex';">
            <i class="fa fa-plus-circle"></i> Input Nilai Baru
        </button>
        <a href="{{ route('admin.nilai.upload') }}" class="btn-admin-gold">
            <i class="fa fa-upload"></i> Upload dari Guru
            <span style="background:#CC0000; color:#FFD700; border-radius:20px; padding:1px 8px; font-size:11px; margin-left:4px;">{{ $uploadPending }}</span>
        </a>
    </div>
</div>

{{-- Alert Upload Guru (hanya tampil jika ada yang menunggu) --}}
@if($uploadPending > 0)
<div class="admin-alert info">
    <i class="fa fa-info-circle" style="color:#FFD700; font-size:16px; margin-top:1px;"></i>
    <span>Terdapat <strong>{{ $uploadPending }} permintaan upload nilai</strong> dari guru yang menunggu verifikasi admin. Klik <strong>"Upload dari Guru"</strong> untuk memproses.</span>
</div>
@endif

{{-- Statistik Ringkas --}}
<div class="row" style="margin-bottom:4px;">
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card">
            <div class="stat-card-label">Total Data Nilai</div>
            <div class="stat-card-value">{{ $totalDataNilai }}</div>
            <div class="stat-card-desc">Tercatat di database</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card yellow">
            <div class="stat-card-label">Rata-Rata Nilai</div>
            <div class="stat-card-value">{{ $rataRataNilai }}</div>
            <div class="stat-card-desc">Dari data terfilter</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#2e7d32;">
            <div class="stat-card-label">Tuntas KKM</div>
            <div class="stat-card-value" style="color:#2e7d32;">{{ $jumlahTuntas }}</div>
            <div class="stat-card-desc">Nilai &ge; KKM mapel</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#1565c0;">
            <div class="stat-card-label">Nilai Tertinggi</div>
            <div class="stat-card-value" style="color:#1565c0;">{{ $nilaiTertinggi }}</div>
            <div class="stat-card-desc">Skor tertinggi</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="padding:18px 24px;">
    <form method="GET" action="{{ route('admin.nilai') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:130px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Kelas</label>
            <select name="kelas" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k }}" {{ request('kelas') === $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1; min-width:160px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Mata Pelajaran</label>
            <select name="mapel" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Mapel</option>
                @foreach($daftarMapel as $m)
                    <option value="{{ $m }}" {{ request('mapel') === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1; min-width:120px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Semester</label>
            <select name="semester" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Semester</option>
                <option value="Ganjil" {{ request('semester') === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                <option value="Genap" {{ request('semester') === 'Genap' ? 'selected' : '' }}>Genap</option>
            </select>
        </div>
        <div style="flex:1; min-width:130px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Tahun Ajaran</label>
            <select name="tahun_ajaran" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Tahun</option>
                @foreach($daftarTahunAjaran as $ta)
                    <option value="{{ $ta }}" {{ request('tahun_ajaran') === $ta ? 'selected' : '' }}>{{ $ta }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1.5; min-width:180px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Cari Siswa / Mapel</label>
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Nama siswa, NISN, mapel..."
                   class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Tampilkan
            </button>
            @if(request()->anyFilled(['kelas', 'mapel', 'semester', 'tahun_ajaran', 'cari']))
                <a href="{{ route('admin.nilai') }}" class="btn-admin-secondary" style="height:38px; display:inline-flex; align-items:center;">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Nilai --}}
<div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5; flex-wrap:wrap; gap:10px;">
        <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
            <i class="fa fa-table"></i> Rekap Nilai Siswa
        </h4>
        <div style="display:flex; gap:8px;">
            <button type="button" onclick="window.print()" class="btn-admin-secondary" style="font-size:12px; padding:6px 12px;">
                <i class="fa fa-print"></i> Cetak
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NISN / Username</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Guru Pengampu</th>
                    <th>Semester / TA</th>
                    <th style="text-align:center;">Nilai</th>
                    <th style="text-align:center;">Predikat</th>
                    <th style="text-align:center;">Status KKM</th>
                    <th>Catatan</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dataNilai as $i => $nilai)
                @php
                    $siswaN   = $nilai->siswa;
                    $guruN    = $nilai->guru;
                    $predikat = $nilai->predikat;
                    $kkm      = (float) ($mapelKkmMap[$nilai->mata_pelajaran] ?? 75);
                    $tuntas   = (float) $nilai->nilai >= $kkm;
                    $predBg   = $predikat === 'A' ? '#e8f5e9' : ($predikat === 'B' ? '#e3f2fd' : ($predikat === 'C' ? '#fff8e1' : '#ffebee'));
                    $predTxt  = $predikat === 'A' ? '#2e7d32' : ($predikat === 'B' ? '#1565c0' : ($predikat === 'C' ? '#f57f17' : '#c62828'));
                @endphp
                <tr>
                    <td style="color:#aaa; font-size:12px;">{{ ($dataNilai->firstItem() ?? 1) + $i }}</td>
                    <td style="font-size:12px; color:#888;">{{ $siswaN->nisn ?: ($siswaN->username ?? '-') }}</td>
                    <td style="font-weight:700; color:#1a1a1a;">{{ $siswaN->nama ?? 'Siswa' }}</td>
                    <td>
                        <span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:12px; font-weight:700; font-size:11px;">
                            {{ $siswaN->kelas_jabatan ?: '-' }}
                        </span>
                    </td>
                    <td style="font-size:13px; font-weight:600;">{{ $nilai->mata_pelajaran }}</td>
                    <td style="font-size:12px; color:#555;">{{ $guruN->nama ?? '-' }}</td>
                    <td style="font-size:12px; color:#666;">{{ $nilai->semester }} &mdash; {{ $nilai->tahun_ajaran }}</td>
                    <td style="text-align:center; font-weight:800; font-size:15px; color:#1a1a1a;">{{ number_format($nilai->nilai, 2) }}</td>
                    <td style="text-align:center;">
                        <span style="background:{{ $predBg }}; color:{{ $predTxt }}; padding:3px 12px; border-radius:12px; font-size:12px; font-weight:800;">
                            {{ $predikat }}
                        </span>
                    </td>
                    <td style="text-align:center;">
                        @if($tuntas)
                            <span style="background:#e8f5e9; color:#2e7d32; padding:3px 9px; border-radius:10px; font-size:11px; font-weight:700;">
                                Tuntas
                            </span>
                        @else
                            <span style="background:#ffebee; color:#c62828; padding:3px 9px; border-radius:10px; font-size:11px; font-weight:700;">
                                Di Bawah KKM ({{ (int) $kkm }})
                            </span>
                        @endif
                    </td>
                    <td style="font-size:12px; color:#555; max-width:200px;">{{ $nilai->catatan ?: '-' }}</td>
                    <td style="text-align:center; white-space:nowrap;">
                        <button type="button"
                                onclick="showEditNilaiModal(this)"
                                data-id="{{ $nilai->id_nilai }}"
                                data-siswa-id="{{ $nilai->id_siswa }}"
                                data-guru-id="{{ $nilai->id_guru }}"
                                data-mapel="{{ $nilai->mata_pelajaran }}"
                                data-semester="{{ $nilai->semester }}"
                                data-tahun="{{ $nilai->tahun_ajaran }}"
                                data-nilai="{{ $nilai->nilai }}"
                                data-catatan="{{ $nilai->catatan ?? '' }}"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;" title="Edit Nilai">
                            <i class="fa fa-pencil"></i> Edit
                        </button>
                        <button type="button"
                                onclick="hapusNilaiAction(this)"
                                data-id="{{ $nilai->id_nilai }}"
                                data-nama="{{ $siswaN->nama ?? 'Siswa' }}"
                                data-mapel="{{ $nilai->mata_pelajaran }}"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;" title="Hapus Nilai">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" style="text-align:center; padding:36px 14px; color:#999;">
                        <i class="fa fa-graduation-cap" style="font-size:28px; color:#ddd; display:block; margin-bottom:8px;"></i>
                        Belum ada data nilai siswa di database yang sesuai dengan filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($dataNilai->hasPages())
        <div style="margin-top:20px;">
            {{ $dataNilai->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>

{{-- Hidden Form: Delete Nilai --}}
<form id="formHapusNilai" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Input Nilai Siswa Baru --}}
<div id="modalTambahNilai" onclick="if(event.target===this)this.style.display='none';" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:560px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-plus-circle" style="margin-right:8px;"></i>Input Nilai Siswa Baru
            </h4>
            <button type="button" onclick="document.getElementById('modalTambahNilai').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form action="{{ route('admin.nilai.store') }}" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Pilih Siswa *</label>
                <select name="id_siswa" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($daftarSiswa as $s)
                        <option value="{{ $s->id_user }}" {{ old('id_siswa') == $s->id_user ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->kelas_jabatan ?: 'Tanpa Kelas' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Mata Pelajaran *</label>
                    <select name="mata_pelajaran" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="">-- Pilih Mata Pelajaran --</option>
                        @foreach($daftarMapel as $m)
                            <option value="{{ $m }}" {{ old('mata_pelajaran') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Guru Pengampu *</label>
                    <select name="id_guru" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="">-- Pilih Guru --</option>
                        @foreach($daftarGuru as $g)
                            <option value="{{ $g->id_user }}" {{ old('id_guru') == $g->id_user ? 'selected' : '' }}>
                                {{ $g->nama }}{{ $g->kelas_jabatan ? ' (' . $g->kelas_jabatan . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester *</label>
                    <select name="semester" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Ganjil" {{ old('semester', 'Ganjil') === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ old('semester') === 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" value="{{ old('tahun_ajaran', '2026/2027') }}" required maxlength="20"
                           class="form-control" placeholder="2026/2027"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nilai (0 - 100) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai" value="{{ old('nilai', '85') }}" required
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:14px; font-weight:700; color:#CC0000;">
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Catatan Penilaian</label>
                <textarea name="catatan" rows="2" maxlength="255" class="form-control" placeholder="Catatan perkembangan atau rekomendasi belajar..."
                          style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">{{ old('catatan') }}</textarea>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalTambahNilai').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan Nilai
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Nilai Siswa --}}
<div id="modalEditNilai" onclick="if(event.target===this)this.style.display='none';" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; padding:16px; overflow-y:auto;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:560px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square" style="margin-right:8px;"></i>Edit Nilai Siswa
            </h4>
            <button type="button" onclick="document.getElementById('modalEditNilai').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditNilaiAction" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Siswa *</label>
                <select name="id_siswa" id="editNilaiSiswaId" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    @foreach($daftarSiswa as $s)
                        <option value="{{ $s->id_user }}">{{ $s->nama }} ({{ $s->kelas_jabatan ?: 'Tanpa Kelas' }})</option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Mata Pelajaran *</label>
                    <select name="mata_pelajaran" id="editNilaiMapel" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        @foreach($daftarMapel as $m)
                            <option value="{{ $m }}">{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Guru Pengampu *</label>
                    <select name="id_guru" id="editNilaiGuruId" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        @foreach($daftarGuru as $g)
                            <option value="{{ $g->id_user }}">{{ $g->nama }}{{ $g->kelas_jabatan ? ' (' . $g->kelas_jabatan . ')' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester *</label>
                    <select name="semester" id="editNilaiSemester" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Ganjil">Ganjil</option>
                        <option value="Genap">Genap</option>
                    </select>
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tahun Ajaran *</label>
                    <input type="text" name="tahun_ajaran" id="editNilaiTahun" required maxlength="20"
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1; min-width:140px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nilai (0 - 100) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai" id="editNilaiAngka" required
                           class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:14px; font-weight:700; color:#CC0000;">
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Catatan Penilaian</label>
                <textarea name="catatan" id="editNilaiCatatan" rows="2" maxlength="255" class="form-control"
                          style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalEditNilai').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Perbarui Nilai
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showEditNilaiModal(btn) {
    var id       = btn.getAttribute('data-id');
    var siswaId  = btn.getAttribute('data-siswa-id');
    var guruId   = btn.getAttribute('data-guru-id');
    var mapel    = btn.getAttribute('data-mapel');
    var semester = btn.getAttribute('data-semester');
    var tahun    = btn.getAttribute('data-tahun');
    var nilai    = btn.getAttribute('data-nilai');
    var catatan  = btn.getAttribute('data-catatan') || '';

    document.getElementById('formEditNilaiAction').action = '{{ url("admin/nilai") }}/' + id;
    document.getElementById('editNilaiSiswaId').value = siswaId;
    document.getElementById('editNilaiGuruId').value = guruId;
    document.getElementById('editNilaiMapel').value = mapel;
    document.getElementById('editNilaiSemester').value = semester;
    document.getElementById('editNilaiTahun').value = tahun;
    document.getElementById('editNilaiAngka').value = nilai;
    document.getElementById('editNilaiCatatan').value = catatan;
    document.getElementById('modalEditNilai').style.display = 'flex';
}

function hapusNilaiAction(btn) {
    var rawId     = btn.getAttribute('data-id');
    var namaSiswa = btn.getAttribute('data-nama') || '';
    var mapel     = btn.getAttribute('data-mapel') || '';

    adminConfirm({
        title: 'Hapus Data Nilai',
        message: 'Yakin ingin menghapus nilai "' + mapel + '" untuk siswa "' + namaSiswa + '"?',
        confirmText: 'Ya, Hapus',
        type: 'danger',
        onConfirm: function() {
            var form = document.getElementById('formHapusNilai');
            form.action = '{{ url("admin/nilai") }}/' + rawId;
            form.submit();
        }
    });
}
</script>
@endsection
