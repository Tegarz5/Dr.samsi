@extends('layouts.Frontend.app')

@section('title')
    Dashboard Guru - SDN Dr. Samsi
@endsection

@section('content')
    @section('about')
    @php
        $userLogin = auth()->user();
        $profilGuru = [
            'nama' => $userLogin->nama ?? 'Guru SDN Dr. Samsi',
            'nip' => $userLogin->username ?? '-',
            'jabatan' => $userLogin->kelas_jabatan ?? 'Tenaga Pengajar',
            'status' => 'Aktif',
        ];
        $jadwalMengajar = $jadwalMengajar ?? [];
        $daftarSiswa = $daftarSiswa ?? [];
        $stats = $stats ?? ['total_siswa' => 0, 'total_jadwal' => 0, 'rata_nilai' => 0, 'total_materi' => 0];
    @endphp

    {{-- CSS KHUSUS NAVBAR DASHBOARD GURU PROFESIONAL --}}
    <style>
        /* PENTING: Menyembunyikan SEMUA header/footer bawaan website publik dengan paksa agar tidak bentrok dan ter-logout */
        header, nav.navbar, .main-header, .site-header, footer, .footer {
            display: none !important;
        }

        /* Desain Menu Admin (Berada di Bawah Banner Merah) */
        .admin-nav-container {
            background: #ffffff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
            width: 100%;
            border-bottom: 2px solid #EFEFEF;
        }

        .admin-nav-menu {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            overflow-x: auto;
            white-space: nowrap;
        }

        .admin-nav-menu li a {
            display: inline-flex;
            align-items: center;
            padding: 16px 24px;
            color: #555;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            border-bottom: 3px solid transparent;
            transition: 0.3s;
        }

        .admin-nav-menu li a i {
            margin-right: 8px;
            font-size: 16px;
            color: #999;
        }

        /* Efek Hover & Aktif */
        .admin-nav-menu li a:hover,
        .admin-nav-menu li a.active {
            color: #CC0000;
            border-bottom: 3px solid #CC0000;
            background: #FCF8F8;
            text-decoration: none;
        }
        
        .admin-nav-menu li a:hover i,
        .admin-nav-menu li a.active i {
            color: #CC0000;
        }

        /* Responsif untuk HP */
        @media (max-width: 768px) {
            .admin-nav-menu li a {
                padding: 14px 16px;
                font-size: 13px;
            }
        }
    </style>

    {{-- Header Banner Dashboard Guru --}}
    <div style="background:linear-gradient(135deg, #CC0000 0%, #8B0000 100%); padding:45px 0; position:relative; overflow:hidden;">
        <div style="position:absolute; top:-40px; right:-40px; width:220px; height:220px; background:rgba(255,255,255,0.05); border-radius:50%;"></div>
        <div class="container" style="position:relative; z-index:1;">
            <div class="row" style="display:flex; align-items:center; flex-wrap:wrap;">
                <div class="col-md-8 col-sm-12">
                    <div style="display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,0.15); border-radius:20px; padding:4px 14px; margin-bottom:10px;">
                        <i class="fa fa-id-badge" style="color:#FFD700;"></i>
                        <span style="color:#FFFFFF; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:1px;">Portal Tenaga Pendidik</span>
                    </div>
                    <h1 style="font-size:30px; font-weight:800; color:#FFFFFF; margin:0 0 6px;">
                        Selamat Datang, {{ $profilGuru['nama'] }}
                    </h1>
                    <p style="color:rgba(255,255,255,0.85); font-size:14px; margin:0;">
                        NIP: {{ $profilGuru['nip'] }} &nbsp;|&nbsp; {{ $profilGuru['jabatan'] }}
                    </p>
                </div>
                <div class="col-md-4 col-sm-12" style="text-align:right; margin-top:15px;">
                    <form action="{{ route('logout') }}" method="POST" style="display:inline-block;">
                        @csrf
                        <button type="submit" style="padding:9px 18px; background:rgba(255,255,255,0.15); color:#FFFFFF; border:1px solid rgba(255,255,255,0.4); border-radius:20px; font-weight:600; font-size:13px; cursor:pointer; transition:0.3s;">
                            <i class="fa fa-sign-out" style="margin-right:4px;"></i>Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Menu Navigasi SIAKAD Guru --}}
    <div class="admin-nav-container">
        <div class="container">
            <ul class="admin-nav-menu">
                <li>
                    <a href="{{ route('dashboard.guru') }}" class="active"><i class="fa fa-dashboard"></i> Dashboard</a>
                </li>
                <li>
                    <a href="{{ route('guru.jadwal') }}"><i class="fa fa-calendar"></i> Jadwal Mengajar</a>
                </li>
                <li>
                    <a href="{{ route('guru.absensi') }}"><i class="fa fa-check-square-o"></i> Presensi Siswa</a>
                </li>
                <li>
                    <a href="{{ route('guru.materi') }}"><i class="fa fa-book"></i> Materi & Tugas</a>
                </li>
                <li>
                    <a href="{{ route('guru.nilai') }}"><i class="fa fa-line-chart"></i> Input Nilai (E-Rapor)</a>
                </li>
            </ul>
        </div>
    </div>

    {{-- Konten Utama Dashboard Guru (Sama seperti sebelumnya) --}}
    <div style="padding:50px 0; background:#FFF5F5;">
        <div class="container">

            {{-- Kartu Statistik Ringkas --}}
            <div class="row" style="margin-bottom:30px;">
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div style="background:#FFFFFF; border-radius:14px; padding:22px; border-left:5px solid #CC0000; box-shadow:0 4px 15px rgba(0,0,0,0.06); margin-bottom:20px;">
                        <div style="font-size:12px; color:#888; text-transform:uppercase; font-weight:700;">Total Siswa</div>
                        <div style="font-size:28px; font-weight:800; color:#CC0000; margin:4px 0;">{{ $stats['total_siswa'] }} Siswa</div>
                        <div style="font-size:12px; color:#2e7d32;"><i class="fa fa-check-circle"></i> Terdaftar di DB</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div style="background:#FFFFFF; border-radius:14px; padding:22px; border-left:5px solid #FFD700; box-shadow:0 4px 15px rgba(0,0,0,0.06); margin-bottom:20px;">
                        <div style="font-size:12px; color:#888; text-transform:uppercase; font-weight:700;">Jadwal Mengajar</div>
                        <div style="font-size:28px; font-weight:800; color:#8B0000; margin:4px 0;">{{ $stats['total_jadwal'] }} Sesi</div>
                        <div style="font-size:12px; color:#666;"><i class="fa fa-calendar"></i> Jadwal Mingguan</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div style="background:#FFFFFF; border-radius:14px; padding:22px; border-left:5px solid #CC0000; box-shadow:0 4px 15px rgba(0,0,0,0.06); margin-bottom:20px;">
                        <div style="font-size:12px; color:#888; text-transform:uppercase; font-weight:700;">Rata-Rata Nilai</div>
                        <div style="font-size:28px; font-weight:800; color:#CC0000; margin:4px 0;">{{ $stats['rata_nilai'] }}</div>
                        <div style="font-size:12px; color:#2e7d32;"><i class="fa fa-line-chart"></i> Semester Ganjil</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div style="background:#FFFFFF; border-radius:14px; padding:22px; border-left:5px solid #FFD700; box-shadow:0 4px 15px rgba(0,0,0,0.06); margin-bottom:20px;">
                        <div style="font-size:12px; color:#888; text-transform:uppercase; font-weight:700;">Materi &amp; Tugas</div>
                        <div style="font-size:28px; font-weight:800; color:#8B0000; margin:4px 0;">{{ $stats['total_materi'] }} Item</div>
                        <div style="font-size:12px; color:#CC0000;"><i class="fa fa-book"></i> Tersimpan di DB</div>
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- Kolom Kiri: Jadwal Mengajar & Rekap Nilai Siswa --}}
                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">

                    {{-- Tabel Jadwal Mengajar Hari Ini --}}
                    <div style="background:#FFFFFF; border-radius:16px; padding:28px; box-shadow:0 4px 20px rgba(0,0,0,0.06); border-top:4px solid #CC0000; margin-bottom:28px;">
                        <h3 style="font-size:19px; font-weight:800; color:#CC0000; margin:0 0 18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5;">
                            <i class="fa fa-calendar-check-o" style="margin-right:8px;"></i>Jadwal Mengajar Hari Ini
                        </h3>
                        <div class="table-responsive">
                            <table class="table table-hover" style="margin-bottom:0;">
                                <thead style="background:#FFF5F5; color:#CC0000;">
                                    <tr>
                                        <th>Waktu (WIB)</th>
                                        <th>Kelas</th>
                                        <th>Mata Pelajaran / Materi</th>
                                        <th>Ruangan</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($jadwalMengajar as $jadwal)
                                        <tr>
                                            <td style="font-weight:700; color:#333;">{{ $jadwal['jam'] }}</td>
                                            <td><span style="background:#FFF5F5; color:#CC0000; padding:3px 10px; border-radius:12px; font-weight:700; font-size:12px;">{{ $jadwal['kelas'] }}</span></td>
                                            <td>{{ $jadwal['mapel'] }}</td>
                                            <td>{{ $jadwal['ruang'] }}</td>
                                            <td>
                                                @if ($jadwal['status'] === 'Selesai')
                                                    <span style="background:#e8f5e9; color:#2e7d32; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:700;">Selesai</span>
                                                @elseif ($jadwal['status'] === 'Berlangsung')
                                                    <span style="background:#CC0000; color:#FFFFFF; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:700;">Berlangsung</span>
                                                @else
                                                    <span style="background:#fff8e1; color:#f57f17; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:700;">Terjadwal</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Tabel Daftar Siswa & Rekap Nilai Kelas VI-A --}}
                    <div style="background:#FFFFFF; border-radius:16px; padding:28px; box-shadow:0 4px 20px rgba(0,0,0,0.06); border-top:4px solid #FFD700; margin-bottom:28px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #FFE5E5; flex-wrap:wrap;">
                            <h3 style="font-size:19px; font-weight:800; color:#8B0000; margin:0;">
                                <i class="fa fa-users" style="margin-right:8px; color:#CC0000;"></i>Rekap Kehadiran &amp; Nilai Siswa (Kelas VI-A)
                            </h3>
                            <span style="font-size:12px; background:#FFF5F5; color:#CC0000; padding:5px 12px; border-radius:15px; font-weight:700;">Semester Ganjil 2026/2027</span>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped" style="margin-bottom:0;">
                                <thead style="background:#CC0000; color:#FFFFFF;">
                                    <tr>
                                        <th>Username</th>
                                        <th>Nama Siswa</th>
                                        <th>Kelas</th>
                                        <th>Kehadiran</th>
                                        <th>Rata Nilai</th>
                                        <th>Predikat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($daftarSiswa as $siswa)
                                        <tr>
                                            <td style="font-weight:600;">{{ $siswa['nisn'] }}</td>
                                            <td style="font-weight:700; color:#212121;">{{ $siswa['nama'] }}</td>
                                            <td>{{ $siswa['kelas'] }}</td>
                                            <td><span style="color:#2e7d32; font-weight:700;">{{ $siswa['hadir'] }}</span></td>
                                            <td style="font-weight:700; color:#CC0000;">{{ $siswa['nilai'] }}</td>
                                            <td><span style="background:#FFF5F5; color:#CC0000; border:1px solid #FFD0D0; padding:3px 10px; border-radius:12px; font-size:11px; font-weight:700;">{{ $siswa['predikat'] }}</span></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="text-center text-muted">Belum ada data siswa.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

                {{-- Kolom Kanan: Profil Guru & Agenda Akademik --}}
                <div class="col-lg-4 col-md-4 col-sm-12 col-xs-12">

                    {{-- Card Profil Singkat Guru --}}
                    <div style="background:#FFFFFF; border-radius:16px; padding:28px; text-align:center; box-shadow:0 4px 20px rgba(0,0,0,0.06); border-top:4px solid #CC0000; margin-bottom:28px;">
                        <div style="width:96px; height:96px; border-radius:50%; overflow:hidden; border:4px solid #FFE5E5; margin:0 auto 14px;">
                            <img src="{{ asset('Assets/Frontend/img/user.png') }}" alt="Foto Guru" style="width:100%; height:100%; object-fit:cover;">
                        </div>
                        <h4 style="font-size:18px; font-weight:800; color:#CC0000; margin:0 0 4px;">{{ $profilGuru['nama'] }}</h4>
                        <p style="font-size:13px; color:#666; margin:0 0 14px;">{{ $profilGuru['jabatan'] }}</p>
                        <div style="background:#FFF5F5; border-radius:12px; padding:14px; text-align:left; font-size:13px; color:#444;">
                            <div style="margin-bottom:8px;"><strong>NIP:</strong> {{ $profilGuru['nip'] }}</div>
                            <div style="margin-bottom:8px;"><strong>Kurikulum:</strong> Merdeka Belajar</div>
                            <div><strong>Status:</strong> <span style="color:#2e7d32; font-weight:700;">{{ $profilGuru['status'] }}</span></div>
                        </div>
                    </div>

                    {{-- Pengumuman Internal Guru --}}
                    <div style="background:#FFFFFF; border-radius:16px; padding:28px; box-shadow:0 4px 20px rgba(0,0,0,0.06); border-top:4px solid #FFD700;">
                        <h4 style="font-size:17px; font-weight:800; color:#CC0000; margin:0 0 16px; padding-bottom:10px; border-bottom:1px solid #FFE5E5;">
                            <i class="fa fa-bell" style="margin-right:7px; color:#FFD700;"></i>Agenda &amp; Pengumuman
                        </h4>
                        <ul style="list-style:none; padding:0; margin:0;">
                            <li style="padding:10px 0; border-bottom:1px dashed #FFE5E5;">
                                <div style="font-size:12px; color:#CC0000; font-weight:700;">20 November 2026</div>
                                <div style="font-size:14px; font-weight:600; color:#333;">Rapat Koordinasi Persiapan PAS Ganjil</div>
                            </li>
                            <li style="padding:10px 0; border-bottom:1px dashed #FFE5E5;">
                                <div style="font-size:12px; color:#CC0000; font-weight:700;">25 November 2026</div>
                                <div style="font-size:14px; font-weight:600; color:#333;">Upacara Peringatan Hari Guru Nasional</div>
                            </li>
                            <li style="padding:10px 0;">
                                <div style="font-size:12px; color:#CC0000; font-weight:700;">15 Desember 2026</div>
                                <div style="font-size:14px; font-weight:600; color:#333;">Batas Akhir Input Nilai Rapor Kelas I–VI</div>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
    @endsection
@endsection