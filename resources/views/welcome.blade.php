<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>VIPAZ — Transport & Logistics</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700;800&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --orange: #ea580c;
            --orange-light: #fb923c;
            --orange-faint: #fdba74;
            --navy: #080f1e;
            --navy-mid: #0d1730;
            --navy-card: #0f1d35;
            --slate: #475569;
            --slate-light: #94a3b8;
            --text: #e2e8f0;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Barlow', sans-serif;
            background-color: var(--navy);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        .font-condensed { font-family: 'Barlow Condensed', sans-serif; }

        /* ===== BACKGROUND ===== */
        .bg-mesh {
            position: fixed;
            inset: 0;
            z-index: 0;
            background:
                radial-gradient(ellipse 80% 60% at 10% 20%, rgba(234,88,12,0.10) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 90% 80%, rgba(251,146,60,0.06) 0%, transparent 55%),
                radial-gradient(ellipse 50% 40% at 50% 50%, rgba(29,78,216,0.05) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Animated route lines */
        .route-lines {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }
        .route-line {
            position: absolute;
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, rgba(234,88,12,0.35) 50%, transparent 100%);
            animation: routeMove 6s ease-in-out infinite;
        }
        @keyframes routeMove {
            0%   { opacity: 0; transform: translateX(-120%); }
            30%  { opacity: 1; }
            70%  { opacity: 1; }
            100% { opacity: 0; transform: translateX(120%); }
        }

        /* Grid overlay */
        .grid-overlay {
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='80' height='80' viewBox='0 0 80 80' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cpath d='M0 0h80v80H0z'/%3E%3Cpath d='M80 0v80M0 0v80M0 0h80M0 80h80' stroke='%23ffffff' stroke-width='0.3' stroke-opacity='0.025'/%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        /* ===== NAVBAR ===== */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 50;
            padding: 0 40px;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(8, 15, 30, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .nav-logo-icon {
            width: 38px; height: 38px;
            background: var(--orange);
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .nav-logo-icon::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 12px;
            border: 1px solid rgba(234,88,12,0.4);
            animation: logoPing 3s ease-out infinite;
        }
        @keyframes logoPing {
            0%   { opacity: 0.8; transform: scale(1); }
            100% { opacity: 0; transform: scale(1.6); }
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            list-style: none;
        }
        .nav-links a {
            color: var(--slate-light);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            padding: 7px 16px;
            border-radius: 7px;
            border: 1px solid transparent;
            transition: all 0.2s;
        }
        .nav-links a:hover {
            color: #f1f5f9;
            background: rgba(255,255,255,0.05);
        }
        .nav-links a.btn-nav {
            background: var(--orange);
            color: white;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-size: 0.75rem;
            border-color: var(--orange);
        }
        .nav-links a.btn-nav:hover {
            background: #c2410c;
        }
        .nav-links a.btn-outline {
            border-color: rgba(255,255,255,0.12);
            color: var(--slate-light);
        }
        .nav-links a.btn-outline:hover {
            border-color: rgba(255,255,255,0.25);
            color: white;
            background: rgba(255,255,255,0.04);
        }

        /* ===== HERO ===== */
        .hero {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 100px 24px 60px;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(234,88,12,0.12);
            border: 1px solid rgba(234,88,12,0.3);
            color: var(--orange-faint);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            padding: 6px 16px;
            border-radius: 20px;
            margin-bottom: 28px;
        }
        .hero-badge-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: var(--orange);
            animation: pulse 2s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50%       { opacity: 0.5; transform: scale(0.85); }
        }

        .hero h1 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(3.5rem, 9vw, 7.5rem);
            font-weight: 800;
            line-height: 0.92;
            letter-spacing: -0.01em;
            color: white;
            max-width: 900px;
            margin-bottom: 28px;
        }
        .hero h1 .accent { color: var(--orange); }

        .hero-sub {
            font-size: clamp(1rem, 2vw, 1.2rem);
            color: var(--slate-light);
            max-width: 520px;
            line-height: 1.65;
            margin-bottom: 44px;
            font-weight: 400;
        }

        .hero-cta {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 72px;
        }
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #ea580c, #c2410c);
            color: white;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            padding: 14px 32px;
            border-radius: 9px;
            text-decoration: none;
            transition: all 0.2s;
            box-shadow: 0 4px 20px rgba(234,88,12,0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(234,88,12,0.45);
        }
        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.12);
            color: var(--slate-light);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 14px 28px;
            border-radius: 9px;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.09);
            border-color: rgba(255,255,255,0.22);
            color: white;
        }

        /* Stats bar */
        .stats-bar {
            display: flex;
            gap: 0;
            background: rgba(13,23,48,0.8);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 14px;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }
        .stat-item {
            padding: 22px 36px;
            text-align: center;
            border-right: 1px solid rgba(255,255,255,0.07);
            flex: 1;
        }
        .stat-item:last-child { border-right: none; }
        .stat-num {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            color: var(--orange);
            line-height: 1;
        }
        .stat-label {
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--slate);
            margin-top: 5px;
        }

        /* Decorative truck SVG hero image */
        .hero-visual {
            position: absolute;
            right: -60px;
            top: 50%;
            transform: translateY(-50%);
            width: 500px;
            opacity: 0.04;
            pointer-events: none;
        }

        /* ===== SECTIONS ===== */
        section {
            position: relative;
            z-index: 1;
        }

        .section-inner {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .section-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--orange);
            margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 800;
            color: white;
            line-height: 1.05;
            letter-spacing: 0.01em;
        }
        .section-desc {
            color: var(--slate-light);
            font-size: 1rem;
            line-height: 1.65;
            max-width: 500px;
            margin-top: 14px;
        }

        /* Divider */
        .divider {
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.07), transparent);
            margin: 0;
        }

        /* ===== FEATURES ===== */
        .features {
            padding: 96px 0;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 56px;
        }
        .feature-card {
            background: var(--navy-card);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            padding: 30px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--orange), transparent);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .feature-card:hover {
            border-color: rgba(234,88,12,0.2);
            transform: translateY(-4px);
        }
        .feature-card:hover::before { opacity: 1; }

        .feature-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            background: rgba(234,88,12,0.12);
            border: 1px solid rgba(234,88,12,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
        }
        .feature-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: white;
            letter-spacing: 0.03em;
            margin-bottom: 10px;
        }
        .feature-desc {
            font-size: 0.85rem;
            color: var(--slate-light);
            line-height: 1.65;
        }

        /* ===== HOW IT WORKS ===== */
        .how-it-works {
            padding: 96px 0;
        }
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0;
            margin-top: 56px;
            position: relative;
        }
        .steps-grid::before {
            content: '';
            position: absolute;
            top: 28px;
            left: 12%;
            right: 12%;
            height: 1px;
            background: linear-gradient(90deg, rgba(234,88,12,0.4), rgba(234,88,12,0.1), rgba(234,88,12,0.4));
            z-index: 0;
        }
        .step {
            text-align: center;
            padding: 0 20px;
            position: relative;
            z-index: 1;
        }
        .step-num {
            width: 56px; height: 56px;
            border-radius: 50%;
            background: var(--navy-card);
            border: 2px solid var(--orange);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--orange);
        }
        .step-title {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: white;
            letter-spacing: 0.04em;
            margin-bottom: 8px;
        }
        .step-desc {
            font-size: 0.8rem;
            color: var(--slate);
            line-height: 1.6;
        }

        /* ===== MAP TRACKING SECTION ===== */
        .tracking-section {
            padding: 96px 0;
        }
        .tracking-inner {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
        }
        .tracking-visual {
            background: var(--navy-card);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 20px;
            overflow: hidden;
            height: 380px;
            position: relative;
        }
        .tracking-visual-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px;
        }

        /* Pinging dots */
        @keyframes trackPing {
            0%   { transform: scale(1); opacity: 0.9; }
            100% { transform: scale(3); opacity: 0; }
        }
        .track-dot {
            position: absolute;
            width: 10px; height: 10px;
            border-radius: 50%;
            background: var(--orange);
        }
        .track-dot::after {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            border: 1.5px solid var(--orange);
            animation: trackPing 2s ease-out infinite;
        }

        .tracking-list { list-style: none; margin-top: 28px; }
        .tracking-list li {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 14px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        .tracking-list li:last-child { border-bottom: none; }
        .check-icon {
            width: 22px; height: 22px;
            border-radius: 50%;
            background: rgba(34,197,94,0.12);
            border: 1px solid rgba(34,197,94,0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* ===== FLEET SECTION ===== */
        .fleet-section {
            padding: 96px 0;
        }
        .fleet-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 56px;
        }
        .fleet-card {
            background: var(--navy-card);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.3s;
        }
        .fleet-card:hover {
            border-color: rgba(234,88,12,0.2);
            transform: translateY(-3px);
        }
        .fleet-card-header {
            padding: 24px 24px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .fleet-icon-wrap {
            width: 44px; height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .fleet-card-body { padding: 20px 24px; }
        .fleet-stat {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .fleet-stat-label { font-size: 0.78rem; color: var(--slate); }
        .fleet-stat-value { font-size: 0.85rem; font-weight: 600; color: var(--slate-light); }

        /* ===== CTA SECTION ===== */
        .cta-section {
            padding: 96px 0 120px;
        }
        .cta-box {
            background: linear-gradient(135deg, rgba(234,88,12,0.15) 0%, rgba(194,65,12,0.08) 100%);
            border: 1px solid rgba(234,88,12,0.25);
            border-radius: 24px;
            padding: 64px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .cta-box::before {
            content: '';
            position: absolute;
            top: 0; left: 50%;
            transform: translateX(-50%);
            width: 60%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(234,88,12,0.6), transparent);
        }
        .cta-box h2 {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: clamp(2.2rem, 5vw, 3.5rem);
            font-weight: 800;
            color: white;
            line-height: 1.05;
            margin-bottom: 18px;
        }

        /* ===== FOOTER ===== */
        .footer {
            position: relative;
            z-index: 1;
            background: var(--navy-mid);
            border-top: 1px solid rgba(255,255,255,0.06);
            padding: 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: wrap;
        }
        .footer-links {
            display: flex;
            gap: 24px;
            list-style: none;
        }
        .footer-links a {
            color: var(--slate);
            text-decoration: none;
            font-size: 0.82rem;
            transition: color 0.2s;
        }
        .footer-links a:hover { color: var(--slate-light); }
    </style>
</head>
<body>

<!-- Background layers -->
<div class="bg-mesh"></div>
<div class="grid-overlay"></div>
<div class="route-lines">
    <div class="route-line" style="top: 18%; width: 45%; left: 0; animation-delay: 0s; animation-duration: 7s;"></div>
    <div class="route-line" style="top: 38%; width: 55%; left: 5%; animation-delay: 2s; animation-duration: 8s;"></div>
    <div class="route-line" style="top: 62%; width: 40%; left: 15%; animation-delay: 4s; animation-duration: 6s;"></div>
    <div class="route-line" style="top: 80%; width: 50%; left: 0%; animation-delay: 1s; animation-duration: 9s;"></div>
</div>

<!-- ===== NAVBAR ===== -->
<nav class="navbar">
    <a href="/" class="nav-logo">
        <div class="nav-logo-icon">
            <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <p class="font-condensed" style="font-size: 1.15rem; font-weight: 800; color: white; letter-spacing: 0.18em; line-height: 1.1;">VIPAZ</p>
            <p style="font-size: 0.58rem; color: var(--slate); font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase;">Transport & Logistics</p>
        </div>
    </a>

    <ul class="nav-links">
        <li><a href="#features">Servicios</a></li>
        <li><a href="#tracking">Rastreo</a></li>
        <li><a href="#flota">Flota</a></li>
        @if (Route::has('login'))
            @auth
                <li><a href="{{ url('/dashboard') }}" class="btn-outline">Dashboard</a></li>
            @else
                <li><a href="{{ route('login') }}" class="btn-outline">Iniciar Sesión</a></li>
                @if (Route::has('register'))
                    <li><a href="{{ route('register') }}" class="btn-nav">Registrarse</a></li>
                @endif
            @endauth
        @endif
    </ul>
</nav>


<!-- ===== HERO ===== -->
<section class="hero">
    <div class="hero-badge">
        <span class="hero-badge-dot"></span>
        Sistema activo — 38 vehículos en ruta ahora
    </div>

    <h1>
        LOGÍSTICA<br>
        <span class="accent">INTELIGENTE</span><br>
        PARA BOLIVIA
    </h1>

    <p class="hero-sub">
        Rastrea envíos en tiempo real, gestiona tu flota completa y optimiza rutas con la plataforma líder de transporte y logística.
    </p>

    <div class="hero-cta">
        @if (Route::has('register'))
            <a href="{{ route('register') }}" class="btn-primary">
                <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                Comenzar Ahora
            </a>
        @endif
        <a href="#tracking" class="btn-secondary">
            <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            Ver Demo
        </a>
    </div>

    <!-- Stats bar -->
    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-num">500+</div>
            <div class="stat-label">Clientes activos</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">1,800+</div>
            <div class="stat-label">Envíos / mes</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">99.8%</div>
            <div class="stat-label">Uptime sistema</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">24/7</div>
            <div class="stat-label">Soporte técnico</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">9</div>
            <div class="stat-label">Depts. de Bolivia</div>
        </div>
    </div>
</section>

<div class="divider"></div>


<!-- ===== FEATURES ===== -->
<section class="features" id="features">
    <div class="section-inner">
        <div style="max-width: 560px;">
            <p class="section-label">Características</p>
            <h2 class="section-title">TODO LO QUE NECESITAS PARA GESTIONAR TU FLOTA</h2>
            <p class="section-desc">Una plataforma completa diseñada específicamente para las necesidades del transporte y logística boliviana.</p>
        </div>

        <div class="features-grid">

            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#ea580c" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                    </svg>
                </div>
                <div class="feature-title">RASTREO GPS EN VIVO</div>
                <div class="feature-desc">Monitorea la ubicación exacta de cada vehículo en tiempo real con actualizaciones cada 30 segundos desde cualquier dispositivo.</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#ea580c" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div class="feature-title">GESTIÓN DE ENVÍOS</div>
                <div class="feature-desc">Crea, asigna y hace seguimiento de envíos de principio a fin. Con notificaciones automáticas para clientes y conductores.</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#ea580c" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                </div>
                <div class="feature-title">OPTIMIZACIÓN DE RUTAS</div>
                <div class="feature-desc">Algoritmos inteligentes que calculan la ruta más eficiente considerando tráfico, distancia y restricciones de carga.</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#ea580c" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <div class="feature-title">GESTIÓN DE FLOTA</div>
                <div class="feature-desc">Control total de vehículos: mantenimiento, documentación, kilometraje y asignación de conductores en un solo lugar.</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#ea580c" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div class="feature-title">REPORTES Y ANALYTICS</div>
                <div class="feature-desc">Informes detallados de rendimiento, costos por ruta, puntualidad de entregas y estadísticas de conductores.</div>
            </div>

            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="#ea580c" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <div class="feature-title">ALERTAS INTELIGENTES</div>
                <div class="feature-desc">Notificaciones instantáneas por retrasos, desvíos de ruta, vencimiento de documentos o necesidades de mantenimiento.</div>
            </div>

        </div>
    </div>
</section>

<div class="divider"></div>


<!-- ===== HOW IT WORKS ===== -->
<section class="how-it-works">
    <div class="section-inner">
        <div style="text-align: center; margin-bottom: 0;">
            <p class="section-label" style="text-align:center;">Cómo funciona</p>
            <h2 class="section-title" style="text-align:center;">SIMPLE, RÁPIDO Y EFECTIVO</h2>
        </div>

        <div class="steps-grid">
            <div class="step">
                <div class="step-num">01</div>
                <div class="step-title">REGISTRA TU FLOTA</div>
                <div class="step-desc">Agrega tus vehículos, conductores y rutas habituales al sistema en minutos.</div>
            </div>
            <div class="step">
                <div class="step-num">02</div>
                <div class="step-title">CREA UN ENVÍO</div>
                <div class="step-desc">Define origen, destino, carga y asigna el conductor y vehículo más adecuado.</div>
            </div>
            <div class="step">
                <div class="step-num">03</div>
                <div class="step-title">MONITOREA EN VIVO</div>
                <div class="step-desc">Sigue cada envío en el mapa con actualizaciones de posición en tiempo real.</div>
            </div>
            <div class="step">
                <div class="step-num">04</div>
                <div class="step-title">CONFIRMA ENTREGA</div>
                <div class="step-desc">Recibe la confirmación automática y genera el comprobante de entrega digital.</div>
            </div>
        </div>
    </div>
</section>

<div class="divider"></div>


<!-- ===== TRACKING SECTION ===== -->
<section class="tracking-section" id="tracking">
    <div class="section-inner">
        <div class="tracking-inner">
            <!-- Visual -->
            <div class="tracking-visual">
                <!-- SVG Map Background -->
                <svg style="width:100%; height:100%; opacity:0.12;" viewBox="0 0 600 380" fill="none">
                    <defs>
                        <pattern id="tGrid" width="50" height="50" patternUnits="userSpaceOnUse">
                            <path d="M 50 0 L 0 0 0 50" fill="none" stroke="#334155" stroke-width="0.5"/>
                        </pattern>
                    </defs>
                    <rect width="600" height="380" fill="url(#tGrid)"/>
                    <path d="M50 300 Q150 180 280 220 Q380 260 520 140" stroke="#ea580c" stroke-width="2" fill="none" stroke-dasharray="12 6"/>
                    <path d="M80 80 Q200 160 320 120 Q440 80 560 200" stroke="#3b82f6" stroke-width="1.5" fill="none" stroke-dasharray="8 8"/>
                    <path d="M30 200 Q160 280 300 240 Q420 200 580 300" stroke="#22c55e" stroke-width="1" fill="none" stroke-dasharray="5 10"/>
                    <circle cx="50" cy="300" r="6" fill="#ea580c"/>
                    <circle cx="520" cy="140" r="6" fill="#ea580c"/>
                    <circle cx="80" cy="80" r="5" fill="#3b82f6"/>
                    <circle cx="560" cy="200" r="5" fill="#3b82f6"/>
                </svg>

                <!-- Pinging vehicle dots -->
                <div class="track-dot" style="top:42%; left:35%;"></div>
                <div class="track-dot" style="top:28%; left:62%; background:#3b82f6; animation-delay:0.7s;"></div>
                <div class="track-dot" style="top:65%; left:22%; background:#22c55e; animation-delay:1.3s;"></div>
                <div class="track-dot" style="top:55%; left:72%; animation-delay:0.4s;"></div>
                <div class="track-dot" style="top:20%; left:80%; background:#3b82f6; animation-delay:1.8s;"></div>

                <div class="tracking-visual-overlay">
                    <div>
                        <p class="font-condensed" style="font-size:0.9rem; font-weight:700; color:white; letter-spacing:0.1em;">MAPA DE RASTREO EN VIVO</p>
                        <p style="font-size:0.7rem; color:var(--slate); margin-top:2px;">38 vehículos activos • Actualizado hace 12s</p>
                    </div>
                    <div style="display:flex; gap:16px; flex-wrap:wrap;">
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="width:8px; height:8px; background:#ea580c; border-radius:50%; display:block;"></span>
                            <span style="font-size:0.7rem; color:var(--slate);">En ruta (24)</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="width:8px; height:8px; background:#3b82f6; border-radius:50%; display:block;"></span>
                            <span style="font-size:0.7rem; color:var(--slate);">En espera (10)</span>
                        </div>
                        <div style="display:flex; align-items:center; gap:6px;">
                            <span style="width:8px; height:8px; background:#22c55e; border-radius:50%; display:block;"></span>
                            <span style="font-size:0.7rem; color:var(--slate);">Entregando (4)</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Text -->
            <div>
                <p class="section-label">Rastreo GPS</p>
                <h2 class="section-title">VISIBILIDAD TOTAL DE TUS OPERACIONES</h2>
                <p class="section-desc">Sabe exactamente dónde está cada envío en todo momento. Comparte el enlace de rastreo con tus clientes para que puedan seguir su paquete en tiempo real.</p>

                <ul class="tracking-list">
                    <li>
                        <div class="check-icon">
                            <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:0.88rem; font-weight:600; color:#e2e8f0;">Actualización cada 30 segundos</p>
                            <p style="font-size:0.78rem; color:var(--slate); margin-top:2px;">Posición precisa vía GPS integrado en los vehículos</p>
                        </div>
                    </li>
                    <li>
                        <div class="check-icon">
                            <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:0.88rem; font-weight:600; color:#e2e8f0;">Alertas de desvío de ruta</p>
                            <p style="font-size:0.78rem; color:var(--slate); margin-top:2px;">Notificación inmediata si el vehículo sale del corredor autorizado</p>
                        </div>
                    </li>
                    <li>
                        <div class="check-icon">
                            <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:0.88rem; font-weight:600; color:#e2e8f0;">Historial completo de rutas</p>
                            <p style="font-size:0.78rem; color:var(--slate); margin-top:2px;">Consulta el recorrido exacto de cualquier entrega pasada</p>
                        </div>
                    </li>
                    <li>
                        <div class="check-icon">
                            <svg width="11" height="11" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <p style="font-size:0.88rem; font-weight:600; color:#e2e8f0;">ETA dinámico en tiempo real</p>
                            <p style="font-size:0.78rem; color:var(--slate); margin-top:2px;">Tiempo de llegada estimado que se recalcula con el tráfico</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<div class="divider"></div>


<!-- ===== FLEET SECTION ===== -->
<section class="fleet-section" id="flota">
    <div class="section-inner">
        <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:20px;">
            <div>
                <p class="section-label">Gestión de Flota</p>
                <h2 class="section-title">TU FLOTA SIEMPRE BAJO CONTROL</h2>
            </div>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-primary" style="margin-bottom:4px;">
                    Registrar Flota
                    <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            @endif
        </div>

        <div class="fleet-cards" style="margin-top:48px;">

            <div class="fleet-card">
                <div class="fleet-card-header">
                    <div class="fleet-icon-wrap" style="background:rgba(234,88,12,0.12);">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#ea580c" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-condensed" style="font-size:1rem; font-weight:700; color:white; letter-spacing:0.05em;">CAMIONES</p>
                        <p style="font-size:0.72rem; color:var(--slate);">Carga pesada · hasta 30 ton</p>
                    </div>
                    <span style="margin-left:auto; font-family:'Barlow Condensed',sans-serif; font-size:1.5rem; font-weight:800; color:#ea580c;">24</span>
                </div>
                <div class="fleet-card-body">
                    <div class="fleet-stat">
                        <span class="fleet-stat-label">En ruta ahora</span>
                        <span class="fleet-stat-value" style="color:#22c55e;">18 activos</span>
                    </div>
                    <div class="fleet-stat">
                        <span class="fleet-stat-label">Disponibles</span>
                        <span class="fleet-stat-value">4 unidades</span>
                    </div>
                    <div class="fleet-stat">
                        <span class="fleet-stat-label">En mantenimiento</span>
                        <span class="fleet-stat-value" style="color:#fbbf24;">2 unidades</span>
                    </div>
                    <div style="margin-top:14px; background:rgba(255,255,255,0.04); border-radius:6px; height:6px; overflow:hidden;">
                        <div style="height:100%; width:75%; background:linear-gradient(90deg,#ea580c,#fb923c); border-radius:6px;"></div>
                    </div>
                    <p style="font-size:0.68rem; color:var(--slate); margin-top:5px;">75% de flota operativa</p>
                </div>
            </div>

            <div class="fleet-card">
                <div class="fleet-card-header">
                    <div class="fleet-icon-wrap" style="background:rgba(59,130,246,0.12);">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#3b82f6" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-condensed" style="font-size:1rem; font-weight:700; color:white; letter-spacing:0.05em;">FURGONETAS</p>
                        <p style="font-size:0.72rem; color:var(--slate);">Entrega urbana · hasta 3 ton</p>
                    </div>
                    <span style="margin-left:auto; font-family:'Barlow Condensed',sans-serif; font-size:1.5rem; font-weight:800; color:#3b82f6;">16</span>
                </div>
                <div class="fleet-card-body">
                    <div class="fleet-stat">
                        <span class="fleet-stat-label">En ruta ahora</span>
                        <span class="fleet-stat-value" style="color:#22c55e;">14 activos</span>
                    </div>
                    <div class="fleet-stat">
                        <span class="fleet-stat-label">Disponibles</span>
                        <span class="fleet-stat-value">1 unidad</span>
                    </div>
                    <div class="fleet-stat">
                        <span class="fleet-stat-label">En mantenimiento</span>
                        <span class="fleet-stat-value" style="color:#fbbf24;">1 unidad</span>
                    </div>
                    <div style="margin-top:14px; background:rgba(255,255,255,0.04); border-radius:6px; height:6px; overflow:hidden;">
                        <div style="height:100%; width:88%; background:linear-gradient(90deg,#1d4ed8,#3b82f6); border-radius:6px;"></div>
                    </div>
                    <p style="font-size:0.68rem; color:var(--slate); margin-top:5px;">88% de flota operativa</p>
                </div>
            </div>

            <div class="fleet-card">
                <div class="fleet-card-header">
                    <div class="fleet-icon-wrap" style="background:rgba(34,197,94,0.1);">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="#22c55e" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-condensed" style="font-size:1rem; font-weight:700; color:white; letter-spacing:0.05em;">CONDUCTORES</p>
                        <p style="font-size:0.72rem; color:var(--slate);">Personal certificado</p>
                    </div>
                    <span style="margin-left:auto; font-family:'Barlow Condensed',sans-serif; font-size:1.5rem; font-weight:800; color:#22c55e;">52</span>
                </div>
                <div class="fleet-card-body">
                    <div class="fleet-stat">
                        <span class="fleet-stat-label">En servicio</span>
                        <span class="fleet-stat-value" style="color:#22c55e;">38 activos</span>
                    </div>
                    <div class="fleet-stat">
                        <span class="fleet-stat-label">Disponibles</span>
                        <span class="fleet-stat-value">10 conductores</span>
                    </div>
                    <div class="fleet-stat">
                        <span class="fleet-stat-label">Descanso / libre</span>
                        <span class="fleet-stat-value">4 conductores</span>
                    </div>
                    <div style="margin-top:14px; background:rgba(255,255,255,0.04); border-radius:6px; height:6px; overflow:hidden;">
                        <div style="height:100%; width:92%; background:linear-gradient(90deg,#15803d,#22c55e); border-radius:6px;"></div>
                    </div>
                    <p style="font-size:0.68rem; color:var(--slate); margin-top:5px;">92% de equipo disponible</p>
                </div>
            </div>

        </div>
    </div>
</section>

<div class="divider"></div>


<!-- ===== CTA SECTION ===== -->
<section class="cta-section">
    <div class="section-inner">
        <div class="cta-box">
            <!-- Decorative SVG -->
            <svg style="position:absolute; right:-40px; top:50%; transform:translateY(-50%); width:340px; opacity:0.06; pointer-events:none;" viewBox="0 0 440 340" fill="none">
                <path d="M50 280 Q200 100 380 180 Q480 220 500 100" stroke="#ea580c" stroke-width="2" fill="none" stroke-dasharray="15 8"/>
                <circle cx="50" cy="280" r="8" fill="#ea580c"/>
                <circle cx="380" cy="180" r="8" fill="#ea580c"/>
                <circle cx="200" cy="160" r="5" fill="white"/>
            </svg>

            <p class="section-label" style="text-align:center;">¡Únete ahora!</p>
            <h2>EMPIEZA A RASTREAR TU FLOTA<br><span style="color:var(--orange);">HOY MISMO</span></h2>
            <p style="color:var(--slate-light); font-size:1rem; max-width:480px; margin:0 auto 36px; line-height:1.65;">
                Configura tu cuenta en menos de 5 minutos y transforma la gestión de tu empresa de transporte.
            </p>

            <div style="display:flex; gap:14px; justify-content:center; flex-wrap:wrap;">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-primary" style="font-size:0.9rem; padding:16px 36px;">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        Crear Cuenta Gratis
                    </a>
                @endif
                @if (Route::has('login'))
                    <a href="{{ route('login') }}" class="btn-secondary" style="font-size:0.9rem; padding:16px 32px;">
                        Ya tengo cuenta →
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>


<!-- ===== FOOTER ===== -->
<footer class="footer">
    <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:30px; height:30px; background:var(--orange); border-radius:7px; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="white" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <div>
            <p class="font-condensed" style="font-size:0.95rem; font-weight:800; color:white; letter-spacing:0.15em; line-height:1.1;">VIPAZ</p>
            <p style="font-size:0.62rem; color:var(--slate); letter-spacing:0.08em; text-transform:uppercase;">Transport & Logistics</p>
        </div>
    </div>

    <ul class="footer-links">
        <li><a href="#">Servicios</a></li>
        <li><a href="#">Rastreo</a></li>
        <li><a href="#">Contacto</a></li>
        <li><a href="#">Términos</a></li>
        <li><a href="#">Privacidad</a></li>
    </ul>

    <p style="font-size:0.78rem; color:var(--slate);">
        © {{ date('Y') }} VIPAZ — Bolivia
    </p>
</footer>

</body>
</html>