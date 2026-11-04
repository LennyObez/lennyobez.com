<?php

declare(strict_types=1);

namespace App\Tests\Config;

use App\Tests\Support\KernelFactory;
use PHPUnit\Framework\TestCase;
use Pulsar\DataProtection\DataProtectionConfig;
use Pulsar\DataProtection\RetentionPolicy;

final class DataProtectionTest extends TestCase
{
    /** @return array<string, RetentionPolicy> */
    private static function policies(): array
    {
        $config = KernelFactory::boot()->container()->get(DataProtectionConfig::class);
        self::assertInstanceOf(DataProtectionConfig::class, $config);
        $byCategory = [];
        foreach ($config->retention as $policy) {
            $byCategory[$policy->category] = $policy;
        }

        return $byCategory;
    }

    public function testSessionsArePurgedAfterOneDay(): void
    {
        $policies = self::policies();

        self::assertArrayHasKey('user_sessions', $policies);
        self::assertSame(1, $policies['user_sessions']->retentionDays);
        self::assertNotSame('', $policies['user_sessions']->legalBasis);
    }

    /** The audit file is an HMAC chain: purging any part of it breaks verification from its origin. */
    public function testTheAuditChainIsNeverPurged(): void
    {
        self::assertArrayNotHasKey('audit_logs', self::policies());
    }
}
