@extends('layouts.Frontend.app')

@section('title')
    Profile Sekolah - SDN Dr. Samsi
@endsection

@section('content')
    @section('about')
    {{-- Page Hero Banner (Model Referensi) --}}
    <div style="background:linear-gradient(135deg, #B80000 0%, #8B0000 55%, #6B0000 100%); padding:72px 0 105px; position:relative; overflow:hidden; text-align:center;">
        <div style="position:absolute; top:-80px; right:-80px; width:280px; height:280px; background:rgba(255,255,255,0.04); border-radius:50%; pointer-events:none;"></div>
        <div style="position:absolute; bottom:-60px; left:-40px; width:220px; height:220px; background:rgba(255,215,0,0.06); border-radius:50%; pointer-events:none;"></div>

        <div class="container hero-animate-text" style="position:relative; z-index:1;">
            <div style="display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.22); border-radius:30px; padding:6px 18px; margin-bottom:18px;">
                <i class="fa fa-university" style="color:#FFD700; font-size:13px;"></i>
                <span style="font-size:13px; font-weight:600; color:#FFFFFF;">Profil Institusi</span>
            </div>

            <h1 style="font-size:40px; font-weight:800; color:#FFFFFF; margin:0 0 10px; line-height:1.2;">
                Profile Sekolah
            </h1>
            <p style="color:rgba(255,255,255,0.86); font-size:16px; margin:0 0 28px;">
                Profil lengkap SDN Dr. Samsi
            </p>

            <a href="#konten-profil" class="scroll-continue-link">
                <span>Scroll untuk melanjutkan</span>
                <i class="fa fa-arrow-down scroll-arrow-bounce" style="font-size:16px; color:#FFD700;"></i>
            </a>
        </div>
    </div>

    {{-- Konten Utama dengan Overlapping Card --}}
    <div id="konten-profil" style="padding:0 0 70px; background:#F8F9FA;">
        <div class="container">
            <div class="reveal-item" data-delay="60" style="max-width:960px; margin:-55px auto 0; position:relative; z-index:2; background:#FFFFFF; border-radius:18px; box-shadow:0 20px 50px rgba(0,0,0,0.09); overflow:hidden;">

                {{-- Card Header Merah --}}
                <div style="background:linear-gradient(135deg, #CC0000 0%, #8B0000 100%); padding:22px 32px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:16px; border-bottom:3px solid #FFD700;">
                    <div style="display:flex; align-items:center; gap:16px;">
                        <div style="width:50px; height:50px; background:#FFFFFF; border-radius:12px; display:flex; align-items:center; justify-content:center; padding:5px; flex-shrink:0; box-shadow:0 4px 12px rgba(0,0,0,0.18);">
                            <img src="{{ asset('Assets/Frontend/img/favicon.png') }}" alt="Logo SDN Dr. Samsi" style="width:100%; height:100%; object-fit:contain;">
                        </div>
                        <div>
                            <h2 style="font-size:22px; font-weight:800; color:#FFFFFF; margin:0 0 3px;">SDN Dr. Samsi</h2>
                            <div style="font-size:13px; color:rgba(255,255,255,0.85);">NPSN: 20218491 &bull; Terakreditasi B (Baik)</div>
                        </div>
                    </div>
                    <a href="{{ url('/') }}" class="card-header-back-btn">
                        <i class="fa fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>

                {{-- Body Card --}}
                <div style="padding:34px 32px;">
                    {{-- Grid Identitas 2 Kolom --}}
                    <div class="row" style="row-gap:22px; margin-bottom:32px;">
                        <div class="col-md-6 col-sm-6 col-xs-12 reveal-item" data-delay="80" style="margin-bottom:18px;">
                            <div class="profile-info-item">
                                <div class="profile-info-icon" style="background:#FFF5F5; border:1px solid #FFD8D8; color:#CC0000;">
                                    <i class="fa fa-hashtag"></i>
                                </div>
                                <div>
                                    <div style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:2px;">NPSN</div>
                                    <div style="font-size:15px; font-weight:700; color:#212121;">20218491</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12 reveal-item" data-delay="120" style="margin-bottom:18px;">
                            <div class="profile-info-item">
                                <div class="profile-info-icon" style="background:#FFF5F5; border:1px solid #FFD8D8; color:#CC0000;">
                                    <i class="fa fa-university"></i>
                                </div>
                                <div>
                                    <div style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:2px;">Status Sekolah</div>
                                    <div style="font-size:15px; font-weight:700; color:#CC0000;">Sekolah Dasar Negeri</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12 reveal-item" data-delay="160" style="margin-bottom:18px;">
                            <div class="profile-info-item">
                                <div class="profile-info-icon" style="background:#FFF9E6; border:1px solid #FFE8A3; color:#CC8800;">
                                    <i class="fa fa-star"></i>
                                </div>
                                <div>
                                    <div style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:2px;">Akreditasi</div>
                                    <div style="font-size:15px; font-weight:700; color:#212121;">B (Baik)</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12 reveal-item" data-delay="200" style="margin-bottom:18px;">
                            <div class="profile-info-item">
                                <div class="profile-info-icon" style="background:#FFF5F5; border:1px solid #FFD8D8; color:#CC0000;">
                                    <i class="fa fa-book"></i>
                                </div>
                                <div>
                                    <div style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:2px;">Kurikulum</div>
                                    <div style="font-size:15px; font-weight:700; color:#212121;">Merdeka Belajar</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12 reveal-item" data-delay="240" style="margin-bottom:10px;">
                            <div class="profile-info-item">
                                <div class="profile-info-icon" style="background:#FFF5F5; border:1px solid #FFD8D8; color:#CC0000;">
                                    <i class="fa fa-clock-o"></i>
                                </div>
                                <div>
                                    <div style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:2px;">Jam Belajar</div>
                                    <div style="font-size:15px; font-weight:700; color:#212121;">Senin–Jumat, 07:00 – 14:00 WIB</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6 col-xs-12 reveal-item" data-delay="280" style="margin-bottom:10px;">
                            <div class="profile-info-item">
                                <div class="profile-info-icon" style="background:#FFF5F5; border:1px solid #FFD8D8; color:#CC0000;">
                                    <i class="fa fa-map-marker"></i>
                                </div>
                                <div>
                                    <div style="font-size:11px; font-weight:700; color:#888; text-transform:uppercase; letter-spacing:0.8px; margin-bottom:2px;">Lokasi</div>
                                    <div style="font-size:15px; font-weight:700; color:#212121;">SDN Dr. Samsi, Indonesia</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr style="border-top:1px solid #F0F0F0; margin:10px 0 28px;">

                    {{-- Foto Sekolah Jelas --}}
                    <div class="reveal-item profile-photo-wrap" data-delay="120" style="margin-bottom:28px; border-radius:14px; overflow:hidden; border:3px solid #FFE5E5; box-shadow:0 10px 28px rgba(0,0,0,0.08);">
                        <img src="{{ asset('Assets/Frontend/img/banner/3.jpg') }}"
                             class="img-responsive profile-photo-img"
                             alt="Profile Sekolah SDN Dr. Samsi"
                             style="width:100%; max-height:380px; object-fit:cover; display:block;">
                    </div>

                    {{-- Deskripsi Sekolah --}}
                    <div class="reveal-item" data-delay="160">
                        <h3 style="font-size:20px; font-weight:800; color:#8B0000; margin:0 0 14px;">Tentang Sekolah Dasar Negeri Dr. Samsi</h3>
                        <div style="color:#555; font-size:15px; line-height:1.9;">
                            <p><strong>SDN Dr. Samsi</strong> adalah lembaga pendidikan dasar negeri yang berdedikasi dalam menyelenggarakan pendidikan berkualitas tinggi bagi seluruh peserta didik. Dengan memadukan keunggulan akademik, pembinaan karakter Pancasila, serta pengembangan bakat dan minat siswa, SDN Dr. Samsi terus tumbuh menjadi sekolah rujukan yang ramah anak dan berprestasi.</p>
                            <p>Melalui penerapan <strong>Kurikulum Merdeka Belajar</strong>, proses pembelajaran dirancang secara aktif, kreatif, dan menyenangkan. Siswa didorong untuk berpikir kritis, berkolaborasi, serta memiliki literasi dan numerasi yang kuat sejak usia dini.</p>
                            <p style="margin-bottom:0;">Didukung oleh tenaga pendidik dan kependidikan yang tersertifikasi serta sarana prasarana yang memadai—mulai dari ruang kelas yang nyaman, perpustakaan, UKS, hingga sarana olahraga dan kesenian—SDN Dr. Samsi siap mengantarkan generasi penerus bangsa menuju masa depan yang gemilang.</p>
                        </div>

                        <div style="margin-top:28px; display:flex; gap:12px; flex-wrap:wrap;">
                            <a href="{{ route('visimisi.sekolah') }}" class="profile-btn-primary">
                                <i class="fa fa-bullseye"></i> Lihat Visi &amp; Misi
                            </a>
                            <a href="{{ url('/') }}" class="profile-btn-outline">
                                <i class="fa fa-home"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .scroll-continue-link {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            color: rgba(255,255,255,0.88) !important;
            font-size: 13px;
            text-decoration: none !important;
            transition: color 0.25s ease, transform 0.25s ease;
        }
        .scroll-continue-link:hover {
            color: #FFD700 !important;
            transform: translateY(2px);
        }
        @keyframes arrowBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(5px); }
        }
        .scroll-arrow-bounce {
            animation: arrowBounce 1.8s ease-in-out infinite;
        }
        .profile-info-item {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 10px 12px;
            border-radius: 12px;
            transition: background 0.25s ease, transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .profile-info-item:hover {
            background: #FFF9F9;
            transform: translateY(-2px);
        }
        .profile-info-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .profile-info-item:hover .profile-info-icon {
            transform: scale(1.08);
        }
        .profile-photo-img {
            transition: transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .profile-photo-wrap:hover .profile-photo-img {
            transform: scale(1.025);
        }
        .profile-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 26px;
            background: linear-gradient(135deg,#CC0000,#8B0000);
            color: #FFFFFF !important;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
            box-shadow: 0 6px 18px rgba(204,0,0,0.24);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease;
        }
        .profile-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(139,0,0,0.32);
        }
        .profile-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 26px;
            background: #FFF5F5;
            color: #8B0000 !important;
            border: 1.5px solid #CC0000;
            border-radius: 30px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none !important;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), background 0.28s ease, color 0.28s ease;
        }
        .profile-btn-outline:hover {
            background: #CC0000;
            color: #FFFFFF !important;
            transform: translateY(-3px);
        }
        .card-header-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            background: rgba(255, 255, 255, 0.14);
            color: #FFFFFF !important;
            border: 1.5px solid #FFD700;
            border-radius: 25px;
            font-weight: 700;
            font-size: 13px;
            text-decoration: none !important;
            transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .card-header-back-btn:hover {
            background: #FFD700;
            color: #8B0000 !important;
            transform: translateY(-2px);
        }
    </style>
    @endsection
@endsection
