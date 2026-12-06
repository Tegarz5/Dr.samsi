@extends('layouts.Frontend.app')

@section('title')
    Login - SDN Dr. Samsi
@endsection

@section('hide_footer', true)

@section('content')
    @section('about')
    <div style="background:linear-gradient(135deg, #FFF5F5 0%, #FFFFFF 100%); min-height:calc(100vh - 76px); display:flex; align-items:center; padding:40px 0;">
        <div class="container">
            <div class="row">
                <div class="col-md-5 col-md-offset-3 col-sm-8 col-sm-offset-2 col-xs-12" style="margin-left:auto; margin-right:auto; float:none;">
                    <div style="background:#FFFFFF; border-radius:16px; padding:38px 32px; box-shadow:0 10px 35px rgba(204,0,0,0.12); border-top:5px solid #CC0000;">
                        <div style="text-align:center; margin-bottom:26px;">
                            <div style="width:68px; height:68px; background:#FFFFFF; border:2px solid #CC0000; border-radius:16px; display:inline-flex; align-items:center; justify-content:center; padding:8px; box-shadow:0 6px 18px rgba(204,0,0,0.16); margin-bottom:14px;">
                                <img src="{{ asset('Assets/Frontend/img/favicon.png') }}" alt="Logo SDN Dr. Samsi" style="width:100%; height:100%; object-fit:contain;">
                            </div>
                            <h2 style="font-size:22px; font-weight:800; color:#8B0000; margin:0 0 6px;">Portal Akademik SDN Dr. Samsi</h2>
                            <p style="color:#666; font-size:13px; margin:0;">Masukkan email / username dan password akun Anda</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger" style="border-radius:10px; font-size:13px; padding:10px 14px; margin-bottom:18px;">
                                <i class="fa fa-exclamation-circle" style="margin-right:5px;"></i>
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="form-group" style="margin-bottom:18px;">
                                <label style="font-weight:600; color:#333; margin-bottom:6px; display:block;">Email / Username / NISN</label>
                                <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="Contoh: admin@sdndrsamsi.sch.id atau username" required autofocus style="height:44px; border-radius:8px; border:1px solid #FFD0D0;">
                            </div>
                            <div class="form-group" style="margin-bottom:22px;">
                                <label style="font-weight:600; color:#333; margin-bottom:6px; display:block;">Password</label>
                                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required style="height:44px; border-radius:8px; border:1px solid #FFD0D0;">
                            </div>
                            <button type="submit" style="width:100%; background:linear-gradient(135deg, #CC0000, #8B0000); color:#FFFFFF; border:none; padding:12px; border-radius:25px; font-weight:700; font-size:15px; cursor:pointer; box-shadow:0 6px 16px rgba(204,0,0,0.22); transition:transform 0.25s ease, box-shadow 0.25s ease;"
                                    onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 10px 22px rgba(139,0,0,0.3)';"
                                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 6px 16px rgba(204,0,0,0.22)';">
                                <i class="fa fa-sign-in" style="margin-right:6px;"></i> Login Sekarang
                            </button>
                        </form>

                        <div style="margin-top:14px;">
                            <a href="{{ url('/') }}"
                               style="width:100%; display:inline-flex; align-items:center; justify-content:center; gap:6px; background:#FFF5F5; color:#8B0000; border:1.5px solid #CC0000; padding:10px 16px; border-radius:25px; font-weight:700; font-size:14px; text-decoration:none; transition:all 0.25s ease;"
                               onmouseover="this.style.background='#CC0000'; this.style.color='#FFFFFF'; this.style.transform='translateY(-2px)';"
                               onmouseout="this.style.background='#FFF5F5'; this.style.color='#8B0000'; this.style.transform='translateY(0)';">
                                <i class="fa fa-arrow-left"></i> Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
@endsection
