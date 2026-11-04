<?php

declare(strict_types=1);

return [
    'template_paths' => [
        resource_path('views'),
    ],
    'cache_path' => storage_path('views/cache'),
    'auto_escape' => true,
    'active_theme' => 'lennyobez',
    'php_directive_allowed' => App\Support\EnvFlag::read('APP_DEBUG', false),
];
