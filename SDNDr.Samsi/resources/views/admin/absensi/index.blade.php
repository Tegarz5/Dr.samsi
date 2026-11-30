@extends('layouts.Admin.app')

@section('title', 'Rekap Absensi')
@section('page-title', 'Rekap Absensi')

@section('content')
@php
    $itemsAbsensi = [];
    if (isset($rekapAbsensi) && count($rekapAbsensi) > 0) {
        foreach ($rekapAbsensi as $a) {
            $itemsAbsensi[] = [
                'nisn'   => is_array($a) ? ($a['siswa']->nisn ?? $a['nisn']) : ($a->siswa->nisn ?? '-'),
                'nama'   => is_array($a) ? ($a['siswa']->nama ?? $a['nama']) : ($a->siswa->nama ?? 'Siswa'),
                'kelas'  => is_array($a) ? ($a['siswa']->kelas ?? $a['kelas']) : ($a->siswa->kelas ?? '-'),
                'hadir'  => is_array($a) ? $a['hadir'] : $a->hadir,
                'izin'   => is_array($a) ? $a['izin'] : $a->izin,
                'sakit'  => is_array($a) ? $a['sakit'] : $a->sakit,
                'alpha'  => is_array($a) ? $a['alpha'] : $a->alpha,
                'persen' => is_array($a) ? $a['persen'] : $a->persen,
            ];
        }
    } else {
        $itemsAbsensi = [
            ['nisn'=>'0124891021','nama'=>'Ahmad Rizky Pratama', 'kelas'=>'VI-A','hadir'=>21,'izin'=>1,'sakit'=>0,'alpha'=>0,'persen'=>'96%'],
            ['nisn'=>'0124891022','nama'=>'Aisyah Putri Maharani','kelas'=>'VI-A','hadir'=>22,'izin'=>0,'sakit'=>0,'alpha'=>0,'persen'=>'100%'],
            ['nisn'=>'0124891023','nama'=>'Bagas Adi Nugroho',    'kelas'=>'VI-A','hadir'=>20,'izin'=>0,'sakit'=>2,'alpha'=>0,'persen'=>'91%'],
            ['nisn'=>'0124891024','nama'=>'Citra Lestari Dewi',   'kelas'=>'VI-A','hadir'=>21,'izin'=>1,'sakit'=>0,'alpha'=>0,'persen'=>'96%'],
            ['nisn'=>'0124891025','nama'=>'Dimas Fajar Ramadhan', 'kelas'=>'VI-A','hadir'=>18,'izin'=>2,'sakit'=>1,'alpha'=>1,'persen'=>'82%'],
            ['nisn'=>'0124891031','nama'=>'Fani Rahmawati',       'kelas'=>'V-B', 'hadir'=>22,'izin'=>0,'sakit'=>0,'alpha'=>0,'persen'=>'100%'],
            ['nisn'=>'0124891032','nama'=>'Gilang Ramadhan',      'kelas'=>'V-B', 'hadir'=>19,'izin'=>1,'sakit'=>2,'alpha'=>0,'persen'=>'86%'],
            ['nisn'=>'0124891033','nama'=>'Hana Safitri',         'kelas'=>'IV-A','hadir'=>22,'izin'=>0,'sakit'=>0,'alpha'=>0,'persen'=>'100%'],
        ];
    }

    $effHari = isset($totalHariEfektif) ? $totalHariEfektif : 22;
    $avgHadir = isset($rataHadir) ? round($rataHadir, 1) : 20.6;
    $sumAlpha = isset($totalAlpha) ? $totalAlpha : 1;
    $sumSakit = isset($totalSakit) ? $totalSakit : 5;
    $bulanAktif = $bulan ?? 'November 2026';

    $itemsRiwayat = [];
    if (isset($riwayatAbsensi) && count($riwayatAbsensi) > 0) {
        foreach ($riwayatAbsensi as $r) {
            $itemsRiwayat[] = [
                'raw_id'     => is_object($r) ? $r->id : 1,
                'nama'       => is_object($r) ? ($r->siswa->nama ?? 'Siswa') : ($r['nama'] ?? 'Siswa'),
                'kelas'      => is_object($r) ? $r->kelas : ($r['kelas'] ?? 'VI-A'),
                'tanggal'    => is_object($r) ? ($r->tanggal ? $r->tanggal->format('d M Y') : '-') : ($r['tanggal'] ?? '-'),
                'raw_date'   => is_object($r) ? ($r->tanggal ? $r->tanggal->format('Y-m-d') : '') : '',
                'status'     => is_object($r) ? ucfirst($r->status) : ($r['status'] ?? 'Hadir'),
                'keterangan' => is_object($r) ? ($r->keterangan ?? '-') : ($r['keterangan'] ?? '-'),
            ];
        }
    } else {
        $itemsRiwayat = [
            ['raw_id' => 1, 'nama' => 'Dimas Fajar Ramadhan', 'kelas' => 'Kelas VI-A', 'tanggal' => '17 Nov 2026', 'raw_date' => '2026-11-17', 'status' => 'Alpha', 'keterangan' => 'Tanpa kabar'],
            ['raw_id' => 2, 'nama' => 'Bagas Adi Nugroho',    'kelas' => 'Kelas VI-A', 'tanggal' => '16 Nov 2026', 'raw_date' => '2026-11-16', 'status' => 'Sakit', 'keterangan' => 'Demam flu (ada surat dokter)'],
            ['raw_id' => 3, 'nama' => 'Ahmad Rizky Pratama', 'kelas' => 'Kelas VI-A', 'tanggal' => '15 Nov 2026', 'raw_date' => '2026-11-15', 'status' => 'Izin',  'keterangan' => 'Keperluan keluarga'],
            ['raw_id' => 4, 'nama' => 'Gilang Ramadhan',      'kelas' => 'Kelas V-B',  'tanggal' => '14 Nov 2026', 'raw_date' => '2026-11-14', 'status' => 'Sakit', 'keterangan' => 'Sakit perut'],
        ];
    }
@endphp

{{-- Page Header --}}
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-calendar-check-o" style="color:#CC0000; margin-right:8px;"></i>Rekap &amp; Kelola Absensi</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &rsaquo; Rekap Absensi
        </div>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
        <button class="btn-admin-primary" onclick="document.getElementById('modalTambahAbsensi').style.display='flex';">
            <i class="fa fa-plus-circle"></i> Input Absensi Siswa
        </button>
        <button onclick="window.print()" class="btn-admin-secondary">
            <i class="fa fa-print"></i> Cetak Laporan
        </button>
        <button onclick="alert('Export Excel Rekap Absensi {{ $bulanAktif }} sedang diproses...')" class="btn-admin-gold">
            <i class="fa fa-download"></i> Export Excel
        </button>
    </div>
</div>

{{-- Statistik Ringkas --}}
<div class="row" style="margin-bottom:4px;">
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card">
            <div class="stat-card-label">Hari Efektif Bulan Ini</div>
            <div class="stat-card-value">{{ $effHari }}</div>
            <div class="stat-card-desc">{{ $bulanAktif }}</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card yellow">
            <div class="stat-card-label">Rata-Rata Kehadiran</div>
            <div class="stat-card-value">{{ $avgHadir }}</div>
            <div class="stat-card-desc">Hari per siswa</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#f57f17;">
            <div class="stat-card-label">Total Sakit (bulan ini)</div>
            <div class="stat-card-value" style="color:#f57f17;">{{ $sumSakit }}</div>
            <div class="stat-card-desc">Dari semua kelas</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#c62828;">
            <div class="stat-card-label">Total Alpha (Tanpa Ket.)</div>
            <div class="stat-card-value" style="color:#c62828;">{{ $sumAlpha }}</div>
            <div class="stat-card-desc">Perlu tindak lanjut</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="padding:18px 24px;">
    <form method="GET" action="{{ route('admin.absensi') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:130px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Kelas</label>
            <select name="kelas" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Kelas</option>
                <option value="Kelas VI-A" {{ request('kelas') == 'Kelas VI-A' ? 'selected' : '' }}>Kelas VI-A</option>
                <option value="Kelas V-B" {{ request('kelas') == 'Kelas V-B' ? 'selected' : '' }}>Kelas V-B</option>
                <option value="Kelas IV-A" {{ request('kelas') == 'Kelas IV-A' ? 'selected' : '' }}>Kelas IV-A</option>
            </select>
        </div>
        <div style="flex:1; min-width:130px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Bulan</label>
            <select name="bulan" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="November 2026" {{ request('bulan') == 'November 2026' || !request('bulan') ? 'selected' : '' }}>November 2026</option>
                <option value="Oktober 2026" {{ request('bulan') == 'Oktober 2026' ? 'selected' : '' }}>Oktober 2026</option>
                <option value="September 2026" {{ request('bulan') == 'September 2026' ? 'selected' : '' }}>September 2026</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Tampilkan
            </button>
        </div>
    </form>
</div>

{{-- Tabel Rekapitulasi Absensi --}}
<div class="admin-card">
    <h4 class="admin-card-title">
        <i class="fa fa-list"></i> Rekap Kehadiran Siswa — {{ $bulanAktif }}
        <span style="margin-left:auto; font-size:12px; color:#888; font-weight:500;">Total: {{ $effHari }} Hari Efektif</span>
    </h4>
    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NISN</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th style="text-align:center; color:#2e7d32;">Hadir</th>
                    <th style="text-align:center; color:#1565c0;">Izin</th>
                    <th style="text-align:center; color:#f57f17;">Sakit</th>
                    <th style="text-align:center; color:#c62828;">Alpha</th>
                    <th style="text-align:center;">% Hadir</th>
                    <th style="text-align:center;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($itemsAbsensi as $i => $absen)
                <tr>
                    <td style="color:#aaa; font-size:12px;">{{ $i + 1 }}</td>
                    <td style="font-size:12px; color:#888;">{{ $absen['nisn'] }}</td>
                    <td style="font-weight:700; color:#1a1a1a;">{{ $absen['nama'] }}</td>
                    <td>
                        <span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:12px; font-weight:700; font-size:11px;">
                            {{ $absen['kelas'] }}
                        </span>
                    </td>
                    <td style="text-align:center; font-weight:800; color:#2e7d32; font-size:15px;">{{ $absen['hadir'] }}</td>
                    <td style="text-align:center; font-weight:700; color:#1565c0;">{{ $absen['izin'] }}</td>
                    <td style="text-align:center; font-weight:700; color:#f57f17;">{{ $absen['sakit'] }}</td>
                    <td style="text-align:center; font-weight:800; color:#c62828;">{{ $absen['alpha'] }}</td>
                    <td style="text-align:center;">
                        @php $persen = intval($absen['persen']); @endphp
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="flex:1; background:#F0F0F0; border-radius:20px; height:8px; min-width:60px;">
                                <div style="width:{{ $persen }}%; background:{{ $persen >= 90 ? '#2e7d32' : ($persen >= 75 ? '#f57f17' : '#c62828') }}; height:8px; border-radius:20px;"></div>
                            </div>
                            <span style="font-size:12px; font-weight:700; color:{{ $persen >= 90 ? '#2e7d32' : ($persen >= 75 ? '#f57f17' : '#c62828') }}; white-space:nowrap;">
                                {{ $absen['persen'] }}
                            </span>
                        </div>
                    </td>
                    <td style="text-align:center;">
                        @if ($absen['alpha'] > 0)
                            <span style="font-size:11px; color:#c62828; font-weight:700; background:#ffebee; padding:3px 8px; border-radius:8px;">
                                <i class="fa fa-exclamation-triangle"></i> Panggil Ortu
                            </span>
                        @else
                            <span style="font-size:11px; color:#2e7d32; font-weight:600;">
                                <i class="fa fa-check-circle"></i> Baik
                            </span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Bagian CRUD: Riwayat Catatan Kehadiran Harian Siswa --}}
<div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5; flex-wrap:wrap; gap:10px;">
        <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
            <i class="fa fa-calendar-check-o"></i> Riwayat &amp; Pengelolaan Kehadiran Harian
        </h4>
        <button class="btn-admin-secondary" onclick="document.getElementById('modalTambahAbsensi').style.display='flex';" style="font-size:12px; padding:6px 12px;">
            <i class="fa fa-plus"></i> Catat Absensi Baru
        </button>
    </div>

    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($itemsRiwayat as $itemR)
                <tr>
                    <td style="font-weight:700; color:#1a1a1a;">{{ $itemR['nama'] }}</td>
                    <td>
                        <span style="background:#FFF5F5; color:#CC0000; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:700;">
                            {{ $itemR['kelas'] }}
                        </span>
                    </td>
                    <td style="font-size:12px; color:#666;">{{ $itemR['tanggal'] }}</td>
                    <td>
                        @php
                            $stClass = match(strtolower($itemR['status'])) {
                                'hadir' => 'background:#e8f5e9; color:#2e7d32;',
                                'izin'  => 'background:#e3f2fd; color:#1565c0;',
                                'sakit' => 'background:#fff8e1; color:#f57f17;',
                                'alpha' => 'background:#ffebee; color:#c62828;',
                                default => 'background:#f5f5f5; color:#333;',
                            };
                        @endphp
                        <span style="{{ $stClass }} padding:3px 10px; border-radius:12px; font-size:11px; font-weight:800;">
                            {{ $itemR['status'] }}
                        </span>
                    </td>
                    <td style="font-size:12px; color:#555;">{{ $itemR['keterangan'] }}</td>
                    <td style="text-align:center; white-space:nowrap;">
                        <button onclick="showEditAbsensi('{{ $itemR['raw_id'] }}', '{{ addslashes($itemR['nama']) }}', '{{ strtolower($itemR['status']) }}', '{{ addslashes($itemR['keterangan']) }}')"
                                class="btn-admin-secondary" style="padding:4px 8px; font-size:11px; border-radius:6px; margin-right:3px;" title="Ubah Status Absensi">
                            <i class="fa fa-pencil"></i> Ubah
                        </button>
                        <button onclick="hapusAbsensiAction('{{ $itemR['raw_id'] }}', '{{ addslashes($itemR['nama']) }}')"
                                class="btn-admin-secondary" style="padding:4px 8px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;" title="Hapus Catatan">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(isset($riwayatAbsensi) && method_exists($riwayatAbsensi, 'links'))
        <div style="margin-top:20px;">
            {{ $riwayatAbsensi->links() }}
        </div>
    @endif
</div>

{{-- Hidden Form: Delete Absensi --}}
<form id="formHapusAbsensi" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Tambah Catatan Absensi --}}
<div id="modalTambahAbsensi" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:520px; margin:20px; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-calendar-plus-o" style="margin-right:8px;"></i>Catat Absensi Siswa
            </h4>
            <button type="button" onclick="document.getElementById('modalTambahAbsensi').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form action="{{ route('admin.absensi.store') }}" method="POST">
            @csrf
            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Pilih Siswa *</label>
                <select name="siswa_id" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    <option value="">-- Pilih Siswa --</option>
                    @if(isset($daftarSiswa) && count($daftarSiswa) > 0)
                        @foreach($daftarSiswa as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} ({{ $s->kelas }})</option>
                        @endforeach
                    @else
                        <option value="1">Ahmad Rizky Pratama (Kelas VI-A)</option>
                        <option value="2">Aisyah Putri Maharani (Kelas VI-A)</option>
                        <option value="3">Bagas Adi Nugroho (Kelas VI-A)</option>
                        <option value="4">Citra Lestari Dewi (Kelas VI-A)</option>
                        <option value="5">Dimas Fajar Ramadhan (Kelas VI-A)</option>
                        <option value="6">Fani Rahmawati (Kelas V-B)</option>
                    @endif
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status Kehadiran *</label>
                    <select name="status" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="hadir">Hadir</option>
                        <option value="izin">Izin</option>
                        <option value="sakit">Sakit</option>
                        <option value="alpha">Alpha (Tanpa Ket.)</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Keterangan / Alasan</label>
                <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Sakit demam, izin acara keluarga, dll..." style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalTambahAbsensi').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Simpan Catatan Absensi
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Catatan Absensi --}}
<div id="modalEditAbsensi" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:480px; margin:20px; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-pencil-square" style="margin-right:8px;"></i>Ubah Status Absensi
            </h4>
            <button type="button" onclick="document.getElementById('modalEditAbsensi').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form id="formEditAbsensiAction" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nama Siswa</label>
                <input type="text" id="editNamaSiswaAbsen" readonly class="form-control" style="background:#F9F9F9; border-radius:8px; border:1px solid #EAEAEA; font-size:13px; font-weight:700;">
            </div>

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status Kehadiran *</label>
                <select name="status" id="editStatusAbsen" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    <option value="hadir">Hadir</option>
                    <option value="izin">Izin</option>
                    <option value="sakit">Sakit</option>
                    <option value="alpha">Alpha (Tanpa Ket.)</option>
                </select>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Keterangan</label>
                <input type="text" name="keterangan" id="editKeteranganAbsen" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
            </div>

            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <button type="button" onclick="document.getElementById('modalEditAbsensi').style.display='none';" class="btn-admin-secondary">Batal</button>
                <button type="submit" class="btn-admin-primary">
                    <i class="fa fa-save"></i> Perbarui Absensi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showEditAbsensi(rawId, namaSiswa, status, keterangan) {
    document.getElementById('formEditAbsensiAction').action = '{{ url("admin/absensi") }}/' + rawId;
    document.getElementById('editNamaSiswaAbsen').value = namaSiswa;
    document.getElementById('editStatusAbsen').value = status;
    document.getElementById('editKeteranganAbsen').value = keterangan === '-' ? '' : keterangan;
    document.getElementById('modalEditAbsensi').style.display = 'flex';
}

function hapusAbsensiAction(rawId, namaSiswa) {
    if (confirm('Yakin ingin menghapus catatan absensi untuk siswa "' + namaSiswa + '"?')) {
        var form = document.getElementById('formHapusAbsensi');
        form.action = '{{ url("admin/absensi") }}/' + rawId;
        form.submit();
    }
}
</script>
@endsection
