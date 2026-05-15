<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="nomor_induk" class="text-sm font-semibold text-slate-700" :value="'Nomor Induk / ID'" />
            <x-text-input id="nomor_induk" class="mt-1 block w-full" type="text" name="nomor_induk" :value="old('nomor_induk')" required autofocus autocomplete="username" placeholder="Masukkan nomor induk atau ID" />
            <x-input-error :messages="$errors->get('nomor_induk')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" class="text-sm font-semibold text-slate-700" :value="'Kata Sandi'" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan kata sandi" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center gap-2">
                <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-[var(--color-primary)] focus:ring-[var(--color-accent)]" name="remember">
                <span class="text-sm text-slate-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-[var(--color-primary)] transition hover:text-[var(--color-primary-soft)]" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <div class="pt-1">
            <x-primary-button class="w-full justify-center py-3 text-sm">
                Masuk ke Sistem
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
