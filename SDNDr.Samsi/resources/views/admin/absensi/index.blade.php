@extends('layouts.Admin.app')

@section('title', 'Rekap Absensi')
@section('page-title', 'Rekap Absensi')

@section('content')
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
        <button type="button" class="btn-admin-primary" onclick="openTambahAbsensi('Hadir')">
            <i class="fa fa-plus-circle"></i> Input Absensi Siswa
        </button>
        <button type="button" onclick="window.print()" class="btn-admin-secondary">
            <i class="fa fa-print"></i> Cetak Laporan
        </button>
        <button type="button" onclick="adminAlert({ title: 'Export Excel', message: 'Export Excel Rekap Absensi {{ addslashes($bulanAktif) }} sedang diproses...' })" class="btn-admin-gold">
            <i class="fa fa-download"></i> Export Excel
        </button>
    </div>
</div>

{{-- Statistik Ringkas --}}
<div class="row" style="margin-bottom:4px;">
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card">
            <div class="stat-card-label">Hari Efektif</div>
            <div class="stat-card-value">{{ $totalHariEfektif }}</div>
            <div class="stat-card-desc">{{ $bulanAktif }}</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card yellow">
            <div class="stat-card-label">Rata-Rata Kehadiran</div>
            <div class="stat-card-value">{{ $rataHadir }}</div>
            <div class="stat-card-desc">Hari per siswa</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#f57f17;">
            <div class="stat-card-label">Total Sakit</div>
            <div class="stat-card-value" style="color:#f57f17;">{{ $totalSakit }}</div>
            <div class="stat-card-desc">{{ $bulanAktif }}</div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card" style="border-left-color:#c62828;">
            <div class="stat-card-label">Total Alpha (Tanpa Ket.)</div>
            <div class="stat-card-value" style="color:#c62828;">{{ $totalAlpha }}</div>
            <div class="stat-card-desc">Perlu tindak lanjut</div>
        </div>
    </div>
</div>

{{-- Filter --}}
<div class="admin-card" style="padding:18px 24px;">
    <form method="GET" action="{{ route('admin.absensi') }}" style="display:flex; gap:10px; align-items:flex-end; flex-wrap:wrap;">
        <div style="flex:1; min-width:160px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Kelas</label>
            <select name="kelas" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="">Semua Kelas</option>
                @foreach($daftarKelas as $k)
                    <option value="{{ $k }}" {{ $kelas === $k ? 'selected' : '' }}>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex:1; min-width:160px;">
            <label style="font-size:12px; font-weight:600; color:#666; display:block; margin-bottom:6px;">Bulan</label>
            <select name="bulan" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;">
                <option value="all" {{ $bulan === 'all' ? 'selected' : '' }}>Semua Bulan</option>
                @foreach($daftarBulan as $b)
                    <option value="{{ $b['value'] }}" {{ $bulan === $b['value'] ? 'selected' : '' }}>{{ $b['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div style="display:flex; gap:8px;">
            <button type="submit" class="btn-admin-primary" style="height:38px;">
                <i class="fa fa-search"></i> Tampilkan
            </button>
            @if(!empty($kelas) || $bulan === 'all')
                <a href="{{ route('admin.absensi') }}" class="btn-admin-secondary" style="height:38px; display:inline-flex; align-items:center;">
                    Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Tabel Rekapitulasi Absensi --}}
<div class="admin-card">
    <h4 class="admin-card-title">
        <i class="fa fa-list"></i> Rekap Kehadiran Siswa &mdash; {{ $bulanAktif }}
        <span style="margin-left:auto; font-size:12px; color:#888; font-weight:500;">Total: {{ $totalHariEfektif }} Hari Efektif</span>
    </h4>
    <div class="table-responsive">
        <table class="table admin-table" style="margin:0;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>NISN / Username</th>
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
                @forelse ($rekapAbsensi as $i => $absen)
                @php
                    $siswaRow    = $absen['siswa'];
                    $persen      = $absen['persen_angka'] ?? intval($absen['persen']);
                    $totalCatat  = $absen['total'] ?? ($absen['hadir'] + $absen['izin'] + $absen['sakit'] + $absen['alpha']);
                    $barColor    = $persen >= 75 ? '#2e7d32' : ($persen >= 50 ? '#f57f17' : '#c62828');
                @endphp
                <tr>
                    <td style="color:#aaa; font-size:12px;">{{ $i + 1 }}</td>
                    <td style="font-size:12px; color:#888;">{{ $siswaRow->nisn ?: ($siswaRow->username ?: '-') }}</td>
                    <td style="font-weight:700; color:#1a1a1a;">{{ $siswaRow->nama }}</td>
                    <td>
                        <span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:12px; font-weight:700; font-size:11px;">
                            {{ $siswaRow->kelas_jabatan ?: '-' }}
                        </span>
                    </td>
                    <td style="text-align:center; font-weight:800; color:#2e7d32; font-size:15px;">{{ $absen['hadir'] }}</td>
                    <td style="text-align:center; font-weight:700; color:#1565c0;">{{ $absen['izin'] }}</td>
                    <td style="text-align:center; font-weight:700; color:#f57f17;">{{ $absen['sakit'] }}</td>
                    <td style="text-align:center; font-weight:800; color:#c62828;">{{ $absen['alpha'] }}</td>
                    <td style="text-align:center;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="flex:1; background:#F0F0F0; border-radius:20px; height:8px; min-width:60px;">
                                <div style="width:{{ $persen }}%; background:{{ $barColor }}; height:8px; border-radius:20px;"></div>
                            </div>
                            <span style="font-size:12px; font-weight:700; color:{{ $barColor }}; white-space:nowrap;">
                                {{ $absen['persen'] }}
                            </span>
                        </div>
                    </td>
                    <td style="text-align:center;">
                        @if ($absen['alpha'] >= 3 || ($totalCatat > 0 && $persen <= 20))
                            <span style="font-size:11px; color:#c62828; font-weight:700; background:#ffebee; padding:3px 8px; border-radius:8px;">
                                <i class="fa fa-exclamation-triangle"></i> Panggil Ortu
                            </span>
                        @elseif ($totalCatat > 0 && $persen < 50)
                            <span style="font-size:11px; color:#e65100; font-weight:700; background:#fff3e0; padding:3px 8px; border-radius:8px;">
                                <i class="fa fa-exclamation-circle"></i> Peringatan
                            </span>
                        @elseif ($totalCatat === 0)
                            <span style="font-size:11px; color:#757575; font-weight:600; background:#f5f5f5; padding:3px 8px; border-radius:8px;">
                                Belum Ada Data
                            </span>
                        @else
                            <span style="font-size:11px; color:#2e7d32; font-weight:600;">
                                <i class="fa fa-check-circle"></i> Baik
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center; padding:32px 14px; color:#999;">
                        <i class="fa fa-users" style="font-size:26px; color:#ddd; display:block; margin-bottom:8px;"></i>
                        Belum ada data siswa aktif yang sesuai dengan filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Bagian CRUD: Riwayat & Pengelolaan Kehadiran Harian (Khusus Alpha) --}}
<div class="admin-card">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5; flex-wrap:wrap; gap:10px;">
        <h4 class="admin-card-title" style="margin:0; border:none; padding:0; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <i class="fa fa-calendar-check-o"></i> Riwayat &amp; Pengelolaan Kehadiran Harian
            <span style="background:#ffebee; color:#c62828; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700;">
                Hanya Alpha
            </span>
        </h4>
        <button type="button" class="btn-admin-secondary" onclick="openTambahAbsensi('Alpa')" style="font-size:12px; padding:6px 12px;">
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
                @forelse($riwayatAbsensi as $itemR)
                @php
                    $namaSiswaR  = $itemR->siswa->nama ?? 'Siswa';
                    $kelasSiswaR = $itemR->siswa->kelas_jabatan ?? '-';
                    $tglLabel    = $itemR->tanggal ? $itemR->tanggal->locale('id')->translatedFormat('d M Y') : '-';
                    $rawDate     = $itemR->tanggal ? $itemR->tanggal->format('Y-m-d') : '';
                @endphp
                <tr>
                    <td style="font-weight:700; color:#1a1a1a;">{{ $namaSiswaR }}</td>
                    <td>
                        <span style="background:#FFF5F5; color:#CC0000; padding:2px 8px; border-radius:10px; font-size:11px; font-weight:700;">
                            {{ $kelasSiswaR }}
                        </span>
                    </td>
                    <td style="font-size:12px; color:#666;">{{ $tglLabel }}</td>
                    <td>
                        <span style="background:#ffebee; color:#c62828; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:800;">
                            Alpha
                        </span>
                    </td>
                    <td style="font-size:12px; color:#555;">{{ $itemR->keterangan ?: '-' }}</td>
                    <td style="text-align:center; white-space:nowrap;">
                        <button type="button"
                                onclick="showEditAbsensi(this)"
                                data-id="{{ $itemR->id_absensi }}"
                                data-nama="{{ $namaSiswaR }}"
                                data-tanggal="{{ $rawDate }}"
                                data-status="{{ $itemR->status }}"
                                data-keterangan="{{ $itemR->keterangan ?? '' }}"
                                class="btn-admin-secondary" style="padding:4px 8px; font-size:11px; border-radius:6px; margin-right:3px;" title="Ubah Status Absensi">
                            <i class="fa fa-pencil"></i> Ubah
                        </button>
                        <button type="button"
                                onclick="hapusAbsensiAction(this)"
                                data-id="{{ $itemR->id_absensi }}"
                                data-nama="{{ $namaSiswaR }}"
                                data-tanggal="{{ $tglLabel }}"
                                class="btn-admin-secondary" style="padding:4px 8px; font-size:11px; border-radius:6px; background:#ffebee; color:#c62828; border-color:#FFCDD2;" title="Hapus Catatan">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:32px 14px; color:#999;">
                        <i class="fa fa-check-circle-o" style="font-size:26px; color:#ddd; display:block; margin-bottom:8px;"></i>
                        Belum ada catatan kehadiran berstatus Alpha di database.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($riwayatAbsensi instanceof \Illuminate\Pagination\AbstractPaginator && $riwayatAbsensi->hasPages())
        <div style="margin-top:20px;">
            {{ $riwayatAbsensi->links('pagination::bootstrap-4') }}
        </div>
    @endif
</div>

{{-- Hidden Form: Delete Absensi --}}
<form id="formHapusAbsensi" method="POST" style="display:none;">
    @csrf
    @method('DELETE')
</form>

{{-- Modal Tambah Catatan Absensi --}}
<div id="modalTambahAbsensi" onclick="if(event.target===this)this.style.display='none';" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; padding:16px;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:520px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; padding-bottom:14px; border-bottom:2px solid #FFE5E5;">
            <h4 style="margin:0; font-size:18px; font-weight:800; color:#CC0000;">
                <i class="fa fa-calendar-plus-o" style="margin-right:8px;"></i>Catat Absensi Siswa
            </h4>
            <button type="button" onclick="document.getElementById('modalTambahAbsensi').style.display='none';"
                    style="background:none; border:none; font-size:20px; color:#aaa; cursor:pointer;">&times;</button>
        </div>

        <form action="{{ route('admin.absensi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="filter_kelas" value="{{ $kelas }}">

            <div style="margin-bottom:14px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Pilih Siswa *</label>
                <select name="siswa_id" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                    <option value="">-- Pilih Siswa --</option>
                    @foreach($daftarSiswa as $s)
                        <option value="{{ $s->id_user }}" {{ old('siswa_id') == $s->id_user ? 'selected' : '' }}>
                            {{ $s->nama }} ({{ $s->kelas_jabatan ?: 'Tanpa Kelas' }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:160px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tanggal *</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1; min-width:160px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status Kehadiran *</label>
                    <select name="status" id="tambahStatusAbsen" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Alpa">Alpha (Tanpa Ket.)</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Keterangan / Alasan</label>
                <input type="text" name="keterangan" value="{{ old('keterangan') }}" maxlength="255" class="form-control" placeholder="Contoh: Tanpa kabar, sakit demam, izin acara keluarga..." style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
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
<div id="modalEditAbsensi" onclick="if(event.target===this)this.style.display='none';" style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,0.55);
    z-index:9999; align-items:center; justify-content:center; padding:16px;
">
    <div style="background:#FFFFFF; border-radius:16px; padding:32px; width:100%; max-width:480px; margin:auto; box-shadow:0 20px 60px rgba(0,0,0,0.25);">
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

            <div style="display:flex; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                <div style="flex:1; min-width:160px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Tanggal *</label>
                    <input type="date" name="tanggal" id="editTanggalAbsen" required class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                </div>
                <div style="flex:1; min-width:160px;">
                    <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Status Kehadiran *</label>
                    <select name="status" id="editStatusAbsen" class="form-control" required style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
                        <option value="Hadir">Hadir</option>
                        <option value="Izin">Izin</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Alpa">Alpha (Tanpa Ket.)</option>
                    </select>
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:12px; font-weight:700; color:#555; display:block; margin-bottom:6px;">Keterangan</label>
                <input type="text" name="keterangan" id="editKeteranganAbsen" maxlength="255" class="form-control" style="border-radius:8px; border:1px solid #EAEAEA; font-size:13px;">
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
function openTambahAbsensi(defaultStatus) {
    var statusSelect = document.getElementById('tambahStatusAbsen');
    if (statusSelect && defaultStatus) {
        statusSelect.value = defaultStatus;
    }
    document.getElementById('modalTambahAbsensi').style.display = 'flex';
}

function showEditAbsensi(btn) {
    var rawId      = btn.getAttribute('data-id');
    var namaSiswa  = btn.getAttribute('data-nama') || '';
    var tanggal    = btn.getAttribute('data-tanggal') || '';
    var status     = btn.getAttribute('data-status') || 'Alpa';
    var keterangan = btn.getAttribute('data-keterangan') || '';

    document.getElementById('formEditAbsensiAction').action = '{{ url("admin/absensi") }}/' + rawId;
    document.getElementById('editNamaSiswaAbsen').value = namaSiswa;
    document.getElementById('editTanggalAbsen').value = tanggal;
    document.getElementById('editStatusAbsen').value = status;
    document.getElementById('editKeteranganAbsen').value = keterangan;
    document.getElementById('modalEditAbsensi').style.display = 'flex';
}

function hapusAbsensiAction(btn) {
    var rawId     = btn.getAttribute('data-id');
    var namaSiswa = btn.getAttribute('data-nama') || '';
    var tanggal   = btn.getAttribute('data-tanggal') || '';

    adminConfirm({
        title: 'Hapus Catatan Absensi',
        message: 'Yakin ingin menghapus catatan absensi untuk siswa "' + namaSiswa + '" (' + tanggal + ')?',
        confirmText: 'Ya, Hapus',
        type: 'danger',
        onConfirm: function() {
            var form = document.getElementById('formHapusAbsensi');
            form.action = '{{ url("admin/absensi") }}/' + rawId;
            form.submit();
        }
    });
}
</script>
@endsection
