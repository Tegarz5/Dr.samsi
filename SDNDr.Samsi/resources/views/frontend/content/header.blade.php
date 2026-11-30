<div id="header2" class="header4-area" style="background:#FFFFFF; border-bottom:3px solid #CC0000; box-shadow:0 2px 12px rgba(0,0,0,0.06);">
    <div class="main-menu-area" id="sticker" style="background:#FFFFFF !important; border-bottom:none;">
        <div class="container">
            <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 0;">

                <!-- Brand / Nama Sekolah -->
                <a href="{{ url('/') }}" style="display:flex; align-items:center; gap:12px; text-decoration:none;">
                    <div style="width:42px; height:42px; background:#CC0000; border-radius:10px; display:flex; align-items:center; justify-content:center; color:#FFFFFF; font-size:20px;">
                        <i class="fa fa-graduation-cap"></i>
                    </div>
                    <div style="line-height:1.2;">
                        <div style="font-size:18px; font-weight:800; color:#8B0000; letter-spacing:0.5px;">SDN DR. SAMSI</div>
                        <div style="font-size:11px; color:#666666;">Sekolah Dasar Negeri</div>
                    </div>
                </a>

                <!-- Menu Kanan (Desktop) -->
                <nav id="desktop-nav" class="hidden-xs" style="margin:0;">
                    <ul style="display:flex; align-items:center; gap:12px; list-style:none; margin:0; padding:0;">
                        <li class="{{ request()->is('profile-sekolah') || request()->is('visi-dan-misi') ? 'active' : '' }}" style="position:relative;">
                            <a href="{{ route('profile.sekolah') }}" style="padding:10px 16px !important; color:#333333 !important; font-weight:600; font-size:14px; text-transform:none;">
                                Tentang Sekolah <i class="fa fa-caret-down" style="font-size:11px; margin-left:4px;"></i>
                            </a>
                            <ul>
                                <li><a href="{{ route('profile.sekolah') }}"><i class="fa fa-university" style="margin-right:6px;"></i>Profile Sekolah</a></li>
                                <li><a href="{{ route('visimisi.sekolah') }}"><i class="fa fa-bullseye" style="margin-right:6px;"></i>Visi dan Misi</a></li>
                            </ul>
                        </li>
                        <li>
                            <a href="{{ route('login') }}" class="nav-login-btn"
                               style="background:#CC0000 !important; color:#FFFFFF !important; padding:9px 22px !important; border-radius:25px !important; font-weight:600 !important; font-size:14px !important; text-transform:none !important; border:none !important;">
                                <i class="fa fa-sign-in" style="margin-right:5px;"></i>Login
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
#desktop-nav > ul > li:hover > ul {
    display: block;
}
#desktop-nav ul ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
#desktop-nav > ul > li > a.nav-login-btn {
    background: #CC0000 !important;
    color: #FFFFFF !important;
}
#desktop-nav > ul > li > a.nav-login-btn:hover {
    background: #8B0000 !important;
    color: #FFFFFF !important;
}
.mean-container .mean-nav ul li a {
    color: #FFFFFF !important;
}
</style>
