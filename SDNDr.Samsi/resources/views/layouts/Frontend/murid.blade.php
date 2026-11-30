
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard Murid') - SDN Dr. Samsi</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    @include('layouts.Frontend.style')

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fa;
            color: #263247;
        }

        /* AREA KONTEN UTAMA */
        .main-content {
            margin-left: 0;
            width: 100%;
            min-height: 100vh;
            padding: 30px 35px;
            transition: margin-left .35s ease, width .35s ease;
        }

        /* KETIKA SIDEBAR TERBUKA */
        body.sidebar-open .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
        }

        /* MATIKAN ANIMASI SAAT BERPINDAH HALAMAN */
        body.no-sidebar-transition .main-content {
            transition: none !important;
        }

        /* =================================
           HEADER TETAP DI ATAS SAAT SCROLL
        ================================= */

        .topbar {
            position: sticky;
            top: 0;
            z-index: 1000;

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

        /* AREA PROFIL */
        .profile-area {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        /* FOTO PROFIL */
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

        .profile-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        /* NAMA USER */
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

        /* TANGGAL */
        .header-date {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 14px;
            color: #263247;
            white-space: nowrap;
        }

        /* JUDUL HALAMAN */
        .page-heading {
            margin-bottom: 28px;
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

        /* FOOTER */
        .main-footer {
            margin-top: 40px;
            padding: 18px 0;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            color: #888;
            font-size: 13px;
        }

        /* RESPONSIVE TABLET */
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

        /* RESPONSIVE HP */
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

            .profile-area {
                gap: 10px;
            }

            .profile-toggle {
                width: 48px;
                height: 48px;
                min-width: 48px;
            }

            .profile-name {
                font-size: 14px;
            }

            .profile-role {
                font-size: 12px;
            }

            .header-date {
                font-size: 11px;
                white-space: normal;
                text-align: right;
                justify-content: flex-end;
            }

            .page-heading h1 {
                font-size: 23px;
            }

            .page-heading p {
                font-size: 13px;
                line-height: 1.5;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    {{-- SIDEBAR --}}
    @include('frontend.content.murid.sidebarMurid')

    {{-- KONTEN UTAMA --}}
    <main class="main-content">

        {{-- HEADER --}}
        <header class="topbar">

            <div class="profile-area">

                {{-- FOTO PROFIL --}}
                <button
                    type="button"
                    class="profile-toggle"
                    id="profileToggle"
                    aria-label="Buka menu"
                    aria-expanded="false"
                >
                    @if (auth()->check() && auth()->user()->foto)
                        <img
                            src="{{ asset('storage/' . auth()->user()->foto) }}"
                            alt="Foto Profil"
                            class="profile-photo"
                        >
                    @else
                        <i class="fa fa-user"></i>
                    @endif
                </button>

                {{-- NAMA USER --}}
                <div class="profile-info">
                    <span class="profile-name">
                        {{ auth()->user()->nama ?? auth()->user()->name ?? 'Nama Murid' }}
                    </span>

                    <span class="profile-role">
                        {{ auth()->user()->kelas_jabatan ?? 'Murid' }}
                    </span>
                </div>

            </div>

            {{-- TANGGAL & LOGOUT --}}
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
                <h1>
                    @yield('page-heading', 'Dashboard Murid')
                </h1>

                <p>
                    Selamat datang di sistem informasi akademik SDN Dr. Samsi.
                </p>
            </div>

            @if (!request()->routeIs('dashboard.murid'))
                <a href="{{ route('dashboard.murid') }}" style="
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

        {{-- KONTEN SETIAP HALAMAN --}}
        @yield('content')

        {{-- FOOTER --}}
        <footer class="main-footer">
            &copy; {{ date('Y') }} SDN Dr. Samsi.
            Seluruh hak cipta dilindungi.
        </footer>

    </main>

    {{-- JAVASCRIPT SIDEBAR --}}
    <script>

        // JALANKAN SEBELUM HALAMAN SELESAI DIMUAT
        (function () {

            const sidebarStatus = localStorage.getItem('muridSidebarOpen');

            if (sidebarStatus === 'true') {
                document.body.classList.add('sidebar-open');
            }

            document.body.classList.add('no-sidebar-transition');

        })();

        document.addEventListener('DOMContentLoaded', function () {

            const profileToggle = document.getElementById('profileToggle');

            // AKTIFKAN KEMBALI ANIMASI
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    document.body.classList.remove('no-sidebar-transition');
                });
            });

            if (!profileToggle) return;

            profileToggle.setAttribute(
                'aria-expanded',
                document.body.classList.contains('sidebar-open')
            );

            // TOMBOL BUKA/TUTUP SIDEBAR
            profileToggle.addEventListener('click', function () {

                document.body.classList.toggle('sidebar-open');

                const sidebarOpen =
                    document.body.classList.contains('sidebar-open');

                localStorage.setItem(
                    'muridSidebarOpen',
                    sidebarOpen
                );

                profileToggle.setAttribute(
                    'aria-expanded',
                    sidebarOpen
                );

            });

        });

    </script>

    @stack('scripts')

</body>
</html>
