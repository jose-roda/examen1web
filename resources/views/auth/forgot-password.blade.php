<x-guest-layout>
    {{-- Header --}}
    <div class="mb-7 animate-fadeup delay-1">
        <div class="w-12 h-12 rounded-xl mb-4 flex items-center justify-center"
             style="background: rgba(99,102,241,0.15); border: 1px solid rgba(99,102,241,0.25);">
            <svg class="w-6 h-6" style="color: #818cf8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
            </svg>
        </div>
        <h1 class="font-display text-2xl font-bold text-white mb-1">Recuperar contraseña</h1>
        <p style="color: rgba(255,255,255,0.4); font-size: 0.875rem; line-height: 1.5;">
            Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña.
        </p>
    </div>

    {{-- Session Status --}}
    @if (session('status'))
        <div class="mb-5 p-4 rounded-xl flex items-start gap-3 animate-fadeup"
             style="background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.25);">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" style="color: #34d399;" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <p class="text-sm" style="color: #34d399;">{{ session('status') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div class="animate-fadeup delay-2">
            <label for="email" class="label-text block mb-2">Correo electrónico</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                placeholder="tu@correo.com"
                class="input-field w-full px-4 py-3 rounded-xl text-sm"
            />
            @error('email')
                <p class="error-text mt-2 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Submit --}}
        <div class="animate-fadeup delay-3 pt-1">
            <button type="submit" class="btn-primary w-full py-3 px-6 rounded-xl text-white font-semibold text-sm relative z-10">
                Enviar enlace de recuperación →
            </button>
        </div>

        {{-- Back to login --}}
        <p class="text-center text-sm animate-fadeup delay-3" style="color: rgba(255,255,255,0.35);">
            <a href="{{ route('login') }}" class="link-auth font-medium flex items-center justify-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Volver al inicio de sesión
            </a>
        </p>
    </form>
</x-guest-layout>