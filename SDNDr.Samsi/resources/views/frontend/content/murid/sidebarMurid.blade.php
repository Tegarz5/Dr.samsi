@php
    $user = auth()->user();

    $namaMurid = $user->nama ?? $user->name ?? 'Murid';
    $kelasMurid = $user->kelas_jabatan ?? $user->kelas ?? 'Murid';
    $inisial = strtoupper(substr($namaMurid, 0, 1));
@endphp

<style>

/* =====================================================
   SIDEBAR UTAMA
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
    overflow: hidden;

    box-shadow: 4px 0 25px rgba(0,0,0,.15);

    transform: translateX(-100%);
    transition: transform .35s ease;
}

body.sidebar-open .sidebar {
    transform: translateX(0);
}

/* Matikan animasi hanya ketika halaman sedang dimuat */
body.no-sidebar-transition .sidebar {
    transition: none !important;
}

/* =====================================================
   AREA SCROLL SIDEBAR (SCROLLBAR TERSEMBUNYI)
===================================================== */

.sidebar .sidebar-scroll {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    display: flex;
    flex-direction: column;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* Edge / IE lama */
}

.sidebar .sidebar-scroll::-webkit-scrollbar {
    display: none; /* Chrome, Safari, Edge */
}

/* =====================================================
   LOGO SEKOLAH (TETAP DIAM DI ATAS)
===================================================== */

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

/* =====================================================
   PROFIL MURID
===================================================== */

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
    overflow: hidden;
}

.sidebar .profile-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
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

/* =====================================================
   MENU SIDEBAR
===================================================== */

.sidebar .sidebar-menu {
    margin-top: 30px;
    flex: 1;
}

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

/* Hover menu */
.sidebar .menu-item:hover {
    background: rgba(255,255,255,.15);
    color: #ffdf4d;
    transform: translateX(4px);
}

/* Menu aktif */
.sidebar .menu-item.active {
    background: #fff;
    color: #b80000;
    font-weight: 700;
    box-shadow: 0 5px 15px rgba(0,0,0,.12);
}

.sidebar .menu-item.active i {
    color: #c00016;
}

/* =====================================================
   TOMBOL KELUAR
===================================================== */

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
   RESPONSIVE HP
===================================================== */

@media(max-width: 700px) {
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

</style>


<!-- =====================================================
     SIDEBAR HTML
===================================================== -->

<aside class="sidebar" id="muridSidebar">

    <!-- LOGO SEKOLAH (TETAP DI ATAS) -->
    <div class="brand">
        <div class="brand-icon" style="background:#FFFFFF; border:2px solid #FFD700; padding:4px;">
            <img src="{{ asset('Assets/Frontend/img/favicon.png') }}" alt="Logo SDN Dr. Samsi" style="width:100%; height:100%; object-fit:contain;">
        </div>

        <div>
            <h3>SDN DR. SAMSI</h3>
            <small>PORTAL AKADEMIK</small>
        </div>
    </div>

    <!-- AREA YANG BISA DI-SCROLL -->
    <div class="sidebar-scroll" id="muridSidebarScroll">

        <!-- PROFIL MURID -->
        <div class="profile">
            <div class="profile-image">
                {{ $inisial }}
            </div>

            <h3>{{ $namaMurid }}</h3>
            <p>{{ $kelasMurid }}</p>

            <span class="profile-badge">
                <i class="fa fa-user"></i>
                MURID
            </span>
        </div>

        <!-- MENU UTAMA -->
        <div class="sidebar-menu">

            <div class="menu-label">
                MENU UTAMA
            </div>

            <a href="{{ route('dashboard.murid') }}"
               class="menu-item {{ request()->routeIs('dashboard.murid') ? 'active' : '' }}">
                <i class="fa fa-home"></i>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('murid.nilai.index') }}"
               class="menu-item {{ request()->routeIs('murid.nilai.*') ? 'active' : '' }}">
                <i class="fa fa-bar-chart"></i>
                <span>Lihat Nilai</span>
            </a>

            <a href="{{ route('murid.absensi.index') }}"
               class="menu-item {{ request()->routeIs('murid.absensi.*') ? 'active' : '' }}">
                <i class="fa fa-calendar-check-o"></i>
                <span>Lihat Absensi</span>
            </a>

            <a href="{{ route('murid.ulasan.create') }}"
               class="menu-item {{ request()->routeIs('murid.ulasan.*') ? 'active' : '' }}">
                <i class="fa fa-commenting"></i>
                <span>Ulasan Guru</span>
            </a>

        </div>

        <!-- TOMBOL KELUAR -->
        <div class="sidebar-logout">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <i class="fa fa-sign-out"></i>

                    <span class="logout-text">
                        Keluar dari Akun
                    </span>
                </button>

            </form>

        </div>

    </div>

</aside>

<!-- =====================================================
     SIMPAN & PULIHKAN POSISI SCROLL SIDEBAR
===================================================== -->
<script>
    (function () {
        const scrollEl = document.getElementById('muridSidebarScroll');
        if (!scrollEl) return;

        const storageKey = 'muridSidebarScrollPos';

        // Langsung pulihkan posisi scroll sebelum tampilan dirender penuh
        const savedPos = sessionStorage.getItem(storageKey);
        if (savedPos !== null) {
            scrollEl.scrollTop = parseInt(savedPos, 10) || 0;
        }

        // Simpan posisi setiap kali sidebar di-scroll
        scrollEl.addEventListener('scroll', function () {
            sessionStorage.setItem(storageKey, scrollEl.scrollTop);
        });

        // Pastikan posisi tersimpan tepat saat tombol menu ditekan
        scrollEl.querySelectorAll('.menu-item').forEach(function (link) {
            link.addEventListener('click', function () {
                sessionStorage.setItem(storageKey, scrollEl.scrollTop);
            });
        });
    })();
</script>