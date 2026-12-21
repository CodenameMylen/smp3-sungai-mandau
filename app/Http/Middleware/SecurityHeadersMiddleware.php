<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! config('security.headers.enabled', true)) {
            return $response;
        }

        $headers = $response->headers;

        $headers->remove('X-Powered-By');
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $headers->set('X-XSS-Protection', '0');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), interest-cohort=()');
        $headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $viteHotActive = app()->environment('local', 'development') && is_file(public_path('hot'));
        $headers->set('Cross-Origin-Resource-Policy', $viteHotActive ? 'cross-origin' : 'same-origin');

        if (config('security.headers.hsts_enabled', true) && ($request->isSecure() || app()->isProduction())) {
            $maxAge = max(0, (int) config('security.headers.hsts_max_age', 31536000));
            $headers->set('Strict-Transport-Security', "max-age={$maxAge}; includeSubDomains");
        }

        if (config('security.headers.csp_enabled', true) && ! $headers->has('Content-Security-Policy') && ! $headers->has('Content-Security-Policy-Report-Only')) {
            // While Vite HMR dev server is active in local dev, avoid blocking IPv6/dynamic HMR modules in Chromium.
            if (! $viteHotActive) {
                $cspHeader = config('security.headers.csp_report_only', false)
                    ? 'Content-Security-Policy-Report-Only'
                    : 'Content-Security-Policy';

                $headers->set($cspHeader, $this->buildContentSecurityPolicy());
            }
        }

        if ($this->shouldDisableCaching($request)) {
            $headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, private');
            $headers->set('Pragma', 'no-cache');
            $headers->set('Expires', '0');
        }

        return $response;
    }

    private function buildContentSecurityPolicy(): string
    {
        $isLocal = app()->environment('local', 'development', 'testing');

        $scriptSources = [
            "'self'",
            "'unsafe-inline'",
            "'unsafe-eval'",
            'https://cdn.jsdelivr.net',
        ];

        $styleSources = [
            "'self'",
            "'unsafe-inline'",
            'https://fonts.googleapis.com',
            'https://cdn.jsdelivr.net',
        ];

        $connectSources = [
            "'self'",
            'https://cdn.jsdelivr.net',
        ];

        if ($isLocal) {
            $localHttpOrigins = [
                'http://localhost:*',
                'http://127.0.0.1:*',
            ];
            $localWsOrigins = [
                'ws://localhost:*',
                'ws://127.0.0.1:*',
            ];

            $scriptSources = array_values(array_unique(array_merge($scriptSources, $localHttpOrigins)));
            $styleSources = array_values(array_unique(array_merge($styleSources, $localHttpOrigins)));
            $connectSources = array_values(array_unique(array_merge($connectSources, $localHttpOrigins, $localWsOrigins)));
        }

        $directives = [
            "default-src 'self'",
            'script-src '.implode(' ', $scriptSources),
            'style-src '.implode(' ', $styleSources),
            "font-src 'self' https://fonts.gstatic.com data:",
            "img-src 'self' data: blob: https:",
            'connect-src '.implode(' ', $connectSources),
            "frame-src 'self' https://maps.google.com https://www.google.com",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ];

        return implode('; ', $directives);
    }

    private function shouldDisableCaching(Request $request): bool
    {
        if ($request->user() !== null) {
            return true;
        }

        return $request->is(
            'login',
            'register',
            'admin-2fa*',
            'forgot-password',
            'reset-password*',
            'confirm-password',
            'admin/*',
            'guru/*',
            'siswa/*',
            'pendaftar/*',
            'api/*'
        );
    }
}
