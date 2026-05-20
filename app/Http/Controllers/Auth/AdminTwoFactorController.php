<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminTwoFactorChallenge;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class AdminTwoFactorController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()?->role?->slug !== 'administrasi') {
            return redirect()->route('dashboard');
        }

        return view('auth.admin-two-factor', [
            'maskedEmail' => $this->maskEmail((string) $request->user()->email),
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user || $user->role?->slug !== 'administrasi') {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $challenge = AdminTwoFactorChallenge::query()
            ->where('user_id', $user->id)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        if (! $challenge) {
            return back()->withErrors(['code' => 'Kode verifikasi tidak tersedia atau sudah kedaluwarsa.']);
        }

        if ($challenge->attempts >= 5) {
            return back()->withErrors(['code' => 'Terlalu banyak percobaan. Minta kode baru.']);
        }

        if (! Hash::check((string) $data['code'], $challenge->code_hash)) {
            $challenge->increment('attempts');

            return back()->withErrors(['code' => 'Kode verifikasi tidak sesuai.']);
        }

        $challenge->update([
            'used_at' => now(),
        ]);

        $request->session()->put('admin_2fa_passed', true);
        $request->session()->put('admin_2fa_verified_at', now()->toDateTimeString());

        return redirect()->route('admin.dashboard')->with('success', 'Verifikasi 2FA admin berhasil.');
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user || $user->role?->slug !== 'administrasi') {
            return redirect()->route('login');
        }

        $code = $this->createChallenge($request);

        if (app()->environment('local', 'development')) {
            return back()->with('status', 'Kode verifikasi baru dikirim (mode lokal): ' . $code);
        }

        return back()->with('status', 'Kode verifikasi baru sudah dikirim.');
    }

    public static function createChallenge(Request $request): string
    {
        $user = $request->user();
        $plainCode = (string) random_int(100000, 999999);

        AdminTwoFactorChallenge::query()
            ->where('user_id', $user?->id)
            ->whereNull('used_at')
            ->update([
                'used_at' => now(),
            ]);

        AdminTwoFactorChallenge::query()->create([
            'user_id' => $user?->id,
            'code_hash' => Hash::make($plainCode),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        try {
            Mail::raw(
                "Kode verifikasi admin Anda: {$plainCode}. Berlaku 10 menit.",
                function ($message) use ($user): void {
                    $message
                        ->to($user?->email)
                        ->subject('Kode Verifikasi Admin');
                }
            );
        } catch (\Throwable) {
        }

        return $plainCode;
    }

    private function maskEmail(string $email): string
    {
        if (! str_contains($email, '@')) {
            return $email;
        }

        [$name, $domain] = explode('@', $email, 2);

        if (strlen($name) <= 2) {
            return substr($name, 0, 1).'*@'.$domain;
        }

        return substr($name, 0, 2).str_repeat('*', max(strlen($name) - 2, 1)).'@'.$domain;
    }
}

