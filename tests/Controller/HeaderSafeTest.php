<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Controller\PageController;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/** Visitor names, e-mails and subjects reach mail headers only through headerSafe(): no CR/LF, no control byte. */
final class HeaderSafeTest extends TestCase
{
    /** @return iterable<string, array{string, string}> */
    public static function inputs(): iterable
    {
        yield 'header injection' => ["Jane\r\nBcc: victim@example.com", 'JaneBcc: victim@example.com'];
        yield 'bare LF' => ["a\nb", 'ab'];
        yield 'NUL and DEL' => ["a\0b\x7Fc", 'abc'];
        yield 'tab and spaces trimmed' => ["\t Jane Doe \t", 'Jane Doe'];
        yield 'unicode kept' => ['Zoë Ölçer', 'Zoë Ölçer'];
    }

    #[DataProvider('inputs')]
    public function testControlCharactersNeverReachAHeader(string $input, string $expected): void
    {
        $result = self::headerSafe($input);

        self::assertSame($expected, $result);
        self::assertDoesNotMatchRegularExpression('/[\x00-\x1F\x7F]/', $result);
    }

    public function testEveryControlByteIsStripped(): void
    {
        $controls = implode('', array_map(chr(...), [...range(0x00, 0x1F), 0x7F]));

        self::assertSame('ab', self::headerSafe('a' . $controls . 'b'));
    }

    private static function headerSafe(string $input): string
    {
        $result = (new ReflectionMethod(PageController::class, 'headerSafe'))->invoke(null, $input);
        self::assertIsString($result);

        return $result;
    }
}
