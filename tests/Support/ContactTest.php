<?php

declare(strict_types=1);

namespace App\Tests\Support;

use App\Support\Contact;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ContactTest extends TestCase
{
    public function testTheCanonicalOriginIsTheApexOverHttps(): void
    {
        self::assertSame('https://lennyobez.com', Contact::ORIGIN);
    }

    /** @return iterable<string, array{string, string, string}> */
    public static function worlds(): iterable
    {
        yield 'dev en' => ['dev', 'en', 'development@lennyobez.com'];
        yield 'migration fr' => ['migration', 'fr', 'developpement@lennyobez.com'];
        yield 'development nl' => ['development', 'nl', 'ontwikkeling@lennyobez.com'];
        yield 'development de' => ['development', 'de', 'entwicklung@lennyobez.com'];
        yield 'photo en' => ['photo', 'en', 'photography@lennyobez.com'];
        yield 'photography fr' => ['photography', 'fr', 'photographie@lennyobez.com'];
        yield 'photo de' => ['photo', 'de', 'fotografie@lennyobez.com'];
        yield 'explore en' => ['explore', 'en', 'exploration@lennyobez.com'];
        yield 'exploration nl' => ['exploration', 'nl', 'verkenning@lennyobez.com'];
        yield 'explore de' => ['explore', 'de', 'erkundung@lennyobez.com'];
        yield 'other' => ['other', 'en', 'contact@lennyobez.com'];
        yield 'unknown world' => ['anything', 'fr', 'contact@lennyobez.com'];
    }

    /** Each enquiry lands in its world's inbox; every address must be deliverable through the domain catch-all. */
    #[DataProvider('worlds')]
    public function testEachWorldMapsToItsInbox(string $world, string $locale, string $expected): void
    {
        self::assertSame($expected, Contact::fromAddress($world, $locale));
    }
}
