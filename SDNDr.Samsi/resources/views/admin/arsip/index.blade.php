@extends('layouts.Admin.app')

@section('title', 'Pengarsipan')
@section('page-title', 'Pengarsipan Dokumen')

@section('content')
@php
    $itemsArsip = [];
    if (isset($daftarArsip) && count($daftarArsip) > 0) {
        foreach ($daftarArsip as $a) {
            $itemsArsip[] = [
                'raw_id'       => is_object($a) ? $a->id : ($a['raw_id'] ?? 1),
                'id'           => is_object($a) ? 'ARS-' . str_pad($a->id, 3, '0', STR_PAD_LEFT) : $a['id'],
                'judul'        => is_object($a) ? $a->judul : $a['judul'],
                'jenis'        => is_object($a) ? $a->jenis : $a['jenis'],
                'kelas'        => is_object($a) ? ($a->kelas ?? 'Semua Kelas') : $a['kelas'],
                'semester'     => is_object($a) ? ($a->semester ?? '-') : $a['semester'],
                'tahun_ajaran' => is_object($a) ? ($a->tahun_ajaran ?? '2026/2027') : '2026/2027',
                'keterangan'   => is_object($a) ? ($a->keterangan ?? '') : '',
                'diarsip'      => is_object($a) ? ($a->created_at ? $a->created_at->format('d M Y') : '-') : $a['diarsip'],
                'diarsip_oleh' => is_object($a) ? ($a->pengarsip->name ?? 'Admin') : $a['diarsip_oleh'],
                'file'         => is_object($a) ? $a->nama_file : $a['file'],
                'ukuran'       => is_object($a) ? ($a->ukuran_file ?? '1 MB') : $a['ukuran'],
                'format'       => is_object($a) ? ($a->format_file ?? 'PDF') : $a['format'],
                'has_file'     => is_object($a) && !empty($a->path_file),
            ];
        }
    } else {
        $itemsArsip = [
            ['raw_id' => 1, 'id' => 'ARS-001', 'judul' => 'Rapor Semester Genap 2025/2026 — Kelas VI', 'jenis' => 'Rapor',   'kelas' => 'Kelas VI',    'semester' => 'Genap',   'tahun_ajaran' => '2025/2026', 'keterangan' => 'Arsip rapor kelulusan kelas 6', 'diarsip' => '25 Jun 2026', 'diarsip_oleh' => 'Admin', 'file' => 'rapor-genap-2526-kelas-vi.pdf',   'ukuran' => '2.4 MB',  'format' => 'PDF',  'has_file' => false],
            ['raw_id' => 2, 'id' => 'ARS-002', 'judul' => 'Rapor Semester Ganjil 2025/2026 — Kelas V',  'jenis' => 'Rapor',   'kelas' => 'Kelas V',     'semester' => 'Ganjil',  'tahun_ajaran' => '2025/2026', 'keterangan' => 'Arsip kenaikan kelas',           'diarsip' => '20 Des 2025', 'diarsip_oleh' => 'Admin', 'file' => 'rapor-ganjil-2526-kelas-v.pdf',   'ukuran' => '1.9 MB',  'format' => 'PDF',  'has_file' => false],
            ['raw_id' => 3, 'id' => 'ARS-003', 'judul' => 'Berkas PPDB TA 2026/2027 — Semua Kelas',      'jenis' => 'PPDB',    'kelas' => 'Semua Kelas', 'semester' => '—',       'tahun_ajaran' => '2026/2027', 'keterangan' => 'Rekap pendaftar baru',           'diarsip' => '15 Jul 2026', 'diarsip_oleh' => 'Admin', 'file' => 'berkas-ppdb-2627.zip',            'ukuran' => '15.2 MB', 'format' => 'ZIP',  'has_file' => false],
            ['raw_id' => 4, 'id' => 'ARS-004', 'judul' => 'Surat Keputusan Pembagian Tugas Guru 2026',  'jenis' => 'Surat',   'kelas' => '—',           'semester' => 'Ganjil',  'tahun_ajaran' => '2026/2027', 'keterangan' => 'SK Kepala Sekolah',              'diarsip' => '05 Agt 2026', 'diarsip_oleh' => 'Admin', 'file' => 'sk-pembagian-tugas-2627.pdf',     'ukuran' => '540 KB',  'format' => 'PDF',  'has_file' => false],
            ['raw_id' => 5, 'id' => 'ARS-005', 'judul' => 'Rekap Nilai UTS Ganjil 2026/2027',           'jenis' => 'Nilai',   'kelas' => 'Semua Kelas', 'semester' => 'Ganjil',  'tahun_ajaran' => '2026/2027', 'keterangan' => 'Rekap nilai tengah semester',    'diarsip' => '10 Nov 2026', 'diarsip_oleh' => 'Admin', 'file' => 'rekap-nilai-uts-ganjil-2627.xlsx', 'ukuran' => '890 KB',  'format' => 'XLSX', 'has_file' => false],
            ['raw_id' => 6, 'id' => 'ARS-006', 'judul' => 'Rekap Absensi Oktober 2026',                  'jenis' => 'Absensi', 'kelas' => 'Semua Kelas', 'semester' => 'Ganjil',  'tahun_ajaran' => '2026/2027', 'keterangan' => 'Rekap kehadiran bulan Oktober',  'diarsip' => '01 Nov 2026', 'diarsip_oleh' => 'Admin', 'file' => 'absensi-oktober-2026.xlsx',          'ukuran' => '350 KB',  'format' => 'XLSX', 'has_file' => false],
        ];
    }

    $jenisWarna = [
        'Rapor'   => ['bg' => '#e8f5e9', 'txt' => '#2e7d32'],
        'PPDB'    => ['bg' => '#E3F2FD', 'txt' => '#1565c0'],
        'Surat'   => ['bg' => '#F3E5F5', 'txt' => '#6a1b9a'],
        'Nilai'   => ['bg' => '#FFF5F5', 'txt' => '#CC0000'],
        'Absensi' => ['bg' => '#fff8e1', 'txt' => '#f57f17'],
        'Lainnya' => ['bg' => '#F5F5F5', 'txt' => '#666666'],
    ];

    $formatIkon = [
        'PDF'  => ['ikon' => 'fa-file-pdf-o',    'warna' => '#c62828'],
        'XLSX' => ['ikon' => 'fa-file-excel-o',  'warna' => '#2e7d32'],
        'XLS'  => ['ikon' => 'fa-file-excel-o',  'warna' => '#2e7d32'],
        'ZIP'  => ['ikon' => 'fa-file-archive-o','warna' => '#6a1b9a'],
        'DOCX' => ['ikon' => 'fa-file-word-o',   'warna' => '#1565c0'],
        'DOC'  => ['ikon' => 'fa-file-word-o',   'warna' => '#1565c0'],
    ];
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
    <button class="btn-admin-primary" onclick="document.getElementById('modalTambahArsip').style.display='flex';">
        <i class="fa fa-plus-circle"></i> Tambah Arsip Baru
    </button>
</div>

{{-- Statistik Ringkas --}}
<div class="row" style="margin-bottom:4px;">
    @php
        $jenisStats = ['Rapor','PPDB','Surat','Nilai','Absensi'];
    @endphp
    @foreach ($jenisStats as $js)
    <div class="col-md-{{ floor(12/count($jenisStats)) }} col-sm-4 col-xs-6" style="margin-bottom:16px;">
        <div style="background:#FFFFFF; border-radius:12px; padding:16px; text-align:center; box-shadow:0 2px 10px rgba(0,0,0,0.05); border-top:4px solid {{ $jenisWarna[$js]['txt'] }};">
            <div style="font-size:22px; font-weight:800; color:{{ $jenisWarna[$js]['txt'] }};">
                {{ isset($statJenis[$js]) && $statJenis[$js] > 0 ? $statJenis[$js] : collect($itemsArsip)->where('jenis',$js)->count() }}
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
                <option value="Rapor" {{ request('jenis') == 'Rapor' ? 'selected' : '' }}>Rapor</option>
                <option value="PPDB" {{ request('jenis') == 'PPDB' ? 'selected' : '' }}>PPDB</option>
                <option value="Surat" {{ request('jenis') == 'Surat' ? 'selected' : '' }}>Surat</option>
                <option value="Nilai" {{ request('jenis') == 'Nilai' ? 'selected' : '' }}>Nilai</option>
                <option value="Absensi" {{ request('jenis') == 'Absensi' ? 'selected' : '' }}>Absensi</option>
            </select>
        </div>
        <div style="flex:1; min-width:160px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Tahun Ajaran</label>
            <select name="tahun" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Tahun</option>
                <option value="2026/2027" {{ request('tahun') == '2026/2027' ? 'selected' : '' }}>2026/2027</option>
                <option value="2025/2026" {{ request('tahun') == '2025/2026' ? 'selected' : '' }}>2025/2026</option>
            </select>
        </div>
        <div style="flex:2; min-width:200px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Cari Dokumen</label>
            <div style="position:relative;">
                <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Ketik nama dokumen..."
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px; padding-left:36px;">
                <i class="fa fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#aaa; font-size:13px;"></i>
            </div>
        </div>
        <div>
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Cari
            </button>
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
                @foreach ($itemsArsip as $arsip)
                <tr>
                    <td style="font-weight:700; color:#CC0000; font-size:12px;">{{ $arsip['id'] }}</td>
                    <td>
                        <div style="font-weight:600; color:#1a1a1a; font-size:13px; max-width:220px;">{{ $arsip['judul'] }}</div>
                        <div style="font-size:11px; color:#aaa; margin-top:2px;">
                            <i class="fa fa-user" style="margin-right:3px;"></i>{{ $arsip['diarsip_oleh'] }}
                        </div>
                    </td>
                    <td>
                        <span style="
                            background:{{ $jenisWarna[$arsip['jenis']]['bg'] ?? '#f5f5f5' }};
                            color:{{ $jenisWarna[$arsip['jenis']]['txt'] ?? '#333' }};
                            padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700;
                        ">{{ $arsip['jenis'] }}</span>
                    </td>
                    <td style="font-size:12px; color:#555;">{{ $arsip['kelas'] }}</td>
                    <td style="font-size:12px; color:#555;">{{ $arsip['semester'] }} ({{ $arsip['tahun_ajaran'] }})</td>
                    <td>
                        <div style="display:flex; align-items:center; gap:6px;">
                            <i class="fa {{ $formatIkon[$arsip['format']]['ikon'] ?? 'fa-file-o' }}"
                               style="color:{{ $formatIkon[$arsip['format']]['warna'] ?? '#888' }}; font-size:16px;"></i>
                            <span style="font-size:12px; font-weight:600;">{{ $arsip['format'] }}</span>
                        </div>
                    </td>
                    <td style="font-size:12px; color:#888;">{{ $arsip['ukuran'] }}</td>
                    <td style="font-size:12px; color:#888;">{{ $arsip['diarsip'] }}</td>
                    <td style="text-align:center; white-space:nowrap;">
                        {{-- Unduh --}}
                        @if($arsip['has_file'])
                            <a href="{{ route('admin.arsip.download', $arsip['raw_id']) }}" class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#E3F2FD; color:#1565c0; border-color:#BBDEFB;" title="Unduh File">
                                <i class="fa fa-download"></i>
                            </a>
                        @else
                            <button type="button" onclick="alert('File demo: {{ $arsip['file'] }}')" class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#E3F2FD; color:#1565c0; border-color:#BBDEFB;" title="Unduh File">
                                <i class="fa fa-download"></i>
                            </button>
                        @endif

                        {{-- Edit Metadata --}}
                        <button type="button" onclick="showEditArsip('{{ $arsip['raw_id'] }}', '{{ addslashes($arsip['judul']) }}', '{{ $arsip['jenis'] }}', '{{ $arsip['kelas'] }}', '{{ $arsip['semester'] }}', '{{ $arsip['tahun_ajaran'] }}', '{{ addslashes($arsip['keterangan']) }}')" class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px; background:#FFF8E1; color:#8B0000; border-color:#FFE082;" title="Edit Informasi">
                            <i class="fa fa-pencil"></i>
                        </button>

                        {{-- Hapus --}}
                        <button type="button" onclick="hapusArsipAction('{{ $arsip['raw_id'] }}', '{{ addslashes($arsip['judul']) }}')" class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;" title="Hapus Dokumen">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(isset($daftarArsip) && method_exists($daftarArsip, 'links'))
        <div style="margin-top:20px;">
            {{ $daftarArsip->links() }}
        </div>
    @endif
</div>

{{-- Hidden Form: Delete Archive --}}
<form id="formHapusArsip" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Tambah Arsip Baru --}}
<div id="modalTambahArsip" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:540px; margin:20px; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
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
                <input type="text" name="judul" required class="form-control" placeholder="Contoh: Rapor Semester Ganjil 2026/2027 Kelas VI"
                       style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
            </div>
            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jenis Arsip *</label>
                    <select name="jenis" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="">-- Pilih Jenis --</option>
                        <option value="Rapor">Rapor</option>
                        <option value="PPDB">PPDB</option>
                        <option value="Surat">Surat</option>
                        <option value="Nilai">Nilai</option>
                        <option value="Absensi">Absensi</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas / Sasaran</label>
                    <select name="kelas" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Semua Kelas">Semua Kelas</option>
                        <option value="Kelas I">Kelas I</option>
                        <option value="Kelas II">Kelas II</option>
                        <option value="Kelas III">Kelas III</option>
                        <option value="Kelas IV">Kelas IV</option>
                        <option value="Kelas V">Kelas V</option>
                        <option value="Kelas VI">Kelas VI</option>
                    </select>
                </div>
            </div>
            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester</label>
                    <input type="text" name="semester" value="Ganjil" class="form-control" placeholder="Contoh: Ganjil"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" value="2026/2027" class="form-control" placeholder="Contoh: 2026/2027"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>
            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Upload Dokumen *</label>
                <input type="file" name="file" id="fileArsipInput" required accept=".pdf,.xlsx,.xls,.doc,.docx,.zip"
                       class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; padding:6px 12px;">
                <small style="color:#888; font-size:11px;">Format didukung: PDF, XLSX, DOC, ZIP (Maks. 20 MB)</small>
            </div>
            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Keterangan Tambahan</label>
                <textarea name="keterangan" rows="2" class="form-control" placeholder="Keterangan singkat mengenai arsip..."
                          style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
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
<div id="modalEditArsip" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:540px; margin:20px; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square" style="margin-right:8px;"></i>Edit Informasi Dokumen Arsip
            </h4>
            <button type="button" onclick="document.getElementById('modalEditArsip').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditArsipAction" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Judul Dokumen *</label>
                <input type="text" name="judul" id="editJudulArsip" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Jenis Arsip *</label>
                    <select name="jenis" id="editJenisArsip" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Rapor">Rapor</option>
                        <option value="PPDB">PPDB</option>
                        <option value="Surat">Surat</option>
                        <option value="Nilai">Nilai</option>
                        <option value="Absensi">Absensi</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Kelas / Sasaran</label>
                    <input type="text" name="kelas" id="editKelasArsip" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester</label>
                    <input type="text" name="semester" id="editSemesterArsip" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" id="editTahunArsip" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Keterangan</label>
                <textarea name="keterangan" id="editKeteranganArsip" rows="2" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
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
function showEditArsip(rawId, judul, jenis, kelas, semester, tahun, keterangan) {
    document.getElementById('formEditArsipAction').action = '{{ url("admin/arsip") }}/' + rawId;
    document.getElementById('editJudulArsip').value = judul;
    document.getElementById('editJenisArsip').value = jenis;
    document.getElementById('editKelasArsip').value = kelas;
    document.getElementById('editSemesterArsip').value = semester === '—' ? '' : semester;
    document.getElementById('editTahunArsip').value = tahun;
    document.getElementById('editKeteranganArsip').value = keterangan;
    document.getElementById('modalEditArsip').style.display = 'flex';
}

function hapusArsipAction(rawId, judul) {
    if (confirm('Yakin ingin menghapus arsip: "' + judul + '"?')) {
        var form = document.getElementById('formHapusArsip');
        form.action = '{{ url("admin/arsip") }}/' + rawId;
        form.submit();
    }
}
</script>
@endsection
