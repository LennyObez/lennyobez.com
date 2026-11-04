<?php

declare(strict_types=1);

namespace App\Controller;

use App\Support\CompetitorCatalog;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Pulsar\Http\Message\Response;

use function preg_match;

/**
 * Serves the comparison pages' social cards from the private content directory, which is not under the
 * web root. Only names the catalog itself would produce are served.
 */
final readonly class CompetitorCardController
{
    public function __construct(private CompetitorCatalog $competitors) {}

    public function show(ServerRequestInterface $request, string $file = ''): ResponseInterface
    {
        if (preg_match('/^competitor_([a-z0-9]+(?:-[a-z0-9]+)*)\.([a-z]{2})\.png\z/', $file, $m) !== 1) {
            return Response::text("Not Found\n", 404);
        }
        $path = $this->competitors->cardPath($m[1], $m[2]);
        if ($path === null) {
            return Response::text("Not Found\n", 404);
        }

        return Response::file($path, 'image/png')
            ->withHeader('Cache-Control', 'public, max-age=86400')
            ->withHeader('X-Content-Type-Options', 'nosniff');
    }
}
