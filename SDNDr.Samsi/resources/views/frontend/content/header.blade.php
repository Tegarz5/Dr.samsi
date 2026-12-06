<div id="header2" class="header4-area" style="background:#FFFFFF !important; border-bottom:3px solid #CC0000; box-shadow:0 2px 12px rgba(0,0,0,0.06);">
    <div class="main-menu-area" id="sticker" style="background:#FFFFFF !important; border-bottom:none !important;">
        <div class="container">
            <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 0;">

                <!-- Brand / Nama Sekolah -->
                <a href="{{ url('/') }}" style="display:flex; align-items:center; gap:12px; text-decoration:none;">
                    <div style="width:46px; height:46px; background:#FFFFFF; border:2px solid #CC0000; border-radius:12px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 12px rgba(204,0,0,0.16); padding:4px; flex-shrink:0;">
                        <img src="{{ asset('Assets/Frontend/img/favicon.png') }}" alt="Logo SDN Dr. Samsi" style="width:100%; height:100%; object-fit:contain;">
                    </div>
                    <div style="line-height:1.2;">
                        <div style="font-size:18px; font-weight:800; color:#8B0000; letter-spacing:0.5px;">SDN DR. SAMSI</div>
                        <div style="font-size:11px; color:#666666; font-weight:500;">Sekolah Dasar Negeri</div>
                    </div>
                </a>

                <!-- Menu Kanan (Desktop) -->
                <nav id="desktop-nav" class="hidden-xs" style="margin:0;">
                    <ul style="display:flex; align-items:center; gap:12px; list-style:none; margin:0; padding:0;">
                        <li class="nav-dropdown-parent {{ request()->is('profile-sekolah') || request()->is('visi-dan-misi') ? 'active' : '' }}" style="position:relative;">
                            <a href="{{ route('profile.sekolah') }}" class="nav-tentang-btn">
                                <span class="nav-tentang-dot"></span>
                                Tentang Sekolah
                                <i class="fa fa-caret-down nav-caret"></i>
                            </a>
                            <ul class="nav-dropdown-list">
                                <li class="{{ request()->is('profile-sekolah') ? 'sub-active' : '' }}">
                                    <a href="{{ route('profile.sekolah') }}">
                                        <span class="sub-icon"><i class="fa fa-university"></i></span>
                                        <span>Profile Sekolah</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('visi-dan-misi') ? 'sub-active' : '' }}">
                                    <a href="{{ route('visimisi.sekolah') }}">
                                        <span class="sub-icon"><i class="fa fa-bullseye"></i></span>
                                        <span>Visi dan Misi</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="nav-login-btn">
                                <i class="fa fa-sign-in" style="margin-right:6px;"></i>Login
                            </a>
                        </li>
                    </ul>
                </nav>

            </div>
        </div>
    </div>
</div>

<!-- Mobile Menu Area Start -->
<div class="mobile-menu-area" style="background:#CC0000;">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="mobile-menu">
                    <nav id="dropdown">
                        <ul>
                            <li><a href="{{ route('profile.sekolah') }}">Tentang Sekolah</a>
                                <ul>
                                    <li><a href="{{ route('profile.sekolah') }}">Profile Sekolah</a></li>
                                    <li><a href="{{ route('visimisi.sekolah') }}">Visi dan Misi</a></li>
                                </ul>
                            </li>
                            <li><a href="{{ route('login') }}">Login</a></li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Mobile Menu Area End -->

<style>
#desktop-nav > ul > li > a::after {
    display: none !important;
}

/* Tombol Tentang Sekolah di atas Header Putih (berubah warna hanya saat hover) */
#desktop-nav > ul > li > a.nav-tentang-btn {
    display: inline-flex !important;
    align-items: center;
    gap: 8px;
    padding: 9px 18px !important;
    background: #FFFFFF !important;
    color: #8B0000 !important;
    border: 2px solid #CC0000 !important;
    border-radius: 25px !important;
    font-weight: 700 !important;
    font-size: 14px !important;
    text-transform: none !important;
    letter-spacing: 0.2px !important;
    box-shadow: 0 3px 10px rgba(204, 0, 0, 0.1) !important;
    transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1) !important;
}
#desktop-nav > ul > li > a.nav-tentang-btn .nav-tentang-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #CC0000;
    transition: background 0.28s ease;
}
#desktop-nav > ul > li > a.nav-tentang-btn .nav-caret {
    font-size: 12px;
    color: #CC0000;
    transition: transform 0.28s ease, color 0.28s ease;
}
#desktop-nav > ul > li.nav-dropdown-parent:hover > a.nav-tentang-btn {
    background: linear-gradient(135deg, #CC0000, #8B0000) !important;
    color: #FFFFFF !important;
    border-color: #FFD700 !important;
    box-shadow: 0 6px 18px rgba(204, 0, 0, 0.24) !important;
}
#desktop-nav > ul > li.nav-dropdown-parent:hover > a.nav-tentang-btn .nav-tentang-dot {
    background: #FFD700;
}
#desktop-nav > ul > li.nav-dropdown-parent:hover > a.nav-tentang-btn .nav-caret {
    color: #FFD700;
    transform: rotate(180deg);
}

/* Dropdown List Bar (berubah warna hanya saat dilewati cursor mouse) */
#desktop-nav ul ul.nav-dropdown-list {
    display: block !important;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
    transition: opacity 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                visibility 0.25s ease;
    position: absolute;
    top: calc(100% + 10px);
    right: 0;
    min-width: 245px;
    background: linear-gradient(180deg, #7A0000 0%, #4E0000 100%) !important;
    border: 2px solid #FFD700 !important;
    border-radius: 14px !important;
    padding: 8px !important;
    margin: 0 !important;
    list-style: none !important;
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.3) !important;
    z-index: 1000;
}
#desktop-nav > ul > li.nav-dropdown-parent:hover > ul.nav-dropdown-list {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}
#desktop-nav ul ul.nav-dropdown-list li {
    margin: 0 0 6px 0 !important;
    padding: 0 !important;
    border: none !important;
    background: transparent !important;
}
#desktop-nav ul ul.nav-dropdown-list li:last-child {
    margin-bottom: 0 !important;
}
#desktop-nav ul ul.nav-dropdown-list li a {
    display: flex !important;
    align-items: center;
    gap: 10px;
    padding: 10px 14px !important;
    border-radius: 10px !important;
    border: none !important;
    color: #FFFFFF !important;
    font-weight: 600 !important;
    font-size: 13.5px !important;
    background: rgba(255, 255, 255, 0.08) !important;
    transition: all 0.22s cubic-bezier(0.22, 1, 0.36, 1) !important;
}
#desktop-nav ul ul.nav-dropdown-list li a .sub-icon {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: rgba(255, 215, 0, 0.18);
    color: #FFD700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
    transition: all 0.22s ease;
}
#desktop-nav ul ul.nav-dropdown-list li a:hover {
    background: #FFD700 !important;
    color: #7A0000 !important;
    font-weight: 700 !important;
    padding-left: 16px !important;
    box-shadow: 0 6px 14px rgba(0, 0, 0, 0.22);
}
#desktop-nav ul ul.nav-dropdown-list li a:hover .sub-icon {
    background: #8B0000;
    color: #FFFFFF;
}

/* Tombol Login di atas Header Putih */
#desktop-nav > ul > li > a.nav-login-btn {
    display: inline-flex !important;
    align-items: center;
    background: linear-gradient(135deg, #CC0000, #9E0000) !important;
    color: #FFFFFF !important;
    padding: 9px 22px !important;
    border-radius: 25px !important;
    font-weight: 700 !important;
    font-size: 14px !important;
    text-transform: none !important;
    border: 2px solid #CC0000 !important;
    box-shadow: 0 4px 14px rgba(204, 0, 0, 0.24) !important;
    transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1) !important;
}
#desktop-nav > ul > li > a.nav-login-btn:hover {
    background: #8B0000 !important;
    border-color: #FFD700 !important;
    color: #FFD700 !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(139, 0, 0, 0.3) !important;
}
.mean-container .mean-nav ul li a {
    color: #FFFFFF !important;
}
.mean-container .mean-nav ul li a:hover {
    color: #FFD700 !important;
}
</style>
