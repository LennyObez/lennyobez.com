<?php

declare(strict_types=1);

namespace App\Tests\Config;

use App\Tests\Support\KernelFactory;
use PHPUnit\Framework\TestCase;
use Pulsar\Config\ConfigManager;

/**
 * Every key in config/*.php must be one the framework reads: an unrecognised key is a setting that silently does
 * nothing (a rate limit, an encryption flag, a database option), so the boot is strict here and must stay clean.
 */
final class StrictConfigTest extends TestCase
{
    public function testTheSiteBootsWithStrictConfigKeys(): void
    {
        $container = KernelFactory::boot()->container();

        self::assertSame([], $container->get(ConfigManager::class)->unknownConfigKeyWarnings());
    }
}
