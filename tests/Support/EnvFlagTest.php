<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Support\EnvFlag;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Pulsar\Config\Environment;
use UnexpectedValueException;

/** A boolean flag such as APP_DEBUG reads only the spellings it documents; "off" must never turn debug on. */
final class EnvFlagTest extends TestCase
{
    /** @return iterable<string, array{mixed, bool}> */
    public static function accepted(): iterable
    {
        foreach (['true', 'TRUE', 'True', '1', 'yes', 'YES', 'Yes', 'on', 'ON', 'On'] as $spelling) {
            yield $spelling => [$spelling, true];
        }
        foreach (['false', 'FALSE', 'False', '0', 'no', 'NO', 'No', 'off', 'OFF', 'Off'] as $spelling) {
            yield $spelling => [$spelling, false];
        }
        yield 'bool true' => [true, true];
        yield 'bool false' => [false, false];
    }

    #[DataProvider('accepted')]
    public function testEveryDocumentedSpellingParses(mixed $value, bool $expected): void
    {
        self::assertSame($expected, EnvFlag::parse('APP_DEBUG', $value));
    }

    /** @return iterable<string, array{mixed}> */
    public static function rejected(): iterable
    {
        yield 'unknown word' => ['enabled'];
        yield 'empty' => [''];
        yield 'padded' => [' off'];
        yield 'two' => ['2'];
        yield 'null' => [null];
        yield 'integer' => [1];
    }

    #[DataProvider('rejected')]
    public function testAnythingElseThrowsNamingTheVariable(mixed $value): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->expectExceptionMessage('APP_DEBUG must be');

        EnvFlag::parse('APP_DEBUG', $value);
    }

    public function testAnUnsetVariableFallsBackToItsDefault(): void
    {
        $name = 'LENNYOBEZ_TEST_FLAG_NEVER_SET';
        self::assertFalse(getenv($name));

        self::assertTrue(EnvFlag::read($name, true));
        self::assertFalse(EnvFlag::read($name, false));
    }

    /** @return iterable<string, array{string, bool, bool}> raw value, default, expected */
    public static function throughEnv(): iterable
    {
        yield 'empty value keeps the default' => ['', true, true];
        yield 'null keeps the default' => ['null', true, true];
        yield 'NULL keeps the default' => ['NULL', false, false];
        yield '(null) keeps the default' => ['(null)', true, true];
        yield 'empty keyword keeps the default' => ['empty', false, false];
        yield 'EMPTY keeps the default' => ['EMPTY', true, true];
        yield '(empty) keeps the default' => ['(empty)', true, true];
        yield '(true)' => ['(true)', false, true];
        yield 'TRUE' => ['TRUE', false, true];
        yield '(false)' => ['(false)', true, false];
        yield 'off' => ['off', true, false];
        yield 'Off' => ['Off', true, false];
        yield 'FALSE' => ['FALSE', true, false];
    }

    /** The values go through the framework's env() and its active Environment, as a production .env line would. */
    #[DataProvider('throughEnv')]
    public function testValuesReadThroughEnv(string $raw, bool $default, bool $expected): void
    {
        self::assertSame($expected, self::withFlag($raw, static fn (): bool => EnvFlag::read('LENNYOBEZ_TEST_FLAG', $default)));
    }

    public function testAnUnknownSpellingThroughEnvStillThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        self::withFlag('enabled', static fn (): bool => EnvFlag::read('LENNYOBEZ_TEST_FLAG', false));
    }

    /**
     * Runs $read with LENNYOBEZ_TEST_FLAG set, through a freshly activated Environment: once a kernel has booted,
     * env() reads the active Environment and no longer sees putenv() alone.
     *
     * @param \Closure(): bool $read
     */
    private static function withFlag(string $raw, \Closure $read): bool
    {
        $previous = Environment::active();
        putenv('LENNYOBEZ_TEST_FLAG=' . $raw);
        try {
            Environment::activate(Environment::load());

            return $read();
        } finally {
            putenv('LENNYOBEZ_TEST_FLAG');
            $previous !== null ? Environment::activate($previous) : Environment::resetActive();
        }
    }
}
