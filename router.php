<?php

declare(strict_types=1);

/*
 * Dev router for PHP's built-in server (php -S 127.0.0.1:8000 -t public router.php), kept outside public/.
 * A path is served as-is only once it resolves to a regular file inside public/ (no traversal); everything
 * else goes through the front controller, as in production.
 */

$public = __DIR__ . '/public';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
if (!is_string($uri)) {
    throw new UnexpectedValueException('REQUEST_URI must be a string, ' . get_debug_type($uri) . ' given.');
}
$path = parse_url($uri, PHP_URL_PATH);

if (is_string($path) && $path !== '/' && !str_contains($path, "\0")) {
    $base = realpath($public);
    $candidate = realpath($public . rawurldecode($path));

    if ($base !== false && $candidate !== false && str_starts_with($candidate, $base . DIRECTORY_SEPARATOR) && is_file($candidate)) {
        return false;
    }
}

require $public . '/index.php';
