<?php

declare(strict_types=1);

namespace App\Repository\Pg;

use PDOException;
use Pulsar\Database\Exception\DatabaseException;
use Pulsar\Database\Result;
use Pulsar\ErrorHandling\HttpException;
use Pulsar\Http\ResponseStatus;
use Throwable;

use function preg_replace_callback;
use function str_contains;
use function str_starts_with;
use function strtolower;

/**
 * Lets the repositories write positional `?` placeholders while the framework's connection binds by name:
 * each `?` becomes `:pN` in order. The using class must expose a `ConnectionManagerInterface $connections`.
 */
trait PositionalBindings
{
    /**
     * @param list<mixed> $bindings positional, in `?` order
     */
    private function select(string $sql, array $bindings = []): Result
    {
        [$named, $params] = $this->toNamed($sql, $bindings);

        try {
            return $this->connections->connection()->query($named, $params);
        } catch (DatabaseException $e) {
            // 503, never an empty result: an outage must not look like an empty collection, which
            // the thin-content guard would serve as noindex with a 200. ContentCache turns the 503
            // into last-known-good content when it has some; query errors still propagate.
            if (self::isConnectionFailure($e)) {
                throw new HttpException(
                    ResponseStatus::ServiceUnavailable,
                    'The content database is unreachable.',
                    ['Retry-After' => '120'],
                    $e,
                );
            }

            throw $e;
        }
    }

    /**
     * True when the throwable chain is a connection-level failure (SQLSTATE class 08, or a connection
     * refused or failed message) rather than a query error; only the former becomes a 503.
     */
    private static function isConnectionFailure(Throwable $e): bool
    {
        for ($t = $e; $t !== null; $t = $t->getPrevious()) {
            if ($t instanceof PDOException) {
                $sqlState = (string) $t->getCode();
                if ($sqlState !== '' && str_starts_with($sqlState, '08')) {
                    return true;
                }
            }
            if (str_contains(strtolower($t->getMessage()), 'connection refused')
                || str_contains(strtolower($t->getMessage()), 'connection to server')
                || str_contains(strtolower($t->getMessage()), 'failed to connect')) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param list<mixed> $bindings positional, in `?` order
     */
    private function run(string $sql, array $bindings = []): int
    {
        [$named, $params] = $this->toNamed($sql, $bindings);

        return $this->connections->connection()->execute($named, $params);
    }

    /**
     * @param list<mixed> $bindings
     * @return array{0: string, 1: array<string, mixed>}
     */
    private function toNamed(string $sql, array $bindings): array
    {
        $i = 0;
        $params = [];
        $named = preg_replace_callback('/\?/', static function () use (&$i, $bindings, &$params): string {
            $key = 'p' . $i;
            $params[$key] = $bindings[$i] ?? null;
            $i++;

            return ':' . $key;
        }, $sql);

        return [$named ?? $sql, $params];
    }
}
