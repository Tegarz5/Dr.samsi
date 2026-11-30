@extends('layouts.Admin.app')

@section('title', 'Form Evaluasi')
@section('page-title', 'Form Evaluasi')

@section('content')
@php
    $itemsEvaluasi = [];
    if (isset($daftarEvaluasi) && count($daftarEvaluasi) > 0) {
        foreach ($daftarEvaluasi as $ev) {
            $itemsEvaluasi[] = [
                'raw_id'        => is_object($ev) ? $ev->id : ($ev['raw_id'] ?? 1),
                'id'            => is_object($ev) ? 'EVL-' . str_pad($ev->id, 3, '0', STR_PAD_LEFT) : $ev['id'],
                'guru'          => is_object($ev) ? ($ev->guru->name ?? 'Guru') : $ev['guru'],
                'guru_id'       => is_object($ev) ? $ev->guru_id : 1,
                'kelas'         => is_object($ev) ? $ev->kelas : $ev['kelas'],
                'mapel'         => is_object($ev) ? $ev->mata_pelajaran : $ev['mapel'],
                'jenis'         => is_object($ev) ? $ev->jenis_evaluasi : $ev['jenis'],
                'siswa'         => is_object($ev) ? $ev->jumlah_siswa : $ev['siswa'],
                'deskripsi'     => is_object($ev) ? ($ev->deskripsi ?? '') : '',
                'catatan_admin' => is_object($ev) ? ($ev->catatan_admin ?? '') : '',
                'tanggal'       => is_object($ev) ? ($ev->created_at ? $ev->created_at->format('d M Y') : '-') : $ev['tanggal'],
                'status'        => is_object($ev) ? ucfirst($ev->status) : $ev['status'],
            ];
        }
    } else {
        $itemsEvaluasi = [
            ['raw_id' => 1, 'id' => 'EVL-001', 'guru' => 'Aep Hidayat S.Pd.',    'guru_id' => 1, 'kelas' => 'Kelas VI-A', 'mapel' => 'Matematika',       'jenis' => 'Evaluasi Harian',    'tanggal' => '17 Nov 2026', 'siswa' => 32, 'deskripsi' => 'Evaluasi bab bangun ruang', 'catatan_admin' => '', 'status' => 'Menunggu'],
            ['raw_id' => 2, 'id' => 'EVL-002', 'guru' => 'Siti Rahayu S.Pd.',    'guru_id' => 1, 'kelas' => 'Kelas V-B',  'mapel' => 'Bahasa Indonesia', 'jenis' => 'Evaluasi UTS',       'tanggal' => '16 Nov 2026', 'siswa' => 30, 'deskripsi' => 'UTS semester ganjil', 'catatan_admin' => '', 'status' => 'Menunggu'],
            ['raw_id' => 3, 'id' => 'EVL-003', 'guru' => 'Dedi Supriatna M.Pd.', 'guru_id' => 1, 'kelas' => 'Kelas IV-A', 'mapel' => 'IPAS',             'jenis' => 'Evaluasi Projek P5', 'tanggal' => '15 Nov 2026', 'siswa' => 29, 'deskripsi' => 'Projek daur ulang sampah', 'catatan_admin' => '', 'status' => 'Menunggu'],
            ['raw_id' => 4, 'id' => 'EVL-004', 'guru' => 'Rina Marlina S.Pd.',   'guru_id' => 1, 'kelas' => 'Kelas III-B','mapel' => 'Pendidikan Agama', 'jenis' => 'Evaluasi Harian',    'tanggal' => '14 Nov 2026', 'siswa' => 28, 'deskripsi' => 'Hafalan surat pendek', 'catatan_admin' => 'Sudah bagus', 'status' => 'Disetujui'],
            ['raw_id' => 5, 'id' => 'EVL-005', 'guru' => 'Hendra Gunawan S.Pd.', 'guru_id' => 1, 'kelas' => 'II-A',      'mapel' => 'SBdP',             'jenis' => 'Evaluasi Harian',    'tanggal' => '12 Nov 2026', 'siswa' => 27, 'deskripsi' => 'Karya kerajinan tangan', 'catatan_admin' => 'Lanjut', 'status' => 'Disetujui'],
            ['raw_id' => 6, 'id' => 'EVL-006', 'guru' => 'Wulan Permata S.Pd.', 'guru_id' => 1, 'kelas' => 'I-A',       'mapel' => 'Matematika',       'jenis' => 'Evaluasi Harian',    'tanggal' => '10 Nov 2026', 'siswa' => 26, 'deskripsi' => 'Mengenal angka 1-50', 'catatan_admin' => 'Mohon revisi format', 'status' => 'Ditolak'],
        ];
    }

    $cMenunggu  = isset($totalMenunggu) && $totalMenunggu > 0 ? $totalMenunggu : collect($itemsEvaluasi)->where('status','Menunggu')->count();
    $cDisetujui = isset($totalDisetujui) && $totalDisetujui > 0 ? $totalDisetujui : collect($itemsEvaluasi)->where('status','Disetujui')->count();
    $cDitolak   = isset($totalDitolak) && $totalDitolak > 0 ? $totalDitolak : collect($itemsEvaluasi)->where('status','Ditolak')->count();
@endphp

{{-- Page Header --}}
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-clipboard" style="color:#CC0000; margin-right:8px;"></i>Form Evaluasi</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &rsaquo; Form Evaluasi
        </div>
    </div>
    <button class="btn-admin-primary" onclick="document.getElementById('modalTambahEvaluasi').style.display='flex';">
        <i class="fa fa-plus"></i> Tambah Form Evaluasi
    </button>
</div>

{{-- Statistik Ringkas --}}
<div class="row" style="margin-bottom:4px;">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="stat-card" style="border-left-color:#f57f17;">
            <div class="stat-card-label">Menunggu Tindak Lanjut</div>
            <div class="stat-card-value" style="color:#f57f17;">{{ $cMenunggu }}</div>
            <div class="stat-card-desc">Form belum diproses</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="stat-card" style="border-left-color:#2e7d32;">
            <div class="stat-card-label">Disetujui</div>
            <div class="stat-card-value" style="color:#2e7d32;">{{ $cDisetujui }}</div>
            <div class="stat-card-desc">Form sudah disetujui</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="stat-card" style="border-left-color:#c62828;">
            <div class="stat-card-label">Ditolak</div>
            <div class="stat-card-value" style="color:#c62828;">{{ $cDitolak }}</div>
            <div class="stat-card-desc">Perlu revisi dari guru</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="padding:18px 24px;">
    <form method="GET" action="{{ route('admin.evaluasi') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:150px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Filter Kelas</label>
            <select name="kelas" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Kelas</option>
                <option value="Kelas I-A" {{ request('kelas') == 'Kelas I-A' ? 'selected' : '' }}>Kelas I-A</option>
                <option value="Kelas II-A" {{ request('kelas') == 'Kelas II-A' ? 'selected' : '' }}>Kelas II-A</option>
                <option value="Kelas III-B" {{ request('kelas') == 'Kelas III-B' ? 'selected' : '' }}>Kelas III-B</option>
                <option value="Kelas IV-A" {{ request('kelas') == 'Kelas IV-A' ? 'selected' : '' }}>Kelas IV-A</option>
                <option value="Kelas V-B" {{ request('kelas') == 'Kelas V-B' ? 'selected' : '' }}>Kelas V-B</option>
                <option value="Kelas VI-A" {{ request('kelas') == 'Kelas VI-A' ? 'selected' : '' }}>Kelas VI-A</option>
            </select>
        </div>
        <div style="flex:1; min-width:150px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Filter Status</label>
            <select name="status" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Status</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <div style="flex:1; min-width:150px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Filter Jenis Evaluasi</label>
            <select name="jenis" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Jenis</option>
                <option value="Evaluasi Harian" {{ request('jenis') == 'Evaluasi Harian' ? 'selected' : '' }}>Evaluasi Harian</option>
                <option value="Evaluasi UTS" {{ request('jenis') == 'Evaluasi UTS' ? 'selected' : '' }}>Evaluasi UTS</option>
                <option value="Evaluasi UAS" {{ request('jenis') == 'Evaluasi UAS' ? 'selected' : '' }}>Evaluasi UAS</option>
                <option value="Evaluasi Projek P5" {{ request('jenis') == 'Evaluasi Projek P5' ? 'selected' : '' }}>Evaluasi Projek P5</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Filter
            </button>
        </div>
    </form>
</div>

{{-- Tabel Evaluasi --}}
<div class="admin-card">
    <h4 class="admin-card-title"><i class="fa fa-list"></i> Daftar Form Evaluasi Masuk</h4>
    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Guru</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th>Jenis Evaluasi</th>
                    <th>Jml Siswa</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($itemsEvaluasi as $eval)
                <tr>
                    <td style="font-weight:700; color:#CC0000; font-size:12px;">{{ $eval['id'] }}</td>
                    <td style="font-weight:600; color:#1a1a1a;">{{ $eval['guru'] }}</td>
                    <td>
                        <span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:12px; font-weight:700; font-size:12px;">
                            {{ $eval['kelas'] }}
                        </span>
                    </td>
                    <td>{{ $eval['mapel'] }}</td>
                    <td style="font-size:12px; color:#555;">{{ $eval['jenis'] }}</td>
                    <td style="text-align:center; font-weight:700;">{{ $eval['siswa'] }}</td>
                    <td style="color:#888; font-size:12px;">{{ $eval['tanggal'] }}</td>
                    <td>
                        <span class="badge-status {{ strtolower($eval['status']) }}">
                            {{ $eval['status'] }}
                        </span>
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        {{-- Tombol Detail --}}
                        <button onclick="showModalEvaluasi('{{ $eval['raw_id'] }}', '{{ $eval['id'] }}', '{{ addslashes($eval['guru']) }}', '{{ $eval['kelas'] }}', '{{ $eval['mapel'] }}', '{{ $eval['jenis'] }}', '{{ $eval['status'] }}', '{{ addslashes($eval['deskripsi']) }}', '{{ addslashes($eval['catatan_admin']) }}')"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;" title="Lihat Detail">
                            <i class="fa fa-eye"></i>
                        </button>

                        {{-- Tombol Edit --}}
                        <button onclick="showEditEvaluasi('{{ $eval['raw_id'] }}', '{{ $eval['kelas'] }}', '{{ $eval['mapel'] }}', '{{ $eval['jenis'] }}', '{{ $eval['siswa'] }}', '{{ addslashes($eval['deskripsi']) }}', '{{ strtolower($eval['status']) }}', '{{ addslashes($eval['catatan_admin']) }}')"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#FFF8E1; color:#8B0000; border-color:#FFE082;" title="Edit Form">
                            <i class="fa fa-pencil"></i>
                        </button>

                        {{-- Tombol Hapus --}}
                        <button onclick="hapusEvaluasiAction('{{ $eval['raw_id'] }}', '{{ $eval['id'] }}')"
                                class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#ffebee; color:#c62828; border-color:#FFCDD2;" title="Hapus Form">
                            <i class="fa fa-trash"></i>
                        </button>

                        {{-- Aksi Cepat Setujui / Tolak --}}
                        @if ($eval['status'] === 'Menunggu')
                        <button onclick="ubahStatus('{{ $eval['raw_id'] }}', 'disetujui')"
                                class="btn-admin-gold" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;" title="Setujui Cepat">
                            <i class="fa fa-check"></i>
                        </button>
                        <button onclick="ubahStatus('{{ $eval['raw_id'] }}', 'ditolak')"
                                style="display:inline-flex; align-items:center; gap:2px; background:#ffebee; color:#c62828; border:none; border-radius:6px; padding:5px 9px; font-size:11px; font-weight:700; cursor:pointer;" title="Tolak Cepat">
                            <i class="fa fa-times"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(isset($daftarEvaluasi) && method_exists($daftarEvaluasi, 'links'))
        <div style="margin-top:20px;">
            {{ $daftarEvaluasi->links() }}
        </div>
    @endif
</div>

{{-- Hidden Form: Status Change --}}
<form id="formStatusEvaluasi" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="status" id="inputStatusEvaluasi">
    <input type="hidden" name="catatan_admin" id="inputCatatanEvaluasi">
</form>

{{-- Hidden Form: Delete Evaluasi --}}
<form id="formHapusEvaluasi" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Tambah Evaluasi Baru --}}
<div id="modalTambahEvaluasi" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:540px; margin:20px; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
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
                    @if(isset($daftarGuru) && count($daftarGuru) > 0)
                        @foreach($daftarGuru as $g)
                            <option value="{{ $g->id }}">{{ $g->name }} (NIP: {{ $g->nip ?? '-' }})</option>
                        @endforeach
                    @else
                        <option value="1">Aep Hidayat S.Pd.M.Kom.</option>
                        <option value="2">Siti Rahayu S.Pd.</option>
                        <option value="3">Dedi Supriatna M.Pd.</option>
                    @endif
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas *</label>
                    <select name="kelas" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Kelas VI-A">Kelas VI-A</option>
                        <option value="Kelas VI-B">Kelas VI-B</option>
                        <option value="Kelas V-A">Kelas V-A</option>
                        <option value="Kelas V-B">Kelas V-B</option>
                        <option value="Kelas IV-A">Kelas IV-A</option>
                        <option value="Kelas IV-B">Kelas IV-B</option>
                        <option value="Kelas III-A">Kelas III-A</option>
                        <option value="Kelas II-A">Kelas II-A</option>
                        <option value="Kelas I-A">Kelas I-A</option>
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Mata Pelajaran *</label>
                    <select name="mata_pelajaran" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Matematika">Matematika</option>
                        <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                        <option value="IPAS">IPAS</option>
                        <option value="Pendidikan Pancasila">Pendidikan Pancasila</option>
                        <option value="Pendidikan Agama">Pendidikan Agama</option>
                        <option value="SBdP">SBdP</option>
                        <option value="PJOK">PJOK</option>
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jenis Evaluasi *</label>
                    <select name="jenis_evaluasi" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Evaluasi Harian">Evaluasi Harian</option>
                        <option value="Evaluasi UTS">Evaluasi UTS</option>
                        <option value="Evaluasi UAS">Evaluasi UAS</option>
                        <option value="Evaluasi Projek P5">Evaluasi Projek P5</option>
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jumlah Siswa *</label>
                    <input type="number" name="jumlah_siswa" value="30" min="1" max="60" required class="form-control"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester *</label>
                <input type="text" name="semester" value="Ganjil 2026/2027" required class="form-control"
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Deskripsi / Materi Evaluasi</label>
                <textarea name="deskripsi" rows="3" class="form-control" placeholder="Contoh: Evaluasi capaian kompetensi dasar materi bangun ruang..."
                          style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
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
<div id="modalEditEvaluasi" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:540px; margin:20px; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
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

            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas</label>
                    <input type="text" name="kelas" id="editKelas" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Mata Pelajaran</label>
                    <input type="text" name="mata_pelajaran" id="editMapel" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jenis Evaluasi</label>
                    <select name="jenis_evaluasi" id="editJenis" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Evaluasi Harian">Evaluasi Harian</option>
                        <option value="Evaluasi UTS">Evaluasi UTS</option>
                        <option value="Evaluasi UAS">Evaluasi UAS</option>
                        <option value="Evaluasi Projek P5">Evaluasi Projek P5</option>
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jumlah Siswa</label>
                    <input type="number" name="jumlah_siswa" id="editSiswa" min="1" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Deskripsi / Catatan Materi</label>
                <textarea name="deskripsi" id="editDeskripsi" rows="2" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status Verifikasi</label>
                    <select name="status" id="editStatus" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="menunggu">Menunggu</option>
                        <option value="disetujui">Disetujui</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Catatan Admin</label>
                    <input type="text" name="catatan_admin" id="editCatatanAdmin" class="form-control" placeholder="Catatan untuk guru..." style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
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
<div id="modalEvaluasi" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:520px; margin:20px; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-clipboard" style="margin-right:8px;"></i>Detail Form Evaluasi
            </h4>
            <button onclick="document.getElementById('modalEvaluasi').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>
        <div id="modalEvaluasiBody" style="font-size:14px; color:#444; line-height:2;"></div>
        <div style="margin-top:20px; display:flex; gap:10px; justify-content:flex-end;" id="modalEvaluasiActions"></div>
    </div>
</div>

<script>
function showModalEvaluasi(rawId, idCode, guru, kelas, mapel, jenis, status, deskripsi, catatan) {
    var body = document.getElementById('modalEvaluasiBody');
    body.innerHTML =
        '<div style="display:grid; grid-template-columns:120px 1fr; gap:8px 12px;">' +
        '<span style="color:#888; font-weight:600;">ID Formulir</span><span style="font-weight:700; color:#CC0000;">' + idCode + '</span>' +
        '<span style="color:#888; font-weight:600;">Nama Guru</span><span style="font-weight:700;">' + guru + '</span>' +
        '<span style="color:#888; font-weight:600;">Kelas</span><span><span style="background:#FFF5F5; color:#CC0000; padding:2px 10px; border-radius:12px; font-weight:700; font-size:12px;">' + kelas + '</span></span>' +
        '<span style="color:#888; font-weight:600;">Mata Pelajaran</span><span>' + mapel + '</span>' +
        '<span style="color:#888; font-weight:600;">Jenis Evaluasi</span><span>' + jenis + '</span>' +
        '<span style="color:#888; font-weight:600;">Status</span><span>' + status + '</span>' +
        '<span style="color:#888; font-weight:600;">Deskripsi</span><span style="font-size:13px; color:#555;">' + (deskripsi || '—') + '</span>' +
        '<span style="color:#888; font-weight:600;">Catatan Admin</span><span style="font-size:13px; color:#555;">' + (catatan || '—') + '</span>' +
        '</div>';

    var actions = document.getElementById('modalEvaluasiActions');
    if (status === 'Menunggu') {
        actions.innerHTML =
            '<button onclick="ubahStatus(\'' + rawId + '\', \'disetujui\');" class="btn-admin-gold"><i class="fa fa-check"></i> Setujui</button>' +
            '<button onclick="ubahStatus(\'' + rawId + '\', \'ditolak\');" style="display:inline-flex; align-items:center; gap:6px; background:#ffebee; color:#c62828; border:none; border-radius:8px; padding:9px 18px; font-size:13px; font-weight:700; cursor:pointer;"><i class="fa fa-times"></i> Tolak</button>';
    } else {
        actions.innerHTML = '<button onclick="document.getElementById(\'modalEvaluasi\').style.display=\'none\';" class="btn-admin-secondary">Tutup</button>';
    }

    document.getElementById('modalEvaluasi').style.display = 'flex';
}

function showEditEvaluasi(rawId, kelas, mapel, jenis, siswa, deskripsi, status, catatan) {
    document.getElementById('formEditEvaluasiAction').action = '{{ url("admin/evaluasi") }}/' + rawId;
    document.getElementById('editKelas').value = kelas;
    document.getElementById('editMapel').value = mapel;
    document.getElementById('editJenis').value = jenis;
    document.getElementById('editSiswa').value = siswa;
    document.getElementById('editDeskripsi').value = deskripsi;
    document.getElementById('editStatus').value = status;
    document.getElementById('editCatatanAdmin').value = catatan;
    document.getElementById('modalEditEvaluasi').style.display = 'flex';
}

function ubahStatus(rawId, status) {
    var pesan = status === 'disetujui' ? 'Setujui form evaluasi ini?' : 'Tolak form evaluasi ini?';
    if (confirm(pesan)) {
        var form = document.getElementById('formStatusEvaluasi');
        form.action = '{{ url("admin/evaluasi") }}/' + rawId + '/status';
        document.getElementById('inputStatusEvaluasi').value = status;
        form.submit();
    }
}

function hapusEvaluasiAction(rawId, idCode) {
    if (confirm('Yakin ingin menghapus form evaluasi ' + idCode + '?')) {
        var form = document.getElementById('formHapusEvaluasi');
        form.action = '{{ url("admin/evaluasi") }}/' + rawId;
        form.submit();
    }
}
</script>
@endsection
