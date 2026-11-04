<?php

declare(strict_types=1);

return [
    'logging' => [
        'driver' => 'file',
        'path' => storage_path('logs/app.log'),
        'level' => env('LOG_LEVEL', 'info'),
    ],

    // Must be absolute: the audit sink resolves a relative path against the process working directory, which is
    // public/ under a web server, and would put the audit file inside the web root.
    'audit' => [
        'log_path' => storage_path('logs/audit.jsonl'),
    ],
];
