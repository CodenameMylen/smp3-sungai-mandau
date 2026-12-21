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
            'new_password',
            'token',
            '_token',
            '_method',
            'code',
            'otp',
            'remember_token',
            'secret',
            'api_key',
            'authorization',
            'x-webhook-signature',
            'x-callback-token',
            'card_number',
            'cvv',
            'va_number',
        ];

        return $this->sanitizeArray($request->except($hiddenKeys), $hiddenKeys, 0);
    }

    private function sanitizeArray(array $data, array $hiddenKeys, int $depth): array
    {
        if ($depth > 4) {
            return ['[truncated]'];
        }

        $result = [];

        foreach ($data as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), $hiddenKeys, true)) {
                $result[$key] = '[redacted]';
                continue;
            }

            if (is_string($value)) {
                $result[$key] = mb_strlen($value) > 500
                    ? mb_substr($value, 0, 500).'…'
                    : $value;
            } elseif (is_scalar($value) || $value === null) {
                $result[$key] = $value;
            } elseif (is_array($value)) {
                $result[$key] = $this->sanitizeArray($value, $hiddenKeys, $depth + 1);
            } elseif (is_object($value) && method_exists($value, 'getClientOriginalName')) {
                $result[$key] = (string) $value->getClientOriginalName();
            } else {
                $result[$key] = '[complex]';
            }
        }

        return $result;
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

