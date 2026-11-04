<?php

declare(strict_types=1);

return [
    /*
     * Route matching ignores extra slashes, so one route answers many spellings of a path: a 301 to the single
     * canonical spelling keeps every page at one address without relying on the canonical tag. The target is
     * always origin-form with slash runs collapsed, so a protocol-relative "//host" redirect cannot be spelled.
     */
    'redirect_to_canonical_path' => true,
];
