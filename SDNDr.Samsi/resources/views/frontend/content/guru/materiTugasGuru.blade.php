<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi & Tugas - Dashboard Guru</title>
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

        /* Alert Sukses */
        .alert-success { background: #E8F5E9; border-left: 4px solid #2E7D32; padding: 14px 20px; border-radius: 6px; color: #2E7D32; font-size: 13px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }

        /* Kartu Ringkasan */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 25px; }
        .stat-card { background: #fff; border-radius: 12px; padding: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border-left: 4px solid #b30000; display: flex; justify-content: space-between; align-items: center; }
        .stat-card.gold { border-left-color: #FBC02D; }
        .stat-card span { font-size: 11px; color: #888; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-card h3 { margin: 6px 0 0; font-size: 26px; color: #b30000; font-weight: 800; }
        .stat-icon { width: 42px; height: 42px; background: #FFF5F5; color: #b30000; border-radius: 10px; display: flex; justify-content: center; align-items: center; font-size: 18px; }

        /* Tabel Kartu */
        .table-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 25px; }
        .table-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px; }
        .table-header h3 { margin: 0; font-size: 16px; color: #b30000; font-weight: bold; display: flex; align-items: center; gap: 8px; }

        .controls-group { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .filter-select { padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; color: #444; cursor: pointer; background: #fff; }

        .btn-tambah { background: #d32f2f; color: white; border: none; padding: 9px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: 0.2s; }
        .btn-tambah:hover { background: #b30000; }

        .custom-table { width: 100%; border-collapse: collapse; }
        .custom-table th { background: #FFF5F5; color: #b30000; font-size: 11px; padding: 14px 15px; text-align: left; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px; }
        .custom-table td { padding: 16px 15px; font-size: 13px; color: #444; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        .custom-table tr:hover { background: #fafafa; }

        /* Badge Tipe */
        .badge-materi { background: #E3F2FD; color: #1565C0; padding: 3px 9px; border-radius: 12px; font-size: 11px; font-weight: 700; display: inline-block; margin-bottom: 4px; }
        .badge-tugas { background: #FFF3E0; color: #E65100; padding: 3px 9px; border-radius: 12px; font-size: 11px; font-weight: 700; display: inline-block; margin-bottom: 4px; }
        .badge-kelas { background: #FFF5F5; color: #b30000; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; }

        .btn-hapus { background: #fff; color: #d32f2f; border: 1px solid #ffcdd2; padding: 6px 10px; border-radius: 6px; font-size: 12px; cursor: pointer; transition: 0.2s; }
        .btn-hapus:hover { background: #d32f2f; color: #fff; }

        /* --- MODAL POPUP TAMBAH --- */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center; padding: 20px; }
        .modal-overlay.show { display: flex; }
        .modal-box { background: #fff; width: 100%; max-width: 500px; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .modal-header { background: #b30000; color: #fff; padding: 16px 20px; display: flex; justify-content: space-between; align-items: center; }
        .modal-header h4 { margin: 0; font-size: 15px; }
        .modal-close { background: none; border: none; color: #fff; font-size: 20px; cursor: pointer; }
        .modal-body { padding: 20px; }

        .form-group { margin-bottom: 14px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #444; margin-bottom: 5px; }
        .form-control { width: 100%; padding: 9px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; box-sizing: border-box; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .modal-footer { padding: 14px 20px; background: #f9f9f9; display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #eee; }
        .btn-batal { background: #eee; color: #555; border: none; padding: 8px 16px; border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; }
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
                    <a href="{{ route('guru.materi') }}" class="active">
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
                <h2>Materi & Tugas</h2>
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
                    Kelola bahan ajar dan penugasan siswa — Sistem Informasi Akademik SDN Dr. Samsi
                </div>

                {{-- NOTIFIKASI SUKSES --}}
                @if (session('success'))
                    <div class="alert-success">
                        <i class="fa fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                {{-- RINGKASAN SINGKAT --}}
                <div class="stats-grid">
                    <div class="stat-card">
                        <div>
                            <span>Total Materi Diunggah</span>
                            <h3>{{ $totalMateri }}</h3>
                        </div>
                        <div class="stat-icon"><i class="fa fa-file-text-o"></i></div>
                    </div>
                    <div class="stat-card gold">
                        <div>
                            <span>Total Tugas Aktif</span>
                            <h3>{{ $totalTugas }}</h3>
                        </div>
                        <div class="stat-icon" style="background:#FFFDE7; color:#F57F17;"><i class="fa fa-tasks"></i></div>
                    </div>
                </div>

                {{-- KARTU TABEL --}}
                <div class="table-card">
                    <div class="table-header">
                        <h3><i class="fa fa-book"></i> Daftar Materi & Tugas</h3>

                        <div class="controls-group">
                            {{-- Filter Dropdown --}}
                            <form method="GET" action="{{ route('guru.materi') }}" style="display:flex; gap:8px; flex-wrap:wrap;">
                                <select name="tipe" class="filter-select" onchange="this.form.submit()">
                                    <option value="Semua" {{ $filterTipe === 'Semua' ? 'selected' : '' }}>Semua Tipe</option>
                                    <option value="Materi" {{ $filterTipe === 'Materi' ? 'selected' : '' }}>Materi</option>
                                    <option value="Tugas" {{ $filterTipe === 'Tugas' ? 'selected' : '' }}>Tugas</option>
                                </select>

                                <select name="kelas" class="filter-select" onchange="this.form.submit()">
                                    <option value="Semua" {{ $filterKelas === 'Semua' ? 'selected' : '' }}>Semua Kelas</option>
                                    <option value="VI-A" {{ $filterKelas === 'VI-A' ? 'selected' : '' }}>Kelas VI-A</option>
                                    <option value="V-B" {{ $filterKelas === 'V-B' ? 'selected' : '' }}>Kelas V-B</option>
                                </select>

                                <select name="mapel" class="filter-select" onchange="this.form.submit()">
                                    <option value="Semua" {{ $filterMapel === 'Semua' ? 'selected' : '' }}>Semua Mapel</option>
                                    <option value="Matematika" {{ $filterMapel === 'Matematika' ? 'selected' : '' }}>Matematika</option>
                                    <option value="Bahasa Indonesia" {{ $filterMapel === 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                                    <option value="IPAS" {{ $filterMapel === 'IPAS' ? 'selected' : '' }}>IPAS</option>
                                    <option value="PPKn" {{ $filterMapel === 'PPKn' ? 'selected' : '' }}>PPKn</option>
                                    <option value="P5" {{ $filterMapel === 'P5' ? 'selected' : '' }}>P5</option>
                                </select>
                            </form>

                            <button type="button" class="btn-tambah" onclick="bukaModal()">
                                <i class="fa fa-plus"></i> Tambah Materi / Tugas
                            </button>
                        </div>
                    </div>

                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>JUDUL & TIPE</th>
                                <th>KELAS & MAPEL</th>
                                <th>LAMPIRAN</th>
                                <th>DEADLINE</th>
                                <th>STATUS / PROGRES</th>
                                <th style="text-align:right;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dataFiltered as $item)
                            <tr>
                                <td>
                                    @if ($item['tipe'] === 'Materi')
                                        <span class="badge-materi">Materi</span>
                                    @else
                                        <span class="badge-tugas">Tugas</span>
                                    @endif
                                    <div style="font-weight:bold; color:#333;">{{ $item['judul'] }}</div>
                                    <span style="font-size:11px; color:#999;">Diunggah: {{ $item['tanggal'] }}</span>
                                </td>
                                <td>
                                    <span class="badge-kelas">{{ $item['kelas'] }}</span>
                                    <div style="margin-top:4px; color:#555;">{{ $item['mapel'] }}</div>
                                </td>
                                <td style="color:#666;">
                                    <i class="fa fa-paperclip" style="color:#b30000; margin-right:4px;"></i> {{ $item['lampiran'] }}
                                </td>
                                <td style="font-weight:600; color:{{ $item['deadline'] !== '-' ? '#d32f2f' : '#999' }};">
                                    {{ $item['deadline'] }}
                                </td>
                                <td>
                                    <span style="font-size:12px; font-weight:600; color:{{ $item['tipe'] === 'Materi' ? '#2e7d32' : '#e65100' }};">
                                        {{ $item['status'] }}
                                    </span>
                                </td>
                                <td style="text-align:right;">
                                    <form action="{{ route('guru.materi.hapus', $item['id']) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus data ini?');">
                                        @csrf
                                        <button type="submit" class="btn-hapus" title="Hapus">
                                            <i class="fa fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding:30px; color:#888;">
                                    Belum ada materi atau tugas yang sesuai filter.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    {{-- MODAL POPUP TAMBAH MATERI / TUGAS --}}
    <div id="modalTambah" class="modal-overlay">
        <div class="modal-box">
            <div class="modal-header">
                <h4><i class="fa fa-plus-circle"></i> Tambah Materi / Tugas Baru</h4>
                <button type="button" class="modal-close" onclick="tutupModal()">&times;</button>
            </div>
            <form action="{{ route('guru.materi.simpan') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Tipe Konten</label>
                        <select name="tipe" id="inputTipe" class="form-control" onchange="toggleDeadline()" required>
                            <option value="Materi">Materi Pembelajaran</option>
                            <option value="Tugas">Tugas Siswa</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Judul Materi / Tugas</label>
                        <input type="text" name="judul" class="form-control" placeholder="Contoh: Latihan Soal Pecahan" required>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Kelas</label>
                            <select name="kelas" class="form-control" required>
                                <option value="VI-A">Kelas VI-A</option>
                                <option value="V-B">Kelas V-B</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Mata Pelajaran</label>
                            <select name="mapel" class="form-control" required>
                                <option value="Matematika">Matematika</option>
                                <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                <option value="IPAS">IPAS</option>
                                <option value="PPKn">PPKn</option>
                                <option value="P5">P5</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nama File / Link Lampiran</label>
                        <input type="text" name="lampiran" class="form-control" placeholder="Contoh: Modul_Bab3.pdf atau Link YouTube">
                    </div>

                    <div class="form-group" id="grupDeadline" style="display:none;">
                        <label>Batas Waktu (Deadline)</label>
                        <input type="date" name="deadline" id="inputDeadline" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-batal" onclick="tutupModal()">Batal</button>
                    <button type="submit" class="btn-tambah"><i class="fa fa-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function bukaModal() {
            document.getElementById('modalTambah').classList.add('show');
        }
        function tutupModal() {
            document.getElementById('modalTambah').classList.remove('show');
        }
        function toggleDeadline() {
            const tipe = document.getElementById('inputTipe').value;
            const grupDeadline = document.getElementById('grupDeadline');
            const inputDeadline = document.getElementById('inputDeadline');

            if (tipe === 'Tugas') {
                grupDeadline.style.display = 'block';
                inputDeadline.required = true;
            } else {
                grupDeadline.style.display = 'none';
                inputDeadline.required = false;
                inputDeadline.value = '';
            }
        }
    </script>

</body>
</html>