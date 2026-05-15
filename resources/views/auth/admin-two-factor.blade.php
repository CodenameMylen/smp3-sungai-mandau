<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div class="mb-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
        Verifikasi 2FA admin aktif. Kode verifikasi dikirim ke email: <span class="font-semibold">{{ $maskedEmail }}</span>
    </div>

    <form method="POST" action="{{ route('admin.2fa.verify') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="code" class="text-sm font-semibold text-slate-700" :value="'Kode Verifikasi'" />
            <x-text-input id="code" class="mt-1 block w-full" type="text" name="code" inputmode="numeric" pattern="[0-9]*" maxlength="6" required autofocus placeholder="Masukkan 6 digit kode" />
            <x-input-error :messages="$errors->get('code')" class="mt-2" />
        </div>

        <x-primary-button class="w-full justify-center py-3 text-sm">
            Verifikasi Admin
        </x-primary-button>
    </form>

    <form method="POST" action="{{ route('admin.2fa.resend') }}" class="mt-3">
        @csrf
        <button type="submit" class="w-full rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">
            Kirim Ulang Kode
        </button>
    </form>
</x-guest-layout>

