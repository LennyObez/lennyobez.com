<?php

declare(strict_types=1);

// Retention policy applied by `php vendor/bin/pulsar data:purge`, which the production scheduler runs (the schedule
// lives outside this repository). Only the categories listed here are ever purged.
return [
    'retention' => [
        [
            // Sessions only carry CSRF and form state; the cookie itself lives 2 hours (config/security.php).
            'category' => 'user_sessions',
            'retention_days' => 1,
            'legal_basis' => 'GDPR art. 5(1)(e) storage limitation: no need beyond the visit',
        ],
        // audit_logs is deliberately absent: the audit file is an HMAC chain that must stay contiguous.
    ],
];
