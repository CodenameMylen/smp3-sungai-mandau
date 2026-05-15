<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class AuditTrailMiddleware
{
    private static ?bool $auditTableReady = null;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $this->shouldLog($request)) {
            return $response;
        }

        if (! $this->isAuditTableReady()) {
            return $response;
        }

        try {
            AuditLog::query()->create([
                'user_id' => $request->user()?->id,
                'role_slug' => $request->user()?->role?->slug,
                'route_name' => $request->route()?->getName(),
                'method' => $request->method(),
                'path' => $request->path(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'response_status' => $response->getStatusCode(),
                'payload' => $this->sanitizePayload($request),
            ]);
        } catch (QueryException) {
        }

        return $response;
    }

    private function shouldLog(Request $request): bool
    {
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
            return false;
        }

        $routeName = $request->route()?->getName();

        return ! in_array($routeName, ['admin.2fa.verify', 'admin.2fa.resend'], true);
    }

    private function sanitizePayload(Request $request): array
    {
        $hiddenKeys = [
            'password',
            'password_confirmation',
            'current_password',
            'token',
            '_token',
            '_method',
            'code',
            'remember_token',
        ];

        return collect($request->except($hiddenKeys))
            ->map(function ($value) {
                if (is_scalar($value) || $value === null) {
                    return $value;
                }

                if (is_array($value)) {
                    return collect($value)->map(function ($item) {
                        return is_scalar($item) || $item === null ? $item : '[complex]';
                    })->all();
                }

                if (is_object($value) && method_exists($value, 'getClientOriginalName')) {
                    return (string) $value->getClientOriginalName();
                }

                return '[complex]';
            })
            ->all();
    }

    private function isAuditTableReady(): bool
    {
        if (self::$auditTableReady !== null) {
            return self::$auditTableReady;
        }

        try {
            self::$auditTableReady = Schema::hasTable('audit_logs');
        } catch (\Throwable) {
            self::$auditTableReady = false;
        }

        return self::$auditTableReady;
    }
}

