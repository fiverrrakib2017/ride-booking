@php

    $website_info = App\Models\Website_information::first();

@endphp
<!DOCTYPE html>
<html lang="bn">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>স্বাগতম — আপনার প্রতিষ্ঠানের হোম পেজ</title>
    <meta name="description" content="আপনার প্রতিষ্ঠানের অফিসিয়াল ওয়েবসাইটের হোম পেজ প্রদর্শন।" />

    <!-- ============= CDNs ============= -->
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Font Awesome 6 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" />
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <!-- Lightbox2 (needs jQuery) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;700&family=Inter:wght@400;600;700&display=swap"
        rel="stylesheet">

    <!-- ============= Custom Styles ============= -->
    <style>
        :root {
            --brand: #0d6efd;
            --brand-dark: #0b5ed7;
            --soft: #f8f9fa;
            --page-bg: #e9eef6 url('https://admin.futureictbd.com/Frontend/assets/img/sample_bg.jpg') repeat;
            /* NCTB style */
        }

        html,
        body {
            background: var(--page-bg);
            font-family: 'Noto Sans Bengali', 'Inter', system-ui;
            margin-top: 0px;
        }

        /* Topbar */
        .topbar {
            background: #0b1320;
            color: #cbd5e1;
            font-size: 14px;
        }

        .topbar a {
            color: #e2e8f0;
            text-decoration: none;
        }

        .topbar i {
            color: #94a3b8;
        }

        /* Navbar */
        .navbar-brand span {
            font-weight: 800;
            letter-spacing: .3px;
        }

        .nav-link {
            font-weight: 600;
        }

        /* Hero */
        .hero-caption h1 {
            text-shadow: 0 6px 24px rgba(0, 0, 0, .35);
        }

        /* Notice Ticker */
        .ticker-wrap {
            position: relative;
            overflow: hidden;
            background: var(--soft);
            border: 1px solid #e9ecef;
            border-radius: .5rem;
        }

        .ticker {
            display: inline-block;
            white-space: nowrap;
            padding: 8px 0;
            animation: ticker 22s linear infinite;
        }

        .ticker:hover {
            animation-play-state: paused;
        }

        .ticker a {
            color: #0b5ed7;
            text-decoration: none;
            margin-right: 36px;
        }

        @keyframes ticker {
            0% {
                transform: translateX(100%);
            }

            100% {
                transform: translateX(-100%);
            }
        }

        /* Section titles */
        .section-title {
            font-weight: 800;
            letter-spacing: .2px;
        }

        .section-sub {
            color: #64748b;
        }

        /* Cards */
        .feature-card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(13, 110, 253, .08);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 42px rgba(13, 110, 253, .12);
        }

        /* Stats */
        .stat {
            background: #0b1320;
            border-radius: 1rem;
            color: #e2e8f0;
        }

        .stat h3 {
            color: #fff;
        }

        /* Teachers */
        .teacher-card {
            border: 0;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
        }

        .teacher-card img {
            height: 240px;
            width: 100%;
            object-fit: cover;
        }

        /* Gallery */
        .gimg {
            height: 220px;
            width: 100%;
            object-fit: cover;
            border-radius: .75rem;
            box-shadow: 0 10px 28px rgba(0, 0, 0, .08);
        }

        /* Footer */
        .footer {
            background: #0b1320;
            color: #cbd5e1;
        }

        .footer a {
            color: #cbd5e1;
        }

        .btn-cta {
            padding: .75rem 1.1rem;
            border-radius: .8rem;
            font-weight: 700;
        }

        .badge-soft {
            background: #e7f1ff;
            color: #0d6efd;
        }

        .site-wrap {
            max-width: 1220px;
            margin: 16px auto;
            background: #fff;
            /* border-radius: 14px; */
            box-shadow: 0 12px 40px rgba(13, 110, 253, .08);
            /* overflow: hidden; */
        }

        /* Section side padding helper so we don't need nested .container */
        .section-px {
            padding-left: 1rem;
            padding-right: 1rem;
        }

        @media (min-width:768px) {
            .section-px {
                padding-left: 1.5rem;
                padding-right: 1.5rem;
            }
        }

        @media (min-width:1200px) {
            .section-px {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
    </style>
</head>

<body>
    <div class="site-wrap px-0">
        <!-- ================= Topbar ================= -->
        @include('Frontend.Include.Topbar')



        <!-- ================= Navbar ================= -->
        @include('Frontend.Include.Menu')

        @yield('content')
        <!-- ================= Footer ================= -->
        @include('Frontend.Include.Footer')
    </div>
    <!-- ============= Scripts (CDN) ============= -->
    <!-- jQuery (for Lightbox2) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <!-- Bootstrap Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
    <!-- WOW.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
    <!-- Lightbox2 -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
    @yield('scripts')
    <script>
        // Year
        document.getElementById('y').textContent = new Date().getFullYear();
        const hero = document.querySelector('#heroCarousel');
        if (hero) new bootstrap.Carousel(hero, {
            interval: 5200,
            pause: 'hover',
            ride: 'carousel'
        });
        new WOW().init();
        lightbox.option({
            resizeDuration: 200,
            fadeDuration: 200,
            wrapAround: true
        });
    </script>

</body>

</html>
