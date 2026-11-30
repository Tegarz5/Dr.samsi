<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Mengajar - Dashboard Guru</title>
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
        .welcome-text { color: #888; font-size: 13px; margin-top: -5px; margin-bottom: 25px; }
        .alert-box { background: #FFFDE7; border-left: 4px solid #FBC02D; padding: 15px 20px; border-radius: 6px; color: #F57F17; font-size: 13px; font-weight: 600; margin-bottom: 25px; display: flex; align-items: center; gap: 10px; }

        .table-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 25px; }
        .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .table-header h3 { margin: 0; font-size: 16px; color: #b30000; font-weight: bold; display: flex; align-items: center; gap: 8px; }

        .custom-table { width: 100%; border-collapse: collapse; }
        .custom-table th { background: #FFF5F5; color: #b30000; font-size: 11px; padding: 14px 15px; text-align: left; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px; }
        .custom-table td { padding: 16px 15px; font-size: 13px; color: #444; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        .custom-table tr:hover { background: #fafafa; }
        
        .text-red { color: #d32f2f; font-weight: bold; }
        .text-bold { font-weight: bold; color: #333; }
        .action-btn { background: #d32f2f; color: white; border: none; padding: 7px 16px; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: 0.2s; text-decoration: none; }
        .action-btn:hover { background: #b30000; }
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
                    <a href="{{ route('guru.jadwal') }}" class="active">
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
            
            {{-- TOPBAR --}}
            <header class="topbar">
                <h2>Jadwal Mengajar</h2>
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
                    Sistem Informasi Akademik SDN Dr. Samsi
                </div>

                {{-- 1. NOTIFIKASI KONSISTEN --}}
                @if (count($jadwalFinal) === 0)
                    <div class="alert-box" style="background: #F3F4F6; border-left-color: #6B7280; color: #374151;">
                        <i class="fa fa-info-circle"></i> 
                        Tidak ada jadwal mengajar pada hari <strong>{{ $hariDipilih }}</strong>.
                    </div>
                @elseif ($jumlahBelumAbsen > 0)
                    <div class="alert-box">
                        <i class="fa fa-bell"></i> 
                        Terdapat <strong>{{ $jumlahBelumAbsen }} jadwal</strong> hari ini yang belum diisi absensinya dan menunggu tindak lanjut.
                    </div>
                @else
                    <div class="alert-box" style="background: #E8F5E9; border-left-color: #2E7D32; color: #2E7D32;">
                        <i class="fa fa-check-circle"></i> 
                        Seluruh jadwal kelas pada hari <strong>{{ $hariDipilih }}</strong> sudah diisi absensinya / terjadwal dengan baik.
                    </div>
                @endif

                {{-- 2. KARTU TABEL JADWAL + FILTER HARI --}}
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fa fa-calendar-check-o"></i> Jadwal Mengajar ({{ $hariDipilih }})</h3>
                        
                        <form method="GET" action="{{ route('guru.jadwal') }}" style="display: flex; gap: 8px; align-items: center;">
                            <select name="hari" onchange="this.form.submit()" style="padding: 7px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; color: #333; cursor: pointer;">
                                @foreach (['Semua', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                    <option value="{{ $hari }}" {{ $hariDipilih === $hari ? 'selected' : '' }}>
                                        {{ $hari === 'Semua' ? 'Semua Hari (Mingguan)' : $hari }}
                                        {{ strtolower($hari) === strtolower($hariIni) ? '(Hari Ini)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    
                    <table class="custom-table">
                        <thead>
                            <tr>
                                @if ($hariDipilih === 'Semua')
                                    <th>HARI</th>
                                @endif
                                <th>WAKTU (WIB)</th>
                                <th>KELAS</th>
                                <th>MATA PELAJARAN</th>
                                <th>RUANGAN</th>
                                <th>STATUS</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($jadwalFinal as $jadwal)
                            <tr>
                                @if ($hariDipilih === 'Semua')
                                    <td class="text-bold">{{ $jadwal['hari'] }}</td>
                                @endif
                                <td class="text-bold">{{ $jadwal['mulai'] }} - {{ $jadwal['selesai'] }}</td>
                                <td class="text-red">{{ $jadwal['kelas'] }}</td>
                                <td>{{ $jadwal['mapel'] }}</td>
                                <td style="color:#666;"><i class="fa fa-map-marker" style="color:#ccc; margin-right:4px;"></i> {{ $jadwal['ruang'] }}</td>
                                
                                {{-- STATUS OTOMATIS --}}
                                <td>
                                    @if ($jadwal['status'] === 'Selesai')
                                        <span style="background:#e8f5e9; color:#2e7d32; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:bold;">Selesai</span>
                                    @elseif ($jadwal['status'] === 'Berlangsung')
                                        <span style="background:#d32f2f; color:#fff; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:bold;">Berlangsung</span>
                                    @elseif ($jadwal['status'] === 'Belum Absen')
                                        <span style="background:#fff3e0; color:#e65100; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:bold;">Belum Absen</span>
                                    @else
                                        <span style="background:#f3f4f6; color:#6b7280; padding:4px 10px; border-radius:12px; font-size:11px; font-weight:bold;">Terjadwal</span>
                                    @endif
                                </td>

                                {{-- TOMBOL AKSI --}}
                                <td>
                                    @if ($jadwal['status'] === 'Berlangsung' || $jadwal['status'] === 'Belum Absen')
                                        <a href="{{ route('guru.absensi', ['kelas' => $jadwal['kelas'], 'mapel' => $jadwal['mapel']]) }}" class="action-btn">
                                            <i class="fa fa-edit"></i> Isi Absen
                                        </a>
                                    @elseif ($jadwal['status'] === 'Selesai')
                                        <a href="{{ route('guru.absensi', ['kelas' => $jadwal['kelas'], 'mapel' => $jadwal['mapel']]) }}" style="background:#fff; color:#d32f2f; border:1px solid #d32f2f; padding:6px 14px; border-radius:6px; font-size:12px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:5px;">
                                            <i class="fa fa-eye"></i> Lihat Absen
                                        </a>
                                    @else
                                        <button class="action-btn" style="background:#e5e7eb; color:#9ca3af; cursor:not-allowed;" disabled>
                                            <i class="fa fa-lock"></i> Terkunci
                                        </button>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" style="text-align:center; padding:30px; color:#888;">
                                    Belum ada jadwal mengajar pada hari {{ $hariDipilih }}.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

</body>
</html>