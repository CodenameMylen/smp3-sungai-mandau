<?php

use App\Http\Middleware\AuditTrailMiddleware;
use App\Http\Middleware\EnsureAdminTwoFactorVerified;
use App\Http\Middleware\EnsureRole;
use App\Http\Middleware\SecurityHeadersMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(SecurityHeadersMiddleware::class);

        $middleware->alias([
            'role' => EnsureRole::class,
            'admin.2fa' => EnsureAdminTwoFactorVerified::class,
        ]);

        $middleware->web(append: [
            AuditTrailMiddleware::class,
        ]);

        $middleware->api(append: [
            AuditTrailMiddleware::class,
        ]);

        $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
