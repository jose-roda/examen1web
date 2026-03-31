<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — VIPAZ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@300;400;500;600;700;800&family=Barlow+Condensed:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Barlow', sans-serif;
            background-color: #080f1e;
            color: #e2e8f0;
            margin: 0;
        }
        .font-condensed { font-family: 'Barlow Condensed', sans-serif; }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background: #0d1730;
            border-right: 1px solid rgba(255,255,255,0.06);
            min-height: 100vh;
            position: fixed;
            top: 0; left: 0;
            display: flex;
            flex-direction: column;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            border-radius: 8px;
            color: #64748b;
            font-size: 0.85rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
            margin: 1px 12px;
        }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: #94a3b8; }
        .nav-item.active { background: rgba(234, 88, 12, 0.15); color: #fb923c; }
        .nav-item.active svg { color: #ea580c; }
        .nav-label {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: #334155;
            padding: 16px 20px 6px;
        }

        /* Main content */
        .main { margin-left: 260px; min-height: 100vh; }

        /* Top bar */
        .topbar {
            background: #0d1730;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            padding: 0 28px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        /* Cards */
        .stat-card {
            background: #0d1730;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            padding: 22px;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
        }
        .stat-card.orange::before { background: linear-gradient(90deg, #ea580c, #fb923c); }
        .stat-card.blue::before { background: linear-gradient(90deg, #1d4ed8, #3b82f6); }
        .stat-card.green::before { background: linear-gradient(90deg, #15803d, #22c55e); }
        .stat-card.purple::before { background: linear-gradient(90deg, #7c3aed, #a78bfa); }

        .stat-icon {
            width: 42px; height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Table */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table th {
            text-align: left;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #475569;
            padding: 10px 14px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .data-table td {
            padding: 12px 14px;
            font-size: 0.83rem;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            color: #94a3b8;
        }
        .data-table tr:hover td { background: rgba(255,255,255,0.02); }

        /* Status badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.72rem;
            font-weight: 600;
        }
        .badge.en-ruta { background: rgba(234, 88, 12, 0.15); color: #fb923c; }
        .badge.entregado { background: rgba(34, 197, 94, 0.12); color: #4ade80; }
        .badge.pendiente { background: rgba(251, 191, 36, 0.12); color: #fbbf24; }
        .badge.retrasado { background: rgba(239, 68, 68, 0.12); color: #f87171; }
        .badge-dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }

        /* Map placeholder */
        .map-bg {
            background: #0a1525;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
            position: relative;
        }

        /* Pulse dot for map */
        @keyframes mapPing {
            0% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(3); opacity: 0; }
        }
        .map-dot-ping {
            position: absolute;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: #ea580c;
        }
        .map-dot-ping::after {
            content: '';
            position: absolute;
            inset: -3px;
            border-radius: 50%;
            border: 1px solid #ea580c;
            animation: mapPing 2s ease-out infinite;
        }

        /* Section card */
        .section-card {
            background: #0d1730;
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 14px;
            overflow: hidden;
        }
        .section-header {
            padding: 18px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .content-area { padding: 28px; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #1e3a5f; border-radius: 4px; }
    </style>
</head>
<body>

{{-- ========== SIDEBAR ========== --}}
<aside class="sidebar">
    {{-- Logo --}}
    <div style="padding: 22px 20px; border-bottom: 1px solid rgba(255,255,255,0.06);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 36px; height: 36px; background: #ea580c; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg style="width: 18px; height: 18px; color: white;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div>
                <p class="font-condensed" style="font-size: 1.1rem; font-weight: 800; color: white; letter-spacing: 0.15em; line-height: 1;">VIPAZ</p>
                <p style="font-size: 0.6rem; color: #475569; font-weight: 600; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 1px;">Logistics Suite</p>
            </div>
        </div>
    </div>

    {{-- Navigation --}}
    <nav style="flex: 1; padding: 12px 0; overflow-y: auto;">
        <p class="nav-label">Principal</p>
        <a href="#" class="nav-item active">
            <svg style="width: 16px; height: 16px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
            </svg>
            Dashboard
        </a>
        <a href="#" class="nav-item">
            <svg style="width: 16px; height: 16px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
            </svg>
            Rastreo en Vivo
            <span style="margin-left: auto; background: #ea580c; color: white; font-size: 0.65rem; font-weight: 700; padding: 1px 7px; border-radius: 20px;">12</span>
        </a>
        <a href="#" class="nav-item">
            <svg style="width: 16px; height: 16px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
            Envíos
        </a>
        <a href="#" class="nav-item">
            <svg style="width: 16px; height: 16px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
            </svg>
            Rutas
        </a>

        <p class="nav-label">Flota</p>
        <a href="#" class="nav-item">
            <svg style="width: 16px; height: 16px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
            </svg>
            Vehículos
        </a>
        <a href="#" class="nav-item">
            <svg style="width: 16px; height: 16px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Conductores
        </a>

        <p class="nav-label">Sistema</p>
        <a href="#" class="nav-item">
            <svg style="width: 16px; height: 16px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Reportes
        </a>
        <a href="#" class="nav-item">
            <svg style="width: 16px; height: 16px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Configuración
        </a>
    </nav>

    {{-- User info --}}
    <div style="padding: 16px; border-top: 1px solid rgba(255,255,255,0.06);">
        <div style="display: flex; align-items: center; gap: 10px;">
            <div style="width: 34px; height: 34px; background: linear-gradient(135deg, #ea580c, #c2410c); border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <span style="font-size: 0.8rem; font-weight: 700; color: white;">{{ substr(auth()->user()->name ?? 'U', 0, 1) }}</span>
            </div>
            <div style="flex: 1; min-width: 0;">
                <p style="font-size: 0.82rem; font-weight: 600; color: #cbd5e1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ auth()->user()->name ?? 'Usuario' }}</p>
                <p style="font-size: 0.7rem; color: #475569;">Administrador</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background: none; border: none; cursor: pointer; color: #475569; padding: 4px;" title="Cerrar sesión">
                    <svg style="width: 15px; height: 15px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>

{{-- ========== MAIN ========== --}}
<div class="main">

    {{-- Top Bar --}}
    <div class="topbar">
        <div>
            <p class="font-condensed" style="font-size: 1.3rem; font-weight: 700; color: white; letter-spacing: 0.05em;">Dashboard</p>
            <p style="font-size: 0.72rem; color: #475569; margin-top: -1px;">Martes, {{ now()->format('d \d\e F, Y') }}</p>
        </div>
        <div style="display: flex; align-items: center; gap: 14px;">
            {{-- Live indicator --}}
            <div style="display: flex; align-items: center; gap: 7px; background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.2); padding: 6px 12px; border-radius: 20px;">
                <span style="width: 7px; height: 7px; background: #22c55e; border-radius: 50%; animation: pulse 2s infinite;"></span>
                <span style="font-size: 0.72rem; font-weight: 600; color: #4ade80;">SISTEMA EN VIVO</span>
            </div>
            {{-- Search --}}
            <div style="position: relative;">
                <svg style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); width: 14px; height: 14px; color: #475569;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" placeholder="Buscar envío..." style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; padding: 8px 12px 8px 32px; font-size: 0.8rem; color: #94a3b8; width: 200px; outline: none; font-family: inherit;">
            </div>
            {{-- Notification --}}
            <div style="position: relative; cursor: pointer;">
                <div style="width: 36px; height: 36px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                    <svg style="width: 16px; height: 16px; color: #64748b;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </div>
                <span style="position: absolute; top: -3px; right: -3px; width: 14px; height: 14px; background: #ea580c; border-radius: 50%; font-size: 0.6rem; font-weight: 700; color: white; display: flex; align-items: center; justify-content: center; border: 2px solid #080f1e;">3</span>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="content-area">

        {{-- KPI Cards --}}
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 24px;">

            <div class="stat-card orange">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                    <div class="stat-icon" style="background: rgba(234,88,12,0.15);">
                        <svg style="width: 18px; height: 18px; color: #ea580c;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <span style="color: #4ade80; font-size: 0.72rem; font-weight: 600; background: rgba(34,197,94,0.1); padding: 2px 8px; border-radius: 20px;">+8%</span>
                </div>
                <p class="font-condensed" style="font-size: 2rem; font-weight: 800; color: white; line-height: 1;">247</p>
                <p style="font-size: 0.75rem; color: #475569; margin-top: 4px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.08em;">Envíos Activos</p>
            </div>

            <div class="stat-card blue">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                    <div class="stat-icon" style="background: rgba(59,130,246,0.15);">
                        <svg style="width: 18px; height: 18px; color: #3b82f6;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <span style="color: #4ade80; font-size: 0.72rem; font-weight: 600; background: rgba(34,197,94,0.1); padding: 2px 8px; border-radius: 20px;">+3%</span>
                </div>
                <p class="font-condensed" style="font-size: 2rem; font-weight: 800; color: white; line-height: 1;">38</p>
                <p style="font-size: 0.75rem; color: #475569; margin-top: 4px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.08em;">Vehículos En Ruta</p>
            </div>

            <div class="stat-card green">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                    <div class="stat-icon" style="background: rgba(34,197,94,0.12);">
                        <svg style="width: 18px; height: 18px; color: #22c55e;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span style="color: #4ade80; font-size: 0.72rem; font-weight: 600; background: rgba(34,197,94,0.1); padding: 2px 8px; border-radius: 20px;">+12%</span>
                </div>
                <p class="font-condensed" style="font-size: 2rem; font-weight: 800; color: white; line-height: 1;">1,842</p>
                <p style="font-size: 0.75rem; color: #475569; margin-top: 4px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.08em;">Entregados Este Mes</p>
            </div>

            <div class="stat-card purple">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                    <div class="stat-icon" style="background: rgba(167,139,250,0.12);">
                        <svg style="width: 18px; height: 18px; color: #a78bfa;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <span style="color: #f87171; font-size: 0.72rem; font-weight: 600; background: rgba(239,68,68,0.1); padding: 2px 8px; border-radius: 20px;">-1%</span>
                </div>
                <p class="font-condensed" style="font-size: 2rem; font-weight: 800; color: white; line-height: 1;">96.4%</p>
                <p style="font-size: 0.75rem; color: #475569; margin-top: 4px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.08em;">Tasa de Puntualidad</p>
            </div>

        </div>

        {{-- Map + Recent Activity --}}
        <div style="display: grid; grid-template-columns: 1fr 380px; gap: 16px; margin-bottom: 24px;">

            {{-- Map Panel --}}
            <div class="map-bg" style="height: 340px;">
                {{-- SVG Map Decoration --}}
                <svg style="width: 100%; height: 100%; opacity: 0.15;" viewBox="0 0 800 340" fill="none">
                    <defs>
                        <pattern id="mapGrid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="#334155" stroke-width="0.5"/>
                        </pattern>
                    </defs>
                    <rect width="800" height="340" fill="url(#mapGrid)"/>
                    <path d="M100 200 Q250 100 400 180 Q550 260 700 140" stroke="#ea580c" stroke-width="2" fill="none" stroke-dasharray="10 5"/>
                    <path d="M50 280 Q200 200 350 240 Q500 280 650 200 Q720 170 780 220" stroke="#3b82f6" stroke-width="1.5" fill="none" stroke-dasharray="8 6"/>
                    <path d="M150 50 Q300 120 450 80 Q600 40 750 120" stroke="#22c55e" stroke-width="1" fill="none" stroke-dasharray="6 8"/>
                </svg>

                {{-- Overlay content --}}
                <div style="position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: space-between; padding: 18px;">
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <p class="font-condensed" style="font-size: 1rem; font-weight: 700; color: white; letter-spacing: 0.08em;">RASTREO EN VIVO</p>
                            <p style="font-size: 0.72rem; color: #475569;">38 vehículos activos</p>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span style="width: 6px; height: 6px; background: #ea580c; border-radius: 50;"></span>
                                <span style="font-size: 0.68rem; color: #475569;">En ruta</span>
                            </div>
                            <div style="display: flex; align-items: center; gap: 5px;">
                                <span style="width: 6px; height: 6px; background: #22c55e; border-radius: 50;"></span>
                                <span style="font-size: 0.68rem; color: #475569;">Entregado</span>
                            </div>
                        </div>
                    </div>

                    {{-- Animated vehicle dots --}}
                    <div class="map-dot-ping" style="top: 35%; left: 30%;"></div>
                    <div class="map-dot-ping" style="top: 55%; left: 55%; background: #3b82f6;"></div>
                    <div class="map-dot-ping" style="top: 25%; left: 65%; animation-delay: 1s;"></div>
                    <div class="map-dot-ping" style="top: 70%; left: 20%; background: #22c55e; animation-delay: 0.5s;"></div>
                    <div class="map-dot-ping" style="top: 45%; left: 78%; animation-delay: 1.5s;"></div>

                    <div style="display: flex; gap: 8px;">
                        <button style="background: rgba(234,88,12,0.9); border: none; color: white; padding: 7px 14px; border-radius: 7px; font-size: 0.75rem; font-weight: 700; cursor: pointer; font-family: inherit; letter-spacing: 0.06em; text-transform: uppercase;">Ver Mapa Completo</button>
                        <button style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1); color: #94a3b8; padding: 7px 14px; border-radius: 7px; font-size: 0.75rem; font-weight: 600; cursor: pointer; font-family: inherit;">Filtrar</button>
                    </div>
                </div>
            </div>

            {{-- Activity Panel --}}
            <div class="section-card">
                <div class="section-header">
                    <p style="font-size: 0.8rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Actividad Reciente</p>
                    <span style="font-size: 0.68rem; color: #475569; cursor: pointer;">Ver todo →</span>
                </div>
                <div style="padding: 8px 0; overflow-y: auto; max-height: 280px;">
                    @foreach ([
                        ['Envío #VP-8821 entregado', 'Santa Cruz → Cochabamba', 'entregado', '2 min'],
                        ['Envío #VP-8820 en ruta', 'La Paz → Oruro', 'en-ruta', '8 min'],
                        ['Vehículo TRK-04 retrasado', 'Tráfico en ruta 4', 'retrasado', '15 min'],
                        ['Nuevo envío #VP-8823', 'Santa Cruz → Sucre', 'pendiente', '22 min'],
                        ['Envío #VP-8818 entregado', 'Tarija → Potosí', 'entregado', '31 min'],
                        ['Vehículo TRK-11 en ruta', 'Trinidad → Beni', 'en-ruta', '45 min'],
                    ] as $event)
                    <div style="display: flex; align-items: flex-start; gap: 10px; padding: 10px 18px; border-bottom: 1px solid rgba(255,255,255,0.04);">
                        <div style="width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; margin-top: 4px;
                            background: {{ $event[2] === 'entregado' ? '#22c55e' : ($event[2] === 'en-ruta' ? '#ea580c' : ($event[2] === 'retrasado' ? '#ef4444' : '#fbbf24')) }};"></div>
                        <div style="flex: 1; min-width: 0;">
                            <p style="font-size: 0.78rem; color: #cbd5e1; font-weight: 500; line-height: 1.3;">{{ $event[0] }}</p>
                            <p style="font-size: 0.7rem; color: #475569; margin-top: 1px;">{{ $event[1] }}</p>
                        </div>
                        <span style="font-size: 0.67rem; color: #334155; flex-shrink: 0;">{{ $event[3] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Shipments Table --}}
        <div class="section-card">
            <div class="section-header">
                <p style="font-size: 0.8rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.1em;">Envíos Recientes</p>
                <div style="display: flex; gap: 8px;">
                    <button style="background: rgba(234,88,12,0.15); border: 1px solid rgba(234,88,12,0.3); color: #fb923c; padding: 5px 12px; border-radius: 6px; font-size: 0.72rem; font-weight: 700; cursor: pointer; font-family: inherit; text-transform: uppercase; letter-spacing: 0.08em;">+ Nuevo Envío</button>
                    <button style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); color: #64748b; padding: 5px 12px; border-radius: 6px; font-size: 0.72rem; cursor: pointer; font-family: inherit;">Exportar</button>
                </div>
            </div>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Envío</th>
                            <th>Origen</th>
                            <th>Destino</th>
                            <th>Conductor</th>
                            <th>Vehículo</th>
                            <th>Estado</th>
                            <th>ETA</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ([
                            ['VP-8821', 'Santa Cruz', 'Cochabamba', 'J. Mamani', 'TRK-07', 'entregado', 'Entregado'],
                            ['VP-8820', 'La Paz', 'Oruro', 'R. Flores', 'TRK-12', 'en-ruta', 'Hoy 16:30'],
                            ['VP-8819', 'Tarija', 'Potosí', 'M. López', 'TRK-03', 'retrasado', 'Hoy 19:00'],
                            ['VP-8818', 'Cochabamba', 'Sucre', 'A. García', 'TRK-09', 'en-ruta', 'Hoy 17:45'],
                            ['VP-8817', 'Santa Cruz', 'Beni', 'C. Condori', 'TRK-15', 'pendiente', 'Mañana 09:00'],
                            ['VP-8816', 'Oruro', 'La Paz', 'P. Quispe', 'TRK-06', 'entregado', 'Entregado'],
                        ] as $shipment)
                        <tr>
                            <td style="color: #fb923c; font-weight: 600; font-size: 0.8rem;">#{{ $shipment[0] }}</td>
                            <td>{{ $shipment[1] }}</td>
                            <td>{{ $shipment[2] }}</td>
                            <td style="color: #cbd5e1;">{{ $shipment[3] }}</td>
                            <td>
                                <span style="background: rgba(255,255,255,0.05); padding: 2px 8px; border-radius: 4px; font-size: 0.72rem; font-weight: 600; color: #64748b;">{{ $shipment[4] }}</span>
                            </td>
                            <td>
                                <span class="badge {{ $shipment[5] }}">
                                    <span class="badge-dot"></span>
                                    {{ ucfirst(str_replace('-', ' ', $shipment[5])) }}
                                </span>
                            </td>
                            <td style="color: #cbd5e1; font-size: 0.8rem;">{{ $shipment[6] }}</td>
                            <td>
                                <button style="background: none; border: none; color: #475569; cursor: pointer; font-size: 0.72rem; font-weight: 600; text-decoration: underline; font-family: inherit;">Ver →</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding: 14px 22px; border-top: 1px solid rgba(255,255,255,0.06); display: flex; justify-content: space-between; align-items: center;">
                <p style="font-size: 0.72rem; color: #334155;">Mostrando 6 de 247 envíos</p>
                <div style="display: flex; gap: 6px;">
                    <button style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); color: #64748b; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; font-family: inherit; font-size: 0.8rem;">‹</button>
                    <button style="background: #ea580c; border: none; color: white; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; font-family: inherit; font-size: 0.8rem; font-weight: 700;">1</button>
                    <button style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); color: #64748b; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; font-family: inherit; font-size: 0.8rem;">2</button>
                    <button style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); color: #64748b; width: 30px; height: 30px; border-radius: 6px; cursor: pointer; font-family: inherit; font-size: 0.8rem;">›</button>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.4; }
}
</style>

</body>
</html>