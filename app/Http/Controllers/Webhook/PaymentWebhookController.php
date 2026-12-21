<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    private const ALLOWED_PROVIDERS = ['stub', 'xendit', 'midtrans'];

    public function handle(Request $request, string $provider): JsonResponse
    {
        $normalizedProvider = strtolower(trim($provider));

        if (! in_array($normalizedProvider, self::ALLOWED_PROVIDERS, true)) {
            return response()->json(['message' => 'Provider webhook tidak dikenali.'], 404);
        }

        $secret = (string) config('payment.webhook_secret', '');

        if ($secret === '') {
            Log::warning('Payment webhook rejected: webhook secret is not configured.', [
                'provider' => $normalizedProvider,
                'ip' => $request->ip(),
            ]);

            return response()->json(['message' => 'Webhook secret belum dikonfigurasi.'], 503);
        }

        if (! $this->hasValidSignature($request, $secret)) {
            Log::warning('Payment webhook rejected: invalid signature.', [
                'provider' => $normalizedProvider,
                'ip' => $request->ip(),
            ]);

            return response()->json(['message' => 'Signature webhook tidak valid.'], 401);
        }

        return response()->json([
            'message' => 'Webhook terverifikasi dan diterima.',
            'provider' => $normalizedProvider,
        ]);
    }

    private function hasValidSignature(Request $request, string $secret): bool
    {
        $providedSignature = (string) $request->header('X-Webhook-Signature', '');

        if ($providedSignature !== '') {
            $expected = hash_hmac('sha256', $request->getContent(), $secret);

            return hash_equals($expected, $providedSignature);
        }

        $callbackToken = (string) $request->header('X-Callback-Token', '');

        if ($callbackToken !== '') {
            return hash_equals($secret, $callbackToken);
        }

        return false;
    }
}
