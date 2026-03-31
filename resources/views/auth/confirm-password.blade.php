<x-guest-layout>
    {{-- Header --}}
    <div class="mb-7 animate-fadeup delay-1">
        <div class="w-12 h-12 rounded-xl mb-4 flex items-center justify-center"
             style="background: rgba(245,158,11,0.12); border: 1px solid rgba(245,158,11,0.25);">
            <svg class="w-6 h-6" style="color: #fbbf24;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <h1 class="font-display text-2xl font-bold text-white mb-1">Área segura</h1>
        <p style="color: rgba(255,255,255,0.4); font-size: 0.875rem; line-height: 1.5;">
            Esta es una sección protegida. Confirma tu contraseña para continuar.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        {{-- Password --}}
        <div class="animate-fadeup delay-2">
            <label for="password" class="label-text block mb-2">Contraseña</label>
            <div class="relative">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Ingresa tu contraseña"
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

        {{-- Submit --}}
        <div class="animate-fadeup delay-3 pt-1">
            <button type="submit" class="btn-primary w-full py-3 px-6 rounded-xl text-white font-semibold text-sm relative z-10">
                Confirmar acceso →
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
    </script>
</x-guest-layout>