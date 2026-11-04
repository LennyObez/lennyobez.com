<?php

declare(strict_types=1);

/*
 * File-based cache: a single application node needs no cross-node coherence, and the filesystem driver's atomic
 * write is enough. Keep `enabled` true: the tagged cache it provides backs the anti-spam replay protection and
 * duplicate detection, which silently switch off without it. Key names follow CacheConfig::fromArray.
 */

return [
    'enabled' => App\Support\EnvFlag::read('CACHE_ENABLED', true),

    // Pool used when no pool is named. Must match a key in `pools` below.
    'default_pool' => 'default',

    // Root storage path for every filesystem pool (framework default: var/cache).
    // Belongs at the root: a per-pool 'path' is for drivers that need their own
    // endpoint, not for relocating the file store.
    'path' => storage_path('cache'),

    'pools' => [
        'default' => [
            'driver' => 'filesystem',
            // JSON refuses objects, so a cache file can never become an object-injection vector. Caching an
            // object needs its own pool with the 'php' serializer and an explicit allowed_classes list.
            'serializer' => 'json',
            // No blanket TTL: every caller states its own intent, and an implicit
            // default would silently expire entries a caller meant to keep.
            'default_ttl_seconds' => null,
            // Non-critical: a cache failure degrades (miss) instead of throwing.
            // The rate limiter and the footer status composer both fail open by
            // design, and a broken cache must never take the site down.
            'critical' => false,
        ],

        /*
         * Domain objects from the repositories: the JSON serializer checks only the top level, so a list of objects
         * would come back as arrays. Every allowed class is an inert final readonly value object with no magic
         * unserialize hooks, and anything off the list is refused; never widen it to `true` or an open list.
         */
        'content' => [
            'driver' => 'filesystem',
            'serializer' => 'php',
            'allowed_classes' => [
                App\Domain\Project::class,
                App\Domain\ProjectScreenshot::class,
                App\Domain\ProjectFact::class,
                App\Domain\Article::class,
            ],
            // No blanket TTL: each decorator states its own (1h), so an entry
            // can never outlive the intent of the code that wrote it.
            'default_ttl_seconds' => null,
            // Fail open, like `default`, for driver faults only: the tagged cache still throws CacheException,
            // which is why App\Cache\ContentCache wraps every call.
            'critical' => false,
        ],
    ],
];
