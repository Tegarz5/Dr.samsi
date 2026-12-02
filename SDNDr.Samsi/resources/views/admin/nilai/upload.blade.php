@extends('layouts.Admin.app')

@section('title', 'Upload Nilai dari Guru')
@section('page-title', 'Upload Nilai dari Guru')

@section('content')
@php
    $itemsUpload = [];
    if (isset($daftarUpload) && count($daftarUpload) > 0) {
        foreach ($daftarUpload as $u) {
            $itemsUpload[] = [
                'raw_id'   => is_object($u) ? $u->id : ($u['raw_id'] ?? 1),
                'id'       => is_object($u) ? 'UPL-' . str_pad($u->id, 3, '0', STR_PAD_LEFT) : $u['id'],
                'guru'     => is_object($u) ? ($u->guru->name ?? 'Guru') : $u['guru'],
                'nip'      => is_object($u) ? ($u->guru->nip ?? '-') : $u['nip'],
                'kelas'    => is_object($u) ? $u->kelas : $u['kelas'],
                'mapel'    => is_object($u) ? $u->mata_pelajaran : $u['mapel'],
                'semester' => is_object($u) ? $u->semester : $u['semester'],
                'catatan'  => is_object($u) ? ($u->catatan_guru ?? 'Tidak ada catatan') : $u['catatan'],
                'tanggal'  => is_object($u) ? ($u->created_at ? $u->created_at->format('d M Y, H:i') . ' WIB' : '-') : $u['tanggal'],
                'file'     => is_object($u) ? $u->nama_file : $u['file'],
                'ukuran'   => is_object($u) ? ($u->ukuran_file ?? 'File') : $u['ukuran'],
                'status'   => is_object($u) ? ucfirst($u->status) : $u['status'],
                'has_file' => is_object($u) && !empty($u->path_file),
            ];
        }
    } else {
        $itemsUpload = [
            [
                'raw_id'   => 1,
                'id'       => 'UPL-001',
                'guru'     => 'Aep Hidayat S.Pd.',
                'nip'      => '19860412 201001 1 008',
                'kelas'    => 'VI-A',
                'mapel'    => 'Matematika',
                'semester' => 'Ganjil 2026/2027',
                'catatan'  => 'Nilai UTS Matematika — 32 siswa. Mohon diverifikasi.',
                'tanggal'  => '17 Nov 2026, 09:14 WIB',
                'file'     => 'nilai-uts-matematika-vi-a.xlsx',
                'ukuran'   => '48 KB',
                'status'   => 'Menunggu',
                'has_file' => false,
            ],
            [
                'raw_id'   => 2,
                'id'       => 'UPL-002',
                'guru'     => 'Siti Rahayu S.Pd.',
                'nip'      => '19900215 201401 2 010',
                'kelas'    => 'V-B',
                'mapel'    => 'Bahasa Indonesia',
                'semester' => 'Ganjil 2026/2027',
                'catatan'  => 'Nilai tugas + harian Bahasa Indonesia periode Oktober–November.',
                'tanggal'  => '16 Nov 2026, 10:30 WIB',
                'file'     => 'nilai-bahasa-indonesia-v-b.xlsx',
                'ukuran'   => '36 KB',
                'status'   => 'Menunggu',
                'has_file' => false,
            ],
            [
                'raw_id'   => 3,
                'id'       => 'UPL-003',
                'guru'     => 'Dedi Supriatna M.Pd.',
                'nip'      => '19850603 201101 1 005',
                'kelas'    => 'IV-A',
                'mapel'    => 'IPAS',
                'semester' => 'Ganjil 2026/2027',
                'catatan'  => 'Nilai projek P5 terintegrasi IPAS. Sudah disertai rubrik penilaian.',
                'tanggal'  => '15 Nov 2026, 13:45 WIB',
                'file'     => 'nilai-projek-ipas-iv-a.xlsx',
                'ukuran'   => '55 KB',
                'status'   => 'Menunggu',
                'has_file' => false,
            ],
            [
                'raw_id'   => 4,
                'id'       => 'UPL-004',
                'guru'     => 'Rina Marlina S.Pd.',
                'nip'      => '19921001 201601 2 015',
                'kelas'    => 'III-B',
                'mapel'    => 'Pendidikan Agama',
                'semester' => 'Ganjil 2026/2027',
                'catatan'  => 'Nilai harian dan hafalan surat pendek kelas III-B.',
                'tanggal'  => '14 Nov 2026, 08:00 WIB',
                'file'     => 'nilai-agama-iii-b.xlsx',
                'ukuran'   => '30 KB',
                'status'   => 'Diterima',
                'has_file' => false,
            ],
            [
                'raw_id'   => 5,
                'id'       => 'UPL-005',
                'guru'     => 'Hendra Gunawan S.Pd.',
                'nip'      => '19880720 201301 1 009',
                'kelas'    => 'II-A',
                'mapel'    => 'SBdP',
                'semester' => 'Ganjil 2026/2027',
                'catatan'  => 'File dikembalikan — format tidak sesuai template rapor. Harap upload ulang.',
                'tanggal'  => '13 Nov 2026, 14:20 WIB',
                'file'     => 'nilai-sbdp-ii-a.xlsx',
                'ukuran'   => '22 KB',
                'status'   => 'Ditolak',
                'has_file' => false,
            ],
        ];
    }

    $cMenunggu = isset($totalMenunggu) && $totalMenunggu > 0 ? $totalMenunggu : collect($itemsUpload)->where('status','Menunggu')->count();
    $cDiterima = isset($totalDiterima) && $totalDiterima > 0 ? $totalDiterima : collect($itemsUpload)->where('status','Diterima')->count();
    $cDitolak  = isset($totalDitolak) && $totalDitolak > 0 ? $totalDitolak : collect($itemsUpload)->where('status','Ditolak')->count();
@endphp

{{-- Page Header --}}
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-upload" style="color:#CC0000; margin-right:8px;"></i>Upload Nilai dari Guru</h2>
        <div class="breadcrumb-trail">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            &rsaquo; <a href="{{ route('admin.nilai') }}">Pengelolaan Nilai</a>
            &rsaquo; Upload Nilai
        </div>
    </div>
    <a href="{{ route('admin.nilai') }}" class="btn-admin-secondary">
        <i class="fa fa-arrow-left"></i> Kembali ke Nilai
    </a>
</div>

{{-- Statistik --}}
<div class="row" style="margin-bottom:4px;">
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="stat-card" style="border-left-color:#f57f17;">
            <div class="stat-card-label">Menunggu Verifikasi</div>
            <div class="stat-card-value" style="color:#f57f17;">{{ $cMenunggu }}</div>
            <div class="stat-card-desc">Perlu ditindaklanjuti admin</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="stat-card" style="border-left-color:#2e7d32;">
            <div class="stat-card-label">Diterima</div>
            <div class="stat-card-value" style="color:#2e7d32;">{{ $cDiterima }}</div>
            <div class="stat-card-desc">Nilai sudah diverifikasi</div>
        </div>
    </div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="stat-card" style="border-left-color:#c62828;">
            <div class="stat-card-label">Ditolak / Dikembalikan</div>
            <div class="stat-card-value" style="color:#c62828;">{{ $cDitolak }}</div>
            <div class="stat-card-desc">Perlu revisi dari guru</div>
        </div>
    </div>
</div>

{{-- Filter Status --}}
<div class="admin-card" style="padding:16px 24px; margin-bottom:20px;">
    <form method="GET" action="{{ route('admin.nilai.upload') }}" style="display:flex; gap:12px; align-items:center;">
        <span style="font-size:13px; font-weight:700; color:#555;">Filter Status:</span>
        <select name="status" class="form-control" style="width:200px; border-radius:8px; border:1px solid #EAEAEA; font-size:13px; height:38px;" onchange="this.form.submit()">
            <option value="">Semua Status</option>
            <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
        </select>
    </form>
</div>

{{-- Daftar Upload --}}
@foreach ($itemsUpload as $upload)
<div class="admin-card" style="border-left:5px solid {{ $upload['status']==='Menunggu' ? '#f57f17' : ($upload['status']==='Diterima' ? '#2e7d32' : '#c62828') }}; padding:20px 24px;">
    <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px;">

        {{-- Info Utama --}}
        <div style="flex:1; min-width:250px;">
            <div style="display:flex; align-items:center; gap:10px; margin-bottom:10px; flex-wrap:wrap;">
                <span style="font-size:12px; font-weight:800; color:#CC0000; background:#FFF5F5; border-radius:20px; padding:3px 12px;">
                    {{ $upload['id'] }}
                </span>
                <span class="badge-status {{ strtolower($upload['status']) }}">{{ $upload['status'] }}</span>
                <span style="font-size:11px; color:#aaa;">{{ $upload['tanggal'] }}</span>
            </div>

            <div style="font-size:16px; font-weight:800; color:#1a1a1a; margin-bottom:4px;">
                {{ $upload['guru'] }}
            </div>
            <div style="font-size:12px; color:#888; margin-bottom:10px;">NIP: {{ $upload['nip'] }}</div>

            <div style="display:flex; gap:12px; flex-wrap:wrap; font-size:13px; color:#555; margin-bottom:10px;">
                <span><i class="fa fa-users" style="color:#CC0000; margin-right:4px;"></i><strong>Kelas:</strong> {{ $upload['kelas'] }}</span>
                <span><i class="fa fa-book" style="color:#CC0000; margin-right:4px;"></i><strong>Mapel:</strong> {{ $upload['mapel'] }}</span>
                <span><i class="fa fa-calendar" style="color:#CC0000; margin-right:4px;"></i>{{ $upload['semester'] }}</span>
            </div>

            {{-- Catatan dari Guru --}}
            <div style="background:#F9F9F9; border-radius:8px; padding:10px 14px; font-size:13px; color:#555; border-left:3px solid {{ $upload['status']==='Ditolak' ? '#c62828' : '#FFD700' }};">
                <i class="fa fa-comment" style="color:#888; margin-right:6px;"></i>
                <em>{{ $upload['catatan'] }}</em>
            </div>
        </div>

        {{-- Kolom Kanan: File + Aksi --}}
        <div style="min-width:220px; display:flex; flex-direction:column; gap:10px; align-items:flex-start;">

            {{-- Info File --}}
            <div style="background:#F4F6F9; border-radius:10px; padding:12px 16px; display:flex; align-items:center; gap:10px; width:100%;">
                <div style="width:40px; height:40px; background:#E8F5E9; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <i class="fa fa-file-excel-o" style="font-size:20px; color:#2e7d32;"></i>
                </div>
                <div style="min-width:0;">
                    <div style="font-size:12px; font-weight:700; color:#1a1a1a; word-break:break-all;">{{ $upload['file'] }}</div>
                    <div style="font-size:11px; color:#888;">{{ $upload['ukuran'] }}</div>
                </div>
            </div>

            {{-- Tombol Unduh & Hapus --}}
            <div style="display:flex; gap:6px; flex-wrap:wrap; width:100%;">
                @if($upload['has_file'])
                    <a href="{{ route('admin.nilai.upload.download', $upload['raw_id']) }}" class="btn-admin-secondary" style="font-size:12px; padding:7px 12px; flex:1; justify-content:center;">
                        <i class="fa fa-download"></i> Unduh File
                    </a>
                @else
                    <button type="button" onclick="adminAlert({ title: 'Berkas Tidak Tersedia', message: 'File tidak ditemukan: {{ addslashes($upload['file']) }}' })" class="btn-admin-secondary" style="font-size:12px; padding:7px 12px; flex:1; justify-content:center;">
                        <i class="fa fa-download"></i> Unduh File
                    </button>
                @endif

                <form action="{{ route('admin.nilai.upload.destroy', $upload['raw_id']) }}" method="POST" style="display:inline;" onsubmit="return adminConfirmForm(this, { title: 'Hapus Riwayat Upload', message: 'Apakah Anda yakin ingin menghapus riwayat upload nilai ini?', confirmText: 'Ya, Hapus', type: 'danger' });">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background:#FFF0F0; color:#c62828; border:1px solid #FFCDD2; border-radius:8px; padding:7px 10px; font-size:12px; cursor:pointer;" title="Hapus Pengajuan">
                        <i class="fa fa-trash"></i>
                    </button>
                </form>
            </div>

            @if ($upload['status'] === 'Menunggu')
            <div style="display:flex; gap:6px; width:100%;">
                <button type="button" onclick="prosesUploadAction('{{ $upload['raw_id'] }}', 'diterima')" class="btn-admin-gold" style="font-size:12px; padding:8px 12px; flex:1; justify-content:center;">
                    <i class="fa fa-check"></i> Terima
                </button>
                <button type="button" onclick="prosesUploadAction('{{ $upload['raw_id'] }}', 'ditolak')" style="display:inline-flex; align-items:center; justify-content:center; gap:6px; background:#ffebee; color:#c62828; border:none; border-radius:8px; padding:8px 12px; font-size:12px; font-weight:700; cursor:pointer; flex:1; font-family:'Poppins',sans-serif;">
                    <i class="fa fa-times"></i> Tolak
                </button>
            </div>
            @endif

        </div>
    </div>
</div>
@endforeach

@if(isset($daftarUpload) && method_exists($daftarUpload, 'links'))
    <div style="margin-top:20px;">
        {{ $daftarUpload->links() }}
    </div>
@endif

{{-- Hidden Form for Processing Upload --}}
<form id="formProsesUpload" method="POST" style="display:none;">
    @csrf
    <input type="hidden" name="status" id="inputStatusUpload">
    <input type="hidden" name="catatan_admin" id="inputCatatanUpload">
</form>

<script>
function prosesUploadAction(rawId, status) {
    var label = status === 'diterima' ? 'Menyetujui' : 'Menolak';
    adminConfirm({
        title: label + ' Upload Nilai',
        message: 'Apakah Anda yakin ingin ' + (status === 'diterima' ? 'menerima' : 'menolak') + ' pengajuan upload nilai ini?',
        confirmText: status === 'diterima' ? 'Ya, Terima' : 'Ya, Tolak',
        type: status === 'diterima' ? 'gold' : 'danger',
        onConfirm: function() {
            var form = document.getElementById('formProsesUpload');
            form.action = '{{ url("admin/nilai/upload") }}/' + rawId + '/proses';
            document.getElementById('inputStatusUpload').value = status;
            document.getElementById('inputCatatanUpload').value = '';
            form.submit();
        }
    });
}
</script>
@endsection
