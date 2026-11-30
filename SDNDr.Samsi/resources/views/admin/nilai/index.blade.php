@extends('layouts.Admin.app')

@section('title', 'Pengelolaan Nilai')
@section('page-title', 'Pengelolaan Nilai')

@section('content')
@php
    $itemsNilai = [];
    if (isset($dataNilai) && count($dataNilai) > 0) {
        foreach ($dataNilai as $n) {
            $itemsNilai[] = [
                'raw_id'   => is_object($n) ? $n->id : ($n['raw_id'] ?? 1),
                'nisn'     => is_object($n) ? ($n->siswa->nisn ?? '-') : $n['nisn'],
                'nama'     => is_object($n) ? ($n->siswa->nama ?? 'Siswa') : $n['nama'],
                'kelas'    => is_object($n) ? $n->kelas : $n['kelas'],
                'mapel'    => is_object($n) ? $n->mata_pelajaran : $n['mapel'],
                'tugas'    => is_object($n) ? $n->nilai_tugas : $n['tugas'],
                'uts'      => is_object($n) ? $n->nilai_uts : $n['uts'],
                'uas'      => is_object($n) ? $n->nilai_uas : $n['uas'],
                'predikat' => is_object($n) ? ($n->predikat ?? '-') : $n['predikat'],
                'status'   => is_object($n) ? ucfirst($n->status) : $n['status'],
            ];
        }
    } else {
        $itemsNilai = [
            ['raw_id'=>1, 'nisn'=>'0124891021','nama'=>'Ahmad Rizky Pratama',   'kelas'=>'VI-A','mapel'=>'Matematika',       'tugas'=>88,'uts'=>90,'uas'=>0,'predikat'=>'A','status'=>'Terverifikasi'],
            ['raw_id'=>2, 'nisn'=>'0124891022','nama'=>'Aisyah Putri Maharani', 'kelas'=>'VI-A','mapel'=>'Matematika',       'tugas'=>92,'uts'=>94,'uas'=>0,'predikat'=>'A','status'=>'Terverifikasi'],
            ['raw_id'=>3, 'nisn'=>'0124891023','nama'=>'Bagas Adi Nugroho',     'kelas'=>'VI-A','mapel'=>'Matematika',       'tugas'=>84,'uts'=>82,'uas'=>0,'predikat'=>'B','status'=>'Terverifikasi'],
            ['raw_id'=>4, 'nisn'=>'0124891024','nama'=>'Citra Lestari Dewi',    'kelas'=>'VI-A','mapel'=>'Matematika',       'tugas'=>89,'uts'=>87,'uas'=>0,'predikat'=>'A','status'=>'Menunggu'],
            ['raw_id'=>5, 'nisn'=>'0124891025','nama'=>'Dimas Fajar Ramadhan',  'kelas'=>'VI-A','mapel'=>'Matematika',       'tugas'=>80,'uts'=>85,'uas'=>0,'predikat'=>'B','status'=>'Menunggu'],
            ['raw_id'=>6, 'nisn'=>'0124891031','nama'=>'Fani Rahmawati',        'kelas'=>'V-B', 'mapel'=>'Bahasa Indonesia', 'tugas'=>91,'uts'=>89,'uas'=>0,'predikat'=>'A','status'=>'Terverifikasi'],
            ['raw_id'=>7, 'nisn'=>'0124891032','nama'=>'Gilang Ramadhan',       'kelas'=>'V-B', 'mapel'=>'Bahasa Indonesia', 'tugas'=>78,'uts'=>80,'uas'=>0,'predikat'=>'B','status'=>'Terverifikasi'],
            ['raw_id'=>8, 'nisn'=>'0124891033','nama'=>'Hana Safitri',          'kelas'=>'IV-A','mapel'=>'IPAS',             'tugas'=>95,'uts'=>93,'uas'=>0,'predikat'=>'A','status'=>'Menunggu'],
        ];
    }

    $cPending = isset($uploadPending) ? $uploadPending : 5;
@endphp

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
        <button class="btn-admin-primary" onclick="document.getElementById('modalTambahNilai').style.display='flex';">
            <i class="fa fa-plus-circle"></i> Input Nilai Baru
        </button>
        <a href="{{ route('admin.nilai.upload') }}" class="btn-admin-gold">
            <i class="fa fa-upload"></i> Upload dari Guru
            <span style="background:#CC0000; color:#FFD700; border-radius:20px; padding:1px 8px; font-size:11px; margin-left:4px;">{{ $cPending }}</span>
        </a>
    </div>
</div>

{{-- Alert --}}
<div class="admin-alert info">
    <i class="fa fa-info-circle" style="color:#FFD700; font-size:16px; margin-top:1px;"></i>
    <span>Terdapat <strong>{{ $cPending }} permintaan upload nilai</strong> dari guru yang menunggu verifikasi admin. Klik <strong>"Upload dari Guru"</strong> untuk memproses.</span>
</div>

{{-- Filter --}}
<div class="admin-card" style="padding:18px 24px;">
    <form method="GET" action="{{ route('admin.nilai') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:130px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Kelas</label>
            <select name="kelas" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Kelas</option>
                <option value="Kelas VI-A" {{ request('kelas') == 'Kelas VI-A' ? 'selected' : '' }}>Kelas VI-A</option>
                <option value="Kelas V-B" {{ request('kelas') == 'Kelas V-B' ? 'selected' : '' }}>Kelas V-B</option>
                <option value="Kelas IV-A" {{ request('kelas') == 'Kelas IV-A' ? 'selected' : '' }}>Kelas IV-A</option>
            </select>
        </div>
        <div style="flex:1; min-width:160px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Mata Pelajaran</label>
            <select name="mapel" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Mapel</option>
                <option value="Matematika" {{ request('mapel') == 'Matematika' ? 'selected' : '' }}>Matematika</option>
                <option value="Bahasa Indonesia" {{ request('mapel') == 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                <option value="IPAS" {{ request('mapel') == 'IPAS' ? 'selected' : '' }}>IPAS</option>
                <option value="SBdP" {{ request('mapel') == 'SBdP' ? 'selected' : '' }}>SBdP</option>
            </select>
        </div>
        <div style="flex:1; min-width:130px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Semester</label>
            <select name="semester" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Semester</option>
                <option value="Ganjil 2026/2027" {{ request('semester') == 'Ganjil 2026/2027' ? 'selected' : '' }}>Ganjil 2026/2027</option>
                <option value="Genap 2025/2026" {{ request('semester') == 'Genap 2025/2026' ? 'selected' : '' }}>Genap 2025/2026</option>
            </select>
        </div>
        <div style="flex:1; min-width:130px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Status</label>
            <select name="status" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Status</option>
                <option value="terverifikasi" {{ request('status') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            </select>
        </div>
        <div>
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Tampilkan
            </button>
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
            <button onclick="window.print()" class="btn-admin-secondary" style="font-size:12px; padding:6px 12px;">
                <i class="fa fa-print"></i> Cetak
            </button>
            <button onclick="alert('Export Excel Rekap Nilai sedang diproses...')" class="btn-admin-secondary" style="font-size:12px; padding:6px 12px;">
                <i class="fa fa-download"></i> Export
            </button>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NISN</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Mata Pelajaran</th>
                    <th style="text-align:center;">Tugas (30%)</th>
                    <th style="text-align:center;">UTS (30%)</th>
                    <th style="text-align:center;">UAS (40%)</th>
                    <th style="text-align:center;">Predikat</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($itemsNilai as $i => $nilai)
                <tr>
                    <td style="color:#aaa; font-size:12px;">{{ $i + 1 }}</td>
                    <td style="font-size:12px; color:#888;">{{ $nilai['nisn'] }}</td>
                    <td style="font-weight:700; color:#1a1a1a;">{{ $nilai['nama'] }}</td>
                    <td>
                        <span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:12px; font-weight:700; font-size:11px;">
                            {{ $nilai['kelas'] }}
                        </span>
                    </td>
                    <td style="font-size:13px;">{{ $nilai['mapel'] }}</td>
                    <td style="text-align:center; font-weight:700;">{{ $nilai['tugas'] }}</td>
                    <td style="text-align:center; font-weight:700; color:#CC0000;">{{ $nilai['uts'] }}</td>
                    <td style="text-align:center; color:#555; font-size:13px; font-weight:700;">{{ $nilai['uas'] > 0 ? $nilai['uas'] : '—' }}</td>
                    <td style="text-align:center;">
                        <span style="
                            background:{{ $nilai['predikat']==='A' ? '#e8f5e9' : '#fff8e1' }};
                            color:{{ $nilai['predikat']==='A' ? '#2e7d32' : '#f57f17' }};
                            padding:3px 12px; border-radius:12px; font-size:12px; font-weight:800;
                        ">{{ $nilai['predikat'] }}</span>
                    </td>
                    <td style="text-align:center;">
                        <span class="badge-status {{ strtolower($nilai['status']) === 'terverifikasi' ? 'diterima' : 'menunggu' }}">
                            {{ $nilai['status'] }}
                        </span>
                    </td>
                    <td style="text-align:center; white-space:nowrap;">
                        <a href="{{ route('admin.nilai.edit', $nilai['raw_id']) }}" class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; margin-right:3px;" title="Edit Nilai">
                            <i class="fa fa-pencil"></i> Edit
                        </a>
                        <button onclick="hapusNilaiAction('{{ $nilai['raw_id'] }}', '{{ addslashes($nilai['nama']) }}')" class="btn-admin-secondary" style="padding:5px 9px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;" title="Hapus Nilai">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if(isset($dataNilai) && method_exists($dataNilai, 'links'))
        <div style="margin-top:20px;">
            {{ $dataNilai->links() }}
        </div>
    @endif
</div>

{{-- Hidden Form: Delete Nilai --}}
<form id="formHapusNilai" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Input Nilai Siswa Baru --}}
<div id="modalTambahNilai" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:560px; margin:20px; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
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
                <select name="siswa_id" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    <option value="">-- Pilih Siswa --</option>
                    @if(isset($daftarSiswa) && count($daftarSiswa) > 0)
                        @foreach($daftarSiswa as $s)
                            <option value="{{ $s->id }}">{{ $s->nama }} (NISN: {{ $s->nisn }}) - {{ $s->kelas }}</option>
                        @endforeach
                    @else
                        <option value="1">Ahmad Rizky Pratama (0124891021) - Kelas VI-A</option>
                        <option value="2">Aisyah Putri Maharani (0124891022) - Kelas VI-A</option>
                        <option value="3">Bagas Adi Nugroho (0124891023) - Kelas VI-A</option>
                        <option value="4">Citra Lestari Dewi (0124891024) - Kelas VI-A</option>
                        <option value="5">Dimas Fajar Ramadhan (0124891025) - Kelas VI-A</option>
                        <option value="6">Fani Rahmawati (0124891031) - Kelas V-B</option>
                        <option value="7">Gilang Ramadhan (0124891032) - Kelas V-B</option>
                        <option value="8">Hana Safitri (0124891033) - Kelas IV-A</option>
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
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Semester / Tahun Ajaran *</label>
                    <input type="text" name="semester" value="Ganjil 2026/2027" required class="form-control"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Guru Pengampu</label>
                    <select name="guru_id" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        @if(isset($daftarGuru) && count($daftarGuru) > 0)
                            @foreach($daftarGuru as $g)
                                <option value="{{ $g->id }}">{{ $g->name }}</option>
                            @endforeach
                        @else
                            <option value="1">Aep Hidayat S.Pd.M.Kom.</option>
                            <option value="2">Siti Rahayu S.Pd.</option>
                        @endif
                    </select>
                </div>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px;">
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nilai Tugas (0-100) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_tugas" value="85" required class="form-control"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:14px; font-weight:700;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nilai UTS (0-100) *</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_uts" value="88" required class="form-control"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:14px; font-weight:700; color:#CC0000;">
                </div>
                <div style="flex:1;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Nilai UAS (0-100)</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai_uas" value="0" class="form-control"
                           style="border-radius:8px; border:1px solid #EAEAEA; font-size:14px; font-weight:700; color:#2e7d32;">
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Catatan Penilaian</label>
                <textarea name="catatan" rows="2" class="form-control" placeholder="Catatan perkembangan atau rekomendasi belajar..."
                          style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;"></textarea>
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

<script>
function hapusNilaiAction(rawId, namaSiswa) {
    if (confirm('Yakin ingin menghapus nilai untuk siswa "' + namaSiswa + '"?')) {
        var form = document.getElementById('formHapusNilai');
        form.action = '{{ url("admin/nilai") }}/' + rawId;
        form.submit();
    }
}
</script>
@endsection
