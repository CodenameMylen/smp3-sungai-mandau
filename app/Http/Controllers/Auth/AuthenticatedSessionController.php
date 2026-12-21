<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Http\Controllers\Auth\AdminTwoFactorController;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
        $request->session()->forget('url.intended');
        $request->session()->forget(['admin_2fa_passed', 'admin_2fa_verified_at']);

        $role = $request->user()->role?->slug;

        if ($role === 'administrasi') {
            if (config('security.admin_2fa_enabled', true)) {
                $code = AdminTwoFactorController::createChallenge($request);
                $request->session()->put('admin_2fa_passed', false);

                if (app()->environment('local', 'development')) {
                    return redirect()->route('admin.2fa.challenge')
                        ->with('status', 'Kode verifikasi admin (mode lokal): '.$code);
                }

                return redirect()->route('admin.2fa.challenge')
                    ->with('status', 'Kode verifikasi admin sudah dikirim ke email Anda.');
            }

            $request->session()->put('admin_2fa_passed', true);
            $request->session()->put('admin_2fa_verified_at', now()->toDateTimeString());

            return redirect()->route('admin.dashboard');
        }

        return match ($role) {
            'siswa' => redirect()->route('siswa.dashboard'),
            'guru' => redirect()->route('guru.dashboard'),
            'pendaftar' => redirect()->route('pendaftar.dashboard'),
            'administrasi' => redirect()->route('admin.dashboard'),
            default => redirect()->route('home'),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
        $request->session()->forget(['admin_2fa_passed', 'admin_2fa_verified_at']);

        return redirect('/');
    }
}
