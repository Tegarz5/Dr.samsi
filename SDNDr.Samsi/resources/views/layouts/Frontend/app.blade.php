<!doctype html>
<html class="no-js" lang="id">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>@yield('title') | SDN Dr. Samsi</title>
    <meta name="description" content="Website Resmi SDN Dr. Samsi - Sekolah Dasar Negeri Dr. Samsi">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{asset('Assets/Frontend/img/favicon.png')}}">
    @include('layouts.Frontend.style')
    <style>
        body { font-family: 'Poppins', 'Roboto', sans-serif; }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', 'Roboto', sans-serif; }

        /* Back to Top */
        #backToTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 46px;
            height: 46px;
            background: #CC0000;
            color: #FFFFFF;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            cursor: pointer;
            z-index: 9999;
            box-shadow: 0 4px 15px rgba(204,0,0,0.35);
            transition: all 0.3s;
            text-decoration: none;
        }

        #backToTop:hover {
            background: #8B0000;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(204,0,0,0.4);
        }

        #backToTop.show { display: flex; }

        /* Preloader */
        #preloader {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: #FFFFFF !important;
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }

        /* Hilangkan scrollUp bawaan plugin agar tidak muncul dua tombol panah ke atas */
        #scrollUp {
            display: none !important;
        }

        /* Perbaiki kontras teks & overlay slider */
        .slider1-area::before {
            background: linear-gradient(to right, rgba(139,0,0,0.85) 0%, rgba(139,0,0,0.55) 55%, rgba(0,0,0,0.25) 100%) !important;
        }
        .slider-direction .title1 {
            color: #FFFFFF !important;
            text-shadow: 0 2px 10px rgba(0,0,0,0.6) !important;
        }
        .slider-direction p {
            color: rgba(255,255,255,0.95) !important;
            text-shadow: 0 1px 6px rgba(0,0,0,0.6) !important;
        }

        .loader-ring {
            width: 60px;
            height: 60px;
            border: 5px solid #FFE5E5;
            border-top: 5px solid #CC0000;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-bottom: 16px;
        }

        .loader-text {
            font-size: 14px;
            font-weight: 600;
            color: #CC0000;
            letter-spacing: 1px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Section divider */
        .divider-red {
            height: 3px;
            background: linear-gradient(to right, #CC0000, #FFD700, #CC0000);
        }
    </style>
</head>

<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="loader-ring"></div>
        <div class="loader-text">SDN DR. SAMSI</div>
    </div>

    <!-- Main Body Area Start Here -->
    <div id="wrapper">
        <!-- Header Area -->
        <header>
           @include('frontend.content.header')
        </header>

        <!-- Slider Area -->
        <div class="slider1-area overlay-default">
            @yield('slider')
        </div>

        <!-- About Area -->
        @yield('about')

        <!-- Video Area -->
        @yield('video')

        <!-- Lecturers Area -->
        @yield('guru')

        <!-- News and Event Area -->
        @yield('beritaEvent')

        <!-- Footer Area -->
        <footer>
            @include('frontend.content.footer')
        </footer>
    </div>
    <!-- Main Body Area End Here -->

    <!-- Back to Top -->
    <a href="#" id="backToTop" title="Kembali ke atas">
        <i class="fa fa-chevron-up"></i>
    </a>

    @include('layouts.Frontend.scripts')

    <script>
        // Preloader
        window.addEventListener('load', function() {
            document.getElementById('preloader').style.opacity = '0';
            setTimeout(function() {
                document.getElementById('preloader').style.display = 'none';
            }, 400);
        });

        // Back to top
        window.addEventListener('scroll', function() {
            var btn = document.getElementById('backToTop');
            if (window.scrollY > 300) {
                btn.classList.add('show');
            } else {
                btn.classList.remove('show');
            }
        });

        document.getElementById('backToTop').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    </script>
</body>

</html>
