<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - SDN Dr. Samsi</title>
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

        /* =====================================================
           SIDEBAR UTAMA (TEMA & LAYOUT MURID)
        ===================================================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(
                to bottom,
                #e00000 0%,
                #c90000 35%,
                #a80000 70%,
                #850000 100%
            );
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

        body.sidebar-open .sidebar {
            transform: translateX(0);
        }

        body.no-sidebar-transition .sidebar,
        body.no-sidebar-transition .main-content {
            transition: none !important;
        }

        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,.3);
            border-radius: 10px;
        }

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
            background: #FFFFFF;
            border: 2px solid #FFD700;
            padding: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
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
            padding: 30px 10px 26px;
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
            overflow: hidden;
        }

        .sidebar .profile h3 {
            color: #fff;
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 7px;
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

        .sidebar .sidebar-menu {
            margin-top: 24px;
            flex: 1;
        }

        .sidebar .menu-label {
            color: rgba(255,255,255,.7);
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1.2px;
            margin: 18px 10px 12px;
            text-transform: uppercase;
        }

        .sidebar .menu-label:first-child {
            margin-top: 0;
        }

        .sidebar .menu-item {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 15px;
            color: rgba(255,255,255,.95);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 500;
            transition: all .25s ease;
        }

        .sidebar .menu-item i {
            width: 20px;
            text-align: center;
            font-size: 16px;
            color: #ffffff;
            transition: .25s;
        }

        .sidebar .menu-item:hover {
            background: rgba(255,255,255,.15);
            color: #ffdf4d;
            text-decoration: none;
            transform: translateX(4px);
        }

        .sidebar .menu-item.active {
            background: #fff;
            color: #b80000;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(0,0,0,.12);
        }

        .sidebar .menu-item.active i {
            color: #c00016;
        }

        .sidebar .sidebar-logout {
            padding-top: 20px;
            margin-top: 12px;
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

        .sidebar .logout-button i {
            margin-right: 5px;
            color: #ffffff;
        }

        .sidebar .logout-button:hover {
            background: #ffffff;
            border-color: #ffffff;
            color: #850000;
            box-shadow: 0 5px 15px rgba(0,0,0,.2);
        }

        .sidebar .logout-button:hover i {
            color: #850000;
        }

        /* =====================================================
           AREA KONTEN UTAMA & TOPBAR
        ===================================================== */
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

        .topbar {
            position: sticky;
            top: 0;
            z-index: 990;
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

        .profile-area {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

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

        .profile-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 3px;
            min-width: 0;
        }

        .profile-name {
            font-size: 16px;
            font-weight: 700;
            color: #263247;
        }

        .profile-role {
            font-size: 12px;
            color: #777;
        }

        .header-date {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            color: #263247;
            white-space: nowrap;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h1 {
            font-size: 27px;
            font-weight: 700;
            color: #263247;
            margin: 0 0 7px;
        }

        .page-heading p {
            font-size: 14px;
            color: #777;
            margin: 0;
        }

        .main-footer {
            margin-top: 40px;
            padding: 18px 0;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #888;
            font-size: 13px;
        }

        /* =====================================================
           KOMPONEN HALAMAN ADMIN (TETAP DIPERTAHANKAN)
        ===================================================== */
        .page-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }

        .page-header-bar h2 {
            display: none;
        }

        .page-header-bar .breadcrumb-trail {
            font-size: 12.5px;
            color: #888;
            margin: 0;
        }

        .page-header-bar .breadcrumb-trail a {
            color: #b80000;
            text-decoration: none;
            font-weight: 600;
        }

        .admin-card {
            background: #FFFFFF;
            border-radius: 15px;
            border: 1px solid #e1e5eb;
            box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
            padding: 24px;
            margin-bottom: 24px;
        }

        .admin-card-title {
            font-size: 16px;
            font-weight: 700;
            color: #b80000;
            margin: 0 0 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid #fceaea;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stat-card {
            background: #FFFFFF;
            border-radius: 15px;
            padding: 20px;
            border: 1px solid #e1e5eb;
            border-left: 5px solid #b80000;
            box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
            margin-bottom: 20px;
        }

        .stat-card.yellow { border-left-color: #ffcc00; }

        .stat-card-label {
            font-size: 11px;
            color: #788397;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .stat-card-value {
            font-size: 28px;
            font-weight: 800;
            color: #b80000;
            margin: 4px 0;
            line-height: 1.1;
        }

        .stat-card.yellow .stat-card-value { color: #850000; }

        .stat-card-desc {
            font-size: 12px;
            color: #788397;
        }

        .admin-table th {
            background: #fceaea;
            color: #b80000;
            font-weight: 700;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #f7d6d6 !important;
            padding: 12px 14px !important;
        }

        .admin-table td {
            padding: 12px 14px !important;
            font-size: 13.5px;
            vertical-align: middle !important;
            border-bottom: 1px solid #F5F5F5 !important;
        }

        .admin-table tr:last-child td { border-bottom: none !important; }

        .badge-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-status.menunggu    { background: #fff8e1; color: #f57f17; }
        .badge-status.diterima    { background: #e8f5e9; color: #2e7d32; }
        .badge-status.ditolak     { background: #ffebee; color: #c62828; }
        .badge-status.berlangsung { background: #b80000; color: #FFFFFF; }
        .badge-status.selesai     { background: #e8f5e9; color: #2e7d32; }

        .btn-admin-primary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #b80000;
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-admin-primary:hover { background: #850000; color: #FFFFFF; text-decoration: none; }

        .btn-admin-secondary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fff5f5;
            color: #b80000;
            border: 1px solid #f0c2c2;
            border-radius: 8px;
            padding: 8px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-admin-secondary:hover { background: #fceaea; color: #850000; text-decoration: none; }

        .btn-admin-gold {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ffcc00;
            color: #850000;
            border: none;
            border-radius: 8px;
            padding: 9px 18px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-admin-gold:hover { background: #e6b800; color: #850000; text-decoration: none; }

        .admin-alert {
            padding: 14px 18px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 500;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .admin-alert.info    { background: #fff8e1; border-left: 4px solid #ffcc00; color: #7c5700; }
        .admin-alert.success { background: #e8f5e9; border-left: 4px solid #2e7d32; color: #1b5e20; }
        .admin-alert.danger  { background: #ffebee; border-left: 4px solid #c62828; color: #b71c1c; }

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
            border-left: 5px solid #b80000;
            overflow: hidden;
            animation: adminToastIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            transition: opacity 0.25s ease, transform 0.25s ease;
        }
        .admin-toast.toast-success { border-left-color: #2e7d32; }
        .admin-toast.toast-error   { border-left-color: #b80000; }
        .admin-toast.toast-info    { border-left-color: #ffcc00; }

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
        .toast-error   .admin-toast-icon { background: #ffebee; color: #b80000; }
        .toast-info    .admin-toast-icon { background: #FFF8E1; color: #850000; }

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
        .admin-toast-close:hover { color: #b80000; }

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
        .toast-error   .admin-toast-bar-fill { background: #b80000; }
        .toast-info    .admin-toast-bar-fill { background: #ffcc00; }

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
            border-top: 5px solid #b80000;
            animation: adminDialogIn 0.22s ease-out forwards;
        }
        .admin-dialog-box.type-gold   { border-top-color: #ffcc00; }
        .admin-dialog-box.type-info   { border-top-color: #b80000; }
        .admin-dialog-box.type-danger { border-top-color: #c62828; }
        .admin-dialog-inner { padding: 26px 26px 22px; }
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
        .type-gold   .admin-dialog-icon { background: #FFF8E1; color: #850000; border: 1px solid #FFE082; }
        .type-info   .admin-dialog-icon { background: #fceaea; color: #b80000; }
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

        /* =====================================================
           RESPONSIVE TABLET & HP
        ===================================================== */
        @media (max-width: 900px) {
            body.sidebar-open .main-content {
                margin-left: 0;
                width: 100%;
            }
            .main-content {
                padding: 25px;
            }
            .topbar {
                margin-top: -25px;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 260px;
                padding: 20px;
                transform: translateX(-100%);
                box-shadow: 5px 0 25px rgba(0,0,0,.2);
            }
            body.sidebar-open .sidebar {
                transform: translateX(0);
            }
        }

        @media (max-width: 600px) {
            .main-content {
                padding: 20px 16px;
            }
            .topbar {
                align-items: center;
                gap: 10px;
                margin-top: -20px;
                padding: 12px 0 16px;
            }
            .profile-area { gap: 10px; }
            .profile-toggle { width: 48px; height: 48px; min-width: 48px; }
            .profile-name { font-size: 14px; }
            .profile-role { font-size: 12px; }
            .header-date {
                font-size: 11px;
                white-space: normal;
                text-align: right;
                justify-content: flex-end;
            }
            .page-heading h1 { font-size: 23px; }
            .page-heading p { font-size: 13px; line-height: 1.5; }
        }
    </style>

    @stack('styles')
</head>
<body>

    @php
        $adminUser = auth()->user();
        $namaAdmin = $adminUser->nama ?? $adminUser->name ?? 'Administrator';
        $jabatanAdmin = $adminUser->kelas_jabatan ?? 'Admin';
        $inisialAdmin = strtoupper(substr($namaAdmin, 0, 1));
    @endphp

    {{-- SIDEBAR --}}
    <aside class="sidebar" id="adminSidebar">
        <!-- LOGO SEKOLAH -->
        <div class="brand">
            <div class="brand-icon">
                <img src="{{ asset('Assets/Frontend/img/favicon.png') }}" alt="Logo SDN Dr. Samsi" style="width:100%; height:100%; object-fit:contain;">
            </div>
            <div>
                <h3>SDN DR. SAMSI</h3>
                <small>PORTAL AKADEMIK</small>
            </div>
        </div>

        <!-- PROFIL ADMIN -->
        <div class="profile">
            <div class="profile-image">
                {{ $inisialAdmin }}
            </div>
            <h3>{{ $namaAdmin }}</h3>
            <p>{{ $jabatanAdmin }}</p>
            <span class="profile-badge">
                <i class="fa fa-shield"></i>
                ADMIN
            </span>
        </div>

        <!-- MENU UTAMA -->
        <div class="sidebar-menu">
            <div class="menu-label">MENU UTAMA</div>

            <a href="{{ route('admin.dashboard') }}"
               class="menu-item {{ request()->is('admin') || request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fa fa-home"></i>
                <span>Dashboard</span>
            </a>

            <div class="menu-label">DATA SEKOLAH</div>

            <a href="{{ route('admin.guru') }}"
               class="menu-item {{ request()->routeIs('admin.guru*') ? 'active' : '' }}">
                <i class="fa fa-user"></i>
                <span>Guru</span>
            </a>

            <a href="{{ route('admin.kelas') }}"
               class="menu-item {{ request()->routeIs('admin.kelas*') ? 'active' : '' }}">
                <i class="fa fa-building-o"></i>
                <span>Kelas &amp; Wali Kelas</span>
            </a>

            <a href="{{ route('admin.murid') }}"
               class="menu-item {{ request()->routeIs('admin.murid*') || request()->routeIs('admin.siswa*') ? 'active' : '' }}">
                <i class="fa fa-users"></i>
                <span>Murid</span>
            </a>

            <a href="{{ route('admin.mapel') }}"
               class="menu-item {{ request()->routeIs('admin.mapel*') ? 'active' : '' }}">
                <i class="fa fa-book"></i>
                <span>Mata Pelajaran</span>
            </a>

            <a href="{{ route('admin.nilai') }}"
               class="menu-item {{ request()->routeIs('admin.nilai*') ? 'active' : '' }}">
                <i class="fa fa-line-chart"></i>
                <span>Pengelolaan Nilai</span>
            </a>

            <div class="menu-label">DOKUMEN &amp; INFORMASI</div>

            <a href="{{ route('admin.arsip') }}"
               class="menu-item {{ request()->routeIs('admin.arsip*') ? 'active' : '' }}">
                <i class="fa fa-archive"></i>
                <span>Arsip Sekolah</span>
            </a>

            <a href="{{ route('admin.pengumuman') }}"
               class="menu-item {{ request()->routeIs('admin.pengumuman*') ? 'active' : '' }}">
                <i class="fa fa-bullhorn"></i>
                <span>Pengumuman</span>
            </a>
        </div>

        <!-- TOMBOL KELUAR -->
        <div class="sidebar-logout">
            <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                @csrf
                <button type="submit" class="logout-button">
                    <i class="fa fa-sign-out"></i>
                    <span class="logout-text">Keluar dari Akun</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- KONTEN UTAMA --}}
    <main class="main-content">

        {{-- HEADER TOPBAR --}}
        <header class="topbar">
            <div class="profile-area">
                <button
                    type="button"
                    class="profile-toggle"
                    id="profileToggle"
                    aria-label="Buka menu"
                    aria-expanded="true"
                >
                    <i class="fa fa-user"></i>
                </button>

                <div class="profile-info">
                    <span class="profile-name">{{ $namaAdmin }}</span>
                    <span class="profile-role">{{ $jabatanAdmin }}</span>
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; justify-content:flex-end;">
                <div class="header-date">
                    <i class="fa fa-calendar"></i>
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </div>

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" style="
                        display:inline-flex; align-items:center; gap:6px;
                        padding:8px 16px; border-radius:10px;
                        background:#b40000; color:#ffffff; border:none;
                        font-size:13px; font-weight:600; cursor:pointer;
                        transition:background 0.2s;
                    " onmouseover="this.style.background='#8b0000';" onmouseout="this.style.background='#b40000';">
                        <i class="fa fa-sign-out"></i> Keluar
                    </button>
                </form>
            </div>
        </header>

        {{-- JUDUL HALAMAN --}}
        <div class="page-heading" style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;">
            <div>
                <h1>@yield('page-title', 'Dashboard Admin')</h1>
                <p>Selamat datang di sistem informasi akademik SDN Dr. Samsi.</p>
            </div>

            @if (!request()->is('admin') && !request()->routeIs('admin.dashboard'))
                <a href="{{ route('admin.dashboard') }}" style="
                    display:inline-flex; align-items:center; gap:8px;
                    padding:10px 18px; border-radius:10px;
                    background:#ffffff; color:#b40000; border:1px solid #f0c2c2;
                    font-size:13px; font-weight:700; text-decoration:none;
                    box-shadow:0 2px 6px rgba(0,0,0,0.05);
                    transition:all 0.2s;
                " onmouseover="this.style.background='#fff5f5';" onmouseout="this.style.background='#ffffff';">
                    <i class="fa fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            @endif
        </div>

        {{-- FLASH ALERTS --}}
        @if(session('success'))
            <div class="admin-alert success">
                <i class="fa fa-check-circle" style="color:#2e7d32; font-size:16px;"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="admin-alert danger">
                <i class="fa fa-exclamation-circle" style="color:#c62828; font-size:16px;"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="admin-alert danger">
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

        {{-- KONTEN HALAMAN --}}
        @yield('content')

        {{-- FOOTER --}}
        <footer class="main-footer">
            &copy; {{ date('Y') }} SDN Dr. Samsi.
            Seluruh hak cipta dilindungi.
        </footer>

    </main>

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
        // JALANKAN SEBELUM HALAMAN SELESAI DIMUAT (SAMAKAN DENGAN LAYOUT MURID)
        (function () {
            const sidebarStatus = localStorage.getItem('adminSidebarOpen');
            if (sidebarStatus === null || sidebarStatus === 'true') {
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

            if (profileToggle) {
                profileToggle.setAttribute(
                    'aria-expanded',
                    document.body.classList.contains('sidebar-open')
                );

                profileToggle.addEventListener('click', function () {
                    document.body.classList.toggle('sidebar-open');
                    const sidebarOpen = document.body.classList.contains('sidebar-open');
                    localStorage.setItem('adminSidebarOpen', sidebarOpen);
                    profileToggle.setAttribute('aria-expanded', sidebarOpen);
                });
            }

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

            titleEl.textContent    = opts.title || 'Konfirmasi Tindakan';
            msgEl.textContent      = opts.message || 'Apakah Anda yakin ingin melanjutkan?';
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
            titleEl.textContent     = opts.title || 'Informasi';
            msgEl.textContent       = opts.message || '';
            cancelBtn.style.display = 'none';
            confirmBtn.className    = 'btn-admin-primary';
            confirmBtn.textContent  = 'Mengerti';
            confirmBtn.onclick      = closeAdminDialog;

            backdrop.style.display = 'flex';
        }

        function adminConfirmForm(formEl, opts) {
            opts = opts || {};
            opts.onConfirm = function() { formEl.submit(); };
            adminConfirm(opts);
            return false;
        }

        function showAdminConfirm(opts) {
            return adminConfirm(opts);
        }
    </script>

    @stack('scripts')
</body>
</html>
