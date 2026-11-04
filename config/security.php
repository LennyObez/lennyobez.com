<?php

declare(strict_types=1);

return [
    'session' => [
        // SessionConfig reads 'handler'; a 'driver' key would be ignored.
        'handler' => env('SESSION_DRIVER', 'file'),
        // Seconds, applied as the cookie Max-Age: two hours, so a visitor filling a long form never loses the
        // session and its CSRF token mid-edit.
        'lifetime' => 7200,
        // Same as the lifetime: an expired idle session is regenerated with a fresh CSRF token, so a shorter
        // window would reject a visitor who takes longer than that to fill a form.
        'idle_timeout' => 7200,
        'encryption' => true,
    ],

    'csrf' => [
        'enabled' => true,
    ],

    'headers' => [
        // Every directive defaults to 'self'. All JavaScript is external and same-origin, so script-src needs no
        // 'unsafe-inline', hash or nonce; style-src keeps 'unsafe-inline' for the error layout's <style> block and
        // the inline style attributes that carry data: SVG textures and CSS custom properties.
        'csp' => [
            'img_src' => "'self' data:",
            // Allows only inert inline speculation rules (the prefetch block in head.pulse.php), never an
            // executable inline script.
            'script_src' => "'self' 'inline-speculation-rules'",
            'style_src' => "'self' 'unsafe-inline'",
            // Nothing on the site frames its own pages; the framework default 'self' would allow same-origin frames.
            'frame_ancestors' => "'none'",
            // upgrade-insecure-requests is set by the production web server: APP_ENV defaults to 'production', so a
            // config gate here would also upgrade a local http dev server's assets to an unavailable https.
        ],
        'hsts' => [
            // The production web server sends HSTS on every response, static files and error pages included, so
            // the app sends none (and no literal header) to avoid a duplicate.
            'enabled' => false,
            // Emits nothing: it tells the security self-check that TLS and HSTS are enforced in front of the app.
            'emitted_at_edge' => true,
        ],
        'X-Content-Type-Options' => 'nosniff',
        'X-Frame-Options' => 'DENY',
        'X-XSS-Protection' => '0',
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        // No Permissions-Policy literal: the framework honours one, and its structured default is stricter.
        'Cross-Origin-Opener-Policy' => 'same-origin',
        'Cross-Origin-Resource-Policy' => 'same-origin',
    ],

    // Framework-wide limiter behind the `throttle` route alias. The public forms use their own,
    // stricter App\Security\FormRateLimiter (per IP, per form).
    'rate_limiting' => [
        'enabled' => true,
        'default_limit' => 60,
        'default_window' => 60,
    ],
];
