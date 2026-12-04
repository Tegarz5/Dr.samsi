@extends('layouts.Admin.app')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@push('styles')
<style>
    @keyframes fadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(25px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-15px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .dashboard-content {
        background: #edf0f4;
        padding: 24px;
        border-radius: 18px;
        animation: fadeIn 0.7s ease both;
    }

    .welcome-card {
        background: linear-gradient(120deg, #b80000, #e32626);
        padding: 35px;
        border-radius: 17px;
        color: white;
        margin-bottom: 28px;
        box-shadow: 0 10px 25px rgba(184, 0, 0, .12);
        animation: slideDown 0.7s ease both;
    }

    .welcome-card h1 {
        font-size: 25px;
        font-weight: 700;
        color: white;
        margin: 0 0 12px;
    }

    .welcome-card p {
        color: rgba(255, 255, 255, .9);
        font-size: 14px;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .section-heading {
        max-width: 950px;
        margin: 0 auto 22px;
        animation: slideDown 0.7s ease both;
        animation-delay: 0.15s;
    }

    .section-heading h2 {
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 7px;
        color: #263247;
    }

    .section-heading p {
        color: #788397;
        font-size: 13px;
        margin-bottom: 0;
    }

    .action-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        width: 100%;
        max-width: 950px;
        margin: 0 auto;
    }

    .action-card {
        background: #ffffff;
        padding: 22px;
        border-radius: 15px;
        border: 1px solid #e1e5eb;
        box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
        transition: transform .3s ease, box-shadow .3s ease;
        display: flex;
        flex-direction: column;
        min-height: 250px;
        opacity: 0;
        animation: slideUp 0.7s ease forwards;
    }

    .action-card:nth-child(1) { animation-delay: 0.15s; }
    .action-card:nth-child(2) { animation-delay: 0.25s; }
    .action-card:nth-child(3) { animation-delay: 0.35s; }
    .action-card:nth-child(4) { animation-delay: 0.45s; }
    .action-card:nth-child(5) { animation-delay: 0.55s; }
    .action-card:nth-child(6) { animation-delay: 0.65s; }

    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(30, 42, 65, .09);
    }

    .action-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .action-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 21px;
        transition: transform .3s ease;
    }

    .action-card:hover .action-icon {
        transform: scale(1.1);
    }

    .action-stat-pill {
        font-size: 12px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        background: #f4f6fa;
        color: #263247;
    }

    .icon-guru       { background: #fceaea; color: #b80000; }
    .icon-kelas      { background: #e6f0eb; color: #176b45; }
    .icon-murid      { background: #f8f0df; color: #a66a00; }
    .icon-mapel      { background: #eee9f7; color: #7041b8; }
    .icon-arsip      { background: #e3f2fd; color: #1565c0; }
    .icon-pengumuman { background: #fceaea; color: #b80000; }

    .action-card h3 {
        font-size: 17px;
        font-weight: 700;
        margin: 0 0 10px;
        color: #263247;
    }

    .action-card p {
        font-size: 12.5px;
        line-height: 1.7;
        color: #788397;
        flex: 1;
        margin: 0 0 20px;
    }

    .action-button {
        display: block;
        width: 100%;
        padding: 12px;
        text-align: center;
        border-radius: 8px;
        text-decoration: none;
        color: white;
        font-size: 12px;
        font-weight: bold;
        transition: .25s ease;
    }

    .action-button:hover {
        opacity: .88;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .button-guru       { background: #b80000; }
    .button-kelas      { background: #176b45; }
    .button-murid      { background: #a66a00; }
    .button-mapel      { background: #7041b8; }
    .button-arsip      { background: #1565c0; }
    .button-pengumuman { background: #b80000; }

    .pengumuman-box {
        max-width: 950px;
        margin: 0 auto 28px;
        background: #ffffff;
        padding: 22px 24px;
        border-radius: 15px;
        border: 1px solid #e1e5eb;
        box-shadow: 0 3px 12px rgba(30, 42, 65, .04);
    }

    @media (max-width: 700px) {
        .dashboard-content {
            padding: 14px;
            border-radius: 14px;
        }
        .action-grid {
            grid-template-columns: 1fr;
        }
        .action-card {
            min-height: 230px;
        }
        .welcome-card {
            padding: 23px 18px;
        }
        .welcome-card h1 {
            font-size: 21px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .dashboard-content,
        .welcome-card,
        .section-heading,
        .action-card {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
            transition: none !important;
        }
        .action-card:hover {
            transform: none;
        }
    }
</style>
@endpush

@section('content')
@php
    $totalSiswaVal      = $totalSiswa ?? 0;
    $totalGuruVal       = $totalGuru ?? 0;
    $totalRombelVal     = $totalRombel ?? 0;
    $totalMapelVal      = $totalMapel ?? 0;
    $totalArsipVal      = $totalArsip ?? 0;
    $totalPengumumanVal = $totalPengumuman ?? 0;
    $agendaAdmin        = $agenda ?? [];
    $namaAdmin          = auth()->user()->nama ?? auth()->user()->name ?? 'Administrator';
@endphp

<div class="dashboard-content">

    {{-- WELCOME CARD --}}
    <div class="welcome-card">
        <h1>Selamat Datang, {{ $namaAdmin }}!</h1>
        <p>
            Selamat datang di dashboard admin SDN Dr. Samsi.
            Silakan gunakan layanan yang tersedia untuk mengelola data guru, kelas, murid,
            mata pelajaran, arsip sekolah, dan pengumuman akademik.
        </p>
    </div>

    {{-- NOTIFIKASI DINAMIS --}}
    @if(!empty($notifikasiTerbaru))
    <div class="admin-alert info" style="max-width:950px; margin:0 auto 24px;">
        <i class="fa fa-bell" style="color:#a66a00; font-size:16px; margin-top:2px; flex-shrink:0;"></i>
        <span>
            <strong>Notifikasi Terbaru:</strong>
            @foreach($notifikasiTerbaru as $idx => $notif)
                <a href="{{ $notif['url'] }}" style="color:#7c5700; font-weight:700; text-decoration:underline;">{{ $notif['teks'] }}</a>@if($idx < count($notifikasiTerbaru) - 1), @endif
            @endforeach
            .
        </span>
    </div>
    @endif

    {{-- PENGUMUMAN TERBARU --}}
    <div class="pengumuman-box">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; padding-bottom:10px; border-bottom:2px solid #fceaea;">
            <h4 style="margin:0; font-size:16px; font-weight:800; color:#b80000; display:flex; align-items:center; gap:8px;">
                <i class="fa fa-bullhorn"></i> Pengumuman Terbaru
            </h4>
            <a href="{{ route('admin.pengumuman') }}" style="font-size:12px; font-weight:700; color:#b80000; text-decoration:none;">
                Kelola &rarr;
            </a>
        </div>
        <ul style="list-style:none; padding:0; margin:0;">
            @forelse ($agendaAdmin as $agenda)
                <li style="padding:10px 0; border-bottom:1px dashed #f0e0e0; display:flex; gap:12px; align-items:center;">
                    <div style="flex-shrink:0; width:38px; height:38px; border-radius:10px; background:#fceaea; display:flex; align-items:center; justify-content:center;">
                        <i class="fa fa-calendar" style="color:#b80000; font-size:14px;"></i>
                    </div>
                    <div>
                        <div style="font-size:11px; color:#b80000; font-weight:700; margin-bottom:2px;">{{ $agenda['tgl'] }}</div>
                        <div style="font-size:13.5px; color:#263247; font-weight:600; line-height:1.35;">{{ $agenda['judul'] }}</div>
                    </div>
                </li>
            @empty
                <li style="padding:14px 0; text-align:center; color:#788397; font-size:13px;">Belum ada pengumuman.</li>
            @endforelse
        </ul>
    </div>

    {{-- SECTION HEADING --}}
    <div class="section-heading">
        <h2>Layanan Administrasi</h2>
        <p>Pilih layanan pengelolaan data yang ingin Anda akses.</p>
    </div>

    {{-- GRID LAYANAN ADMIN --}}
    <div class="action-grid">

        {{-- KARTU DATA GURU --}}
        <div class="action-card">
            <div class="action-card-top">
                <div class="action-icon icon-guru">
                    <i class="fa fa-user"></i>
                </div>
                <span class="action-stat-pill">{{ $totalGuruVal }} Guru</span>
            </div>
            <h3>Data Guru</h3>
            <p>
                Kelola akun tenaga pengajar, NIP, username login,
                serta pengaturan password dan status akun guru.
            </p>
            <a href="{{ route('admin.guru') }}" class="action-button button-guru">
                <i class="fa fa-user"></i>
                Kelola Data Guru
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        {{-- KARTU KELAS & WALI KELAS --}}
        <div class="action-card">
            <div class="action-card-top">
                <div class="action-icon icon-kelas">
                    <i class="fa fa-building-o"></i>
                </div>
                <span class="action-stat-pill">{{ $totalRombelVal }} Kelas</span>
            </div>
            <h3>Kelas &amp; Wali Kelas</h3>
            <p>
                Atur daftar rombongan belajar, tingkat kelas, tahun ajaran,
                dan penugasan wali kelas di setiap tahun ajaran.
            </p>
            <a href="{{ route('admin.kelas') }}" class="action-button button-kelas">
                <i class="fa fa-building-o"></i>
                Kelola Kelas &amp; Wali Kelas
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        {{-- KARTU DATA MURID --}}
        <div class="action-card">
            <div class="action-card-top">
                <div class="action-icon icon-murid">
                    <i class="fa fa-users"></i>
                </div>
                <span class="action-stat-pill">{{ $totalSiswaVal }} Murid Aktif</span>
            </div>
            <h3>Data Murid &amp; Kenaikan Kelas</h3>
            <p>
                Kelola data peserta didik, NISN, akun login murid,
                serta proses kenaikan kelas atau kelulusan massal.
            </p>
            <a href="{{ route('admin.murid') }}" class="action-button button-murid">
                <i class="fa fa-users"></i>
                Kelola Data Murid
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        {{-- KARTU MATA PELAJARAN --}}
        <div class="action-card">
            <div class="action-card-top">
                <div class="action-icon icon-mapel">
                    <i class="fa fa-book"></i>
                </div>
                <span class="action-stat-pill">{{ $totalMapelVal }} Mapel Aktif</span>
            </div>
            <h3>Mata Pelajaran</h3>
            <p>
                Kelola daftar mata pelajaran kurikulum, kode mapel,
                nilai KKM, jam pelajaran, dan status keaktifan.
            </p>
            <a href="{{ route('admin.mapel') }}" class="action-button button-mapel">
                <i class="fa fa-book"></i>
                Kelola Mata Pelajaran
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        {{-- KARTU ARSIP SEKOLAH --}}
        <div class="action-card">
            <div class="action-card-top">
                <div class="action-icon icon-arsip">
                    <i class="fa fa-archive"></i>
                </div>
                <span class="action-stat-pill">{{ $totalArsipVal }} Arsip</span>
            </div>
            <h3>Arsip Sekolah</h3>
            <p>
                Simpan, cari, unduh, perbarui, dan kelola dokumen penting
                sekolah seperti rapor, surat, PPDB, dan arsip nilai.
            </p>
            <a href="{{ route('admin.arsip') }}" class="action-button button-arsip">
                <i class="fa fa-archive"></i>
                Kelola Arsip Sekolah
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>

        {{-- KARTU PENGUMUMAN --}}
        <div class="action-card">
            <div class="action-card-top">
                <div class="action-icon icon-pengumuman">
                    <i class="fa fa-bullhorn"></i>
                </div>
                <span class="action-stat-pill">{{ $totalPengumumanVal }} Pengumuman</span>
            </div>
            <h3>Pengumuman Sekolah</h3>
            <p>
                Publikasikan, perbarui, dan hapus pengumuman resmi sekolah
                untuk guru, murid, maupun seluruh warga sekolah.
            </p>
            <a href="{{ route('admin.pengumuman') }}" class="action-button button-pengumuman">
                <i class="fa fa-bullhorn"></i>
                Kelola Pengumuman
                <i class="fa fa-arrow-right"></i>
            </a>
        </div>

    </div>

</div>
@endsection
