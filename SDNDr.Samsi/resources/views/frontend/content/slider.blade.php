{{-- ==========================================
    HERO BANNER BERANDA - TEMA MERAH PUTIH
    Selaras dengan desain Profile Sekolah, Visi Misi & About
=========================================== --}}
<div style="background:linear-gradient(135deg, #CC0000 0%, #8B0000 100%); padding:68px 0; position:relative; overflow:hidden;">
    {{-- Dekorasi lingkaran halus --}}
    <div style="position:absolute; top:-70px; right:-70px; width:260px; height:260px; background:rgba(255,255,255,0.06); border-radius:50%; pointer-events:none;"></div>
    <div style="position:absolute; bottom:-50px; left:40px; width:160px; height:160px; background:rgba(255,215,0,0.08); border-radius:50%; pointer-events:none;"></div>

    <div class="container" style="position:relative; z-index:1;">
        <div class="row" style="display:flex; align-items:center; flex-wrap:wrap; row-gap:32px;">

            {{-- Kolom Kiri: Teks & CTA --}}
            <div class="col-lg-7 col-md-7 col-sm-12 col-xs-12">
                <div style="display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,0.12); border:1px solid rgba(255,215,0,0.45); border-radius:25px; padding:6px 16px; margin-bottom:18px;">
                    <span style="display:inline-block; width:8px; height:8px; background:#FFD700; border-radius:50%;"></span>
                    <span style="font-size:12px; font-weight:700; color:#FFD700; letter-spacing:1px; text-transform:uppercase;">Website Resmi Sekolah</span>
                </div>

                <h1 style="font-size:38px; font-weight:800; color:#FFFFFF; line-height:1.25; margin:0 0 16px;">
                    Selamat Datang di <span style="color:#FFD700;">SDN Dr. Samsi</span>
                </h1>

                <p style="color:rgba(255,255,255,0.9); font-size:15px; line-height:1.85; margin:0 0 28px; max-width:560px;">
                    Mewujudkan generasi cerdas, berkarakter mulia, berprestasi, dan berjiwa Pancasila melalui lingkungan belajar yang nyaman, inspiratif, dan berbasis Kurikulum Merdeka.
                </p>

                <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
                    <a href="{{ route('profile.sekolah') }}"
                       style="display:inline-flex; align-items:center; gap:8px; padding:12px 28px; background:#FFD700; color:#8B0000; border-radius:30px; font-weight:700; font-size:14px; text-decoration:none; border:2px solid #FFD700; transition:all 0.25s;"
                       onmouseover="this.style.background='#ffe44d'; this.style.transform='translateY(-2px)';"
                       onmouseout="this.style.background='#FFD700'; this.style.transform='translateY(0)';">
                        <i class="fa fa-university"></i> Tentang Sekolah
                    </a>
                    <a href="{{ route('login') }}"
                       style="display:inline-flex; align-items:center; gap:8px; padding:12px 28px; background:rgba(255,255,255,0.12); color:#FFFFFF; border-radius:30px; font-weight:700; font-size:14px; text-decoration:none; border:2px solid rgba(255,255,255,0.75); transition:all 0.25s;"
                       onmouseover="this.style.background='#FFFFFF'; this.style.color='#8B0000'; this.style.transform='translateY(-2px)';"
                       onmouseout="this.style.background='rgba(255,255,255,0.12)'; this.style.color='#FFFFFF'; this.style.transform='translateY(0)';">
                        <i class="fa fa-sign-in"></i> Login Portal
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Foto Sekolah --}}
            <div class="col-lg-5 col-md-5 col-sm-12 col-xs-12">
                <div style="position:relative; text-align:center;">
                    <img src="{{ asset('Assets/Frontend/img/slider/1.jpg') }}"
                         alt="SDN Dr. Samsi"
                         class="img-responsive"
                         style="width:100%; max-height:330px; object-fit:cover; border-radius:16px; border:5px solid rgba(255,255,255,0.22); box-shadow:0 18px 45px rgba(0,0,0,0.3); margin:0 auto;" />

                    <div style="position:absolute; bottom:16px; right:16px; background:#FFFFFF; color:#8B0000; border-radius:12px; padding:10px 16px; box-shadow:0 8px 24px rgba(0,0,0,0.2); text-align:left; border-left:4px solid #FFD700;">
                        <div style="font-size:10px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:0.8px;">Kurikulum Merdeka</div>
                        <div style="font-size:14px; font-weight:800; color:#CC0000;">Akreditasi A</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
