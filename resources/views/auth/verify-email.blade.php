<x-guest-layout>
    {{-- Header --}}
    <div class="mb-7 animate-fadeup delay-1">
        <div class="w-12 h-12 rounded-xl mb-4 flex items-center justify-center"
             style="background: rgba(99,102,241,0.15); border: 1px solid rgba(99,102,241,0.25);">
            <svg class="w-6 h-6" style="color: #818cf8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
        </div>
        <h1 class="font-display text-2xl font-bold text-white mb-1">Verifica tu correo</h1>
        <p style="color: rgba(255,255,255,0.4); font-size: 0.875rem; line-height: 1.6;">
            Enviamos un enlace de verificación a tu dirección de correo. Revisa tu bandeja de entrada (y spam).
        </p>
    </div>

    {{-- Success status --}}
    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 p-4 rounded-xl flex items-start gap-3 animate-fadeup"
             style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25);">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" style="color: #34d399;" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <p class="text-sm" style="color: #34d399;">
                ¡Correo enviado! Revisa tu bandeja de entrada.
            </p>
        </div>
    @endif

    {{-- Steps --}}
    <div class="mb-6 space-y-3 animate-fadeup delay-2">
        <div class="flex items-center gap-3 p-3 rounded-xl" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">
            <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold"
                 style="background: rgba(99,102,241,0.2); color: #818cf8;">1</div>
            <span class="text-sm" style="color: rgba(255,255,255,0.55);">Abre tu aplicación de correo</span>
        </div>
        <div class="flex items-center gap-3 p-3 rounded-xl" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">
            <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold"
                 style="background: rgba(99,102,241,0.2); color: #818cf8;">2</div>
            <span class="text-sm" style="color: rgba(255,255,255,0.55);">Busca el correo de verificación</span>
        </div>
        <div class="flex items-center gap-3 p-3 rounded-xl" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">
            <div class="w-7 h-7 rounded-full flex items-center justify-center flex-shrink-0 text-xs font-bold"
                 style="background: rgba(99,102,241,0.2); color: #818cf8;">3</div>
            <span class="text-sm" style="color: rgba(255,255,255,0.55);">Haz clic en el enlace de verificación</span>
        </div>
    </div>

    <div class="space-y-3 animate-fadeup delay-3">
        {{-- Resend --}}
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn-primary w-full py-3 px-6 rounded-xl text-white font-semibold text-sm relative z-10">
                Reenviar correo de verificación →
            </button>
        </form>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full py-3 px-6 rounded-xl font-medium text-sm transition-all duration-200"
                style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); color: rgba(255,255,255,0.4);"
                onmouseover="this.style.background='rgba(255,255,255,0.07)'"
                onmouseout="this.style.background='rgba(255,255,255,0.04)'">
                Cerrar sesión
            </button>
        </form>
    </div>
</x-guest-layout>