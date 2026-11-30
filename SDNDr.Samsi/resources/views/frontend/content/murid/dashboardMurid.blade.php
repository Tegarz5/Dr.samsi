
@extends('layouts.Frontend.murid')

@section('title', 'Dashboard Murid')

@section('page-heading', 'Dashboard Murid')

@push('styles')
<style>

/* =====================================
   ANIMATION
===================================== */

@keyframes fadeIn {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-15px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* =====================================
   DASHBOARD CONTENT
===================================== */

.dashboard-content {
    background: #edf0f4;
    padding: 24px;
    border-radius: 18px;
    animation: fadeIn 0.7s ease both;
}


/* =====================================
   WELCOME CARD - WARNA AWAL
===================================== */

.welcome-card {
    background: linear-gradient(120deg, #b80000, #e32626);
    padding: 35px;
    border-radius: 17px;
    color: white;
    margin-bottom: 35px;

    border-left: none;

    box-shadow: 0 10px 25px rgba(184, 0, 0, .12);

    animation: slideDown 0.7s ease both;
}

.welcome-card h1 {
    font-size: 25px;
    color: white;
    margin-bottom: 12px;
}

.welcome-card p {
    color: rgba(255, 255, 255, .9);
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 0;
}


/* =====================================
   SECTION HEADING
===================================== */

.section-heading {
    margin-bottom: 22px;
    animation: slideDown 0.7s ease both;
    animation-delay: 0.15s;
}

.section-heading h2 {
    font-size: 20px;
    font-weight: 800;
    margin-bottom: 7px;
    color: #263247;
}

.section-heading p {
    color: #788397;
    font-size: 13px;
    margin-bottom: 0;
}

/* =====================================
   GRID
===================================== */

.action-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    width: 100%;
    max-width: 950px;
    margin: 0 auto;
}

/* =====================================
   ACTION CARD
===================================== */

.action-card {
    background: #ffffff;
    padding: 20px;
    border-radius: 15px;

    border: 1px solid #e1e5eb;

    box-shadow: 0 3px 12px rgba(30, 42, 65, .04);

    transition: transform .3s ease, box-shadow .3s ease;

    display: flex;
    flex-direction: column;

    height: 250px;
    min-height: 250px;

    opacity: 0;
    animation: slideUp 0.7s ease forwards;
}

/* Animasi kartu muncul bergantian */

.action-card:nth-child(1) {
    animation-delay: 0.2s;
}

.action-card:nth-child(2) {
    animation-delay: 0.35s;
}

.action-card:nth-child(3) {
    animation-delay: 0.5s;
}

.action-card:nth-child(4) {
    animation-delay: 0.65s;
}

/* Efek hover kartu */

.action-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(30, 42, 65, .09);
}

/* =====================================
   ICON
===================================== */

.action-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;

    display: flex;
    justify-content: center;
    align-items: center;

    font-size: 21px;
    margin-bottom: 15px;

    transition: transform .3s ease;
}

.action-card:hover .action-icon {
    transform: scale(1.1);
}

/* ICON NILAI */

.icon-nilai {
    background: #fceaea;
    color: #b80000;
}

/* ICON ABSENSI */

.icon-absensi {
    background: #e6f0eb;
    color: #176b45;
}

/* ICON ULASAN */

.icon-ulasan {
    background: #f8f0df;
    color: #a66a00;
}

/* ICON KHS */

.icon-khs {
    background: #eee9f7;
    color: #7041b8;
}

/* =====================================
   CARD TEXT
===================================== */

.action-card h3 {
    font-size: 17px;
    margin-bottom: 10px;
    color: #263247;
}

.action-card p {
    font-size: 12px;
    line-height: 1.7;
    color: #788397;

    flex: 1;
    margin-bottom: 20px;
}

/* =====================================
   BUTTON
===================================== */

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
    opacity: .85;
    color: white;
    text-decoration: none;
    transform: translateY(-2px);
}

/* BUTTON NILAI */

.button-nilai {
    background: #b80000;
}

/* BUTTON ABSENSI */

.button-absensi {
    background: #176b45;
}

/* BUTTON ULASAN */

.button-ulasan {
    background: #a66a00;
}

/* BUTTON KHS */

.button-khs {
    background: #7041b8;
}

/* =====================================
   RESPONSIVE TABLET & HP
===================================== */

@media(max-width: 700px) {

    .dashboard-content {
        padding: 14px;
        border-radius: 14px;
    }

    .action-grid {
        grid-template-columns: 1fr;
    }

    .action-card {
        min-height: 250px;
    }

    .welcome-card {
        padding: 23px 18px;
    }

    .welcome-card h1 {
        font-size: 21px;
    }

}

/* =====================================
   REDUCE MOTION
===================================== */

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

<div class="dashboard-content">

    {{-- =================================
         WELCOME CARD
    ================================== --}}

    <div class="welcome-card">

        <h1>
            Selamat Datang,
            {{ auth()->user()->nama ?? auth()->user()->name ?? 'Murid' }}!
        </h1>

        <p>
            Selamat datang di dashboard murid SDN Dr. Samsi.
            Silakan gunakan layanan yang tersedia untuk melihat
            informasi akademik dan memberikan ulasan kepada guru.
        </p>

    </div>


    {{-- =================================
         SECTION HEADING
    ================================== --}}

    <div class="section-heading">

        <h2>Layanan Akademik</h2>

        <p>
            Pilih layanan yang ingin kamu akses.
        </p>

    </div>


    {{-- =================================
         GRID LAYANAN AKADEMIK
    ================================== --}}

    <div class="action-grid">


        {{-- KARTU NILAI --}}

        <div class="action-card">

            <div class="action-icon icon-nilai">
                <i class="fa fa-bar-chart"></i>
            </div>

            <h3>Lihat Nilai</h3>

            <p>
                Periksa hasil belajar, nilai tugas, ujian,
                dan nilai mata pelajaran.
            </p>

            <a href="{{ route('murid.nilai.index') }}"
               class="action-button button-nilai">

                <i class="fa fa-eye"></i>
                Lihat Nilai
                <i class="fa fa-arrow-right"></i>

            </a>

        </div>


        {{-- KARTU ABSENSI --}}

        <div class="action-card">

            <div class="action-icon icon-absensi">
                <i class="fa fa-calendar"></i>
            </div>

            <h3>Lihat Absensi</h3>

            <p>
                Periksa riwayat kehadiran dan status absensi
                selama kegiatan belajar.
            </p>

            <a href="{{ route('murid.absensi.index') }}"
               class="action-button button-absensi">

                <i class="fa fa-calendar"></i>
                Lihat Absensi
                <i class="fa fa-arrow-right"></i>

            </a>

        </div>


        {{-- KARTU ULASAN --}}

        <div class="action-card">

            <div class="action-icon icon-ulasan">
                <i class="fa fa-commenting"></i>
            </div>

            <h3>Ulasan untuk Guru</h3>

            <p>
                Berikan penilaian, saran, dan masukan
                mengenai proses pembelajaran guru.
            </p>

            <a href="{{ route('murid.ulasan.create') }}"
               class="action-button button-ulasan">

                <i class="fa fa-pencil"></i>
                Isi Form Ulasan
                <i class="fa fa-arrow-right"></i>

            </a>

        </div>


        {{-- KARTU KHS --}}

        <div class="action-card">

            <div class="action-icon icon-khs">
                <i class="fa fa-graduation-cap"></i>
            </div>

            <h3>Kartu Hasil Studi</h3>

            <p>
                Lihat hasil studi dan rekap nilai akademik
                berdasarkan mata pelajaran dan semester.
            </p>

            <a href="{{ route('murid.khs.index') }}"
               class="action-button button-khs">

                <i class="fa fa-file-text"></i>
                Lihat Kartu Hasil Studi
                <i class="fa fa-arrow-right"></i>

            </a>

        </div>


    </div>

</div>

@endsection
