<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Nilai - Dashboard Guru</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body { background-color: #F8F9FA; margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .dashboard-container { display: flex; min-height: 100vh; }

        /* --- SIDEBAR KIRI --- */
        .sidebar { width: 250px; background: #b30000; color: #fff; display: flex; flex-direction: column; position: sticky; top: 0; height: 100vh; }
        .sidebar-header { padding: 20px; display: flex; align-items: center; gap: 12px; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .sidebar-header .logo-icon { width: 32px; height: 32px; background: #FFD700; border-radius: 50%; display: flex; justify-content: center; align-items: center; }
        .sidebar-header h4 { margin: 0; font-size: 14px; font-weight: bold; line-height: 1.3; }
        .sidebar-header h4 span { font-size: 10px; font-weight: normal; color: rgba(255,255,255,0.8); }

        .menu-label { padding: 20px 20px 5px; font-size: 10px; color: rgba(255,255,255,0.6); text-transform: uppercase; letter-spacing: 1px; font-weight: bold; }
        .sidebar-menu { list-style: none; padding: 0 10px; margin: 0; }
        .sidebar-menu li a { display: flex; align-items: center; gap: 12px; padding: 12px 15px; color: rgba(255,255,255,0.8); text-decoration: none; border-radius: 8px; font-size: 13px; margin-bottom: 4px; transition: 0.2s; }
        .sidebar-menu li a:hover { background: rgba(255,255,255,0.1); color: #fff; }
        .sidebar-menu li a.active { background: #FFD700; color: #b30000; font-weight: bold; }
        .sidebar-menu li a i { font-size: 16px; width: 20px; text-align: center; }

        .sidebar-footer { margin-top: auto; padding: 20px; }
        .sidebar-footer button { background: none; border: none; color: rgba(255,255,255,0.8); display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13px; width: 100%; padding: 10px; transition: 0.2s; }
        .sidebar-footer button:hover { color: #fff; }

        /* --- KONTEN UTAMA KANAN --- */
        .main-content { flex: 1; display: flex; flex-direction: column; overflow-x: hidden; }
        .topbar { background: #fff; padding: 0 30px; height: 70px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.03); position: sticky; top: 0; z-index: 10; }
        .topbar h2 { margin: 0; font-size: 18px; font-weight: bold; color: #333; }
        .topbar-right { display: flex; align-items: center; gap: 25px; font-size: 13px; color: #666; }
        .topbar-right .date { display: flex; align-items: center; gap: 6px; color: #d32f2f; font-weight: 500; }
        .user-profile { display: flex; align-items: center; gap: 10px; }
        .user-avatar { width: 32px; height: 32px; background: #d32f2f; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold; }
        .user-info { line-height: 1.2; text-align: right; }
        .user-info strong { display: block; color: #d32f2f; font-size: 13px; }
        .user-info span { font-size: 11px; color: #999; }
        .btn-keluar-top { background: none; border: none; color: #666; display: flex; align-items: center; gap: 6px; cursor: pointer; font-size: 12px; padding-left: 20px; border-left: 1px solid #eee; }

        /* --- AREA DALAM --- */
        .content-area { padding: 30px; }
        .welcome-text { color: #888; font-size: 13px; margin-top: -5px; margin-bottom: 20px; }

        .alert-success { background: #E8F5E9; border-left: 4px solid #2E7D32; padding: 14px 20px; border-radius: 6px; color: #2E7D32; font-size: 13px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }

        /* Kartu Ringkasan */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border-left: 4px solid #b30000; display: flex; justify-content: space-between; align-items: center; }
        .stat-card.green { border-left-color: #2E7D32; }
        .stat-card.orange { border-left-color: #E65100; }
        .stat-card span { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-card h3 { margin: 6px 0 0; font-size: 26px; color: #333; font-weight: 800; }
        .stat-icon { width: 42px; height: 42px; background: #FFF5F5; color: #b30000; border-radius: 10px; display: flex; justify-content: center; align-items: center; font-size: 18px; }

        /* Kartu Tabel */
        .table-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 25px; }
        .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .table-header h3 { margin: 0; font-size: 16px; color: #b30000; font-weight: bold; display: flex; align-items: center; gap: 8px; }

        .filter-select { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; color: #444; cursor: pointer; background: #fff; }

        .custom-table { width: 100%; border-collapse: collapse; }
        .custom-table th { background: #FFF5F5; color: #b30000; font-size: 11px; padding: 14px 12px; text-align: left; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px; }
        .custom-table td { padding: 14px 12px; font-size: 13px; color: #444; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        .custom-table tr:hover { background: #fafafa; }

        .input-nilai { width: 65px; padding: 6px 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; text-align: center; font-weight: 600; color: #333; }
        .input-nilai:focus { outline: none; border-color: #b30000; background: #FFF5F5; }

        .badge-predikat { display: inline-block; width: 26px; height: 26px; line-height: 26px; text-align: center; border-radius: 6px; font-weight: 800; font-size: 12px; }
        .pred-A { background: #E8F5E9; color: #2E7D32; }
        .pred-B { background: #E3F2FD; color: #1565C0; }
        .pred-C { background: #FFF8E1; color: #F57F17; }
        .pred-D { background: #FFEBEE; color: #C62828; }

        .badge-tuntas { background: #E8F5E9; color: #2E7D32; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; }
        .badge-remedial { background: #FFEBEE; color: #C62828; padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: 700; }

        .btn-simpan { background: #d32f2f; color: white; border: none; padding: 10px 22px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; margin-top: 20px; transition: 0.2s; }
        .btn-simpan:hover { background: #b30000; }

        .bobot-info { font-size: 12px; color: #777; margin-top: 15px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
    </style>
</head>
<body>

    <div class="dashboard-container">

        {{-- SIDEBAR KIRI --}}
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="logo-icon">
                    <i class="fa fa-graduation-cap" style="color:#b30000; font-size:16px;"></i>
                </div>
                <h4>SDN DR. SAMSI<br><span>Panel Guru</span></h4>
            </div>

            <div class="menu-label">Menu Utama</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('dashboard.guru') }}">
                        <i class="fa fa-dashboard"></i> Dashboard Utama
                    </a>
                </li>
            </ul>

            <div class="menu-label">Akademik</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="{{ route('guru.jadwal') }}">
                        <i class="fa fa-calendar"></i> Jadwal Mengajar
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.absensi') }}">
                        <i class="fa fa-check-square-o"></i> Absensi
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.materi') }}">
                        <i class="fa fa-book"></i> Materi & Tugas
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.nilai') }}" class="active">
                        <i class="fa fa-line-chart"></i> Pengelolaan Nilai
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"><i class="fa fa-sign-out"></i> Keluar</button>
                </form>
            </div>
        </aside>

        {{-- KONTEN UTAMA KANAN --}}
        <main class="main-content">

            {{-- TOPBAR --}}
            <header class="topbar">
                <h2>Pengelolaan Nilai</h2>
                <div class="topbar-right">
                    <div class="date">
                        <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}
                    </div>
                    <div class="user-profile">
                        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->nama ?? 'G', 0, 1)) }}</div>
                        <div class="user-info">
                            <strong>{{ auth()->user()->nama ?? 'Guru SDN Dr. Samsi' }}</strong>
                            <span>{{ auth()->user()->kelas_jabatan ?? 'Tenaga Pengajar' }}</span>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                        @csrf
                        <button type="submit" class="btn-keluar-top">
                            <i class="fa fa-sign-out"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            {{-- AREA KONTEN BAWAH --}}
            <div class="content-area">
                <div class="welcome-text">
                    Input & Rekap Nilai Siswa (KKM: {{ $kkm }}) — Sistem Informasi Akademik SDN Dr. Samsi
                </div>

                {{-- NOTIFIKASI SUKSES --}}
                @if (session('success'))
                    <div class="alert-success">
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                {{-- RINGKASAN NILAI --}}
                <div class="stats-grid">
                    <div class="stat-card">
                        <div>
                            <span>Rata-rata Kelas</span>
                            <h3 style="color:#b30000;">{{ $rataRata }}</h3>
                        </div>
                        <div class="stat-icon"><i class="fa fa-bar-chart"></i></div>
                    </div>
                    <div class="stat-card green">
                        <div>
                            <span>Siswa Tuntas (&ge; {{ $kkm }})</span>
                            <h3 style="color:#2E7D32;">{{ $jumlahTuntas }}</h3>
                        </div>
                        <div class="stat-icon" style="background:#E8F5E9; color:#2E7D32;"><i class="fa fa-check"></i></div>
                    </div>
                    <div class="stat-card orange">
                        <div>
                            <span>Perlu Remedial (&lt; {{ $kkm }})</span>
                            <h3 style="color:#E65100;">{{ $jumlahRemedial }}</h3>
                        </div>
                        <div class="stat-icon" style="background:#FFF3E0; color:#E65100;"><i class="fa fa-exclamation-triangle"></i></div>
                    </div>
                </div>

                {{-- KARTU TABEL INPUT NILAI --}}
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fa fa-line-chart"></i> Daftar Nilai — {{ $kelasDipilih }} ({{ $mapelDipilih }})</h3>

                        {{-- Filter Kelas, Mapel & Semester --}}
                        <form method="GET" action="{{ route('guru.nilai') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
                            <select name="kelas" class="filter-select" onchange="this.form.submit()">
                                <option value="Kelas 5A" {{ $kelasDipilih === 'Kelas 5A' ? 'selected' : '' }}>Kelas 5A</option>
                                <option value="Semua" {{ $kelasDipilih === 'Semua' ? 'selected' : '' }}>Semua Kelas</option>
                            </select>

                            <select name="mapel" class="filter-select" onchange="this.form.submit()">
                                <option value="Matematika" {{ $mapelDipilih === 'Matematika' ? 'selected' : '' }}>Matematika</option>
                                <option value="Bahasa Indonesia" {{ $mapelDipilih === 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                                <option value="IPAS" {{ $mapelDipilih === 'IPAS' ? 'selected' : '' }}>IPAS</option>
                                <option value="PPKn" {{ $mapelDipilih === 'PPKn' ? 'selected' : '' }}>PPKn</option>
                                <option value="Seni Budaya" {{ $mapelDipilih === 'Seni Budaya' ? 'selected' : '' }}>Seni Budaya</option>
                            </select>

                            <select name="semester" class="filter-select" onchange="this.form.submit()">
                                <option value="Ganjil" {{ ($semesterDipilih ?? 'Ganjil') === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="Genap" {{ ($semesterDipilih ?? 'Ganjil') === 'Genap' ? 'selected' : '' }}>Genap</option>
                            </select>
                        </form>
                    </div>

                    <form action="{{ route('guru.nilai.simpan') }}" method="POST">
                        @csrf
                        <input type="hidden" name="kelas" value="{{ $kelasDipilih }}">
                        <input type="hidden" name="mapel" value="{{ $mapelDipilih }}">
                        <input type="hidden" name="semester" value="{{ $semesterDipilih ?? 'Ganjil' }}">
                        <input type="hidden" name="tahun_ajaran" value="{{ $tahunAjaran ?? '2026/2027' }}">

                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>USERNAME</th>
                                    <th>NAMA SISWA</th>
                                    <th>NILAI (0 - 100)</th>
                                    <th>CATATAN</th>
                                    <th>PREDIKAT</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarNilai as $index => $siswa)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td style="color:#888;">{{ $siswa['nisn'] }}</td>
                                    <td style="font-weight:bold; color:#333;">{{ $siswa['nama'] }}</td>
                                    <td>
                                        <input type="number" step="0.01" name="nilai[{{ $siswa['id_user'] }}]" value="{{ $siswa['akhir'] }}" min="0" max="100" class="input-nilai" required>
                                    </td>
                                    <td>
                                        <input type="text" name="catatan[{{ $siswa['id_user'] }}]" value="{{ $siswa['catatan'] }}" placeholder="Catatan perkembangan..." style="padding:6px 10px; border:1px solid #ddd; border-radius:6px; font-size:12px; width:100%;">
                                    </td>
                                    <td>
                                        <span class="badge-predikat pred-{{ $siswa['predikat'] }}">{{ $siswa['predikat'] }}</span>
                                    </td>
                                    <td>
                                        @if ($siswa['tuntas'])
                                            <span class="badge-tuntas">Tuntas</span>
                                        @else
                                            <span class="badge-remedial">Remedial</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" style="text-align:center; color:#888; padding:20px;">Belum ada siswa di kelas ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="bobot-info">
                            <span>* Bobot Nilai Akhir: <strong>30% Tugas + 30% UTS + 40% UAS</strong> | KKM: <strong>{{ $kkm }}</strong></span>
                            <button type="submit" class="btn-simpan" style="margin-top:0;">
                                <i class="fa fa-save"></i> Simpan Perubahan Nilai
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

</body>
</html>