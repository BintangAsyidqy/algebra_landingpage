<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Santri Baru 2026 - Algebra IIBS</title>
    <meta name="description"
        content="Daftarkan putra/putri Anda di Algebra International Islamic Boarding School (IIBS). Pendaftaran Santri Baru 2026 dibuka sekarang. Kuota terbatas!">
    <meta name="keywords"
        content="pesantren, boarding school, pendaftaran, santri baru, 2026, algebra IIBS, islamic boarding school">
    <link rel="icon" type="image/png" href="{{ 'assets/algebrot.png' }}">

    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-5DCPSK5L');</script>
    <!-- End Google Tag Manager -->

    <!-- Google Ads Conversion Tracking -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-11563477024"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
      gtag('config', 'AW-11563477024');
    </script>
    <!-- End Google Ads Conversion Tracking -->

    <style>
        /* ===========================
           BASE & TYPOGRAPHY
        =========================== */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --blue-900: #0f172a;
            --blue-800: #1e3a8a;
            --blue-700: #1d4ed8;
            --blue-600: #2563eb;
            --blue-500: #3b82f6;
            --blue-400: #60a5fa;
            --blue-300: #93c5fd;
            --blue-100: #dbeafe;
            --blue-50: #eff6ff;
            --white: #ffffff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f8faff;
            color: #1e293b;
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
        
        /* Mobile responsive fixes */
        @media (max-width: 640px) {
            * {
                max-width: 100%;
                box-sizing: border-box;
            }
            
            .hero-section {
                overflow-x: hidden;
            }
            
            .particle {
                display: none;
            }
        }

        html {
            scroll-behavior: smooth;
            margin: 0;
            padding: 0;
        }

        /* ===========================
           NAVBAR
        =========================== */
        .glass-navbar {
            background: linear-gradient(135deg, var(--blue-900) 0%, var(--blue-800) 50%, var(--blue-600) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 4px 32px rgba(15, 23, 95, 0.25);
        }

        .nav-link {
            position: relative;
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: var(--white);
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-1px);
        }

        /* ===========================
           HERO SECTION
        =========================== */
        .hero-section {
            position: relative;
            min-height: 100vh;
            background-image: url('https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg,
                    rgba(15, 23, 95, 0.88) 0%,
                    rgba(30, 58, 138, 0.80) 40%,
                    rgba(37, 99, 235, 0.65) 70%,
                    rgba(78, 202, 236, 0.45) 100%);
        }

        .hero-blur-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.3;
            pointer-events: none;
        }

        /* Floating particles */
        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 50%;
            animation: floatUp 10s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes floatUp {

            0%,
            100% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Countdown badge */
        .countdown-badge {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50px;
            padding: 0.4rem 1.2rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            background: #4ade80;
            border-radius: 50%;
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                transform: scale(1.4);
            }
        }

        /* Hero CTA buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--white), var(--blue-600));
            color: var(--blue-900);
            padding: 0.9rem 2rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(255, 255, 255, 0.25);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 255, 255, 0.35);
            background: linear-gradient(135deg, #f0f8ff, #dbeafe);
        }

        .btn-wa {
            background: var(--white);
            color: var(--blue-900);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            padding: 0.9rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .btn-wa:hover {
            background: rgba(255, 255, 255, 0.22);
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(255, 255, 255, 0.12);
        }

        /* Stats in hero */
        .hero-stat {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            padding: 1rem 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .hero-stat:hover {
            background: rgba(255, 255, 255, 0.18);
            transform: translateY(-3px);
        }

        /* ===========================
           SECTION HEADERS (common)
        =========================== */
        .section-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: linear-gradient(135deg, #dbeafe, #eff6ff);
            color: #1d4ed8;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.4rem 1rem;
            border-radius: 50px;
            border: 1px solid #bfdbfe;
        }

        /* ===========================
           KEUNGGULAN SECTION
        =========================== */
        .keunggulan-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            overflow: hidden;
        }

        .keunggulan-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #1e3a8a, #3b82f6, #4ecaec);
        }

        .keunggulan-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 50px rgba(30, 58, 138, 0.12);
            border-color: #bfdbfe;
        }

        .keunggulan-icon {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            font-size: 1.5rem;
            transition: transform 0.3s ease;
        }

        .keunggulan-card:hover .keunggulan-icon {
            transform: scale(1.1) rotate(5deg);
        }

        /* ===========================
           PROGRAM SECTION
        =========================== */
        .program-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(30, 58, 138, 0.08);
            border: 1px solid #e2e8f0;
            transition: all 0.35s ease;
        }

        .program-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 60px rgba(30, 58, 138, 0.18);
        }

        .program-card img {
            transition: transform 0.5s ease;
        }

        .program-card:hover img {
            transform: scale(1.06);
        }

        .program-card .img-wrapper {
            overflow: hidden;
            height: 220px;
        }

        .program-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            margin-bottom: 0.75rem;
        }

        .check-item {
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            font-size: 0.9rem;
            color: #374151;
            padding: 0.3rem 0;
        }

        .check-item i {
            color: #2563eb;
            margin-top: 2px;
            flex-shrink: 0;
        }

        /* ===========================
           FASILITAS SECTION
        =========================== */
        .fasilitas-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
        }

        @media (max-width: 768px) {
            .fasilitas-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .fasilitas-grid {
                grid-template-columns: 1fr;
            }
        }

        .fasilitas-item {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            aspect-ratio: 4/3;
        }

        .fasilitas-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .fasilitas-item:hover img {
            transform: scale(1.12);
        }

        .fasilitas-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(15, 23, 95, 0.85) 0%, transparent 60%);
            transition: background 0.3s ease;
        }

        .fasilitas-item:hover .fasilitas-overlay {
            background: linear-gradient(to top, rgba(15, 23, 95, 0.9) 0%, rgba(30, 58, 138, 0.3) 60%);
        }

        .fasilitas-label {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 1rem;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .fasilitas-featured {
            grid-column: span 2;
            aspect-ratio: 16/7;
        }

        .fasilitas-large {
            grid-column: span 2;
            aspect-ratio: 16/6;
        }

        /* ===========================
           TESTIMONIAL SECTION
        =========================== */
        .testimonial-card {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 4px 24px rgba(30, 58, 138, 0.08), inset 0 1px 0 rgba(255, 255, 255, 0.8);
            border-radius: 20px;
            padding: 1.75rem;
            min-width: 320px;
            width: 320px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: all 0.35s ease;
            position: relative;
        }

        .testimonial-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 50px rgba(30, 58, 138, 0.14), inset 0 1px 0 rgba(255, 255, 255, 0.9);
            background: rgba(255, 255, 255, 0.88);
        }

        .testimonial-slider {
            display: flex;
            animation: scrollLeft 50s linear infinite;
            width: max-content;
            gap: 1.5rem;
        }

        .testimonial-slider:hover {
            animation-play-state: paused;
        }

        @keyframes scrollLeft {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(calc(-320px * 4 - 1.5rem * 4));
            }
        }

        .avatar-circle {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            color: #fff;
            flex-shrink: 0;
        }

        /* ===========================
           BIAYA SECTION
        =========================== */
        .biaya-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 8px 40px rgba(30, 58, 138, 0.1), inset 0 1px 0 rgba(255, 255, 255, 0.7);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .biaya-card::before {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.1), transparent 70%);
            border-radius: 50%;
        }

        .quota-badge {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.35rem 1rem;
            border-radius: 50px;
            animation: badgePulse 2s ease-in-out infinite;
        }

        @keyframes badgePulse {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.4);
            }

            50% {
                box-shadow: 0 0 0 8px rgba(37, 99, 235, 0);
            }
        }

        .biaya-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.85rem 0;
            border-bottom: 1px solid #dbeafe;
        }

        .biaya-item:last-child {
            border-bottom: none;
        }

        .btn-daftar-besar {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(30, 58, 138, 0.35);
            text-decoration: none;
        }

        .btn-daftar-besar:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 45px rgba(30, 58, 138, 0.45);
            background: linear-gradient(135deg, #1e40af, #3b82f6);
        }

        /* ===========================
           FINAL CTA SECTION
        =========================== */
        .final-cta-section {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 40%, #2563eb 80%, #3b82f6 100%);
            position: relative;
            overflow: hidden;
        }

        .final-cta-section::before {
            content: '';
            position: absolute;
            top: -120px;
            left: -120px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(96, 165, 250, 0.18), transparent 65%);
            border-radius: 50%;
        }

        .final-cta-section::after {
            content: '';
            position: absolute;
            bottom: -100px;
            right: -100px;
            width: 380px;
            height: 380px;
            background: radial-gradient(circle, rgba(147, 197, 253, 0.15), transparent 65%);
            border-radius: 50%;
        }

        .btn-cta-main {
            background: #ffffff;
            color: #1e3a8a;
            padding: 1.1rem 3rem;
            border-radius: 50px;
            font-weight: 800;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.3s ease;
            box-shadow: 0 10px 40px rgba(255, 255, 255, 0.25);
            text-decoration: none;
        }

        .btn-cta-main:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 55px rgba(255, 255, 255, 0.35);
            background: #eff6ff;
        }

        .btn-cta-secondary {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 1.1rem 2.5rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-cta-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-4px);
            border-color: rgba(255, 255, 255, 0.5);
        }

        /* ===========================
           FOOTER
        =========================== */
        .site-footer {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #4ecaec 100%);
            color: white;
            padding: 3rem 0;
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.75);
            transition: color 0.3s ease;
            text-decoration: none;
            font-size: 0.875rem;
        }

        .footer-link:hover {
            color: #ffffff;
        }

        /* ===========================
           SCROLL ANIMATIONS
        =========================== */
        .fade-in-up {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }

        .fade-in-up.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .fade-in-left {
            opacity: 0;
            transform: translateX(-50px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }

        .fade-in-left.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .fade-in-right {
            opacity: 0;
            transform: translateX(50px);
            transition: opacity 0.7s ease-out, transform 0.7s ease-out;
        }

        .fade-in-right.visible {
            opacity: 1;
            transform: translateX(0);
        }

        .delay-100 {
            transition-delay: 0.1s;
        }

        .delay-200 {
            transition-delay: 0.2s;
        }

        .delay-300 {
            transition-delay: 0.3s;
        }

        .delay-400 {
            transition-delay: 0.4s;
        }

        /* ===========================
           STICKY NAVBAR SCROLL
        =========================== */
        #navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 999;
            transition: all 0.3s ease;
        }

        /* ===========================
           RESPONSIVE UTILITY
        =========================== */
        @media (max-width: 640px) {
            .hero-section {
                background-attachment: scroll;
            }

            .testimonial-card {
                min-width: 280px;
                width: 280px;
            }
        }

        /* Number counter animation */
        .counter-num {
            font-size: 2rem;
            font-weight: 800;
            color: #fff;
            line-height: 1;
        }

        /* Divider wave */
        .wave-divider {
            overflow: hidden;
            line-height: 0;
        }

        .wave-divider svg {
            display: block;
        }

        /* Glass overlay for sticky WA button */
        .floating-wa {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            z-index: 500;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 30px rgba(34, 197, 94, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .floating-wa:hover {
            transform: scale(1.15);
            box-shadow: 0 12px 40px rgba(34, 197, 94, 0.55);
        }

        /* ===========================
           GLASS CARD UTILITY
        =========================== */
        .glass-card {
            background: rgba(255, 255, 255, 0.68);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 8px 40px rgba(30, 58, 138, 0.09), inset 0 1px 0 rgba(255, 255, 255, 0.7);
            border-radius: 24px;
        }

        /* Form input clean style */
        .form-input {
            width: 100%;
            padding: 0.8rem 1.1rem;
            border: 1.5px solid #bfdbfe;
            border-radius: 12px;
            font-size: 0.9rem;
            color: #1e293b;
            background: rgba(255, 255, 255, 0.8);
            transition: all 0.25s ease;
            outline: none;
        }

        .form-input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            background: #ffffff;
        }

        .form-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #1e3a8a;
            margin-bottom: 0.45rem;
            letter-spacing: 0.01em;
        }

        /* Keunggulan card consistent color icon */
        .icon-blue {
            background: linear-gradient(135deg, #dbeafe, #bfdbfe) !important;
        }

        .icon-blue i {
            color: #1d4ed8 !important;
        }
    </style>
</head>

<body>

<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5DCPSK5L"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->

    <!-- Navigation Component -->
    @include('components.navbar')

    <!-- ===============================
         SECTION 1: HERO
    ================================ -->
    <section id="hero" class="hero-section">
        <!-- Gradient overlay -->
        <div class="hero-overlay"></div>

        <!-- Glow blobs -->
        <div class="hero-blur-blob"
            style="width:600px;height:600px;background:rgba(37,99,235,0.4);top:-200px;right:-200px;"></div>
        <div class="hero-blur-blob"
            style="width:400px;height:400px;background:rgba(78,202,236,0.3);bottom:-100px;left:-100px;"></div>

        <!-- Floating particles -->
        <div class="particle" style="width:5px;height:5px;left:8%;animation-delay:0s;animation-duration:12s;"></div>
        <div class="particle" style="width:8px;height:8px;left:20%;animation-delay:2s;animation-duration:10s;"></div>
        <div class="particle" style="width:4px;height:4px;left:35%;animation-delay:4s;animation-duration:14s;"></div>
        <div class="particle" style="width:6px;height:6px;left:55%;animation-delay:1s;animation-duration:11s;"></div>
        <div class="particle" style="width:7px;height:7px;left:70%;animation-delay:3s;animation-duration:13s;"></div>
        <div class="particle" style="width:4px;height:4px;left:85%;animation-delay:5s;animation-duration:9s;"></div>

        <!-- Content -->
        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24 pt-24 sm:pt-28 lg:pt-32 overflow-x-hidden">
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">

                <!-- Left: Text -->
                <div class="text-center lg:text-left">
                    <!-- Badge -->
                    <div class="countdown-badge mb-4 sm:mb-6 inline-flex mx-auto lg:mx-0">
                        <div class="pulse-dot"></div>
                        <span class="text-white text-xs sm:text-sm font-semibold">Pendaftaran Santri Baru 2026 Dibuka!</span>
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black text-white leading-tight mb-4 sm:mb-6">
                        Pendaftaran<br>
                        <span
                            style="text-white">
                            Santri Baru 2026
                        </span><br>
                        Dibuka Sekarang
                    </h1>

                    <p class="text-white text-sm sm:text-base lg:text-lg leading-relaxed mb-6 sm:mb-8 max-w-full lg:max-w-lg mx-auto lg:mx-0">
                        Algebra International Islamic Boarding School hadir menyiapkan generasi unggul berakhlak mulia,
                        hafidz Al-Qur'an, dan berdaya saing global. Segera amankan kursi ananda!
                    </p>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 mb-8 sm:mb-10 justify-center lg:justify-start">
                        <a href="{{ route('registration.step1') }}" class="btn-primary w-full sm:w-auto justify-center">
                            <i class="fas fa-edit"></i>
                            Daftar Sekarang
                        </a>
                        <a href="https://wa.me/6281299900070?text=Halo,%20saya%20ingin%20konsultasi%20pendaftaran%20Algebra%20IIBS%202026"
                            target="_blank" class="btn-wa w-full sm:w-auto justify-center">
                            <i class="fab fa-whatsapp text-green-400"></i>
                            Konsultasi WhatsApp
                        </a>
                    </div>

                    <!-- Trust indicators -->
                    <div class="flex flex-wrap items-center justify-center lg:justify-start gap-2 sm:gap-3">
                        <div class="flex items-center gap-1.5 bg-white/10 backdrop-blur px-2 sm:px-3 py-1.5 rounded-full">
                            <i class="fas fa-shield-alt text-green-400 text-xs"></i>
                            <span class="text-white text-xs font-medium">Terakreditasi A</span>
                        </div>
                        <div class="flex items-center gap-1.5 bg-white/10 backdrop-blur px-2 sm:px-3 py-1.5 rounded-full">
                            <i class="fas fa-award text-blue-400 text-xs"></i>
                            <span class="text-white text-xs font-medium">Prestasi Nasional</span>
                        </div>
                        <div class="flex items-center gap-1.5 bg-white/10 backdrop-blur px-2 sm:px-3 py-1.5 rounded-full">
                            <i class="fas fa-mosque text-cyan-300 text-xs"></i>
                            <span class="text-white text-xs font-medium">Pondok Pesantren Modern</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Stats card (Mobile: Below text, Desktop: Right side) -->
                <div class="lg:col-span-1">
                    <!-- Mobile version -->
                    <div class="block lg:hidden mt-8">
                    <div class="bg-blue backdrop-blur-md rounded-2xl p-6 sm:p-8 max-w-full">
                        <h3 class="text-white font-bold text-lg sm:text-xl mb-4 sm:mb-6 text-center">Algebra IIBS dalam Angka</h3>
                        <div class="grid grid-cols-2 gap-3 sm:gap-4 mb-4 sm:mb-6">
                            <div class="hero-stat">
                                <div class="counter-num text-2xl sm:text-3xl" data-target="500">500+</div>
                                <div class="text-white text-xs sm:text-sm mt-1">Santri Aktif</div>
                            </div>
                            <div class="hero-stat">
                                <div class="counter-num text-2xl sm:text-3xl">98%</div>
                                <div class="text-white text-xs sm:text-sm mt-1">Tingkat Kepuasan</div>
                            </div>
                            <div class="hero-stat">
                                <div class="counter-num text-2xl sm:text-3xl">50+</div>
                                <div class="text-white text-xs sm:text-sm mt-1">Prestasi Diraih</div>
                            </div>
                            <div class="hero-stat">
                                <div class="counter-num text-2xl sm:text-3xl">15+</div>
                                <div class="text-white text-xs sm:text-sm mt-1">Tahun Pengalaman</div>
                            </div>
                        </div>

                        <!-- Countdown timer -->
                        <div class="bg-blue rounded-2xl p-4 text-center">
                            <p class="text-white text-xs uppercase tracking-wide mb-2">Pendaftaran Tutup Dalam</p>
                            <div class="flex justify-center gap-3" id="countdown-mobile">
                                <div>
                                    <div class="text-2xl font-black text-white" id="c-days-mobile">00</div>
                                    <div class="text-white text-xs">Hari</div>
                                </div>
                                <div class="text-2xl font-black text-white">:</div>
                                <div>
                                    <div class="text-2xl font-black text-white" id="c-hours-mobile">00</div>
                                    <div class="text-white text-xs">Jam</div>
                                </div>
                                <div class="text-2xl font-black text-white">:</div>
                                <div>
                                    <div class="text-2xl font-black text-white" id="c-mins-mobile">00</div>
                                    <div class="text-white text-xs">Menit</div>
                                </div>
                                <div class="text-2xl font-black text-white">:</div>
                                <div>
                                    <div class="text-2xl font-black text-blue-400" id="c-secs-mobile">00</div>
                                    <div class="text-white text-xs">Detik</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                
                    <!-- Desktop Stats Card -->
                <div class="hidden lg:block">
                    <div class="bg-blue backdrop-blur-md rounded-3xl p-8">
                        <h3 class="text-white font-bold text-xl mb-6 text-center">Algebra IIBS dalam Angka</h3>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="hero-stat">
                                <div class="counter-num text-4xl" data-target="500">70+</div>
                                <div class="text-white text-sm mt-1">Santri Aktif</div>
                            </div>
                            <div class="hero-stat">
                                <div class="counter-num text-4xl">98%</div>
                                <div class="text-white text-sm mt-1">Tingkat Kepuasan</div>
                            </div>
                            <div class="hero-stat">
                                <div class="counter-num text-4xl">50+</div>
                                <div class="text-white text-sm mt-1">Prestasi Diraih</div>
                            </div>
                            <div class="hero-stat">
                                <div class="counter-num text-4xl">5+</div>
                                <div class="text-white text-sm mt-1">Tahun Pengalaman</div>
                            </div>
                        </div>

                        <!-- Countdown timer -->
                        <div class="bg-blue rounded-2xl p-4 text-center">
                            <p class="text-white text-xs uppercase tracking-wide mb-2">Pendaftaran Tutup Dalam</p>
                            <div class="flex justify-center gap-3" id="countdown-desktop">
                                <div>
                                    <div class="text-2xl font-black text-white" id="c-days-desktop">00</div>
                                    <div class="text-white text-xs">Hari</div>
                                </div>
                                <div class="text-2xl font-black text-white">:</div>
                                <div>
                                    <div class="text-2xl font-black text-white" id="c-hours-desktop">00</div>
                                    <div class="text-white text-xs">Jam</div>
                                </div>
                                <div class="text-2xl font-black text-white">:</div>
                                <div>
                                    <div class="text-2xl font-black text-white" id="c-mins-desktop">00</div>
                                    <div class="text-white text-xs">Menit</div>
                                </div>
                                <div class="text-2xl font-black text-white">:</div>
                                <div>
                                    <div class="text-2xl font-black text-blue-400" id="c-secs-desktop">00</div>
                                    <div class="text-white text-xs">Detik</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Wave bottom -->
        <div class="wave-divider absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,80 L0,40 Q360,0 720,40 Q1080,80 1440,40 L1440,80 Z" fill="#ffffff" />
            </svg>
        </div>
    </section>

    <!-- ===============================
         SECTION 2: KEUNGGULAN
    ================================ -->
    <section id="keunggulan" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="text-center mb-8 sm:mb-12 lg:mb-14 fade-in-up">
                <div class="section-badge mb-3 sm:mb-4">
                    <i class="fas fa-star"></i>
                    Keunggulan Kami
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold mb-3 sm:mb-4" style="color:#1e3a8a;">
                    Mengapa Memilih Algebra IIBS?
                </h2>
                <p class="text-gray-500 max-w-full sm:max-w-2xl mx-auto leading-relaxed text-sm sm:text-base">
                    Kami hadir dengan metode pendidikan terpadu yang membentuk generasi berkarakter, berilmu, dan
                    berdaya saing.
                </p>
            </div>

            <!-- Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">

                <!-- Card 1 -->
                <div class="keunggulan-card fade-in-up delay-100">
                    <div class="keunggulan-icon icon-blue">
                        <i class="fas fa-book-quran"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2" style="color:#1e3a8a;">Tahfidz Al-Qur'an</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Program hafalan Al-Qur'an terstruktur dengan
                        metode terbukti, dibimbing ustadz berpengalaman bersertifikat.</p>
                </div>

                <!-- Card 2 -->
                <div class="keunggulan-card fade-in-up delay-200">
                    <div class="keunggulan-icon icon-blue">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2" style="color:#1e3a8a;">Akademik Unggul</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Kurikulum nasional diperkaya program internasional
                        CEFR, menghasilkan lulusan kompetitif dan berprestasi.</p>
                </div>

                <!-- Card 3 -->
                <div class="keunggulan-card fade-in-up delay-300">
                    <div class="keunggulan-icon icon-blue">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2" style="color:#1e3a8a;">Karakter Islami</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Pembentukan akhlakul karimah menjadi prioritas
                        utama, dengan lingkungan pesantren yang kondusif dan penuh nilai sunnah.</p>
                </div>

                <!-- Card 4 -->
                <div class="keunggulan-card fade-in-up delay-400">
                    <div class="keunggulan-icon icon-blue">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3 class="text-lg font-bold mb-2" style="color:#1e3a8a;">Teknologi Modern</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Fasilitas IT terkini dan program digital skill
                        mempersiapkan santri menghadapi tantangan era industri 4.0.</p>
                </div>
            </div>
        </div>
    </section>

    
    <!-- ===============================
         SECTION 3: PROGRAM UNGGULAN
    ================================ -->
    <section id="program" class="py-20"
        style="background:linear-gradient(135deg,#150578 0%,#1e3a8a 50%,#2563eb 100%);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="text-center mb-14 fade-in-up">
                <div
                    class="inline-flex items-center gap-2 bg-white/10 backdrop-blur border border-white/20 text-white text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full mb-4">
                    <i class="fas fa-star"></i>
                    Program Unggulan
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-4">
                    Program Pembelajaran Terbaik
                </h2>
                <p class="text-white max-w-2xl mx-auto">
                    Kami menggabungkan pendidikan agama, akademik, dan life skill dalam satu ekosistem pendidikan yang
                    holistik.
                </p>
            </div>

            <!-- Program Cards -->
            <div class="grid md:grid-cols-3 gap-8">

                <!-- Program 1 -->
                <div class="program-card fade-in-up delay-100">
                    <div class="img-wrapper relative">
                        <img src="{{ asset('assets/tahfidz.jpg') }}"
                            alt="Al-Quran & Islamic Studies" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-4 left-4">
                            <div class="program-badge"><i class="fas fa-quran"></i> Keagamaan</div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3" style="color:#1e3a8a;">Al-Qur'an & Islamic Studies</h3>
                        <div class="space-y-1 mb-5">
                            <div class="check-item"><i class="fas fa-check-circle"></i> Tahsin & Tahfidz Al-Qur'an
                            </div>
                            <div class="check-item"><i class="fas fa-check-circle"></i> Kitab Turats / Kitab Kuning
                            </div>
                            <div class="check-item"><i class="fas fa-check-circle"></i> Bahasa Arab Komunikatif</div>
                            <div class="check-item"><i class="fas fa-check-circle"></i> Fiqih & Aqidah Ahlussunnah
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Program 2 -->
                <div class="program-card fade-in-up delay-200">
                    <div class="img-wrapper relative">
                        <img src="{{ asset('assets/informatika.jpg') }}"
                            alt="Informatika IT" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-4 left-4">
                            <div class="program-badge"><i class="fas fa-laptop-code"></i> Teknologi</div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3" style="color:#1e3a8a;">Informatika (IT)</h3>
                        <div class="space-y-1 mb-5">
                            <div class="check-item"><i class="fas fa-check-circle"></i> Programming & Coding</div>
                            <div class="check-item"><i class="fas fa-check-circle"></i> Desain Grafis & Multimedia
                            </div>
                            <div class="check-item"><i class="fas fa-check-circle"></i> Robotika & IoT</div>
                            <div class="check-item"><i class="fas fa-check-circle"></i> Kompetisi Nasional IT</div>
                        </div>
                    </div>
                </div>

                <!-- Program 3 -->
                <div class="program-card fade-in-up delay-300">
                    <div class="img-wrapper relative">
                        <img src="{{ asset('assets/science.jpg') }}"
                            alt="Science" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-4 left-4">
                            <div class="program-badge"><i class="fas fa-flask"></i> Sains</div>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3" style="color:#1e3a8a;">Science & Akademik</h3>
                        <div class="space-y-1 mb-5">
                            <div class="check-item"><i class="fas fa-check-circle"></i> MIPA Intensif</div>
                            <div class="check-item"><i class="fas fa-check-circle"></i> Laboratorium Modern</div>
                            <div class="check-item"><i class="fas fa-check-circle"></i> Olimpiade Sains Nasional</div>
                            <div class="check-item"><i class="fas fa-check-circle"></i> Bahasa Inggris (CEFR)</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- View all programs link -->
            <div class="text-center mt-10 fade-in-up">
                <a href="#"
                    class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 border border-white/30 text-white px-8 py-3.5 rounded-full font-semibold transition-all duration-300 hover:-translate-y-1">
                    <i class="fas fa-th-large"></i>
                    Lihat Semua Program
                </a>
            </div>
        </div>
    </section>

    <!-- ===============================
         SECTION 4: FASILITAS
    ================================ -->
    <section id="fasilitas" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="text-center mb-14 fade-in-up">
                <div class="section-badge mb-4">
                    <i class="fas fa-building"></i>
                    Fasilitas & Kegiatan
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold mb-4" style="color:#1e3a8a;">
                    Lingkungan Belajar Premium
                </h2>
                <p class="text-gray-500 max-w-2xl mx-auto">
                    Fasilitas modern di lingkungan asri mendukung tumbuh kembang santri secara optimal.
                </p>
            </div>

            <!-- Grid Fasilitas -->
            <div class="fasilitas-grid fade-in-up">

                <!-- Featured large -->
                <div class="fasilitas-item fasilitas-featured">
                    <img src="{{ asset('assets/kelas.jpg') }}" alt="Gedung Pesantren">
                    <div class="fasilitas-overlay"></div>
                    <div class="fasilitas-label">
                        <div class="text-base font-bold">Ruang Kelas Modern</div>
                    </div>
                </div>

                <!-- Small 2 -->
                <div class="fasilitas-item">
                    <img src="{{ asset('assets/masjid.JPG') }}" alt="Laboratorium IT">
                    <div class="fasilitas-overlay"></div>
                    <div class="fasilitas-label">
                        <div class="text-sm font-bold">Laboratorium IT</div>
                    </div>
                </div>

                <!-- Small 2 -->
                <div class="fasilitas-item">
                    <img src="{{ asset('assets/asrama-putra.jpg') }}" alt="asrama">
                    <div class="fasilitas-overlay"></div>
                    <div class="fasilitas-label">
                        <div class="text-sm font-bold">Asrama Putra</div>
                    </div>
                </div>

                <!-- Small 3 -->
                <div class="fasilitas-item">
                    <img src="{{ asset('assets/asrama-putri.jpg') }}" alt="asrama-putri">
                    <div class="fasilitas-overlay"></div>
                    <div class="fasilitas-label">
                        <div class="text-sm font-bold">Asrama Putri</div>
                    </div>
                </div>

                <!-- Small 4 -->
                <div class="fasilitas-item">
                    <img src="{{ asset('assets/kamar-mandi.jpg') }}" alt="kamar-mandi">
                    <div class="fasilitas-overlay"></div>
                    <div class="fasilitas-label">
                        <div class="text-sm font-bold">Kamar Mandi</div>
                    </div>
                </div>

                <!-- Small 5 -->
                <div class="fasilitas-item">
                    <img src="{{ asset('assets/Lapangan.jpg') }}" alt="Olahraga">
                    <div class="fasilitas-overlay"></div>
                    <div class="fasilitas-label">
                        <div class="text-sm font-bold">Lapangan Olahraga</div>
                    </div>
                </div>

                <!-- Small 6 -->
                <div class="fasilitas-item">
                    <img src="{{ asset('assets/kantin.jpg') }}" alt="Kantin">
                    <div class="fasilitas-overlay"></div>
                    <div class="fasilitas-label">
                        <div class="text-sm font-bold">Kantin</div>
                    </div>
                </div>

                <!-- Small 7 -->
                <div class="fasilitas-item">
                    <img src="{{ asset('assets/hidroponik.jpg') }}" alt="hidroponik">
                    <div class="fasilitas-overlay"></div>
                    <div class="fasilitas-label">
                        <div class="text-sm font-bold">Hidroponik</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===============================
         SECTION 5: TESTIMONI
    ================================ -->
    <section id="testimoni" class="py-20 overflow-hidden"
        style="background: linear-gradient(160deg, #f0f6ff 0%, #e8f0fe 50%, #dbeafe 100%);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-12">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 fade-in-up">
                <div>
                    <div class="section-badge mb-4">
                        <i class="fas fa-comment-dots"></i>
                        Testimoni
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-extrabold mb-3" style="color:#1e3a8a;">
                        Kata Mereka Tentang<br>
                        <span style="color:#2563eb;">Algebra IIBS</span>
                    </h2>
                    <p class="text-gray-500 max-w-xl">Simak pengalaman nyata wali santri yang telah mempercayakan
                        pendidikan putra-putrinya bersama kami.</p>
                </div>
                <div class="flex items-center gap-4">
                    <div class="text-center glass-card px-6 py-4">
                        <div class="text-3xl font-black" style="color:#1e3a8a;">4.9</div>
                        <div class="flex text-blue-500 text-sm justify-center mt-1">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <div class="text-gray-400 text-xs mt-1">dari 200+ ulasan</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonial slider -->
        <div class="overflow-hidden relative pl-8">
            <div class="testimonial-slider py-4">
                <!-- Group 1 -->
                <div class="flex gap-6">
                    <!-- Card 1 -->
                    <div class="testimonial-card">
                        <div class="flex text-blue-400 text-sm mb-3 gap-0.5">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow">
                            "Alhamdulillah, anak saya sudah hafal 5 juz dalam satu tahun pertama! Metode pengajarannya
                            sangat baik dan pengasuhnya benar-benar perhatian terhadap perkembangan santri."
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="avatar-circle" style="background:linear-gradient(135deg,#1e3a8a,#3b82f6);">H
                            </div>
                            <div>
                                <div class="font-bold text-sm" style="color:#1e3a8a;">Hj. Fatimah Zahra</div>
                                <div class="text-gray-400 text-xs">Wali Santri SMP · 2024</div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="testimonial-card">
                        <div class="flex text-blue-400 text-sm mb-3 gap-0.5">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow">
                            "Program IT-nya luar biasa! Putra saya sekarang sudah bisa membuat aplikasi sendiri. Sekolah
                            ini benar-benar menyiapkan generasi siap digital tanpa melupakan nilai agama."
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="avatar-circle" style="background:linear-gradient(135deg,#059669,#10b981);">A
                            </div>
                            <div>
                                <div class="font-bold text-sm" style="color:#1e3a8a;">Achmad Fauzan, S.T.</div>
                                <div class="text-gray-400 text-xs">Wali Santri SMA · 2023</div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="testimonial-card">
                        <div class="flex text-blue-400 text-sm mb-3 gap-0.5">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow">
                            "Anak saya jadi lebih mandiri, disiplin, dan berakhlak baik sejak masuk Algebra IIBS.
                            Lingkungannya bersih, aman, dan pembinaan karakternya sangat terstruktur."
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="avatar-circle" style="background:linear-gradient(135deg,#7c3aed,#a78bfa);">R
                            </div>
                            <div>
                                <div class="font-bold text-sm" style="color:#1e3a8a;">dr. Rahma Indira</div>
                                <div class="text-gray-400 text-xs">Wali Santri SMP · 2024</div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 4 -->
                    <div class="testimonial-card">
                        <div class="flex text-blue-400 text-sm mb-3 gap-0.5">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow">
                            "Fasilitas asramanya nyaman, makanan bergizi, dan tenaga pendidiknya profesional. Investasi
                            terbaik yang bisa saya berikan untuk masa depan anak saya!"
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="avatar-circle" style="background:linear-gradient(135deg,#2563eb,#3b82f6);">B
                            </div>
                            <div>
                                <div class="font-bold text-sm" style="color:#1e3a8a;">Bapak Wahyu Setiawan</div>
                                <div class="text-gray-400 text-xs">Wali Santri SMA · 2023</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Group 2 (clone for infinite loop) -->
                <div class="flex gap-6">
                    <!-- Kloning card 1-4 -->
                    <div class="testimonial-card">
                        <div class="flex text-blue-400 text-sm mb-3 gap-0.5">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow">
                            "Alhamdulillah, anak saya sudah hafal 5 juz dalam satu tahun pertama! Metode pengajarannya
                            sangat baik dan pengasuhnya benar-benar perhatian terhadap perkembangan santri."
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="avatar-circle" style="background:linear-gradient(135deg,#1e3a8a,#3b82f6);">H
                            </div>
                            <div>
                                <div class="font-bold text-sm" style="color:#1e3a8a;">Hj. Fatimah Zahra</div>
                                <div class="text-gray-400 text-xs">Wali Santri SMP · 2024</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="flex text-blue-400 text-sm mb-3 gap-0.5">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow">
                            "Program IT-nya luar biasa! Putra saya sekarang sudah bisa membuat aplikasi sendiri. Sekolah
                            ini benar-benar menyiapkan generasi siap digital tanpa melupakan nilai agama."
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="avatar-circle" style="background:linear-gradient(135deg,#059669,#10b981);">A
                            </div>
                            <div>
                                <div class="font-bold text-sm" style="color:#1e3a8a;">Achmad Fauzan, S.T.</div>
                                <div class="text-gray-400 text-xs">Wali Santri SMA · 2023</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="flex text-blue-400 text-sm mb-3 gap-0.5">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow">
                            "Anak saya jadi lebih mandiri, disiplin, dan berakhlak baik sejak masuk Algebra IIBS.
                            Lingkungannya bersih, aman, dan pembinaan karakternya sangat terstruktur."
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="avatar-circle" style="background:linear-gradient(135deg,#7c3aed,#a78bfa);">R
                            </div>
                            <div>
                                <div class="font-bold text-sm" style="color:#1e3a8a;">dr. Rahma Indira</div>
                                <div class="text-gray-400 text-xs">Wali Santri SMP · 2024</div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-card">
                        <div class="flex text-blue-400 text-sm mb-3 gap-0.5">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                            <i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 flex-grow">
                            "Fasilitas asramanya nyaman, makanan bergizi, dan tenaga pendidiknya profesional. Investasi
                            terbaik yang bisa saya berikan untuk masa depan anak saya!"
                        </p>
                        <div class="flex items-center gap-3">
                            <div class="avatar-circle" style="background:linear-gradient(135deg,#2563eb,#3b82f6);">B
                            </div>
                            <div>
                                <div class="font-bold text-sm" style="color:#1e3a8a;">Bapak Wahyu Setiawan</div>
                                <div class="text-gray-400 text-xs">Wali Santri SMA · 2023</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===============================
         SECTION 6: CARA PENDAFTARAN
    ================================ -->
    <section id="pendaftaran" class="py-20"
        style="background: linear-gradient(160deg, #f0f6ff 0%, #e8f0fe 50%, #dbeafe 100%);">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="text-center mb-14 fade-in-up">
                <div class="section-badge mb-4">
                    <i class="fas fa-clipboard-list"></i>
                    Cara Pendaftaran
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold mb-4" style="color:#1e3a8a;">
                    Langkah Mudah Mendaftar
                </h2>
                <p class="text-gray-500 max-w-2xl mx-auto">
                    Ikuti langkah-langkah berikut untuk mendaftarkan putra/putri Anda di Algebra IIBS.
                </p>
            </div>

            <div class="grid lg:grid-cols-2 gap-10 items-start">

                <!-- Pendaftaran steps -->
                <div class="fade-in-left">
                    <h3 class="text-2xl font-extrabold mb-8" style="color:#1e3a8a;">Proses Pendaftaran</h3>

                    <div class="space-y-6 mb-8">
                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0"
                                style="background:linear-gradient(135deg,#1e3a8a,#2563eb);">1</div>
                            <div>
                                <h4 class="font-bold mb-1" style="color:#1e3a8a;">Isi Formulir Online</h4>
                                <p class="text-gray-500 text-sm">Lengkapi formulir pendaftaran online dengan data calon
                                    santri dan wali.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0"
                                style="background:linear-gradient(135deg,#1e3a8a,#2563eb);">2</div>
                            <div>
                                <h4 class="font-bold mb-1" style="color:#1e3a8a;">Upload Dokumen</h4>
                                <p class="text-gray-500 text-sm">Siapkan ijazah/rapor terakhir, KK, dan foto santri
                                    untuk diunggah.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0"
                                style="background:linear-gradient(135deg,#1e3a8a,#2563eb);">3</div>
                            <div>
                                <h4 class="font-bold mb-1" style="color:#1e3a8a;">Tes Seleksi</h4>
                                <p class="text-gray-500 text-sm">Ikuti tes masuk yang mencakup kemampuan akademik, baca
                                    Al-Qur'an, dan wawancara.</p>
                            </div>
                        </div>
                        <div class="flex gap-4 items-start">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-bold flex-shrink-0"
                                style="background:linear-gradient(135deg,#059669,#10b981);">✓</div>
                            <div>
                                <h4 class="font-bold mb-1" style="color:#059669;">Diterima & Daftar Ulang</h4>
                                <p class="text-gray-500 text-sm">Setelah dinyatakan lulus, lakukan daftar ulang dan
                                    siapkan perlengkapan masuk.</p>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('registration.step1') }}" class="btn-daftar-besar block text-center">
                        <i class="fas fa-edit"></i>
                        Mulai Pendaftaran Sekarang
                    </a>
                    
                    <div class="mt-6 p-4 bg-blue-50 rounded-xl border border-blue-100">
                        <div class="flex items-center gap-3 mb-2">
                            <i class="fas fa-info-circle text-blue-500"></i>
                            <h4 class="font-bold text-blue-800">Informasi Penting</h4>
                        </div>
                        <ul class="text-sm text-gray-600 space-y-2">
                            <li>• Pendaftaran dibuka hingga 31 Juli 2026</li>
                            <li>• Tes seleksi akan dijadwalkan setelah formulir lengkap</li>
                            <li>• Beasiswa tersedia untuk santri berprestasi</li>
                            <li>• Hubungi kami untuk konsultasi gratis</li>
                        </ul>
                    </div>
                </div>

                <!-- Instagram Embed -->
                <div class="fade-in-right">
                    <h3 class="text-2xl font-extrabold mb-6" style="color:#1e3a8a;">Ikuti Kami di Instagram</h3>
                    <p class="text-gray-500 mb-6">Dapatkan informasi terbaru tentang kegiatan dan prestasi santri Algebra IIBS.</p>
                    
                    <div class="bg-white rounded-2xl p-4 shadow-lg">
                        <blockquote class="instagram-media" data-instgrm-permalink="https://www.instagram.com/algebra.iibs/?utm_source=ig_embed&utm_campaign=loading" data-instgrm-version="14" style=" background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin: 1px; max-width:658px; min-width:326px; padding:0; width:99.375%; width:-webkit-calc(100% - 2px); width:calc(100% - 2px);"><div style="padding:16px;"> <a href="https://www.instagram.com/algebra.iibs/?utm_source=ig_embed&utm_campaign=loading" style=" background:#FFFFFF; line-height:0; padding:0 0; text-align:center; text-decoration:none; width:100%;" target="_blank"> <div style=" display: flex; flex-direction: row; align-items: center;"> <div style="background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 40px; margin-right: 14px; width: 40px;"></div> <div style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center;"> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 100px;"></div> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 60px;"></div></div></div><div style="padding: 19% 0;"></div> <div style="display:block; height:50px; margin:0 auto 12px; width:50px;"><svg width="50px" height="50px" viewBox="0 0 60 60" version="1.1" xmlns="https://www.w3.org/2000/svg" xmlns:xlink="https://www.w3.org/1999/xlink"><g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"><g transform="translate(-511.000000, -20.000000)" fill="#000000"><g><path d="M556.869,30.41 C554.814,30.41 553.148,32.076 553.148,34.131 C553.148,36.186 554.814,37.852 556.869,37.852 C558.924,37.852 560.59,36.186 560.59,34.131 C560.59,32.076 558.924,30.41 556.869,30.41 M541,60.657 C535.114,60.657 530.342,55.887 530.342,50 C530.342,44.114 535.114,39.342 541,39.342 C546.887,39.342 551.658,44.114 551.658,50 C551.658,55.887 546.887,60.657 541,60.657 M541,33.886 C532.1,33.886 524.886,41.1 524.886,50 C524.886,58.899 532.1,66.113 541,66.113 C549.9,66.113 557.115,58.899 557.115,50 C557.115,41.1 549.9,33.886 541,33.886 M565.378,62.101 C565.244,65.022 564.756,66.606 564.346,67.663 C563.803,69.06 563.154,70.057 562.106,71.106 C561.058,72.155 560.06,72.803 558.662,73.347 C557.607,73.757 556.021,74.244 553.102,74.378 C549.944,74.521 548.997,74.552 541,74.552 C533.003,74.552 532.056,74.521 528.898,74.378 C525.979,74.244 524.393,73.757 523.338,73.347 C521.94,72.803 520.942,72.155 519.894,71.106 C518.846,70.057 518.197,69.06 517.654,67.663 C517.244,66.606 516.755,65.022 516.623,62.101 C516.479,58.943 516.448,57.996 516.448,50 C516.448,42.003 516.479,41.056 516.623,37.899 C516.755,34.978 517.244,33.391 517.654,32.338 C518.197,30.938 518.846,29.942 519.894,28.894 C520.942,27.846 521.94,27.196 523.338,26.654 C524.393,26.244 525.979,25.756 528.898,25.623 C532.057,25.479 533.004,25.448 541,25.448 C548.997,25.448 549.943,25.479 553.102,25.623 C556.021,25.756 557.607,26.244 558.662,26.654 C560.06,27.196 561.058,27.846 562.106,28.894 C563.154,29.942 563.803,30.938 564.346,32.338 C564.756,33.391 565.244,34.978 565.378,37.899 C565.522,41.056 565.552,42.003 565.552,50 C565.552,57.996 565.522,58.943 565.378,62.101 M570.82,37.631 C570.674,34.438 570.167,32.258 569.425,30.349 C568.659,28.377 567.633,26.702 565.965,25.035 C564.297,23.368 562.623,22.342 560.652,21.575 C558.743,20.834 556.562,20.326 553.369,20.18 C550.169,20.033 549.148,20 541,20 C532.853,20 531.831,20.033 528.631,20.18 C525.438,20.326 523.257,20.834 521.349,21.575 C519.376,22.342 517.703,23.368 516.035,25.035 C514.368,26.702 513.342,28.377 512.574,30.349 C511.834,32.258 511.326,34.438 511.181,37.631 C511.035,40.831 511,41.851 511,50 C511,58.147 511.035,59.17 511.181,62.369 C511.326,65.562 511.834,67.743 512.574,69.651 C513.342,71.625 514.368,73.296 516.035,74.965 C517.703,76.634 519.376,77.658 521.349,78.425 C523.257,79.167 525.438,79.673 528.631,79.82 C531.831,79.965 532.853,80.001 541,80.001 C549.148,80.001 550.169,79.965 553.369,79.82 C556.562,79.673 558.743,79.167 560.652,78.425 C562.623,77.658 564.297,76.634 565.965,74.965 C567.633,73.296 568.659,71.625 569.425,69.651 C570.167,67.743 570.674,65.562 570.82,62.369 C570.966,59.17 571,58.147 571,50 C571,41.851 570.966,40.831 570.82,37.631"></path></g></g></g></svg></div><div style="padding-top: 8px;"> <div style=" color:#3897f0; font-family:Arial,sans-serif; font-size:14px; font-style:normal; font-weight:550; line-height:18px;">View this profile on Instagram</div></div><div style="padding: 12.5% 0;"></div> <div style="display: flex; flex-direction: row; margin-bottom: 14px; align-items: center;"><div> <div style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(0px) translateY(7px);"></div> <div style="background-color: #F4F4F4; height: 12.5px; transform: rotate(-45deg) translateX(3px) translateY(1px); width: 12.5px; flex-grow: 0; margin-right: 14px; margin-left: 2px;"></div> <div style="background-color: #F4F4F4; border-radius: 50%; height: 12.5px; width: 12.5px; transform: translateX(9px) translateY(-18px);"></div></div><div style="margin-left: 8px;"> <div style=" background-color: #F4F4F4; border-radius: 50%; flex-grow: 0; height: 20px; width: 20px;"></div> <div style=" width: 0; height: 0; border-top: 2px solid transparent; border-left: 6px solid #f4f4f4; border-bottom: 2px solid transparent; transform: translateX(16px) translateY(-4px) rotate(30deg)"></div></div><div style="margin-left: auto;"> <div style=" width: 0px; border-top: 8px solid #F4F4F4; border-right: 8px solid transparent; transform: translateY(16px);"></div> <div style=" background-color: #F4F4F4; flex-grow: 0; height: 12px; width: 16px; transform: translateY(-4px);"></div> <div style=" width: 0; height: 0; border-top: 8px solid #F4F4F4; border-left: 8px solid transparent; transform: translateY(-4px) translateX(8px);"></div></div></div> <div style="display: flex; flex-direction: column; flex-grow: 1; justify-content: center; margin-bottom: 24px;"> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; margin-bottom: 6px; width: 224px;"></div> <div style=" background-color: #F4F4F4; border-radius: 4px; flex-grow: 0; height: 14px; width: 144px;"></div></div></a></div></blockquote>
                        <script async src="//platform.instagram.com/en_US/embeds.js"></script>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <!-- ===============================
         SECTION 8: FINAL CTA
    ================================ -->
    <section class="final-cta-section py-24">
        <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div
                class="inline-flex items-center gap-2 bg-white backdrop-blur border border-white/20 text-white/80 text-xs font-bold uppercase tracking-widest px-4 py-2 rounded-full mb-8">
                <i class="fas fa-clock"></i>
                Jangan Lewatkan Kesempatan Ini
            </div>

            <h2 class="text-4xl sm:text-5xl lg:text-6xl font-black text-white mb-6 leading-tight">
                Segera Daftarkan Putra/Putri Anda Sekarang
            </h2>

            <p class="text-white text-lg mb-10 max-w-2xl mx-auto leading-relaxed">
                Kuota tempat sangat terbatas. Pastikan putra/putri Anda mendapatkan tempat terbaik untuk meraih masa
                depan gemilang bersama Algebra IIBS.
            </p>

            <!-- Urgency info -->
            <div class="flex flex-wrap justify-center gap-6 mb-10">
                <div
                    class="flex items-center gap-2 bg-white backdrop-blur-sm border border-white/20 px-4 py-2 rounded-full text-white/90 text-sm">
                    <i class="fas fa-exclamation-triangle text-blue-300"></i>
                    <span>Kuota terbatas <strong class="text-black">50 santri</strong></span>
                </div>
                <div
                    class="flex items-center gap-2 bg-white backdrop-blur-sm border border-white/20 px-4 py-2 rounded-full text-white/90 text-sm">
                    <i class="fas fa-calendar-alt text-blue-300"></i>
                    <span>Pendaftaran tutup <strong class="text-black">31 Juli 2026</strong></span>
                </div>
                <div
                    class="flex items-center gap-2 bg-white backdrop-blur-sm border border-white/20 px-4 py-2 rounded-full text-white/90 text-sm">
                    <i class="fas fa-gift text-blue-300"></i>
                    <span>Beasiswa hingga <strong class="text-black">100%</strong></span>
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('registration.step1') }}" class="btn-cta-main">
                    <i class="fas fa-edit"></i>
                    Daftar Sekarang — Gratis!
                </a>
                <a href="https://wa.me/6281299900070?text=Halo,%20saya%20ingin%20info%20lengkap%20pendaftaran%20Algebra%20IIBS%202026"
                    target="_blank" class="btn-cta-secondary">
                    <i class="fab fa-whatsapp text-green-400"></i>
                    Hubungi Kami via WA
                </a>
            </div>
        </div>
    </section>

    <!-- ===============================
         FOOTER
    ================================ -->
    <footer class="site-footer">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-10 items-start">

                <!-- Brand -->
                <div>
                    <img src="{{ asset('assets/logo.png') }}" alt="Algebra IIBS Logo" class="h-16 w-auto mb-4">
                    <p class="text-white/75 text-sm leading-relaxed mb-4">
                        Algebra International Islamic Boarding School 

                        adalah lembaga pendidikan yang memadukan ilmu agama dan akademik modern untuk membentuk generasi berakhlak, cerdas, dan berdaya saing. ALGEBRA IIBS adalah lembaga pendidikan dengan visi menjadi lembaga pendidikan muslim terdepan yang menghasilkan lulusan Inovatif dan Akhlakul Mulia (CERIA) dengan segala nilai-nilai sunnah wal jamaah.
                    </p>
                    <div class="flex gap-3">
                        <a href="https://www.instagram.com/algebra.iibs/" target="_blank"
                            class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white/80 hover:text-white transition-all duration-300">
                            <i class="fab fa-instagram text-sm"></i>
                        </a>
                        <a href="#"
                            class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white/80 hover:text-white transition-all duration-300">
                            <i class="fab fa-facebook text-sm"></i>
                        </a>
                        <a href="#"
                            class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white/80 hover:text-white transition-all duration-300">
                            <i class="fab fa-youtube text-sm"></i>
                        </a>
                        <a href="https://wa.me/6281299900070" target="_blank"
                            class="w-9 h-9 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white/80 hover:text-white transition-all duration-300">
                            <i class="fab fa-whatsapp text-sm"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div class="ml-28">
                    <h4 class="font-bold text-white mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2">
                        <li><a href="#keunggulan"
                                class="footer-link hover:pl-1 transition-all duration-200">Keunggulan Kami</a></li>
                        <li><a href="#program" class="footer-link hover:pl-1 transition-all duration-200">Program
                                Unggulan</a></li>
                        <li><a href="#fasilitas"
                                class="footer-link hover:pl-1 transition-all duration-200">Fasilitas</a></li>
                        <li><a href="#testimoni"
                                class="footer-link hover:pl-1 transition-all duration-200">Testimoni</a></li>
                        <li><a href="#pendaftaran" class="footer-link hover:pl-1 transition-all duration-200">Pendaftaran</a></li>
                        <li><a href="{{ route('registration.step1') }}" class="footer-link hover:pl-1 transition-all duration-200">Daftar
                                Sekarang</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="font-bold text-white mb-4">Hubungi Kami</h4>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-cyan-300 mt-0.5 flex-shrink-0 text-sm"></i>
                            <span class="text-white/75 text-sm">Jl. Raya Puncak KM. 71, Gadog, Ciawi, Sukamahi, Kec. Megamendung, Kabupaten Bogor, Jawa Barat 16770</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fab fa-whatsapp text-green-400 flex-shrink-0 text-sm"></i>
                            <a href="https://wa.me/6281299900070" target="_blank"
                                class="text-white/75 text-sm hover:text-white transition-colors">+62 812-9990-0067</a>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-envelope text-cyan-300 flex-shrink-0 text-sm"></i>
                            <a href="mailto:ppdb@algebraiibs.sch.id"
                                class="text-white/75 text-sm hover:text-white transition-colors">ppdb@algebraiibs.sch.id</a>
                        </div>
                    </div>

                    <!-- Maps iframe -->
                    <div class="mt-4 rounded-xl overflow-hidden border border-white/20 h-28">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.521!2d106.8573996!3d-6.6557214!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c99c48414cf5%3A0xe70fac1117b760b6!2sPesantren%20Algebra%20IIBS%20(SMP%20-%20SMA)!5e0!3m2!1sen!2sid!4v1234567890"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>

            <!-- Footer bottom -->
            <div
                class="border-t border-white/20 mt-10 pt-6 flex flex-col sm:flex-row justify-between items-center gap-3">
                <p class="text-white/60 text-xs">© {{ date('Y') }} Algebra International Islamic Boarding School.
                    All rights reserved.</p>
                <div class="flex gap-4">
                    <a href="#" class="footer-link text-xs">Kebijakan Privasi</a>
                    <a href="#" class="footer-link text-xs">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp button -->
    <a href="https://wa.me/6281299900070?text=Halo,%20saya%20ingin%20info%20pendaftaran%20Algebra%20IIBS%202026"
        target="_blank" class="floating-wa" title="Chat WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- ===============================
         SCRIPTS
    ================================ -->
    <script>
        // ---- Mobile menu toggle ----
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            document.getElementById('mobile-nav').classList.toggle('hidden');
        });
            
        // Close mobile nav on anchor click
        document.querySelectorAll('#mobile-nav a').forEach(function(link) {
            link.addEventListener('click', function() {
                document.getElementById('mobile-nav').classList.add('hidden');
            });
        });

        // ---- Countdown timer (30 days from now) ----
        // Set target date once when page loads
        var targetDate = new Date();
        targetDate.setDate(targetDate.getDate() + 30);
        targetDate.setHours(23, 59, 59, 999);
        
        function updateCountdown() {
            var now = new Date();
            var diff = targetDate - now;

            if (diff <= 0) {
                // Update mobile countdown
                document.getElementById('c-days-mobile').textContent = '00';
                document.getElementById('c-hours-mobile').textContent = '00';
                document.getElementById('c-mins-mobile').textContent = '00';
                document.getElementById('c-secs-mobile').textContent = '00';
                // Update desktop countdown
                document.getElementById('c-days-desktop').textContent = '00';
                document.getElementById('c-hours-desktop').textContent = '00';
                document.getElementById('c-mins-desktop').textContent = '00';
                document.getElementById('c-secs-desktop').textContent = '00';
                return;
            }

            var days = Math.floor(diff / (1000 * 60 * 60 * 24));
            var hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var mins = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            var secs = Math.floor((diff % (1000 * 60)) / 1000);

            // Update mobile countdown
            document.getElementById('c-days-mobile').textContent = String(days).padStart(2, '0');
            document.getElementById('c-hours-mobile').textContent = String(hours).padStart(2, '0');
            document.getElementById('c-mins-mobile').textContent = String(mins).padStart(2, '0');
            document.getElementById('c-secs-mobile').textContent = String(secs).padStart(2, '0');
            // Update desktop countdown
            document.getElementById('c-days-desktop').textContent = String(days).padStart(2, '0');
            document.getElementById('c-hours-desktop').textContent = String(hours).padStart(2, '0');
            document.getElementById('c-mins-desktop').textContent = String(mins).padStart(2, '0');
            document.getElementById('c-secs-desktop').textContent = String(secs).padStart(2, '0');
        }

        updateCountdown();
        setInterval(updateCountdown, 1000);

        // ---- Scroll animations (IntersectionObserver) ----
        var animEls = document.querySelectorAll('.fade-in-up, .fade-in-left, .fade-in-right');

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.12
        });

        animEls.forEach(function(el) {
            observer.observe(el);
        });

        // ---- Navbar scroll effect ----
        window.addEventListener('scroll', function() {
            var navbar = document.getElementById('navbar');
            if (window.scrollY > 60) {
                navbar.style.boxShadow = '0 4px 30px rgba(30,58,138,0.3)';
            } else {
                navbar.style.boxShadow = 'none';
            }
        });

        // ---- Smooth scroll for anchor links ----
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                var target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // ---- Input focus ring color ----
        document.querySelectorAll('input, select, textarea').forEach(function(el) {
            el.addEventListener('focus', function() {
                this.style.borderColor = '#3b82f6';
                this.style.boxShadow = '0 0 0 3px rgba(59,130,246,0.15)';
            });
            el.addEventListener('blur', function() {
                this.style.borderColor = '';
                this.style.boxShadow = '';
            });
        });
    </script>

</body>

</html>
