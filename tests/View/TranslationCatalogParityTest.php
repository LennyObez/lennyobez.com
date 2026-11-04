<?php

declare(strict_types=1);

namespace App\Tests\View;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Every page exists in all four languages: each catalog has the same keys and the same placeholders everywhere. */
final class TranslationCatalogParityTest extends TestCase
{
    private const string LANG_DIR = __DIR__ . '/../../resources/lang';
    private const array LOCALES = ['en', 'fr', 'nl', 'de'];

    public function testEveryLocaleShipsTheSameCatalogFiles(): void
    {
        $reference = $this->catalogNames('en');
        self::assertNotSame([], $reference);
        foreach (self::LOCALES as $locale) {
            self::assertSame($reference, $this->catalogNames($locale), "catalog files differ in $locale");
        }
    }

    /** @return iterable<string, array{string}> */
    public static function catalogs(): iterable
    {
        foreach (glob(self::LANG_DIR . '/en/*.php') ?: [] as $path) {
            $name = basename($path, '.php');
            yield $name => [$name];
        }
    }

    #[DataProvider('catalogs')]
    public function testKeysAndPlaceholdersMatchEnglish(string $catalog): void
    {
        $reference = $this->flatten($this->load('en', $catalog));
        foreach (self::LOCALES as $locale) {
            $entries = $this->flatten($this->load($locale, $catalog));
            self::assertSame(array_keys($reference), array_keys($entries), "keys differ in $locale/$catalog.php");
            foreach ($reference as $key => $english) {
                if (is_bool($english)) {
                    self::assertSame($english, $entries[$key], "flag differs for $locale/$catalog.php:$key");
                    continue;
                }
                self::assertIsString($entries[$key], "$locale/$catalog.php:$key must be a string");
                self::assertSame(
                    $this->placeholders($english),
                    $this->placeholders($entries[$key]),
                    "placeholders differ for $locale/$catalog.php:$key",
                );
            }
        }
    }

    /** @return list<string> */
    private function catalogNames(string $locale): array
    {
        $names = array_map(static fn (string $path): string => basename($path), glob(self::LANG_DIR . "/$locale/*.php") ?: []);
        sort($names);

        return $names;
    }

    /** @return array<array-key, mixed> */
    private function load(string $locale, string $catalog): array
    {
        $data = require self::LANG_DIR . "/$locale/$catalog.php";
        self::assertIsArray($data, "$locale/$catalog.php must return an array");

        return $data;
    }

    /**
     * Nested catalogs become dotted keys, sorted so declaration order does not matter. Leaves are text, or a
     * boolean flag such as html_safe, which must then be identical in every locale.
     *
     * @param array<array-key, mixed> $entries
     * @return array<string, string|bool>
     */
    private function flatten(array $entries, string $prefix = ''): array
    {
        $flat = [];
        foreach ($entries as $key => $value) {
            $path = $prefix . $key;
            self::assertArrayNotHasKey($path, $flat, "$path is declared twice once flattened");
            if (is_array($value)) {
                $flat += $this->flatten($value, $path . '.');
                continue;
            }
            self::assertTrue(is_string($value) || is_bool($value), "$path must be text or a boolean flag");
            /** @var string|bool $value */
            $flat[$path] = $value;
        }
        ksort($flat);

        return $flat;
    }

    /** @return list<string> the translator's :name and {name} placeholders plus sprintf conversions, sorted */
    private function placeholders(string $text): array
    {
        preg_match_all('/:[a-zA-Z_][a-zA-Z0-9_]*|\{[^}]+\}|%(?:\d+\$)?[sdf]/', $text, $matches);
        $found = $matches[0];
        sort($found);

        return $found;
    }
}
