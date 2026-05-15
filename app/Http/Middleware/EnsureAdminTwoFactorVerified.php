<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminTwoFactorVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $isAdmin = $user?->role?->slug === 'administrasi';

        if (! $isAdmin) {
            return $next($request);
        }

        if ($request->routeIs('admin.2fa.*')) {
            return $next($request);
        }

        if (! $request->session()->get('admin_2fa_passed', false)) {
            return redirect()
                ->route('admin.2fa.challenge')
                ->with('error', 'Masukkan kode verifikasi admin untuk melanjutkan.');
        }

        return $next($request);
    }
}

