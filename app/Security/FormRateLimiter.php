<?php

declare(strict_types=1);

namespace App\Security;

use Override;
use Pulsar\Cache\Application\CacheManagerInterface;
use Pulsar\Http\RateLimit\CacheRateLimiter;
use Pulsar\Http\RateLimit\RateLimiterInterface;
use Pulsar\Http\RateLimit\RateLimitResult;

/**
 * Rate limiter of the public forms: 5 posts per IP per form per hour. The framework's shared limiter
 * default is far too loose for a human-only form; this budget lives in the shared cache, so it holds
 * across worker processes.
 */
final readonly class FormRateLimiter implements RateLimiterInterface
{
    public const int MAX_ATTEMPTS = 5;
    public const int WINDOW_SECONDS = 3600;

    private RateLimiterInterface $inner;

    public function __construct(CacheManagerInterface $cache)
    {
        $this->inner = new CacheRateLimiter($cache->simple(), self::MAX_ATTEMPTS, self::WINDOW_SECONDS, 'form-ratelimit.');
    }

    #[Override]
    public function hit(string $key): RateLimitResult
    {
        return $this->inner->hit($key);
    }

    #[Override]
    public function attempts(string $key): int
    {
        return $this->inner->attempts($key);
    }

    #[Override]
    public function reset(string $key): void
    {
        $this->inner->reset($key);
    }
}
