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
        html, body {
            height: auto !important;
            min-height: 100%;
            overflow-x: clip;
            font-family: 'Poppins', 'Roboto', sans-serif;
            -webkit-overflow-scrolling: touch;
        }
        #wrapper {
            overflow: visible !important;
            overflow-x: clip !important;
            transition: none !important;
        }
        h1, h2, h3, h4, h5, h6 { font-family: 'Poppins', 'Roboto', sans-serif; }

        /* Smooth Scroll-Reveal Animations */
        .reveal-item {
            opacity: 0;
            transform: translate3d(0, 26px, 0);
            transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                        transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }
        .reveal-item.reveal-left {
            transform: translate3d(-28px, 0, 0);
        }
        .reveal-item.reveal-right {
            transform: translate3d(28px, 0, 0);
        }
        .reveal-item.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        /* Hero entrance animations */
        @keyframes heroFadeUp {
            from { opacity: 0; transform: translate3d(0, 22px, 0); }
            to { opacity: 1; transform: translate3d(0, 0, 0); }
        }
        @keyframes heroFadeIn {
            from { opacity: 0; transform: scale(0.97); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes floatGentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }
        .hero-animate-text {
            animation: heroFadeUp 0.75s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .hero-animate-img {
            animation: heroFadeIn 0.9s cubic-bezier(0.22, 1, 0.36, 1) 0.15s both;
        }
        .hero-badge-float {
            animation: floatGentle 4.5s ease-in-out infinite;
        }

        /* Back to Top */
        #backToTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 46px;
            height: 46px;
            padding: 0 !important;
            margin: 0 !important;
            line-height: 1 !important;
            background: linear-gradient(135deg, #CC0000, #8B0000);
            color: #FFFFFF;
            border: 2px solid rgba(255, 215, 0, 0.7);
            border-radius: 50%;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 18px;
            cursor: pointer;
            z-index: 9999;
            box-shadow: 0 6px 18px rgba(139,0,0,0.4);
            transition: opacity 0.3s ease, transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), background 0.3s ease;
            text-decoration: none !important;
            opacity: 0;
            pointer-events: none;
            transform: translateY(12px);
        }

        #backToTop i,
        #backToTop .fa {
            position: static !important;
            margin: 0 !important;
            padding: 0 !important;
            line-height: 1 !important;
            display: block !important;
            transform: translateY(-1px);
        }

        #backToTop:hover {
            background: #8B0000;
            transform: translateY(-3px);
            box-shadow: 0 10px 24px rgba(204,0,0,0.45);
            color: #FFD700;
        }

        #backToTop.show {
            opacity: 1;
            pointer-events: auto;
            transform: translateY(0);
        }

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
            transition: opacity 0.35s ease;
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

        <!-- Hero / Slider Area -->
        @hasSection('slider')
            @yield('slider')
        @endif

        <!-- About Area -->
        @yield('about')

        <!-- Footer Area -->
        @if (!View::hasSection('hide_footer') && !request()->routeIs('login'))
            <footer>
                @include('frontend.content.footer')
            </footer>
        @endif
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
            var preloader = document.getElementById('preloader');
            if (preloader) {
                preloader.style.opacity = '0';
                setTimeout(function() {
                    preloader.style.display = 'none';
                }, 350);
            }
        });

        // Back to top (passive scroll + rAF for zero scroll lag)
        (function() {
            var btn = document.getElementById('backToTop');
            var ticking = false;

            window.addEventListener('scroll', function() {
                if (!ticking) {
                    window.requestAnimationFrame(function() {
                        if (window.scrollY > 300) {
                            btn.classList.add('show');
                        } else {
                            btn.classList.remove('show');
                        }
                        ticking = false;
                    });
                    ticking = true;
                }
            }, { passive: true });

            btn.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        })();

        // Smooth Scroll Reveal via IntersectionObserver
        document.addEventListener('DOMContentLoaded', function() {
            var revealEls = document.querySelectorAll('.reveal-item');
            if (!revealEls.length) return;

            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            var delay = entry.target.getAttribute('data-delay') || '0';
                            entry.target.style.transitionDelay = delay + 'ms';
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

                revealEls.forEach(function(el) { observer.observe(el); });
            } else {
                revealEls.forEach(function(el) { el.classList.add('is-visible'); });
            }
        });
    </script>
</body>

</html>
