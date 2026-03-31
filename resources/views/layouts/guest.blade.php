<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            * { font-family: 'DM Sans', sans-serif; }
            .font-display { font-family: 'Syne', sans-serif; }

            .auth-bg {
                background: linear-gradient(135deg, #0f0c29 0%, #1a1040 40%, #0d1b3e 100%);
                background-image:
                    radial-gradient(ellipse 70% 60% at 50% -10%, rgba(139,92,246,0.45) 0%, transparent 65%),
                    radial-gradient(ellipse 50% 50% at 90% 90%, rgba(99,102,241,0.2) 0%, transparent 60%),
                    radial-gradient(ellipse 40% 40% at 10% 80%, rgba(236,72,153,0.12) 0%, transparent 60%);
            }

            .card-glass {
                background: rgba(15, 12, 41, 0.75);
                border: 1px solid rgba(139,92,246,0.25);
                backdrop-filter: blur(32px);
                -webkit-backdrop-filter: blur(32px);
                box-shadow: 0 25px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.06);
            }

            .grid-lines {
                background-image:
                    linear-gradient(rgba(139,92,246,0.05) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(139,92,246,0.05) 1px, transparent 1px);
                background-size: 50px 50px;
            }

            .input-field {
                background: rgba(255,255,255,0.07) !important;
                border: 1px solid rgba(139,92,246,0.3) !important;
                color: #e2e8f0 !important;
                transition: all 0.25s ease;
            }
            .input-field:focus {
                background: rgba(139,92,246,0.12) !important;
                border-color: rgba(167,139,250,0.7) !important;
                outline: none !important;
                box-shadow: 0 0 0 3px rgba(139,92,246,0.2), 0 0 20px rgba(139,92,246,0.1) !important;
                color: #f8fafc !important;
            }
            .input-field::placeholder { color: rgba(255,255,255,0.3) !important; }

            .btn-primary {
                background: linear-gradient(135deg, #7c3aed 0%, #6366f1 50%, #8b5cf6 100%);
                border: none;
                transition: all 0.25s ease;
                position: relative;
                overflow: hidden;
                box-shadow: 0 4px 20px rgba(124,58,237,0.4);
            }
            .btn-primary::before {
                content: '';
                position: absolute;
                inset: 0;
                background: linear-gradient(135deg, #a855f7 0%, #818cf8 100%);
                opacity: 0;
                transition: opacity 0.25s ease;
            }
            .btn-primary:hover::before { opacity: 1; }
            .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(124,58,237,0.6); }
            .btn-primary:active { transform: translateY(0); }

            .label-text {
                color: rgba(196,181,253,0.8);
                font-size: 0.75rem;
                font-weight: 600;
                letter-spacing: 0.06em;
                text-transform: uppercase;
            }

            .link-auth { color: #a78bfa; transition: color 0.15s ease; }
            .link-auth:hover { color: #c4b5fd; text-decoration: underline; }

            .error-text { color: #f87171; font-size: 0.8rem; }

            .dot-accent {
                width: 6px; height: 6px;
                background: #8b5cf6;
                border-radius: 50%;
                display: inline-block;
            }

            @keyframes fadeUp {
                from { opacity: 0; transform: translateY(16px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fadeup { animation: fadeUp 0.5s ease forwards; }
            .delay-1 { animation-delay: 0.1s; opacity: 0; }
            .delay-2 { animation-delay: 0.2s; opacity: 0; }
            .delay-3 { animation-delay: 0.3s; opacity: 0; }
        </style>
    </head>
    <body class="auth-bg grid-lines min-h-screen flex items-center justify-center p-4">

        <div class="w-full max-w-md animate-fadeup">
            <!-- Logo / Brand -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: linear-gradient(135deg, #7c3aed, #ec4899);">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10 2a8 8 0 100 16A8 8 0 0010 2zm0 14a6 6 0 110-12 6 6 0 010 12zm0-9a1 1 0 011 1v3a1 1 0 01-2 0V8a1 1 0 011-1z"/>
                        </svg>
                    </div>
                    <span class="font-display font-700 text-white text-xl tracking-tight">{{ config('app.name', 'AppName') }}</span>
                </div>
            </div>

            <!-- Card -->
            <div class="card-glass rounded-2xl p-8">
                {{ $slot }}
            </div>

            <!-- Footer -->
            <p class="text-center mt-6 text-xs" style="color: rgba(255,255,255,0.2);">
                © {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.
            </p>
        </div>

    </body>
</html>