<!doctype html>
<html class="no-js" lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title', 'Admin') | SDN Dr. Samsi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('Assets/Frontend/img/favicon.png') }}">
    @include('layouts.Frontend.style')
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', 'Roboto', sans-serif;
            background: #F4F6F9;
            margin: 0;
            padding: 0;
        }

        /* ===================== SIDEBAR ===================== */
        .admin-sidebar {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #8B0000 0%, #CC0000 60%, #a50000 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.15);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand img {
            width: 44px;
            height: 44px;
            object-fit: contain;
            border-radius: 8px;
            background: rgba(255,255,255,0.15);
            padding: 4px;
        }

        .sidebar-brand-text .school-name {
            color: #FFD700;
            font-size: 14px;
            font-weight: 800;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .sidebar-brand-text .school-sub {
            color: rgba(255,255,255,0.7);
            font-size: 10px;
            font-weight: 500;
        }

        .sidebar-label {
            padding: 18px 20px 6px;
            font-size: 10px;
            font-weight: 700;
            color: rgba(255,255,255,0.45);
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .sidebar-nav {
            list-style: none;
            padding: 0 10px;
            margin: 0;
            flex: 1;
        }

        .sidebar-nav li { margin-bottom: 2px; }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,0.85);
            font-size: 13.5px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
            position: relative;
        }

        .sidebar-nav a:hover {
            background: rgba(255,255,255,0.15);
            color: #FFFFFF;
            text-decoration: none;
        }

        .sidebar-nav a.active {
            background: rgba(255,255,255,0.22);
            color: #FFD700;
            font-weight: 700;
        }

        .sidebar-nav a.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 4px; height: 24px;
            background: #FFD700;
            border-radius: 0 4px 4px 0;
        }

        .sidebar-nav a i {
            font-size: 16px;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .sidebar-nav .badge-count {
            margin-left: auto;
            background: #FFD700;
            color: #CC0000;
            font-size: 10px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 20px;
            min-width: 20px;
            text-align: center;
        }

        .sidebar-footer {
            padding: 16px 10px;
            border-top: 1px solid rgba(255,255,255,0.15);
        }

        .sidebar-footer a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            color: rgba(255,255,255,0.75);
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }

        .sidebar-footer a:hover {
            background: rgba(255,255,255,0.12);
            color: #FFFFFF;
            text-decoration: none;
        }

        /* ===================== TOPBAR ===================== */
        .admin-topbar {
            position: fixed;
            top: 0;
            left: 260px;
            right: 0;
            height: 64px;
            background: #FFFFFF;
            border-bottom: 1px solid #EAEAEA;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: left 0.3s;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .topbar-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            color: #CC0000;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .topbar-toggle:hover { background: #FFF5F5; }

        .topbar-page-title {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a1a;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .topbar-date {
            font-size: 12px;
            color: #888;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #FFF5F5;
            border: 1px solid #FFE5E5;
            border-radius: 25px;
            padding: 6px 14px 6px 8px;
        }

        .topbar-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #CC0000;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 700;
        }

        .topbar-user-info .user-name {
            font-size: 13px;
            font-weight: 700;
            color: #CC0000;
            line-height: 1.2;
        }

        .topbar-user-info .user-role {
            font-size: 10px;
            color: #999;
            font-weight: 500;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: none;
            border: 1px solid #EAEAEA;
            border-radius: 20px;
            padding: 7px 14px;
            font-size: 13px;
            color: #666;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: #FFF5F5;
            border-color: #CC0000;
            color: #CC0000;
            text-decoration: none;
        }

        /* ===================== MAIN CONTENT ===================== */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .admin-main {
            margin-left: 260px;
            padding-top: 64px;
            flex: 1;
            min-width: 0;
            transition: margin-left 0.3s;
        }

        .admin-content {
            padding: 28px;
            min-height: calc(100vh - 64px);
        }

        /* Page Header inside content */
        .page-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-header-bar h2 {
            font-size: 22px;
            font-weight: 800;
            color: #1a1a1a;
            margin: 0;
        }

        .page-header-bar .breadcrumb-trail {
            font-size: 12px;
            color: #999;
            margin: 2px 0 0;
        }

        .page-header-bar .breadcrumb-trail a {
            color: #CC0000;
            text-decoration: none;
        }

        /* Card */
        .admin-card {
            background: #FFFFFF;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            padding: 24px;
            margin-bottom: 24px;
        }

        .admin-card-title {
            font-size: 16px;
            font-weight: 700;
            color: #CC0000;
            margin: 0 0 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid #FFE5E5;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Stats card */
        .stat-card {
            background: #FFFFFF;
            border-radius: 14px;
            padding: 20px;
            border-left: 5px solid #CC0000;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            margin-bottom: 20px;
        }

        .stat-card.yellow { border-left-color: #FFD700; }

        .stat-card-label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .stat-card-value {
            font-size: 28px;
            font-weight: 800;
            color: #CC0000;
            margin: 4px 0;
            line-height: 1.1;
        }

        .stat-card.yellow .stat-card-value { color: #8B0000; }

        .stat-card-desc {
            font-size: 12px;
            color: #888;
        }

        /* Table */
        .admin-table th {
            background: #FFF5F5;
            color: #CC0000;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #FFE5E5 !important;
            padding: 12px 14px !important;
        }

        .admin-table td {
            padding: 12px 14px !important;
            font-size: 13.5px;
            vertical-align: middle !important;
            border-bottom: 1px solid #F5F5F5 !important;
        }

        .admin-table tr:last-child td { border-bottom: none !important; }

        /* Badge Status */
        .badge-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-status.menunggu    { background: #fff8e1; color: #f57f17; }
        .badge-status.diterima   { background: #e8f5e9; color: #2e7d32; }
        .badge-status.ditolak    { background: #ffebee; color: #c62828; }
        .badge-status.berlangsung { background: #CC0000; color: #FFFFFF; }
        .badge-status.selesai    { background: #e8f5e9; color: #2e7d32; }

        /* Button */
        .btn-admin-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #CC0000;
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-admin-primary:hover { background: #8B0000; color: #FFFFFF; text-decoration: none; }

        .btn-admin-secondary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #FFF5F5;
            color: #CC0000;
            border: 1px solid #FFD0D0;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-admin-secondary:hover { background: #FFE5E5; color: #8B0000; text-decoration: none; }

        .btn-admin-gold {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #FFD700;
            color: #8B0000;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-admin-gold:hover { background: #e6c200; color: #8B0000; text-decoration: none; }

        /* Alert box */
        .admin-alert {
            padding: 14px 18px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .admin-alert.info { background: #fff8e1; border-left: 4px solid #FFD700; color: #7c5700; }
        .admin-alert.success { background: #e8f5e9; border-left: 4px solid #2e7d32; color: #1b5e20; }
        .admin-alert.danger { background: #ffebee; border-left: 4px solid #c62828; color: #b71c1c; }

        /* Footer */
        .admin-footer {
            text-align: center;
            font-size: 12px;
            color: #bbb;
            padding: 20px 28px;
            border-top: 1px solid #EAEAEA;
        }

        /* ===================== RESPONSIVE ===================== */
        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-260px);
            }

            .admin-sidebar.open {
                transform: translateX(0);
            }

            .admin-topbar {
                left: 0;
            }

            .admin-main {
                margin-left: 0;
            }

            .topbar-toggle {
                display: block;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.4);
                z-index: 999;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .topbar-date { display: none; }
        }

        /* ===================== THEMED POPUP & TOAST ===================== */
        @keyframes adminToastIn {
            from { opacity: 0; transform: translateY(-18px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes adminDialogIn {
            from { opacity: 0; transform: scale(0.92) translateY(8px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        @keyframes adminToastProgress {
            from { width: 100%; }
            to   { width: 0%; }
        }

        .admin-toast-container {
            position: fixed;
            top: 78px;
            right: 24px;
            z-index: 10050;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 420px;
            width: calc(100vw - 32px);
            pointer-events: none;
        }

        .admin-toast {
            pointer-events: auto;
            background: #FFFFFF;
            border-radius: 14px;
            box-shadow: 0 14px 36px rgba(139, 0, 0, 0.16), 0 4px 14px rgba(0, 0, 0, 0.08);
            border: 1px solid #F0E0E0;
            border-left: 5px solid #CC0000;
            overflow: hidden;
            animation: adminToastIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .admin-toast.toast-success { border-left-color: #2e7d32; }
        .admin-toast.toast-error   { border-left-color: #CC0000; }
        .admin-toast.toast-info    { border-left-color: #FFD700; }

        .admin-toast-body {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
        }

        .admin-toast-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        .toast-success .admin-toast-icon { background: #e8f5e9; color: #2e7d32; }
        .toast-error   .admin-toast-icon { background: #ffebee; color: #CC0000; }
        .toast-info    .admin-toast-icon { background: #FFF8E1; color: #8B0000; }

        .admin-toast-content { flex: 1; min-width: 0; }
        .admin-toast-title {
            font-size: 13px;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 2px;
        }
        .admin-toast-msg {
            font-size: 12.5px;
            color: #555;
            line-height: 1.45;
            word-wrap: break-word;
        }
        .admin-toast-close {
            background: none;
            border: none;
            color: #aaa;
            font-size: 18px;
            line-height: 1;
            cursor: pointer;
            padding: 0 2px;
        }
        .admin-toast-close:hover { color: #CC0000; }

        .admin-toast-bar {
            height: 3px;
            width: 100%;
            background: #f3f3f3;
        }
        .admin-toast-bar-fill {
            height: 100%;
            animation: adminToastProgress 4.5s linear forwards;
        }
        .toast-success .admin-toast-bar-fill { background: #2e7d32; }
        .toast-error   .admin-toast-bar-fill { background: #CC0000; }
        .toast-info    .admin-toast-bar-fill { background: #FFD700; }

        /* Themed Confirm / Alert Modal */
        .admin-dialog-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(20, 10, 10, 0.55);
            backdrop-filter: blur(2px);
            z-index: 10060;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .admin-dialog-box {
            background: #FFFFFF;
            border-radius: 18px;
            width: 100%;
            max-width: 440px;
            overflow: hidden;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.28);
            border-top: 5px solid #CC0000;
            animation: adminDialogIn 0.22s ease-out forwards;
        }
        .admin-dialog-box.type-gold   { border-top-color: #FFD700; }
        .admin-dialog-box.type-info   { border-top-color: #CC0000; }
        .admin-dialog-box.type-danger { border-top-color: #c62828; }
        .admin-dialog-inner {
            padding: 26px 26px 22px;
        }
        .admin-dialog-head {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 12px;
        }
        .admin-dialog-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .type-danger .admin-dialog-icon { background: #ffebee; color: #c62828; }
        .type-gold   .admin-dialog-icon { background: #FFF8E1; color: #8B0000; border: 1px solid #FFE082; }
        .type-info   .admin-dialog-icon { background: #FFF5F5; color: #CC0000; }
        .admin-dialog-title {
            margin: 0;
            font-size: 17px;
            font-weight: 800;
            color: #1a1a1a;
        }
        .admin-dialog-msg {
            font-size: 13.5px;
            color: #555;
            line-height: 1.6;
            margin: 0 0 22px;
        }
        .admin-dialog-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
    </style>
</head>
<body>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <!-- Brand -->
        <div class="sidebar-brand">
            <img src="{{ asset('Assets/Frontend/img/logo-footer.png') }}" alt="Logo SDN Dr. Samsi">
            <div class="sidebar-brand-text">
                <div class="school-name">SDN DR. SAMSI</div>
                <div class="school-sub">Panel Admin</div>
            </div>
        </div>

        <!-- Menu Utama -->
        <div class="sidebar-label">Menu Utama</div>
        <ul class="sidebar-nav" style="flex:0 0 auto;">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                   class="{{ request()->is('admin') || request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa fa-tachometer"></i>
                    Dashboard
                </a>
            </li>
        </ul>

        @php
            try {
                $notifEvaluasiSidebar = \App\Models\Evaluasi::where('status', 'menunggu')->count();
            } catch (\Throwable $e) {
                $notifEvaluasiSidebar = 0;
            }
            try {
                $notifNilaiSidebar = \App\Models\UploadNilai::where('status', 'menunggu')->count();
            } catch (\Throwable $e) {
                $notifNilaiSidebar = 0;
            }
        @endphp

        <!-- Menu Akademik -->
        <div class="sidebar-label">Akademik</div>
        <ul class="sidebar-nav" style="flex:0 0 auto;">
            <li>
                <a href="{{ route('admin.evaluasi') }}"
                   class="{{ request()->routeIs('admin.evaluasi*') ? 'active' : '' }}">
                    <i class="fa fa-clipboard"></i>
                    Form Evaluasi
                    @if($notifEvaluasiSidebar > 0)
                        <span class="badge-count">{{ $notifEvaluasiSidebar }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.nilai') }}"
                   class="{{ request()->routeIs('admin.nilai*') ? 'active' : '' }}">
                    <i class="fa fa-graduation-cap"></i>
                    Pengelolaan Nilai
                    @if($notifNilaiSidebar > 0)
                        <span class="badge-count">{{ $notifNilaiSidebar }}</span>
                    @endif
                </a>
            </li>
            <li>
                <a href="{{ route('admin.absensi') }}"
                   class="{{ request()->routeIs('admin.absensi*') ? 'active' : '' }}">
                    <i class="fa fa-calendar-check-o"></i>
                    Absensi
                </a>
            </li>
            <li>
                <a href="{{ route('admin.arsip') }}"
                   class="{{ request()->routeIs('admin.arsip*') ? 'active' : '' }}">
                    <i class="fa fa-archive"></i>
                    Pengarsipan
                </a>
            </li>
        </ul>

        <!-- Menu Manajemen -->
        <div class="sidebar-label">Manajemen</div>
        <ul class="sidebar-nav">
            <li>
                <a href="{{ route('admin.users') }}"
                   class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
                    <i class="fa fa-users"></i>
                    Kelola User
                </a>
            </li>
            <li>
                <a href="{{ route('admin.mapel') }}"
                   class="{{ request()->routeIs('admin.mapel*') ? 'active' : '' }}">
                    <i class="fa fa-book"></i>
                    Mata Pelajaran
                </a>
            </li>
        </ul>

        <!-- Footer sidebar -->
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" style="
                    width:100%; display:flex; align-items:center; gap:10px;
                    padding:10px 14px; border-radius:10px;
                    color:rgba(255,255,255,0.75); font-size:13px; font-weight:500;
                    background:none; border:none; cursor:pointer;
                    font-family:'Poppins',sans-serif; text-align:left;
                    transition:all 0.2s;
                "
                onmouseover="this.style.background='rgba(255,255,255,0.12)'; this.style.color='#FFFFFF';"
                onmouseout="this.style.background='none'; this.style.color='rgba(255,255,255,0.75)';"
                >
                    <i class="fa fa-sign-out" style="font-size:16px; width:20px; text-align:center;"></i>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Topbar -->
    <div class="admin-topbar" id="adminTopbar">
        <div class="topbar-left">
            <button class="topbar-toggle" id="sidebarToggle">
                <i class="fa fa-bars"></i>
            </button>
            <div>
                <div class="topbar-page-title">@yield('page-title', 'Dashboard')</div>
            </div>
        </div>
        <div class="topbar-right">
            <div class="topbar-date">
                <i class="fa fa-calendar" style="color:#CC0000;"></i>
                <span id="topbarDate"></span>
            </div>
            <div class="topbar-user">
                <div class="topbar-avatar">{{ strtoupper(substr(auth()->user()->nama ?? auth()->user()->name ?? 'A', 0, 1)) }}</div>
                <div class="topbar-user-info">
                    <div class="user-name">{{ auth()->user()->nama ?? auth()->user()->name ?? 'Admin' }}</div>
                    <div class="user-role">{{ auth()->user()->kelas_jabatan ?? ucfirst(auth()->user()->role ?? 'Administrator') }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="btn-logout">
                    <i class="fa fa-sign-out"></i> Keluar
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-wrapper">
        <div class="admin-main" id="adminMain">
            <div class="admin-content">
                @if(session('success'))
                    <div class="admin-alert success" style="margin-bottom:20px;">
                        <i class="fa fa-check-circle" style="color:#2e7d32; font-size:16px;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="admin-alert danger" style="margin-bottom:20px;">
                        <i class="fa fa-exclamation-circle" style="color:#c62828; font-size:16px;"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="admin-alert danger" style="margin-bottom:20px;">
                        <i class="fa fa-exclamation-triangle" style="color:#c62828; font-size:16px;"></i>
                        <div>
                            <strong>Perhatian:</strong>
                            <ul style="margin:5px 0 0 20px; padding:0;">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif
                @yield('content')
            </div>
            <div class="admin-footer">
                &copy; {{ date('Y') }} SDN Dr. Samsi &mdash; Sistem Informasi Akademik
            </div>
        </div>
    </div>

    <!-- Floating Themed Toast Container -->
    <div class="admin-toast-container" id="adminToastContainer"></div>

    <!-- Themed Confirm / Alert Dialog -->
    <div class="admin-dialog-backdrop" id="adminThemedDialog" onclick="if(event.target===this) closeAdminDialog();">
        <div class="admin-dialog-box type-danger" id="adminDialogBox">
            <div class="admin-dialog-inner">
                <div class="admin-dialog-head">
                    <div class="admin-dialog-icon" id="adminDialogIcon">
                        <i class="fa fa-exclamation-triangle"></i>
                    </div>
                    <h4 class="admin-dialog-title" id="adminDialogTitle">Konfirmasi</h4>
                </div>
                <p class="admin-dialog-msg" id="adminDialogMsg"></p>
                <div class="admin-dialog-actions">
                    <button type="button" class="btn-admin-secondary" id="adminDialogCancelBtn" onclick="closeAdminDialog()">Batal</button>
                    <button type="button" class="btn-admin-primary" id="adminDialogConfirmBtn">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.Frontend.scripts')

    <script>
        // Tanggal di topbar
        (function() {
            var days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            var months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
            var d = new Date();
            var str = days[d.getDay()] + ', ' + d.getDate() + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
            document.getElementById('topbarDate').textContent = str;
        })();

        // Toggle sidebar mobile
        var toggle = document.getElementById('sidebarToggle');
        var sidebar = document.getElementById('adminSidebar');
        var overlay = document.getElementById('sidebarOverlay');

        if (toggle) {
            toggle.addEventListener('click', function() {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('show');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', function() {
                sidebar.classList.remove('open');
                overlay.classList.remove('show');
            });
        }

        // Themed Floating Toast Notification
        function showAdminToast(message, type, title) {
            var container = document.getElementById('adminToastContainer');
            if (!container || !message) return;

            type = type || 'success';
            var defaultTitles = {
                success: 'Berhasil!',
                error:   'Perhatian!',
                info:    'Informasi'
            };
            var iconClasses = {
                success: 'fa-check-circle',
                error:   'fa-exclamation-circle',
                info:    'fa-info-circle'
            };

            var toast = document.createElement('div');
            toast.className = 'admin-toast toast-' + type;

            var body = document.createElement('div');
            body.className = 'admin-toast-body';

            var iconWrap = document.createElement('div');
            iconWrap.className = 'admin-toast-icon';
            var iconEl = document.createElement('i');
            iconEl.className = 'fa ' + (iconClasses[type] || 'fa-info-circle');
            iconWrap.appendChild(iconEl);

            var content = document.createElement('div');
            content.className = 'admin-toast-content';
            var titleEl = document.createElement('div');
            titleEl.className = 'admin-toast-title';
            titleEl.textContent = title || defaultTitles[type] || 'Notifikasi';
            var msgEl = document.createElement('div');
            msgEl.className = 'admin-toast-msg';
            msgEl.textContent = message;
            content.appendChild(titleEl);
            content.appendChild(msgEl);

            var closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'admin-toast-close';
            closeBtn.innerHTML = '&times;';
            closeBtn.onclick = function() { dismissToast(toast); };

            body.appendChild(iconWrap);
            body.appendChild(content);
            body.appendChild(closeBtn);

            var bar = document.createElement('div');
            bar.className = 'admin-toast-bar';
            var barFill = document.createElement('div');
            barFill.className = 'admin-toast-bar-fill';
            bar.appendChild(barFill);

            toast.appendChild(body);
            toast.appendChild(bar);
            container.appendChild(toast);

            setTimeout(function() { dismissToast(toast); }, 4500);
        }

        function dismissToast(toast) {
            if (!toast || toast.dataset.closing) return;
            toast.dataset.closing = '1';
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(-10px)';
            setTimeout(function() {
                if (toast.parentNode) toast.parentNode.removeChild(toast);
            }, 250);
        }

        // Themed Confirm & Alert Dialog
        var _adminDialogCallback = null;

        function closeAdminDialog() {
            var backdrop = document.getElementById('adminThemedDialog');
            if (backdrop) backdrop.style.display = 'none';
            _adminDialogCallback = null;
        }

        function adminConfirm(opts) {
            opts = opts || {};
            var backdrop   = document.getElementById('adminThemedDialog');
            var box        = document.getElementById('adminDialogBox');
            var iconWrap   = document.getElementById('adminDialogIcon');
            var titleEl    = document.getElementById('adminDialogTitle');
            var msgEl      = document.getElementById('adminDialogMsg');
            var cancelBtn  = document.getElementById('adminDialogCancelBtn');
            var confirmBtn = document.getElementById('adminDialogConfirmBtn');

            var type = opts.type || 'danger';
            box.className = 'admin-dialog-box type-' + type;

            if (type === 'gold') {
                iconWrap.innerHTML = '<i class="fa fa-check-circle"></i>';
                confirmBtn.className = 'btn-admin-gold';
            } else if (type === 'info') {
                iconWrap.innerHTML = '<i class="fa fa-info-circle"></i>';
                confirmBtn.className = 'btn-admin-primary';
            } else {
                iconWrap.innerHTML = '<i class="fa fa-exclamation-triangle"></i>';
                confirmBtn.className = 'btn-admin-primary';
            }

            titleEl.textContent   = opts.title || 'Konfirmasi Tindakan';
            msgEl.textContent     = opts.message || 'Apakah Anda yakin ingin melanjutkan?';
            confirmBtn.textContent = opts.confirmText || 'Ya, Lanjutkan';
            cancelBtn.style.display = 'inline-flex';
            cancelBtn.textContent   = opts.cancelText || 'Batal';

            _adminDialogCallback = opts.onConfirm || null;
            confirmBtn.onclick = function() {
                var cb = _adminDialogCallback;
                closeAdminDialog();
                if (typeof cb === 'function') cb();
            };

            backdrop.style.display = 'flex';
        }

        function adminAlert(opts) {
            if (typeof opts === 'string') {
                opts = { message: opts };
            }
            opts = opts || {};
            var backdrop   = document.getElementById('adminThemedDialog');
            var box        = document.getElementById('adminDialogBox');
            var iconWrap   = document.getElementById('adminDialogIcon');
            var titleEl    = document.getElementById('adminDialogTitle');
            var msgEl      = document.getElementById('adminDialogMsg');
            var cancelBtn  = document.getElementById('adminDialogCancelBtn');
            var confirmBtn = document.getElementById('adminDialogConfirmBtn');

            box.className = 'admin-dialog-box type-info';
            iconWrap.innerHTML = '<i class="fa fa-info-circle"></i>';
            titleEl.textContent    = opts.title || 'Informasi';
            msgEl.textContent      = opts.message || '';
            cancelBtn.style.display = 'none';
            confirmBtn.className   = 'btn-admin-primary';
            confirmBtn.textContent = 'Mengerti';
            confirmBtn.onclick     = closeAdminDialog;

            backdrop.style.display = 'flex';
        }

        function adminConfirmForm(formEl, opts) {
            opts = opts || {};
            opts.onConfirm = function() { formEl.submit(); };
            adminConfirm(opts);
            return false;
        }

        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                showAdminToast(@json(session('success')), 'success', 'Berhasil!');
            @endif
            @if(session('error'))
                showAdminToast(@json(session('error')), 'error', 'Gagal / Perhatian');
            @endif
            @if($errors->any())
                showAdminToast(@json($errors->first()), 'error', 'Validasi Gagal');
            @endif
        });
    </script>
</body>
</html>
