<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Siswa - Dashboard Guru</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    
    <style>
        body { background-color: #F8F9FA; margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .dashboard-container { display: flex; min-height: 100vh; }

        /* Sidebar Kiri */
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

        /* Konten Utama Kanan */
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

        /* Area Dalam */
        .content-area { padding: 30px; }
        .welcome-text { color: #888; font-size: 13px; margin-top: -5px; margin-bottom: 25px; }

        /* Filter & Tabel Kartu */
        .table-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 25px; }
        .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .table-header h3 { margin: 0; font-size: 16px; color: #b30000; font-weight: bold; display: flex; align-items: center; gap: 8px; }
        
        .filter-group { display: flex; gap: 10px; align-items: center; }
        .filter-select { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; color: #444; }

        .custom-table { width: 100%; border-collapse: collapse; }
        .custom-table th { background: #FFF5F5; color: #b30000; font-size: 11px; padding: 14px 15px; text-align: left; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px; }
        .custom-table td { padding: 14px 15px; font-size: 13px; color: #444; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        .custom-table tr:hover { background: #fafafa; }

        /* Radio Button Status Absensi */
        .radio-group { display: flex; gap: 12px; }
        .radio-label { display: flex; align-items: center; gap: 5px; font-size: 12px; font-weight: 600; cursor: pointer; }
        .radio-label input { accent-color: #b30000; cursor: pointer; }

        .btn-simpan { background: #d32f2f; color: white; border: none; padding: 10px 22px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; margin-top: 20px; transition: 0.2s; }
        .btn-simpan:hover { background: #b30000; }
    </style>
</head>
<body>

    @php $daftarSiswa = $daftarSiswa ?? []; @endphp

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
                    <a href="{{ route('guru.absensi') }}" class="active">
                        <i class="fa fa-check-square-o"></i> Absensi
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.materi') }}">
                        <i class="fa fa-book"></i> Materi & Tugas
                    </a>
                </li>
                <li>
                    <a href="{{ route('guru.nilai') }}">
                        <i class="fa fa-line-chart"></i> Pengelolaan Nilai
                    </a>
                </li>

            <div class="sidebar-footer">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"><i class="fa fa-sign-out"></i> Keluar</button>
                </form>
            </div>
        </aside>

        {{-- KONTEN UTAMA KANAN --}}
        <main class="main-content">
            <header class="topbar">
                <h2>Absensi Siswa</h2>
                <div class="topbar-right">
                    <div class="date">
                        <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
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

            <div class="content-area">
                <div class="welcome-text">
                    Sistem Informasi Akademik SDN Dr. Samsi
                </div>

                @if (session('success'))
                    <div style="background:#e8f5e9; color:#2e7d32; padding:12px 18px; border-radius:10px; margin-bottom:18px; border-left:4px solid #2e7d32; font-weight:600; font-size:13px;">
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fa fa-check-square-o"></i> Presensi Kehadiran — {{ $kelasDipilih }}</h3>
                        <form method="GET" action="{{ route('guru.absensi') }}" class="filter-group">
                            <select name="kelas" class="filter-select" onchange="this.form.submit()">
                                <option value="Kelas 5A" {{ $kelasDipilih === 'Kelas 5A' ? 'selected' : '' }}>Kelas 5A</option>
                                <option value="Semua" {{ $kelasDipilih === 'Semua' ? 'selected' : '' }}>Semua Kelas</option>
                            </select>
                            <input type="date" name="tanggal" value="{{ $tanggalDipilih ?? date('Y-m-d') }}" class="filter-select" onchange="this.form.submit()">
                        </form>
                    </div>

                    <form action="{{ route('guru.absensi.simpan') }}" method="POST">
                        @csrf
                        <input type="hidden" name="tanggal" value="{{ $tanggalDipilih ?? date('Y-m-d') }}">

                        <table class="custom-table">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>USERNAME</th>
                                    <th>NAMA SISWA</th>
                                    <th>KELAS</th>
                                    <th>STATUS KEHADIRAN</th>
                                    <th>KETERANGAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarSiswa as $index => $siswa)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td style="color:#888;">{{ $siswa['nisn'] }}</td>
                                    <td style="font-weight:bold; color:#333;">{{ $siswa['nama'] }}</td>
                                    <td>{{ $siswa['kelas'] }}</td>
                                    <td>
                                        <div class="radio-group">
                                            <label class="radio-label"><input type="radio" name="status[{{ $siswa['id_user'] }}]" value="Hadir" {{ $siswa['status'] === 'Hadir' ? 'checked' : '' }}> Hadir</label>
                                            <label class="radio-label"><input type="radio" name="status[{{ $siswa['id_user'] }}]" value="Sakit" {{ $siswa['status'] === 'Sakit' ? 'checked' : '' }}> Sakit</label>
                                            <label class="radio-label"><input type="radio" name="status[{{ $siswa['id_user'] }}]" value="Izin" {{ $siswa['status'] === 'Izin' ? 'checked' : '' }}> Izin</label>
                                            <label class="radio-label"><input type="radio" name="status[{{ $siswa['id_user'] }}]" value="Alpa" {{ $siswa['status'] === 'Alpa' ? 'checked' : '' }}> Alpa</label>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="keterangan[{{ $siswa['id_user'] }}]" value="{{ $siswa['keterangan'] }}" placeholder="Catatan (opsional)" style="padding:6px 10px; border:1px solid #ddd; border-radius:6px; font-size:12px; width:100%;">
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" style="text-align:center; color:#888; padding:20px;">Belum ada siswa di kelas ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div style="text-align: right; margin-top: 15px;">
                            <button type="submit" class="btn-simpan">
                                <i class="fa fa-save"></i> Simpan Absensi ke Database
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

</body>
</html>