{{-- ==========================================
    HERO BANNER BERANDA - TEMA MERAH PUTIH
    Selaras dengan desain Profile Sekolah, Visi Misi & About
=========================================== --}}
<div class="hero-banner-section" style="background:linear-gradient(135deg, #CC0000 0%, #9E0000 55%, #7A0000 100%); padding:64px 0 72px; position:relative; overflow:hidden;">
    {{-- Dekorasi lingkaran halus --}}
    <div style="position:absolute; top:-70px; right:-70px; width:260px; height:260px; background:rgba(255,255,255,0.05); border-radius:50%; pointer-events:none;"></div>
    <div style="position:absolute; bottom:-50px; left:40px; width:160px; height:160px; background:rgba(255,215,0,0.08); border-radius:50%; pointer-events:none;"></div>

    <div class="container" style="position:relative; z-index:1;">
        <div class="row" style="display:flex; align-items:center; flex-wrap:wrap; row-gap:32px;">

            {{-- Kolom Kiri: Teks & CTA --}}
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 hero-animate-text">
                <div style="display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,0.12); border:1px solid rgba(255,215,0,0.45); border-radius:25px; padding:6px 16px; margin-bottom:18px;">
                    <span style="display:inline-block; width:8px; height:8px; background:#FFD700; border-radius:50%;"></span>
                    <span style="font-size:12px; font-weight:700; color:#FFD700; letter-spacing:1px; text-transform:uppercase;">Website Resmi Sekolah</span>
                </div>

                <h1 style="font-size:38px; font-weight:800; color:#FFFFFF; line-height:1.25; margin:0 0 16px;">
                    Selamat Datang di <span style="color:#FFD700;">SDN Dr. Samsi</span>
                </h1>

                <p style="color:rgba(255,255,255,0.92); font-size:15px; line-height:1.85; margin:0 0 28px; max-width:540px;">
                    Mewujudkan generasi cerdas, berkarakter mulia, berprestasi, dan berjiwa Pancasila melalui lingkungan belajar yang nyaman, inspiratif, dan berbasis Kurikulum Merdeka.
                </p>

                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('profile.sekolah') }}" class="hero-btn-primary">
                        <i class="fa fa-university"></i> Tentang Sekolah
                    </a>
                    <a href="{{ route('login') }}" class="hero-btn-outline">
                        <i class="fa fa-sign-in"></i> Login Portal
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Foto Sekolah jelas tanpa gradasi & tanpa badge info --}}
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12 hero-animate-img">
                <div style="position:relative; text-align:center;">
                    <div class="hero-image-card">
                        <img src="{{ asset('Assets/Frontend/img/slider/1.jpg') }}"
                             alt="SDN Dr. Samsi"
                             class="img-responsive"
                             style="width:100%; height:360px; object-fit:cover; display:block; margin:0 auto;" />
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
    .hero-image-card {
        position: relative;
        width: 100%;
        overflow: hidden;
        border-radius: 18px;
        border: 4px solid rgba(255, 255, 255, 0.9);
        box-shadow: 0 20px 48px rgba(0, 0, 0, 0.28);
        transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.5s ease;
    }
    .hero-image-card:hover {
        transform: translateY(-4px) scale(1.01);
        box-shadow: 0 26px 56px rgba(0, 0, 0, 0.34);
    }
    .hero-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 28px;
        background: #FFD700;
        color: #8B0000 !important;
        border-radius: 30px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none !important;
        border: 2px solid #FFD700;
        box-shadow: 0 6px 18px rgba(0,0,0,0.16);
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), background 0.28s ease, box-shadow 0.28s ease;
    }
    .hero-btn-primary:hover {
        background: #ffe44d;
        transform: translateY(-3px);
        box-shadow: 0 10px 24px rgba(0,0,0,0.22);
    }
    .hero-btn-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 28px;
        background: rgba(255,255,255,0.12);
        color: #FFFFFF !important;
        border-radius: 30px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none !important;
        border: 2px solid rgba(255,255,255,0.75);
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), background 0.28s ease, color 0.28s ease;
    }
    .hero-btn-outline:hover {
        background: #FFFFFF;
        color: #8B0000 !important;
        transform: translateY(-3px);
    }
</style>
