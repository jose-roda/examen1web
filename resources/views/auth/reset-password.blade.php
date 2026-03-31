<x-guest-layout>
    {{-- Header --}}
    <div class="mb-7 animate-fadeup delay-1">
        <div class="w-12 h-12 rounded-xl mb-4 flex items-center justify-center"
             style="background: rgba(99,102,241,0.15); border: 1px solid rgba(99,102,241,0.25);">
            <svg class="w-6 h-6" style="color: #818cf8;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <h1 class="font-display text-2xl font-bold text-white mb-1">Nueva contraseña</h1>
        <p style="color: rgba(255,255,255,0.4); font-size: 0.875rem;">Elige una contraseña segura para tu cuenta.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
        @csrf

        {{-- Token --}}
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        {{-- Email --}}
        <div class="animate-fadeup delay-1">
            <label for="email" class="label-text block mb-2">Correo electrónico</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email', $request->email) }}"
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

        {{-- New Password --}}
        <div class="animate-fadeup delay-2">
            <label for="password" class="label-text block mb-2">Nueva contraseña</label>
            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    placeholder="Mínimo 8 caracteres"
                    class="input-field w-full px-4 py-3 rounded-xl text-sm pr-12"
                    oninput="checkStrength(this.value)"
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
            {{-- Strength indicator --}}
            <div class="mt-2 flex gap-1.5" id="strength-bars">
                <div class="h-1 flex-1 rounded-full transition-all duration-300" style="background: rgba(255,255,255,0.08);" id="bar1"></div>
                <div class="h-1 flex-1 rounded-full transition-all duration-300" style="background: rgba(255,255,255,0.08);" id="bar2"></div>
                <div class="h-1 flex-1 rounded-full transition-all duration-300" style="background: rgba(255,255,255,0.08);" id="bar3"></div>
                <div class="h-1 flex-1 rounded-full transition-all duration-300" style="background: rgba(255,255,255,0.08);" id="bar4"></div>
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

        {{-- Confirm Password --}}
        <div class="animate-fadeup delay-2">
            <label for="password_confirmation" class="label-text block mb-2">Confirmar contraseña</label>
            <div class="relative">
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="Repite la contraseña"
                    class="input-field w-full px-4 py-3 rounded-xl text-sm pr-12"
                />
                <button type="button" onclick="togglePassword('password_confirmation', this)"
                    class="absolute right-3 top-1/2 -translate-y-1/2 p-1 rounded-lg transition-colors"
                    style="color: rgba(255,255,255,0.3);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </button>
            </div>
            @error('password_confirmation')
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
                Restablecer contraseña →
            </button>
        </div>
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
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            const colors = ['#ef4444','#f97316','#eab308','#22c55e'];
            bars.forEach((bar, i) => {
                bar.style.background = i < score ? colors[score-1] : 'rgba(255,255,255,0.08)';
            });
        }
    </script>
</x-guest-layout>