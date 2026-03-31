<x-guest-layout>
    {{-- Header --}}
    <div class="mb-7 animate-fadeup delay-1">
        <h1 class="font-display text-2xl font-bold text-white mb-1">Crear cuenta</h1>
        <p style="color: rgba(255,255,255,0.4); font-size: 0.875rem;">Únete gratis y empieza en segundos</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5" id="register-form">
        @csrf

        {{-- Name --}}
        <div class="animate-fadeup delay-1">
            <label for="name" class="label-text block mb-2">Nombre completo</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                placeholder="Tu nombre" class="input-field w-full px-4 py-3 rounded-xl text-sm" />
            @error('name')
                <p class="error-text mt-2 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="animate-fadeup delay-2">
            <label for="email" class="label-text block mb-2">Correo electrónico</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                placeholder="tu@correo.com" class="input-field w-full px-4 py-3 rounded-xl text-sm" />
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
            <label for="password" class="label-text block mb-2">Contraseña</label>
            <div class="relative">
                <input id="password" type="password" name="password" required autocomplete="new-password"
                    placeholder="Mínimo 8 caracteres" class="input-field w-full px-4 py-3 rounded-xl text-sm pr-12"
                    oninput="checkStrength(this.value)" />
                <button type="button" onclick="togglePassword('password', this)"
                    class="absolute right-3 top-1/2 -translate-y-1/2 p-1 rounded-lg transition-colors"
                    style="color: rgba(255,255,255,0.3);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            <div class="mt-2 flex gap-1.5">
                <div class="h-1 flex-1 rounded-full transition-all duration-300" style="background: rgba(255,255,255,0.08);" id="bar1"></div>
                <div class="h-1 flex-1 rounded-full transition-all duration-300" style="background: rgba(255,255,255,0.08);" id="bar2"></div>
                <div class="h-1 flex-1 rounded-full transition-all duration-300" style="background: rgba(255,255,255,0.08);" id="bar3"></div>
                <div class="h-1 flex-1 rounded-full transition-all duration-300" style="background: rgba(255,255,255,0.08);" id="bar4"></div>
            </div>
            <p class="mt-1.5 text-xs" id="strength-label" style="color: rgba(255,255,255,0.25);">
                Usa mayúsculas, números y símbolos
            </p>
            @error('password')
                <p class="error-text mt-2 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div class="animate-fadeup delay-2">
            <label for="password_confirmation" class="label-text block mb-2">Confirmar contraseña</label>
            <div class="relative">
                <input id="password_confirmation" type="password" name="password_confirmation" required
                    autocomplete="new-password" placeholder="Repite la contraseña"
                    class="input-field w-full px-4 py-3 rounded-xl text-sm pr-12"
                    oninput="checkMatch()" />
                <button type="button" onclick="togglePassword('password_confirmation', this)"
                    class="absolute right-3 top-1/2 -translate-y-1/2 p-1 rounded-lg transition-colors"
                    style="color: rgba(255,255,255,0.3);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            <p class="mt-1.5 text-xs hidden" id="match-label"></p>
            @error('password_confirmation')
                <p class="error-text mt-2 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Email verification notice --}}
        <div class="flex items-start gap-3 p-3 rounded-xl animate-fadeup delay-3"
             style="background: rgba(99,102,241,0.07); border: 1px solid rgba(99,102,241,0.18);">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" style="color: #818cf8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <p class="text-xs" style="color: rgba(255,255,255,0.4); line-height: 1.5;">
                Te enviaremos un correo para verificar tu cuenta antes de que puedas ingresar.
            </p>
        </div>

        {{-- Submit --}}
        <div class="animate-fadeup delay-3 pt-1">
            <button type="submit" id="submit-btn"
                class="btn-primary w-full py-3 px-6 rounded-xl text-white font-semibold text-sm relative z-10 flex items-center justify-center gap-2">
                <span id="btn-text">Crear cuenta</span>
                <svg id="btn-arrow" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
                <svg id="btn-spinner" class="w-4 h-4 hidden animate-spin" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
            </button>
        </div>

        <p class="text-center text-sm animate-fadeup delay-3" style="color: rgba(255,255,255,0.35);">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}" class="link-auth font-medium">Inicia sesión</a>
        </p>
    </form>

    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            const isText = input.type === 'text';
            input.type = isText ? 'password' : 'text';
            btn.style.color = isText ? 'rgba(255,255,255,0.3)' : 'rgba(99,102,241,0.8)';
        }

        function checkStrength(val) {
            const bars = [bar1, bar2, bar3, bar4];
            const label = document.getElementById('strength-label');
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            const colors = ['#ef4444','#f97316','#eab308','#22c55e'];
            const labels = ['Muy débil','Débil','Aceptable','Segura'];
            bars.forEach((bar, i) => {
                bar.style.background = i < score ? colors[score-1] : 'rgba(255,255,255,0.08)';
            });
            label.textContent = val.length === 0 ? 'Usa mayúsculas, números y símbolos' : (labels[score-1] || 'Muy débil');
            label.style.color = val.length === 0 ? 'rgba(255,255,255,0.25)' : (colors[score-1] || '#ef4444');
        }

        function checkMatch() {
            const pass = document.getElementById('password').value;
            const conf = document.getElementById('password_confirmation').value;
            const label = document.getElementById('match-label');
            if (!conf.length) { label.classList.add('hidden'); return; }
            label.classList.remove('hidden');
            if (pass === conf) {
                label.textContent = '✓ Las contraseñas coinciden';
                label.style.color = '#22c55e';
            } else {
                label.textContent = '✗ Las contraseñas no coinciden';
                label.style.color = '#ef4444';
            }
        }

        document.getElementById('register-form').addEventListener('submit', function() {
            const btn = document.getElementById('submit-btn');
            btn.disabled = true;
            btn.style.opacity = '0.7';
            document.getElementById('btn-text').textContent = 'Creando cuenta...';
            document.getElementById('btn-arrow').classList.add('hidden');
            document.getElementById('btn-spinner').classList.remove('hidden');
        });
    </script>
</x-guest-layout>