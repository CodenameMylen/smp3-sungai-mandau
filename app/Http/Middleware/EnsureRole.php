<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Route;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! $request->user()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $role = $request->user()->role?->slug ?? 'pendaftar';

        if (! in_array($role, $roles, true)) {
            if ($request->expectsJson()) {
                abort(403, 'Role tidak diizinkan untuk halaman ini.');
            }

            $targetRoute = match ($role) {
                'siswa' => 'siswa.dashboard',
                'guru' => 'guru.dashboard',
                'administrasi' => 'admin.dashboard',
                default => null,
            };

            if ($targetRoute === null || ! Route::has($targetRoute)) {
                abort(403, 'Anda tidak memiliki akses ke halaman ini.');
            }

            return redirect()
                ->route($targetRoute)
                ->with('error', 'Anda tidak punya akses ke halaman tersebut. Anda diarahkan ke dashboard sesuai role.');
        }

        return $next($request);
    }
}
