<?php

declare(strict_types=1);

/*
 * This file's presence binds the health check runner the /status page reads and registers the health endpoints;
 * the built-in disk, cache and database checks keep their defaults.
 */
return [
    'enabled' => true,
];
