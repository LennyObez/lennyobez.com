<?php

declare(strict_types=1);

namespace App\Cache;

use Closure;
use Pulsar\Cache\Application\TaggedCacheInterface;
use Pulsar\ErrorHandling\HttpExceptionInterface;
use Pulsar\Http\ResponseStatus;
use Throwable;

use function array_is_list;
use function file_get_contents;
use function hash;
use function is_array;
use function is_file;
use function is_readable;
use function is_string;
use function substr;

/**
 * Fail-open, type-narrowing facade over the tagged content cache: TaggedCache re-throws serialization faults
 * even on a non-critical pool, so every call is wrapped and a sick cache degrades to a miss, never a 500.
 * Entries not matching the requested shape are recomputed; a null $cache passes straight through to compute.
 */
final readonly class ContentCache
{
    /**
     * Stale-while-error: a shadow copy written beside every entry and read only
     * when the repository raises 503 (database unreachable), so an outage renders
     * the last successful read instead of failing. Cold cache = the 503 stands.
     */
    private const string STALE = 'stale.';

    /** Seven days: only ever read during an outage, so it must outlive the TTL. */
    private const int STALE_TTL = 604800;

    /**
     * @param string $namespace Prefix of every key, one per deployed release: the pool lives in shared storage across
     *     releases, and an object serialised by one release must never be read back by another whose class changed.
     */
    public function __construct(
        private ?TaggedCacheInterface $cache,
        private string $namespace = '',
    ) {}

    /** The namespace of the running release: a hash of its RELEASE file, or 'dev' outside a built release. */
    public static function releaseNamespace(string $basePath): string
    {
        $file = $basePath . '/RELEASE';
        $release = is_file($file) && is_readable($file) ? file_get_contents($file) : false;

        return is_string($release) && $release !== '' ? 'r' . substr(hash('sha256', $release), 0, 12) . '.' : 'dev.';
    }

    /**
     * Get-or-compute a list of value objects. An empty list is a legitimate cached value: the miss
     * signal is the cache's own null, so a world with no published projects does not re-query each time.
     *
     * @template T of object
     *
     * @param list<string> $tags
     * @param class-string<T> $class
     * @param Closure(): list<T> $compute
     *
     * @return list<T>
     */
    public function list(string $key, array $tags, string $class, int $ttl, Closure $compute): array
    {
        /** @var mixed $cached */
        $cached = $this->get($key);

        if (self::isListOf($cached, $class)) {
            /** @var list<T> $cached */
            return $cached;
        }

        try {
            $fresh = $compute();
        } catch (HttpExceptionInterface $e) {
            if ($e->getStatusCode() !== ResponseStatus::ServiceUnavailable) {
                throw $e;
            }

            /** @var mixed $stale */
            $stale = $this->get(self::STALE . $key);

            if (self::isListOf($stale, $class)) {
                /** @var list<T> $stale */
                return $stale;
            }

            throw $e;
        }

        $this->set($key, $fresh, $tags, $ttl);
        $this->set(self::STALE . $key, $fresh, $tags, self::STALE_TTL);

        return $fresh;
    }

    /**
     * True when $value is a list whose every element is an instance of $class.
     * An empty list qualifies: emptiness is a legitimate value now that an
     * unreachable database raises 503 instead of returning one.
     *
     * @param class-string $class
     *
     * @phpstan-assert-if-true list<object> $value
     */
    private static function isListOf(mixed $value, string $class): bool
    {
        if (!is_array($value) || !array_is_list($value)) {
            return false;
        }

        foreach ($value as $item) {
            if (!$item instanceof $class) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get-or-compute a single value object. Null is not cached (the cache reports a miss as null), so a
     * just-published slug appears at once. Tags come from the RESOLVED object: an article reached by an
     * alias slug must still be invalidated by its canonical one.
     *
     * @template T of object
     *
     * @param class-string<T> $class
     * @param Closure(): ?T $compute
     * @param Closure(T): list<string> $tags
     *
     * @return ?T
     */
    public function object(string $key, string $class, int $ttl, Closure $compute, Closure $tags): ?object
    {
        /** @var mixed $cached */
        $cached = $this->get($key);

        if ($cached instanceof $class) {
            return $cached;
        }

        try {
            $fresh = $compute();
        } catch (HttpExceptionInterface $e) {
            if ($e->getStatusCode() !== ResponseStatus::ServiceUnavailable) {
                throw $e;
            }

            /** @var mixed $stale */
            $stale = $this->get(self::STALE . $key);

            if ($stale instanceof $class) {
                return $stale;
            }

            throw $e;
        }

        if ($fresh !== null) {
            $this->set($key, $fresh, $tags($fresh), $ttl);
            $this->set(self::STALE . $key, $fresh, $tags($fresh), self::STALE_TTL);
        }

        return $fresh;
    }

    /**
     * Get-or-compute a string map, e.g. the locale => slug alternates map.
     *
     * @param list<string> $tags
     * @param Closure(): array<string, string> $compute
     *
     * @return array<string, string>
     */
    public function map(string $key, array $tags, int $ttl, Closure $compute): array
    {
        /** @var mixed $cached */
        $cached = $this->get($key);

        if (self::isStringMap($cached)) {
            /** @var array<string, string> $cached */
            return $cached;
        }

        try {
            $fresh = $compute();
        } catch (HttpExceptionInterface $e) {
            if ($e->getStatusCode() !== ResponseStatus::ServiceUnavailable) {
                throw $e;
            }

            /** @var mixed $stale */
            $stale = $this->get(self::STALE . $key);

            if (self::isStringMap($stale)) {
                /** @var array<string, string> $stale */
                return $stale;
            }

            throw $e;
        }

        $this->set($key, $fresh, $tags, $ttl);
        $this->set(self::STALE . $key, $fresh, $tags, self::STALE_TTL);

        return $fresh;
    }

    /** True when $value is an array whose keys and values are all strings. */
    private static function isStringMap(mixed $value): bool
    {
        if (!is_array($value)) {
            return false;
        }

        foreach ($value as $mapKey => $mapValue) {
            if (!is_string($mapKey) || !is_string($mapValue)) {
                return false;
            }
        }

        return true;
    }

    /** A cache read that can never throw; any fault is reported as a miss. */
    private function get(string $key): mixed
    {
        try {
            return $this->cache?->get($this->namespace . $key);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * A cache write that can never throw. A failed write is not worth an error
     * page: the caller already holds the fresh value it is about to return.
     *
     * @param list<string> $tags
     */
    private function set(string $key, mixed $value, array $tags, int $ttl): void
    {
        try {
            $this->cache?->set($this->namespace . $key, $value, $tags, $ttl);
        } catch (Throwable) {
            // Intentionally swallowed: see the class docblock on degradation.
        }
    }
}
