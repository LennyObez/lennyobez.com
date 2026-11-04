<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Controller\CompetitorCardController;
use App\Support\CompetitorCatalog;
use LogicException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Pulsar\Http\Message\ServerRequest;
use Pulsar\I18n\TranslatorInterface;

/** The comparison pages are generic: entries come from a private directory, and without it nothing is exposed. */
final class CompetitorCatalogTest extends TestCase
{
    private string $dir;

    protected function setUp(): void
    {
        $this->dir = sys_get_temp_dir() . '/competitors-' . bin2hex(random_bytes(6));
        mkdir($this->dir . '/og', 0o700, true);
    }

    protected function tearDown(): void
    {
        foreach ((array) glob($this->dir . '/{,og/}*', GLOB_BRACE) as $path) {
            if (is_string($path) && is_file($path)) {
                unlink($path);
            }
        }
        rmdir($this->dir . '/og');
        rmdir($this->dir);
    }

    public function testWithoutThePrivateDirectoryTheCatalogIsEmpty(): void
    {
        $catalog = CompetitorCatalog::load($this->dir . '/missing');

        self::assertSame([], $catalog->ids());
        self::assertNull($catalog->resolveId('alternative-to-example-studio'));
    }

    public function testAnEntryResolvesFromAnyLocaleSlugAndRendersItsOwnSentences(): void
    {
        $catalog = CompetitorCatalog::fromArray(['example-studio' => self::entry()], $this->dir);

        self::assertSame(['example-studio'], $catalog->ids());
        self::assertSame('example-studio', $catalog->resolveId('alternative-a-example-studio'));
        self::assertSame('alternative-to-example-studio', $catalog->slug('example-studio', 'nl'), 'missing locale falls back to English');

        $view = $catalog->viewModel(self::translator(), 'example-studio', 'fr');
        self::assertSame('Example Studio', $view['name']);
        self::assertSame('[fr] h1 Example Studio', $view['h1']);
        self::assertSame('[fr] common_p2 une phrase propre', $view['common']['p2'], 'entry text wins over the shared catalog');
        self::assertCount(7, $view['rows']);
        self::assertSame('[fr] sub_reviews_count_one', $view['rows'][4]['comp']['sub'], 'one review reads as a singular');
        self::assertSame('[fr] nc', $view['rows'][0]['comp']['v']);
    }

    /** @return iterable<string, array{array<string, mixed>}> */
    public static function malformedEntries(): iterable
    {
        yield 'six cells' => [['cells' => array_slice(self::cells(), 0, 6)]];
        yield 'unknown cell kind' => [['cells' => [['kind' => 'guess', 'v' => 'x'], ...array_slice(self::cells(), 1)]]];
        yield 'no English slug' => [['slugs' => ['fr' => 'alternative-a-x']]];
        yield 'no source' => [['sources' => []]];
        yield 'slug with a path' => [['slugs' => ['en' => 'alternative-to-x/../y']]];
        yield 'slug with upper case' => [['slugs' => ['en' => 'Alternative-To-X']]];
        yield 'non-http source' => [['sources' => [['label' => 'x', 'url' => 'javascript:alert(1)']]]];
        yield 'source without an authority' => [['sources' => [['label' => 'x', 'url' => 'https:example.org']]]];
        yield 'eight cells' => [['cells' => [...self::cells(), ['kind' => 'nc', 'v' => 'nc_pricing']]]];
        yield 'slug ending in a newline' => [['slugs' => ['en' => "alternative-to-x\n"]]];
        yield 'slug under a non-locale key' => [['slugs' => ['en' => 'alternative-to-x', 'english' => 'alternative-to-y']]];
    }

    public function testAnEntryFallsBackToItsEnglishSentences(): void
    {
        $entry = [...self::entry(), 'texts' => ['en' => ['common_example' => 'an own sentence']]];
        $view = CompetitorCatalog::fromArray(['example-studio' => $entry], $this->dir)->viewModel(self::translator(), 'example-studio', 'de');

        self::assertSame('[de] common_p2 an own sentence', $view['common']['p2']);
    }

    public function testEverySiteLocaleHasItsCard(): void
    {
        $catalog = CompetitorCatalog::fromArray(['example-studio' => self::entry()], $this->dir);
        foreach (['en', 'fr', 'nl', 'de'] as $locale) {
            file_put_contents($this->dir . '/og/competitor_example-studio.' . $locale . '.png', "\x89PNG\r\n\x1a\n");
            self::assertNotNull($catalog->cardPath('example-studio', $locale), $locale);
        }
    }

    /** @param array<string, mixed> $override */
    #[DataProvider('malformedEntries')]
    public function testAMalformedEntryFailsLoudly(array $override): void
    {
        $this->expectException(LogicException::class);
        CompetitorCatalog::fromArray(['example-studio' => [...self::entry(), ...$override]], $this->dir);
    }

    public function testCardsAreServedOnlyForKnownEntriesAndStrictNames(): void
    {
        file_put_contents($this->dir . '/og/competitor_example-studio.fr.png', "\x89PNG\r\n\x1a\n");
        file_put_contents($this->dir . '/secret.png', 'not a card');
        // A card left behind by a removed entry must not stay reachable.
        file_put_contents($this->dir . '/og/competitor_other.fr.png', "\x89PNG\r\n\x1a\n");
        $controller = new CompetitorCardController(CompetitorCatalog::fromArray(['example-studio' => self::entry()], $this->dir));
        $request = new ServerRequest('GET', '/media/competitors/x');

        $ok = $controller->show($request, 'competitor_example-studio.fr.png');
        self::assertSame(200, $ok->getStatusCode());
        self::assertSame('image/png', $ok->getHeaderLine('Content-Type'));

        foreach (['competitor_other.fr.png', 'competitor_example-studio.en.png', '../secret.png', 'competitor_example-studio.fr.png/..', 'competitor_../secret.fr.png'] as $file) {
            self::assertSame(404, $controller->show($request, $file)->getStatusCode(), $file);
        }
    }

    public function testTheCatalogItselfRefusesPathsOutsideTheCardDirectory(): void
    {
        file_put_contents($this->dir . '/secret.png', 'not a card');
        // A directory named like a card makes "<card>/../../secret" resolve to a real file.
        mkdir($this->dir . '/og/competitor_example-studio.x');
        $catalog = CompetitorCatalog::fromArray(['example-studio' => self::entry()], $this->dir);

        try {
            self::assertNull($catalog->cardPath('example-studio', 'x/../../secret'));
        } finally {
            rmdir($this->dir . '/og/competitor_example-studio.x');
        }
    }

    /** @return iterable<string, array{array<array-key, mixed>}> */
    public static function invalidCatalogs(): iterable
    {
        yield 'id with a path' => [['../example' => self::entry()]];
        yield 'id with upper case' => [['Example' => self::entry()]];
        yield 'numeric id' => [[0 => self::entry()]];
        yield 'id ending in a newline' => [["example\n" => self::entry()]];
        yield 'slug shared by two entries' => [['example-studio' => self::entry(), 'other-studio' => self::entry()]];
    }

    /** @param array<array-key, mixed> $raw */
    #[DataProvider('invalidCatalogs')]
    public function testAnInvalidCatalogFailsLoudly(array $raw): void
    {
        $this->expectException(LogicException::class);
        CompetitorCatalog::fromArray($raw, $this->dir);
    }

    /** @return array<string, mixed> */
    private static function entry(): array
    {
        return [
            'slugs' => ['en' => 'alternative-to-example-studio', 'fr' => 'alternative-a-example-studio'],
            'name' => 'Example Studio',
            'form' => 'agency',
            'place' => 'Example City',
            'common' => 'common_example',
            'cells' => self::cells(),
            'sources' => [['label' => 'example.org', 'url' => 'https://example.org/']],
            'texts' => ['fr' => ['common_example' => 'une phrase propre']],
        ];
    }

    /** @return list<array<string, mixed>> */
    private static function cells(): array
    {
        $fact = ['kind' => 'fact', 'v' => 'v_contact_solo'];

        return [
            ['kind' => 'nc', 'v' => 'nc_pricing'],
            $fact,
            $fact,
            $fact,
            ['kind' => 'fact', 'v' => 'v_reviews_score', 'vArgs' => ['5,0'], 'sub' => 'sub_reviews_count', 'subArgs' => ['1']],
            $fact,
            ['kind' => 'fact', 'v' => 'v_langs', 'vArgs' => ['FR']],
        ];
    }

    /** A translator that shows which key and locale were asked, so the test sees every lookup. */
    private static function translator(): TranslatorInterface
    {
        return new class implements TranslatorInterface {
            public string $locale = 'en';

            public function translate(string $key, array $parameters = [], ?string $locale = null, string $domain = 'messages'): string
            {
                $short = substr($key, strlen('competitors.'));

                return match ($short) {
                    'h1', 'common_p2' => '[' . ($locale ?? $this->locale) . '] ' . $short . ' %s',
                    default => '[' . ($locale ?? $this->locale) . '] ' . $short,
                };
            }

            public function has(string $key, ?string $locale = null, string $domain = 'messages'): bool
            {
                return true;
            }
        };
    }
}
