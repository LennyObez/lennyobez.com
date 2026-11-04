<?php

declare(strict_types=1);

namespace App\Tests\Http;

use App\Tests\Support\KernelFactory;
use PHPUnit\Framework\TestCase;
use Pulsar\Http\Message\ServerRequest;

/**
 * A page holding a session-bound CSRF token must never be stored by a shared cache, including when the visitor's
 * session already exists and the response therefore sets no cookie.
 */
final class PrivatePagesTest extends TestCase
{
    public function testTheContactPageIsPrivateAndNotStorable(): void
    {
        $response = KernelFactory::boot()->handle(new ServerRequest('GET', 'https://lennyobez.com/contact', ['Host' => ['lennyobez.com']], serverParams: ['REMOTE_ADDR' => '203.0.113.7', 'HTTPS' => 'on']));
        $body = (string) $response->getBody();

        self::assertSame(200, $response->getStatusCode());
        self::assertStringContainsString('name="_csrf_token"', $body);
        self::assertSame('private, no-store', $response->getHeaderLine('Cache-Control'));
    }

    public function testAPageWithoutAFormStaysCacheable(): void
    {
        $response = KernelFactory::boot()->handle(new ServerRequest('GET', 'https://lennyobez.com/robots.txt', ['Host' => ['lennyobez.com']], serverParams: ['REMOTE_ADDR' => '203.0.113.7', 'HTTPS' => 'on']));

        self::assertStringNotContainsString('no-store', $response->getHeaderLine('Cache-Control'));
    }
}
