<x-guest-layout>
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

    {{-- Header --}}
    <div class="mb-7 animate-fadeup delay-1">
        <h1 class="font-display text-2xl font-bold text-white mb-1">Bienvenido de nuevo</h1>
        <p style="color: rgba(255,255,255,0.4); font-size: 0.875rem;">Ingresa tus credenciales para continuar</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-5" id="login-form">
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
                autocomplete="username"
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

        {{-- Password --}}
        <div class="animate-fadeup delay-2">
            <div class="flex items-center justify-between mb-2">
                <label for="password" class="label-text">Contraseña</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="link-auth text-xs">¿Olvidaste tu contraseña?</a>
                @endif
            </div>
            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="input-field w-full px-4 py-3 rounded-xl text-sm pr-12"
                />
                <button type="button" onclick="togglePassword('password', this)"
                    class="absolute right-3 top-1/2 -translate-y-1/2 p-1 rounded-lg transition-colors"
                    style="color: rgba(255,255,255,0.3);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="error-text mt-2 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Remember me --}}
        <div class="flex items-center gap-3 animate-fadeup delay-2">
            <div class="relative">
                <input id="remember_me" type="checkbox" name="remember" class="sr-only peer">
                <div onclick="document.getElementById('remember_me').click()"
                    class="w-10 h-5 rounded-full cursor-pointer transition-all duration-200 peer-checked:bg-indigo-500"
                    style="background: rgba(139,92,246,0.15); border: 1px solid rgba(139,92,246,0.35);">
                    <div class="w-4 h-4 bg-white rounded-full absolute top-0.5 left-0.5 transition-transform duration-200 peer-checked:translate-x-5 shadow-sm pointer-events-none"
                         style="box-shadow: 0 0 6px rgba(139,92,246,0.4);"></div>
                </div>
            </div>
            <label for="remember_me" class="text-sm cursor-pointer select-none" style="color: rgba(255,255,255,0.5);">
                Recordarme
            </label>
        </div>

        {{-- Submit --}}
        <div class="animate-fadeup delay-3 pt-1">
            <button type="submit" id="submit-btn"
                class="btn-primary w-full py-3 px-6 rounded-xl text-white font-semibold text-sm relative z-10 flex items-center justify-center gap-2 transition-opacity">
                <span id="btn-text">Iniciar sesión</span>
                <svg id="btn-arrow" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
                <svg id="btn-spinner" class="w-4 h-4 hidden animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
            </button>
        </div>

        {{-- Register link --}}
        @if (Route::has('register'))
        <p class="text-center text-sm animate-fadeup delay-3" style="color: rgba(255,255,255,0.35);">
            ¿No tienes cuenta?
            <a href="{{ route('register') }}" class="link-auth font-medium">Regístrate gratis</a>
        </p>
        @endif
    </form>

    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            const isText = input.type === 'text';
            input.type = isText ? 'password' : 'text';
            btn.style.color = isText ? 'rgba(255,255,255,0.3)' : 'rgba(99,102,241,0.8)';
        }

        // Loading state on submit
        document.getElementById('login-form').addEventListener('submit', function() {
            const btn = document.getElementById('submit-btn');
            const text = document.getElementById('btn-text');
            const arrow = document.getElementById('btn-arrow');
            const spinner = document.getElementById('btn-spinner');
            btn.disabled = true;
            btn.style.opacity = '0.7';
            text.textContent = 'Iniciando sesión...';
            arrow.classList.add('hidden');
            spinner.classList.remove('hidden');
        });
    </script>
</x-guest-layout>