@extends('layouts.Frontend.app')

@section('title')
    Visi dan Misi - SDN Dr. Samsi
@endsection

@section('content')
    @section('about')
    @php
        $visiText = 'Terwujudnya Peserta Didik SDN Dr. Samsi yang Beriman, Berakhlak Mulia, Cerdas, Terampil, Mandiri, dan Berwawasan Lingkungan Berdasarkan Profil Pelajar Pancasila.';
        $misiList = [
            'Menanamkan keimanan dan ketakwaan melalui pengamalan ajaran agama serta pembiasaan perilaku berakhlak mulia di lingkungan sekolah.',
            'Menyelenggarakan pembelajaran yang aktif, inovatif, kreatif, efektif, dan menyenangkan berbasis Kurikulum Merdeka.',
            'Mengembangkan potensi akademik, literasi, numerasi, serta minat dan bakat siswa melalui kegiatan ekstrakurikuler yang beragam.',
            'Membina kemandirian, kedisiplinan, dan rasa cinta tanah air dalam kehidupan sehari-hari.',
            'Mewujudkan lingkungan sekolah yang bersih, sehat, asri, dan ramah anak.',
        ];
    @endphp

    {{-- Page Hero Banner (Model Referensi) --}}
    <div style="background:linear-gradient(135deg, #B80000 0%, #8B0000 55%, #6B0000 100%); padding:72px 0 105px; position:relative; overflow:hidden; text-align:center;">
        <div style="position:absolute; top:-80px; right:-80px; width:280px; height:280px; background:rgba(255,255,255,0.04); border-radius:50%; pointer-events:none;"></div>
        <div style="position:absolute; bottom:-60px; left:-40px; width:220px; height:220px; background:rgba(255,215,0,0.06); border-radius:50%; pointer-events:none;"></div>

        <div class="container hero-animate-text" style="position:relative; z-index:1;">
            <div style="display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.22); border-radius:30px; padding:6px 18px; margin-bottom:18px;">
                <i class="fa fa-bullseye" style="color:#FFD700; font-size:13px;"></i>
                <span style="font-size:13px; font-weight:600; color:#FFFFFF;">Arah &amp; Tujuan</span>
            </div>

            <h1 style="font-size:40px; font-weight:800; color:#FFFFFF; margin:0 0 10px; line-height:1.2;">
                Visi &amp; Misi
            </h1>
            <p style="color:rgba(255,255,255,0.86); font-size:16px; margin:0 0 28px;">
                Arah, tujuan, dan cita-cita SDN Dr. Samsi
            </p>

            <a href="#konten-visimisi" class="scroll-continue-link">
                <span>Scroll untuk melanjutkan</span>
                <i class="fa fa-arrow-down scroll-arrow-bounce" style="font-size:16px; color:#FFD700;"></i>
            </a>
        </div>
    </div>

    {{-- Konten Utama dengan Overlapping Card --}}
    <div id="konten-visimisi" style="padding:0 0 70px; background:#F8F9FA;">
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
                            <div style="font-size:13px; color:rgba(255,255,255,0.85);">Visi, Misi &amp; Nilai-Nilai Sekolah</div>
                        </div>
                    </div>
                    <a href="{{ url('/') }}" class="card-header-back-btn">
                        <i class="fa fa-arrow-left"></i> Kembali ke Beranda
                    </a>
                </div>

                {{-- Body Card --}}
                <div style="padding:34px 32px;">
                    {{-- Visi Section --}}
                    <div class="reveal-item visimisi-card" data-delay="100" style="background:#FFF8F8; border-radius:14px; padding:26px 28px; border-left:5px solid #CC0000; margin-bottom:26px;">
                        <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
                            <div style="width:42px; height:42px; background:linear-gradient(135deg,#CC0000,#8B0000); border-radius:10px; display:flex; align-items:center; justify-content:center; color:#FFFFFF; font-size:18px;">
                                <i class="fa fa-eye"></i>
                            </div>
                            <h3 style="font-size:22px; font-weight:800; color:#8B0000; margin:0;">VISI</h3>
                        </div>
                        <p style="color:#333; font-size:16px; line-height:1.85; margin:0; font-style:italic; border-left:3px solid #FFD700; padding-left:16px;">
                            "{{ $visiText }}"
                        </p>
                    </div>

                    {{-- Misi Section --}}
                    <div class="reveal-item visimisi-card" data-delay="180" style="background:#FFFFFF; border-radius:14px; padding:26px 28px; border:1px solid #F0E0E0; border-left:5px solid #FFD700; margin-bottom:26px;">
                        <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
                            <div style="width:42px; height:42px; background:linear-gradient(135deg,#FFD700,#FFA500); border-radius:10px; display:flex; align-items:center; justify-content:center; color:#8B0000; font-size:18px;">
                                <i class="fa fa-tasks"></i>
                            </div>
                            <h3 style="font-size:22px; font-weight:800; color:#8B0000; margin:0;">MISI</h3>
                        </div>
                        <ul style="list-style:none; padding:0; margin:0;">
                            @foreach($misiList as $i => $line)
                                <li class="misi-item-row" style="display:flex; align-items:flex-start; gap:14px; padding:12px 10px; border-radius:10px; {{ !$loop->last ? 'border-bottom:1px solid #F5E8E8;' : '' }}">
                                    <span style="display:inline-flex; align-items:center; justify-content:center; min-width:28px; height:28px; background:#CC0000; color:#FFFFFF; border-radius:50%; font-size:12px; font-weight:700; flex-shrink:0; margin-top:2px;">{{ $i + 1 }}</span>
                                    <span style="color:#444; font-size:15px; line-height:1.75;">{{ $line }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Nilai-Nilai Sekolah --}}
                    <div class="reveal-item" data-delay="240" style="background:#FFFDF5; border-radius:14px; padding:22px 26px; border:1px solid #FFE8A3; margin-bottom:26px;">
                        <h4 style="font-size:16px; font-weight:700; color:#8B0000; margin:0 0 14px;">
                            <i class="fa fa-star" style="margin-right:8px; color:#FFD700;"></i>Nilai-Nilai Sekolah
                        </h4>
                        <div style="display:flex; flex-wrap:wrap; gap:8px;">
                            @foreach(['Integritas', 'Disiplin', 'Kreatif', 'Inovatif', 'Tanggung Jawab', 'Nasionalisme'] as $nilai)
                                <span class="nilai-pill">{{ $nilai }}</span>
                            @endforeach
                        </div>
                    </div>

                    <div class="reveal-item" data-delay="280" style="display:flex; gap:12px; flex-wrap:wrap;">
                        <a href="{{ route('profile.sekolah') }}" class="visimisi-btn-primary">
                            <i class="fa fa-university"></i> Lihat Profile Sekolah
                        </a>
                        <a href="{{ url('/') }}" class="visimisi-btn-outline">
                            <i class="fa fa-home"></i> Kembali ke Beranda
                        </a>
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
        .visimisi-card {
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
        }
        .visimisi-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(139,0,0,0.08);
        }
        .misi-item-row {
            transition: background 0.22s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .misi-item-row:hover {
            background: #FFF9F9;
            transform: translateX(4px);
        }
        .nilai-pill {
            background: #FFFFFF;
            color: #8B0000;
            border: 1.5px solid #FFD0D0;
            border-radius: 20px;
            padding: 6px 16px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .nilai-pill:hover {
            background: #CC0000;
            color: #FFFFFF;
            border-color: #CC0000;
            transform: translateY(-2px);
        }
        .visimisi-btn-primary {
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
        .visimisi-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(139,0,0,0.32);
        }
        .visimisi-btn-outline {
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
        .visimisi-btn-outline:hover {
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
