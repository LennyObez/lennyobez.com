<?php

declare(strict_types=1);

return [
    'name' => env('APP_NAME', 'Lenny Obez'),
    'env' => env('APP_ENV', 'production'),
    'debug' => App\Support\EnvFlag::read('APP_DEBUG', false),
    // The canonical origin is App\Support\Contact::ORIGIN; the fallback locale lives in config/i18n.php.
    'timezone' => 'Europe/Brussels',
    'locale' => 'en',

    // Public front office only: an allowlist of the extensions this site needs, everything else stays disabled.
    // It is the single source of truth: config/ holds no file for an extension absent from it, because a config
    // file nobody reads still looks active. Enable an extension here first, then add its config.
    'extensions' => [
        'enabled' => [
            'psr7-bridge',   // PSR-7/PSR-15 adapters used by controllers and middleware
            'form',          // form builder, CSRF and multi-step state
            'booking',       // photography booking enquiry
            'analytics',     // cookie-free, self-hosted visit analytics
            'health-status', // the /status page and the footer health indicator
            'observability', // runtime logs and metrics
        ],
    ],
];
