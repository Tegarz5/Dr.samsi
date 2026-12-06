@php
    $user = auth()->user();
    $namaKepsek = $user->name ?? 'Kepala Sekolah';
    $jabatanKepsek = $user->jabatan ?? 'Kepala Sekolah';
    $inisial = strtoupper(substr($namaKepsek, 0, 1));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Sekolah - SDN Dr. Samsi</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('Assets/Frontend/img/favicon.png') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    @include('layouts.Frontend.style')

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #263247;
        }

        /* SIDEBAR (Sama dengan Murid) */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(to bottom, #e00000 0%, #c90000 35%, #a80000 70%, #850000 100%);
            color: #fff;
            padding: 24px 20px;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 4px 0 25px rgba(0,0,0,.15);
            transform: translateX(-100%);
            transition: transform .35s ease;
        }
        body.sidebar-open .sidebar { transform: translateX(0); }
        body.no-sidebar-transition .sidebar { transition: none !important; }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.3); border-radius: 10px; }

        .sidebar .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 5px 8px 25px;
            border-bottom: 1px solid rgba(255,255,255,.2);
            flex-shrink: 0;
        }
        .sidebar .brand-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            border-radius: 13px;
            background: #ffcc00;
            color: #000000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            box-shadow: 0 4px 12px rgba(0,0,0,.2);
        }
        .sidebar .brand h3 {
            font-size: 15px;
            font-weight: 800;
            color: #fff;
            margin: 0;
            letter-spacing: .3px;
        }
        .sidebar .brand small {
            display: block;
            color: rgba(255,255,255,.8);
            font-size: 10px;
            margin-top: 5px;
            letter-spacing: .5px;
        }

        .sidebar .profile {
            text-align: center;
            padding: 35px 10px 30px;
            border-bottom: 1px solid rgba(255,255,255,.2);
            flex-shrink: 0;
        }
        .sidebar .profile-image {
            width: 92px;
            height: 92px;
            border-radius: 50%;
            background: linear-gradient(145deg, #ffffff, #f0f0f0);
            color: #b80000;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 35px;
            font-weight: bold;
            border: 4px solid #ffffff;
            box-shadow: 0 5px 20px rgba(0,0,0,.2);
        }
        .sidebar .profile h3 {
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 7px;
        }
        .sidebar .profile p {
            color: rgba(255,255,255,.8);
            font-size: 12px;
            margin: 0;
        }
        .sidebar .profile-badge {
            display: inline-block;
            margin-top: 13px;
            padding: 7px 17px;
            background: rgba(255,255,255,.18);
            color: #ffffff;
            border: 1px solid rgba(245,245,245,.4);
            border-radius: 20px;
            font-size: 11px;
            font-weight: bold;
        }

        .sidebar .sidebar-menu { margin-top: 30px; flex: 1; }
        .sidebar .menu-label {
            color: rgba(255,255,255,.7);
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.2px;
            margin: 0 10px 16px;
        }
        .sidebar .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 14px 15px;
            color: rgba(255,255,255,.95);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 9px;
            font-size: 13px;
            font-weight: 500;
            transition: all .25s ease;
        }
        .sidebar .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 17px;
            color: #ffffff;
            transition: .25s;
        }
        .sidebar .menu-item:hover {
            background: rgba(255,255,255,.15);
            color: #ffdf4d;
            transform: translateX(4px);
        }
        .sidebar .menu-item.active {
            background: #fff;
            color: #b80000;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(0,0,0,.12);
        }
        .sidebar .menu-item.active i { color: #c00016; }

        .sidebar .sidebar-logout {
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.2);
            flex-shrink: 0;
        }
        .sidebar .logout-button {
            width: 100%;
            padding: 13px;
            border: 1px solid rgba(255,255,255,.65);
            border-radius: 10px;
            background: rgba(255,255,255,.07);
            color: #fff;
            cursor: pointer;
            font-size: 13px;
            font-weight: bold;
            transition: all .25s ease;
        }
        .sidebar .logout-button i { margin-right: 5px; color: #ffffff; }
        .sidebar .logout-button:hover {
            background: #ffffff;
            border-color: #ffffff;
            color: #850000;
            box-shadow: 0 5px 15px rgba(0,0,0,.2);
        }
        .sidebar .logout-button:hover i { color: #850000; }

        /* MAIN CONTENT (Sama dengan Murid) */
        .main-content {
            margin-left: 0;
            width: 100%;
            min-height: 100vh;
            padding: 30px 35px;
            transition: margin-left .35s ease, width .35s ease;
        }
        body.sidebar-open .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
        }
        body.no-sidebar-transition .main-content { transition: none !important; }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 900;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0 22px;
            margin-top: -30px;
            margin-bottom: 25px;
            background: #f4f6fa;
            border-bottom: 1px solid #e5e7eb;
            gap: 15px;
        }
        .profile-area { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .profile-toggle {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border: 2px solid #e00000;
            border-radius: 50%;
            background: linear-gradient(135deg, #e00000, #850000);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            overflow: hidden;
            font-size: 22px;
            padding: 0;
            transition: .25s ease;
        }
        .profile-toggle:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(224, 0, 0, .25);
        }
        .profile-info { display: flex; flex-direction: column; justify-content: center; gap: 3px; min-width: 0; }
        .profile-name { font-size: 16px; font-weight: 700; color: #263247; }
        .profile-role { font-size: 12px; color: #777; }
        .header-date { display: flex; align-items: center; gap: 5px; font-size: 14px; color: #263247; white-space: nowrap; }

        .page-heading { margin-bottom: 28px; }
        .page-heading h1 { font-size: 27px; font-weight: 700; color: #263247; margin: 0 0 7px; }
        .page-heading p { font-size: 14px; color: #777; margin: 0; }

        /* DASHBOARD CONTENT & WELCOME CARD (Sama dengan Murid) */
        .dashboard-content {
            background: #edf0f4;
            padding: 24px;
            border-radius: 18px;
        }
        .welcome-card {
            background: linear-gradient(120deg, #b80000, #e32626);
            padding: 30px 35px;
            border-radius: 17px;
            color: white;
            margin-bottom: 28px;
            box-shadow: 0 10px 25px rgba(184, 0, 0, .12);
        }
        .welcome-card h1 { font-size: 24px; color: white; margin-bottom: 10px; font-weight: 700; }
        .welcome-card p { color: rgba(255, 255, 255, .9); font-size: 14px; line-height: 1.6; margin-bottom: 0; }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 28px;
        }
        .stat-box {
            background: #ffffff;
            padding: 20px;
            border-radius: 15px;
            border: 1px solid #e1e5eb;
            box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
        }
        .stat-box small { color: #788397; font-size: 12px; font-weight: 700; text-transform: uppercase; }
        .stat-box .stat-num { font-size: 28px; font-weight: 800; color: #b80000; margin-top: 6px; }

        .panel-card {
            background: #ffffff;
            padding: 22px;
            border-radius: 15px;
            border: 1px solid #e1e5eb;
            box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
            margin-bottom: 24px;
        }
        .panel-card h2 {
            font-size: 18px;
            font-weight: 800;
            color: #263247;
            margin: 0 0 16px;
        }

        .supervisi-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 20px;
        }

        .kepsek-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .kepsek-table th {
            background: #f8fafc;
            color: #263247;
            font-weight: 700;
            text-align: left;
            padding: 12px 14px;
            border-bottom: 2px solid #e1e5eb;
        }
        .kepsek-table td {
            padding: 12px 14px;
            border-bottom: 1px solid #eef1f5;
            vertical-align: middle;
        }
        .badge-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }
        .badge-green { background: #dcfce7; color: #166534; }
        .badge-red { background: #fee2e2; color: #991b1b; }

        .form-group { margin-bottom: 12px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 5px; }
        .form-control-custom {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 13px;
            font-family: inherit;
        }
        .btn-red {
            background: #b80000;
            color: #fff;
            border: none;
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
        }
        .btn-red:hover { background: #850000; }
        .btn-del {
            background: #fff;
            color: #b80000;
            border: 1px solid #f0c2c2;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-del:hover { background: #fff5f5; }

        .alert-box {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 13px;
            font-weight: 600;
        }
        .alert-ok { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .alert-err { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .main-footer {
            margin-top: 40px;
            padding: 18px 0;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #888;
            font-size: 13px;
        }

        @media (max-width: 900px) {
            body.sidebar-open .main-content { margin-left: 0; width: 100%; }
            .stat-grid { grid-template-columns: repeat(2, 1fr); }
            .supervisi-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            .main-content { padding: 20px 16px; }
            .stat-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <aside class="sidebar" id="kepsekSidebar">
        <div class="brand">
            <div class="brand-icon" style="background:#FFFFFF; border:2px solid #FFD700; padding:4px;">
                <img src="{{ asset('Assets/Frontend/img/favicon.png') }}" alt="Logo SDN Dr. Samsi" style="width:100%; height:100%; object-fit:contain;">
            </div>
            <div>
                <h3>SDN DR. SAMSI</h3>
                <small>PORTAL AKADEMIK</small>
            </div>
        </div>

        <div class="profile">
            <div class="profile-image">{{ $inisial }}</div>
            <h3>{{ $namaKepsek }}</h3>
            <p>{{ $jabatanKepsek }}</p>
            <span class="profile-badge"><i class="fa fa-user"></i> KEPALA SEKOLAH</span>
        </div>

        <div class="sidebar-menu">
            <div class="menu-label">MENU UTAMA</div>
            <a href="#section-monitoring" class="menu-item active">
                <i class="fa fa-home"></i>
                <span>Dashboard Monitoring</span>
            </a>
            <a href="#section-kelas" class="menu-item">
                <i class="fa fa-bar-chart"></i>
                <span>Rekap per Kelas</span>
            </a>
            <a href="#section-supervisi" class="menu-item">
                <i class="fa fa-clipboard"></i>
                <span>Supervisi Guru</span>
            </a>
            <a href="#section-akun" class="menu-item">
                <i class="fa fa-lock"></i>
                <span>Profil &amp; Keamanan</span>
            </a>
        </div>

        <div class="sidebar-logout">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="fa fa-sign-out"></i>
                    <span class="logout-text">Keluar dari Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <div class="profile-area">
                <button type="button" class="profile-toggle" id="profileToggle" aria-label="Buka menu" aria-expanded="false">
                    <i class="fa fa-user"></i>
                </button>
                <div class="profile-info">
                    <span class="profile-name">{{ $namaKepsek }}</span>
                    <span class="profile-role">{{ $jabatanKepsek }}</span>
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; justify-content:flex-end;">
                <div class="header-date">
                    <i class="fa fa-calendar"></i>
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </div>
                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" style="display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:10px; background:#b40000; color:#ffffff; border:none; font-size:13px; font-weight:600; cursor:pointer;">
                        <i class="fa fa-sign-out"></i> Keluar
                    </button>
                </form>
            </div>
        </header>

        <div class="page-heading">
            <h1>Dashboard Kepala Sekolah</h1>
            <p>Selamat datang di sistem informasi akademik SDN Dr. Samsi.</p>
        </div>

        @if (session('success'))
            <div class="alert-box alert-ok">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-box alert-err">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="dashboard-content" id="section-monitoring">
            <div class="welcome-card">
                <h1>Monitoring & Supervisi Sekolah</h1>
                <p>Pantau ringkasan kehadiran siswa, rata-rata nilai akademik per kelas, serta kelola catatan supervisi guru SDN Dr. Samsi dalam satu tempat.</p>
            </div>

            <div class="stat-grid">
                <div class="stat-box">
                    <small>Total Siswa Aktif</small>
                    <div class="stat-num">{{ $totalSiswa }}</div>
                </div>
                <div class="stat-box">
                    <small>Total Guru</small>
                    <div class="stat-num">{{ $totalGuru }}</div>
                </div>
                <div class="stat-box">
                    <small>Tingkat Kehadiran</small>
                    <div class="stat-num" style="color:#166534;">{{ $persenHadir }}%</div>
                </div>
                <div class="stat-box">
                    <small>Rata-Rata Nilai Sekolah</small>
                    <div class="stat-num">{{ $rataNilaiSekolah }}</div>
                </div>
            </div>

            <div class="panel-card" id="section-kelas">
                <h2><i class="fa fa-bar-chart" style="color:#b80000; margin-right:6px;"></i> Rekap Akademik & Kehadiran per Kelas</h2>
                <div style="overflow-x:auto;">
                    <table class="kepsek-table">
                        <thead>
                            <tr>
                                <th>Kelas</th>
                                <th>Wali Kelas</th>
                                <th>Jumlah Siswa</th>
                                <th>Kehadiran</th>
                                <th>Rata-Rata Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($rekapPerKelas as $r)
                                <tr>
                                    <td style="font-weight:700;">{{ $r['kelas'] }}</td>
                                    <td>{{ $r['wali_kelas'] }}</td>
                                    <td>{{ $r['jumlah_siswa'] }}</td>
                                    <td><span class="badge-pill badge-green">{{ $r['persen_hadir'] }}%</span></td>
                                    <td style="font-weight:700;">{{ $r['rata_nilai'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" style="text-align:center; color:#888; padding:24px;">Belum ada data kelas/siswa.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="supervisi-grid" id="section-supervisi">
                <div class="panel-card" style="margin-bottom:0;">
                    <h2><i class="fa fa-pencil-square-o" style="color:#b80000; margin-right:6px;"></i> Input Supervisi Guru</h2>
                    <form action="{{ route('kepsek.supervisi.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Guru</label>
                            <select name="guru_id" class="form-control-custom" required>
                                <option value="">-- Pilih Guru --</option>
                                @foreach ($daftarGuru as $g)
                                    <option value="{{ $g->id }}">{{ $g->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="form-control-custom" required>
                        </div>
                        <div class="form-group">
                            <label>Aspek Penilaian</label>
                            <input type="text" name="aspek" placeholder="mis. Administrasi & Metode Mengajar" class="form-control-custom" required>
                        </div>
                        <div class="form-group">
                            <label>Skor (1-100)</label>
                            <input type="number" name="skor" min="1" max="100" value="85" class="form-control-custom" required>
                        </div>
                        <div class="form-group">
                            <label>Catatan</label>
                            <textarea name="catatan" rows="3" class="form-control-custom"></textarea>
                        </div>
                        <button type="submit" class="btn-red">Simpan Supervisi</button>
                    </form>
                </div>

                <div class="panel-card" style="margin-bottom:0;">
                    <h2><i class="fa fa-list-alt" style="color:#b80000; margin-right:6px;"></i> Riwayat Supervisi Guru</h2>
                    <div style="overflow-x:auto;">
                        <table class="kepsek-table">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Guru</th>
                                    <th>Aspek</th>
                                    <th>Skor</th>
                                    <th>Catatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($daftarSupervisi as $sup)
                                    <tr>
                                        <td>{{ date('d M Y', strtotime($sup->tanggal)) }}</td>
                                        <td style="font-weight:700;">{{ $sup->nama_guru ?? '-' }}</td>
                                        <td>{{ $sup->aspek }}</td>
                                        <td><span class="badge-pill badge-red">{{ $sup->skor }}</span></td>
                                        <td>{{ $sup->catatan ?? '-' }}</td>
                                        <td>
                                            <form action="{{ route('kepsek.supervisi.destroy', $sup->id) }}" method="POST" onsubmit="return confirm('Hapus catatan supervisi?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-del">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" style="text-align:center; color:#888; padding:24px;">Belum ada catatan supervisi.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="supervisi-grid" id="section-akun" style="margin-top:24px; grid-template-columns: repeat(2, 1fr);">
            <div class="panel-card">
                <h2><i class="fa fa-user-circle" style="color:#b80000; margin-right:6px;"></i> Profil Kepala Sekolah</h2>
                <form action="{{ route('kepsek.profil.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control-custom" value="{{ old('name', auth()->user()->name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Username Login</label>
                        <input type="text" name="username" class="form-control-custom" value="{{ old('username', auth()->user()->username) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control-custom" value="{{ old('email', auth()->user()->email) }}" required>
                    </div>
                    <div class="form-group">
                        <label>NIP</label>
                        <input type="text" name="nip" class="form-control-custom" value="{{ old('nip', auth()->user()->nip) }}" inputmode="numeric" pattern="[0-9]*">
                    </div>
                    <button type="submit" class="btn-red">Simpan Profil</button>
                </form>
            </div>

            <div class="panel-card">
                <h2><i class="fa fa-key" style="color:#b80000; margin-right:6px;"></i> Ganti Password</h2>
                @if ($errors->any())
                    <div class="alert-box alert-err">
                        {{ $errors->first() }}
                    </div>
                @endif
                <form action="{{ route('kepsek.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Password Lama</label>
                        <input type="password" name="current_password" class="form-control-custom" required>
                    </div>
                    <div class="form-group">
                        <label>Password Baru (Minimal 6 karakter)</label>
                        <input type="password" name="password" class="form-control-custom" minlength="6" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control-custom" minlength="6" required>
                    </div>
                    <button type="submit" class="btn-red">Update Password</button>
                </form>
            </div>
        </div>

        <footer class="main-footer">
            &copy; {{ date('Y') }} SDN Dr. Samsi. Seluruh hak cipta dilindungi.
        </footer>
    </main>

    <script>
        (function () {
            const sidebarStatus = localStorage.getItem('kepsekSidebarOpen');
            if (sidebarStatus === 'true') {
                document.body.classList.add('sidebar-open');
            }
            document.body.classList.add('no-sidebar-transition');
        })();

        document.addEventListener('DOMContentLoaded', function () {
            const profileToggle = document.getElementById('profileToggle');
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    document.body.classList.remove('no-sidebar-transition');
                });
            });
            if (!profileToggle) return;
            profileToggle.setAttribute('aria-expanded', document.body.classList.contains('sidebar-open'));
            profileToggle.addEventListener('click', function () {
                document.body.classList.toggle('sidebar-open');
                const sidebarOpen = document.body.classList.contains('sidebar-open');
                localStorage.setItem('kepsekSidebarOpen', sidebarOpen);
                profileToggle.setAttribute('aria-expanded', sidebarOpen);
            });
        });
    </script>
</body>
</html>
