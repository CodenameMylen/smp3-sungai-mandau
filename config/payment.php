<?php

return [
    'default_provider' => env('PAYMENT_PROVIDER', 'stub'),

    'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET'),

    'va_expiry_minutes' => (int) env('PAYMENT_VA_EXPIRY_MINUTES', 1440),

    'xendit' => [
        'secret_key' => env('XENDIT_SECRET_KEY'),
    ],
];

