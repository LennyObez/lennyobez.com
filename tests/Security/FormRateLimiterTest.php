<?php

declare(strict_types=1);

namespace App\Tests\Security;

use App\Controller\ContactController;
use App\Controller\NewsletterController;
use App\Controller\PhotoBookingController;
use App\Security\FormRateLimiter;
use App\Tests\Support\KernelFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

final class FormRateLimiterTest extends TestCase
{
    public function testAFormAcceptsFivePostsPerIpPerHourThenRefuses(): void
    {
        $limiter = KernelFactory::boot()->container()->get(FormRateLimiter::class);
        self::assertInstanceOf(FormRateLimiter::class, $limiter);
        $key = 'test.' . bin2hex(random_bytes(8));

        try {
            for ($i = 1; $i <= FormRateLimiter::MAX_ATTEMPTS; $i++) {
                self::assertFalse($limiter->hit($key)->exceeded(), "post $i must pass");
            }
            self::assertTrue($limiter->hit($key)->exceeded(), 'post 6 must be refused');
            self::assertSame(5, FormRateLimiter::MAX_ATTEMPTS);
            self::assertSame(3600, FormRateLimiter::WINDOW_SECONDS);
        } finally {
            $limiter->reset($key);
        }
    }

    /** @return iterable<string, array{class-string}> */
    public static function forms(): iterable
    {
        yield 'contact' => [ContactController::class];
        yield 'photo quote' => [PhotoBookingController::class];
        yield 'newsletter' => [NewsletterController::class];
    }

    /** The public forms must use the strict form limiter, never the framework-wide default (60 per minute). */
    /** @param class-string $controller */
    #[DataProvider('forms')]
    public function testEachPublicFormIsWiredToTheFormLimiter(string $controller): void
    {
        $types = [];
        foreach ((new ReflectionClass($controller))->getConstructor()?->getParameters() ?? [] as $parameter) {
            $types[] = (string) $parameter->getType();
        }

        self::assertContains(FormRateLimiter::class, $types);
        self::assertNotContains(\Pulsar\Http\RateLimit\RateLimiterInterface::class, $types);
    }
}
