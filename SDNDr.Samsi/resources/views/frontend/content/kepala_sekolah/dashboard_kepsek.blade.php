<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Kepala Sekolah | SDN Dr. Samsi</title>
    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        :root {
            --sidebar-color: #b30000;
            --sidebar-active: #800000;
            --accent-yellow: #ffc107;
            --bg-light: #f8f9fc;
        }

        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #b30000 0%, #8b0000 100%);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            padding: 20px 15px;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 25px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            margin-bottom: 25px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            background: #fff;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--sidebar-color);
            font-size: 1.3rem;
            font-weight: bold;
        }

        .sidebar-menu-title {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 12px;
            margin-top: 20px;
            padding-left: 10px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 11px 16px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }

        .nav-link-custom:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .nav-link-custom.active {
            background-color: rgba(0, 0, 0, 0.2);
            color: #ffeb3b;
            font-weight: 600;
        }

        /* MAIN CONTENT AREA */
        .main-wrapper {
            margin-left: 260px;
            padding: 25px 35px;
        }

        /* TOPBAR */
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        /* ALERT BANNER */
        .alert-banner {
            background-color: #fff9e6;
            border: 1px solid #ffe082;
            border-radius: 12px;
            padding: 14px 20px;
            color: #795548;
            font-size: 0.92rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* STAT CARDS */
        .stat-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #f0f0f0;
            padding: 20px;
            position: relative;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            border-bottom: 4px solid #b30000;
        }

        .stat-title {
            font-size: 0.75rem;
            font-weight: 700;
            color: #8c8c8c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: #b30000;
            line-height: 1.1;
        }

        .stat-desc {
            font-size: 0.8rem;
            color: #8c8c8c;
            margin-top: 6px;
        }

        .stat-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: #fff5f5;
            color: #b30000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        /* TABLE CARDS */
        .content-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #f0f0f0;
            padding: 24px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f5f5f5;
        }

        .content-header h5 {
            font-weight: 700;
            color: #2b2b2b;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table thead th {
            background-color: #fff5f5;
            color: #8b0000;
            font-size: 0.82rem;
            text-transform: uppercase;
            font-weight: 700;
            border-bottom: 2px solid #ffd6d6;
            padding: 12px 14px;
        }

        .table tbody td {
            font-size: 0.9rem;
            padding: 12px 14px;
            vertical-align: middle;
        }

        .btn-custom-red {
            background-color: #b30000;
            color: white;
            font-weight: 600;
            font-size: 0.82rem;
            border-radius: 8px;
            padding: 6px 14px;
            border: none;
        }

        .btn-custom-red:hover {
            background-color: #8b0000;
            color: white;
        }
    </style>
</head>
<body>

    <!-- SIDEBAR KIRI -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <i class="fa-solid fa-school"></i>
            </div>
            <div>
                <div class="fw-bold" style="font-size: 0.95rem;">SDN DR. SAMSI</div>
                <div style="font-size: 0.75rem; color: rgba(255,255,255,0.7);">Panel Kepala Sekolah</div>
            </div>
        </div>

        <div class="sidebar-menu-title">MENU UTAMA</div>
        <a href="#section-dashboard" class="nav-link-custom active">
            <span><i class="fa-solid fa-chart-pie me-2"></i> Dashboard</span>
        </a>

        <div class="sidebar-menu-title">MONITORING AKADEMIK</div>
        <a href="#section-evaluasi" class="nav-link-custom">
            <span><i class="fa-solid fa-file-signature me-2"></i> Form Evaluasi</span>
            <span class="badge bg-warning text-dark">{{ count($data_evaluasi ?? []) }}</span>
        </a>
        <a href="#section-nilai" class="nav-link-custom">
            <span><i class="fa-solid fa-graduation-cap me-2"></i> Rekap Nilai</span>
            <span class="badge bg-danger">{{ count($data_nilai ?? []) }}</span>
        </a>
        <a href="#section-absen" class="nav-link-custom">
            <span><i class="fa-solid fa-calendar-check me-2"></i> Rekap Absensi</span>
        </a>

        <div class="mt-5 pt-4 border-top border-secondary">
            <a href="{{ url('/logout') }}" class="nav-link-custom text-white-50">
                <span><i class="fa-solid fa-right-from-bracket me-2"></i> Keluar</span>
            </a>
        </div>
    </div>

    <!-- MAIN KANAN -->
    <div class="main-wrapper">
        <!-- TOPBAR -->
        <div class="topbar">
            <div>
                <h4 class="fw-bold mb-1">Dashboard Kepala Sekolah</h4>
                <div class="text-muted small">Selamat datang kembali, {{ auth()->user()->nama ?? 'Kepala Sekolah' }} — Sistem Informasi SDN Dr. Samsi</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small"><i class="fa-regular fa-calendar me-1"></i> {{ date('l, d F Y') }}</span>
                <div class="d-flex align-items-center gap-2 bg-white px-3 py-2 rounded-pill shadow-sm border">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px;">{{ strtoupper(substr(auth()->user()->nama ?? 'K', 0, 1)) }}</div>
                    <div class="small">
                        <span class="fw-bold d-block leading-none">{{ auth()->user()->nama ?? 'Kepala Sekolah' }}</span>
                        <small class="text-muted">{{ auth()->user()->kelas_jabatan ?? 'Kepala Sekolah' }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- ALERT BANNER KUNING -->
        <div class="alert-banner">
            <i class="fa-solid fa-bell text-warning fs-5"></i>
            <div>
                Terdapat <strong>{{ count($data_evaluasi ?? []) }} hasil evaluasi guru baru</strong> dan data rekapitulasi nilai semester ini yang siap untuk ditinjau.
            </div>
        </div>

        <!-- 4 KARTU STATISTIK RINGKASAN -->
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-title">Total Evaluasi Masuk</div>
                    <div class="stat-value">{{ count($data_evaluasi ?? []) }}</div>
                    <div class="stat-desc">Form evaluasi guru</div>
                    <div class="stat-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-title">Rekap Nilai Siswa</div>
                    <div class="stat-value">{{ count($data_nilai ?? []) }}</div>
                    <div class="stat-desc">Nilai mata pelajaran</div>
                    <div class="stat-icon"><i class="fa-solid fa-book"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-title">Total Rekap Absensi</div>
                    <div class="stat-value">{{ count($data_absen ?? []) }}</div>
                    <div class="stat-desc">Riwayat kehadiran</div>
                    <div class="stat-icon"><i class="fa-solid fa-user-clock"></i></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="stat-title">Semester Aktif</div>
                    <div class="stat-value" style="font-size: 1.4rem; padding-top: 6px;">Ganjil</div>
                    <div class="stat-desc">Tahun Ajaran 2026/2027</div>
                    <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
                </div>
            </div>
        </div>

        <!-- 1. TABEL EVALUASI GURU -->
        <div class="content-card" id="section-evaluasi">
            <div class="content-header">
                <h5><i class="fa-solid fa-file-signature text-danger"></i> Hasil Form Evaluasi Guru</h5>
                <span class="badge bg-light text-dark border">Terbaru</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Guru yang Dinilai</th>
                            <th>Jabatan</th>
                            <th>Skor</th>
                            <th>Catatan Evaluasi</th>
                            <th>Penilai (Pengisi)</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($data_evaluasi ?? []) as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-bold">{{ $row->nama_guru }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $row->jabatan_guru ?? 'Guru' }}</span></td>
                            <td>
                                <span class="badge bg-warning text-dark px-2 py-1">
                                    <i class="fa-solid fa-star me-1 text-white"></i>{{ $row->skor }} / 5
                                </span>
                            </td>
                            <td>{{ $row->catatan_evaluasi }}</td>
                            <td>{{ $row->nama_pengisi }}</td>
                            <td>{{ date('d M Y', strtotime($row->tanggal)) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada evaluasi guru masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 2. TABEL REKAP NILAI SISWA -->
        <div class="content-card" id="section-nilai">
            <div class="content-header">
                <h5><i class="fa-solid fa-graduation-cap text-danger"></i> Rekap Nilai Siswa</h5>
                <span class="badge bg-light text-dark border">Data Akademik</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Semester</th>
                            <th>Nilai</th>
                            <th>Guru Pengajar</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($data_nilai ?? []) as $i => $n)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="fw-bold">{{ $n->nama_siswa }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $n->kelas ?? 'Siswa' }}</span></td>
                            <td>{{ $n->mata_pelajaran }}</td>
                            <td>{{ $n->semester }} ({{ $n->tahun_ajaran }})</td>
                            <td>
                                <span class="badge bg-danger fs-6">{{ $n->nilai }}</span>
                            </td>
                            <td>{{ $n->nama_guru }}</td>
                            <td>{{ $n->catatan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada nilai yang tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- 3. TABEL REKAP ABSENSI -->
        <div class="content-card" id="section-absen">
            <div class="content-header">
                <h5><i class="fa-solid fa-calendar-check text-danger"></i> Rekap Absensi Siswa & Guru</h5>
                <span class="badge bg-light text-dark border">Presensi</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Peran</th>
                            <th>Status Kehadiran</th>
                            <th>Keterangan</th>
                            <th>Guru Penginput</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse (($data_absen ?? []) as $i => $ab)
                        @php
                            $st_badge = 'bg-success';
                            if ($ab->status === 'Sakit') $st_badge = 'bg-warning text-dark';
                            if ($ab->status === 'Izin')  $st_badge = 'bg-info text-dark';
                            if ($ab->status === 'Alpa')  $st_badge = 'bg-danger';
                        @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ date('d M Y', strtotime($ab->tanggal)) }}</td>
                            <td class="fw-bold">{{ $ab->nama_orang ?? $ab->nama_target ?? '-' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ ucfirst($ab->peran ?? $ab->role_target ?? 'Siswa') }}</span></td>
                            <td><span class="badge {{ $st_badge }}">{{ $ab->status }}</span></td>
                            <td>{{ $ab->keterangan ?? '-' }}</td>
                            <td>{{ $ab->nama_guru_penginput ?? $ab->nama_penginput ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada riwayat absensi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>