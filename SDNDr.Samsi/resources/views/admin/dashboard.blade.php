@extends('layouts.Admin.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
@php
    $totalSiswaVal    = isset($totalSiswa) && $totalSiswa > 0 ? $totalSiswa : 520;
    $totalGuruVal     = isset($totalGuru) && $totalGuru > 0 ? $totalGuru : 32;
    $totalRombelVal   = isset($totalRombel) && $totalRombel > 0 ? $totalRombel : 18;
    $uploadPendingVal = isset($uploadPending) ? $uploadPending : 5;
    $evalBaruVal      = isset($evalBaru) ? $evalBaru : 3;

    $statsKartu = [
        ['label' => 'Total Siswa Aktif',    'nilai' => $totalSiswaVal,    'sub' => $totalRombelVal . ' Rombongan Belajar',    'icon' => 'fa-users',      'warna' => 'red'],
        ['label' => 'Tenaga Pengajar',      'nilai' => $totalGuruVal,     'sub' => '28 PNS · 4 Honorer',                      'icon' => 'fa-id-badge',   'warna' => 'yellow'],
        ['label' => 'Upload Nilai Pending', 'nilai' => $uploadPendingVal, 'sub' => 'Menunggu verifikasi admin',                'icon' => 'fa-upload',     'warna' => 'red'],
        ['label' => 'Form Evaluasi Baru',   'nilai' => $evalBaruVal,      'sub' => 'Belum ditindaklanjuti',                    'icon' => 'fa-clipboard',  'warna' => 'yellow'],
    ];

    $itemsUpload = [];
    if (isset($uploadTerbaru) && count($uploadTerbaru) > 0) {
        foreach ($uploadTerbaru as $u) {
            $itemsUpload[] = [
                'guru'    => is_object($u) ? ($u->guru->name ?? 'Guru') : $u['guru'],
                'kelas'   => is_object($u) ? $u->kelas : $u['kelas'],
                'mapel'   => is_object($u) ? $u->mata_pelajaran : $u['mapel'],
                'tanggal' => is_object($u) ? ($u->created_at ? $u->created_at->format('d M Y') : '-') : $u['tanggal'],
                'status'  => is_object($u) ? ucfirst($u->status) : $u['status'],
            ];
        }
    } else {
        $itemsUpload = [
            ['guru' => 'Aep Hidayat S.Pd.',      'kelas' => 'VI-A', 'mapel' => 'Matematika',         'tanggal' => '17 Nov 2026', 'status' => 'Menunggu'],
            ['guru' => 'Siti Rahayu S.Pd.',      'kelas' => 'V-B',  'mapel' => 'Bahasa Indonesia',   'tanggal' => '16 Nov 2026', 'status' => 'Menunggu'],
            ['guru' => 'Dedi Supriatna M.Pd.',   'kelas' => 'IV-A', 'mapel' => 'IPAS',               'tanggal' => '15 Nov 2026', 'status' => 'Menunggu'],
            ['guru' => 'Rina Marlina S.Pd.',     'kelas' => 'III-B','mapel' => 'Pendidikan Agama',   'tanggal' => '14 Nov 2026', 'status' => 'Diterima'],
            ['guru' => 'Hendra Gunawan S.Pd.',   'kelas' => 'II-A', 'mapel' => 'SBdP',               'tanggal' => '13 Nov 2026', 'status' => 'Ditolak'],
        ];
    }

    $agendaAdmin = isset($agenda) && count($agenda) > 0 ? $agenda : [
        ['tgl' => '20 Nov 2026', 'judul' => 'Rapat Koordinasi Persiapan PAS Ganjil'],
        ['tgl' => '25 Nov 2026', 'judul' => 'Upacara Peringatan Hari Guru Nasional'],
        ['tgl' => '30 Nov 2026', 'judul' => 'Pengumpulan Berkas Evaluasi Semester'],
        ['tgl' => '15 Des 2026', 'judul' => 'Batas Akhir Input Nilai Rapor Kelas I–VI'],
        ['tgl' => '20 Des 2026', 'judul' => 'Pembagian Rapor Semester Ganjil'],
    ];
@endphp

{{-- Page Header --}}
<div class="page-header-bar">
    <div>
        <h2><i class="fa fa-tachometer" style="color:#CC0000; margin-right:8px;"></i>Dashboard Admin</h2>
        <div class="breadcrumb-trail">Selamat datang kembali &mdash; Sistem Informasi SDN Dr. Samsi</div>
    </div>
    <div style="font-size:13px; color:#888;">
        <i class="fa fa-clock-o" style="color:#CC0000; margin-right:4px;"></i>
        Semester Ganjil 2026/2027
    </div>
</div>

{{-- Alert Notifikasi --}}
<div class="admin-alert info">
    <i class="fa fa-bell" style="color:#FFD700; font-size:16px; margin-top:1px;"></i>
    <span>Terdapat <strong>5 permintaan upload nilai</strong> dari guru yang belum diverifikasi dan <strong>3 form evaluasi</strong> baru yang menunggu tindak lanjut.</span>
</div>

{{-- Kartu Statistik --}}
<div class="row">
    @foreach ($statsKartu as $stat)
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="stat-card {{ $stat['warna'] === 'yellow' ? 'yellow' : '' }}">
            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                <div>
                    <div class="stat-card-label">{{ $stat['label'] }}</div>
                    <div class="stat-card-value">{{ $stat['nilai'] }}</div>
                    <div class="stat-card-desc">{{ $stat['sub'] }}</div>
                </div>
                <div style="width:48px; height:48px; border-radius:12px; background:{{ $stat['warna'] === 'yellow' ? '#FFF8E1' : '#FFF5F5' }}; display:flex; align-items:center; justify-content:center;">
                    <i class="fa {{ $stat['icon'] }}" style="font-size:22px; color:{{ $stat['warna'] === 'yellow' ? '#8B0000' : '#CC0000' }};"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Konten Utama --}}
<div class="row">

    {{-- Kiri: Tabel Upload Nilai Pending --}}
    <div class="col-lg-8 col-md-7 col-sm-12 col-xs-12">
        <div class="admin-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
                <h4 class="admin-card-title" style="margin:0; border:none; padding:0;">
                    <i class="fa fa-upload"></i> Permintaan Upload Nilai dari Guru
                </h4>
                <a href="{{ route('admin.nilai.upload') }}" class="btn-admin-secondary" style="font-size:12px; padding:6px 12px;">
                    Lihat Semua <i class="fa fa-arrow-right"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table admin-table" style="margin:0;">
                    <thead>
                        <tr>
                            <th>Guru</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($itemsUpload as $item)
                        <tr>
                            <td style="font-weight:600; color:#1a1a1a;">{{ $item['guru'] }}</td>
                            <td><span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:12px; font-weight:700; font-size:12px;">{{ $item['kelas'] }}</span></td>
                            <td>{{ $item['mapel'] }}</td>
                            <td style="color:#888; font-size:12px;">{{ $item['tanggal'] }}</td>
                            <td>
                                <span class="badge-status {{ strtolower($item['status']) }}">{{ $item['status'] }}</span>
                            </td>
                            <td>
                                @if ($item['status'] === 'Menunggu')
                                    <a href="{{ route('admin.nilai.upload') }}" class="btn-admin-primary" style="padding:5px 12px; font-size:12px; border-radius:6px;">
                                        <i class="fa fa-check"></i> Review
                                    </a>
                                @else
                                    <span style="font-size:12px; color:#aaa;">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Shortcut Akses Cepat --}}
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-th-large"></i> Akses Cepat</h4>
            <div class="row">
                <div class="col-sm-3 col-xs-6" style="margin-bottom:12px;">
                    <a href="{{ route('admin.evaluasi') }}" style="display:block; text-align:center; padding:18px 10px; background:#FFF5F5; border-radius:12px; border:1px solid #FFE5E5; text-decoration:none; transition:all 0.2s;"
                       onmouseover="this.style.background='#FFE5E5';" onmouseout="this.style.background='#FFF5F5';">
                        <i class="fa fa-clipboard" style="font-size:24px; color:#CC0000; display:block; margin-bottom:8px;"></i>
                        <span style="font-size:12px; color:#333; font-weight:600;">Evaluasi</span>
                    </a>
                </div>
                <div class="col-sm-3 col-xs-6" style="margin-bottom:12px;">
                    <a href="{{ route('admin.nilai') }}" style="display:block; text-align:center; padding:18px 10px; background:#FFF8E1; border-radius:12px; border:1px solid #FFE082; text-decoration:none; transition:all 0.2s;"
                       onmouseover="this.style.background='#FFF3CD';" onmouseout="this.style.background='#FFF8E1';">
                        <i class="fa fa-graduation-cap" style="font-size:24px; color:#8B0000; display:block; margin-bottom:8px;"></i>
                        <span style="font-size:12px; color:#333; font-weight:600;">Nilai</span>
                    </a>
                </div>
                <div class="col-sm-3 col-xs-6" style="margin-bottom:12px;">
                    <a href="{{ route('admin.absensi') }}" style="display:block; text-align:center; padding:18px 10px; background:#E8F5E9; border-radius:12px; border:1px solid #C8E6C9; text-decoration:none; transition:all 0.2s;"
                       onmouseover="this.style.background='#DCEDC8';" onmouseout="this.style.background='#E8F5E9';">
                        <i class="fa fa-calendar-check-o" style="font-size:24px; color:#2e7d32; display:block; margin-bottom:8px;"></i>
                        <span style="font-size:12px; color:#333; font-weight:600;">Absensi</span>
                    </a>
                </div>
                <div class="col-sm-3 col-xs-6" style="margin-bottom:12px;">
                    <a href="{{ route('admin.arsip') }}" style="display:block; text-align:center; padding:18px 10px; background:#F3E5F5; border-radius:12px; border:1px solid #E1BEE7; text-decoration:none; transition:all 0.2s;"
                       onmouseover="this.style.background='#EDE7F6';" onmouseout="this.style.background='#F3E5F5';">
                        <i class="fa fa-archive" style="font-size:24px; color:#6a1b9a; display:block; margin-bottom:8px;"></i>
                        <span style="font-size:12px; color:#333; font-weight:600;">Arsip</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Kanan: Agenda Admin --}}
    <div class="col-lg-4 col-md-5 col-sm-12 col-xs-12">

        {{-- Info Admin --}}
        <div class="admin-card" style="text-align:center; padding:28px;">
            <div style="width:72px; height:72px; border-radius:50%; background:linear-gradient(135deg,#CC0000,#8B0000); margin:0 auto 14px; display:flex; align-items:center; justify-content:center;">
                <i class="fa fa-user-circle" style="font-size:36px; color:#FFFFFF;"></i>
            </div>
            <div style="font-size:17px; font-weight:800; color:#CC0000; margin-bottom:4px;">Administrator</div>
            <div style="font-size:12px; color:#888; margin-bottom:14px;">SDN Dr. Samsi</div>
            <div style="background:#FFF5F5; border-radius:10px; padding:12px; text-align:left; font-size:13px; color:#555;">
                <div style="margin-bottom:6px;"><i class="fa fa-shield" style="color:#CC0000; width:16px;"></i> <strong>Peran:</strong> Admin / Kepala Sekolah</div>
                <div style="margin-bottom:6px;"><i class="fa fa-calendar" style="color:#CC0000; width:16px;"></i> <strong>TA:</strong> 2026/2027</div>
                <div><i class="fa fa-circle" style="color:#2e7d32; width:16px; font-size:10px;"></i> <strong>Status:</strong> <span style="color:#2e7d32; font-weight:700;">Aktif</span></div>
            </div>
        </div>

        {{-- Agenda --}}
        <div class="admin-card">
            <h4 class="admin-card-title"><i class="fa fa-bell"></i> Agenda Mendatang</h4>
            <ul style="list-style:none; padding:0; margin:0;">
                @foreach ($agendaAdmin as $agenda)
                <li style="padding:10px 0; border-bottom:1px dashed #FFE5E5; display:flex; gap:10px;">
                    <div style="flex-shrink:0; width:36px; height:36px; border-radius:8px; background:#FFF5F5; display:flex; align-items:center; justify-content:center;">
                        <i class="fa fa-calendar" style="color:#CC0000; font-size:14px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px; color:#CC0000; font-weight:700; margin-bottom:2px;">{{ $agenda['tgl'] }}</div>
                        <div style="font-size:13px; color:#333; font-weight:500; line-height:1.3;">{{ $agenda['judul'] }}</div>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>

    </div>
</div>
@endsection
