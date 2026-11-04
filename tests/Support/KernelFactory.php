<?php

declare(strict_types=1);

namespace App\Tests\Support;

use Pulsar\Config\ConfigManager;
use Pulsar\Core\Kernel;
use Pulsar\Extensibility\ExtensionBootstrap;

/**
 * Boots the site kernel exactly as public/index.php does, against .env.example, with strict config keys:
 * a key the framework does not recognise aborts the boot instead of being ignored in silence.
 */
final class KernelFactory
{
    public static function boot(): Kernel
    {
        $base = dirname(__DIR__, 2);
        putenv('PULSAR_BASE_PATH=' . $base);
        putenv('PULSAR_CONFIG_STRICT=1');

        $extensions = ExtensionBootstrap::create();
        $app = require $base . '/config/app.php';
        $enabled = is_array($app) && is_array($app['extensions'] ?? null) ? ($app['extensions']['enabled'] ?? null) : null;
        if (!is_array($enabled) || !array_is_list($enabled) || array_filter($enabled, is_string(...)) !== $enabled) {
            throw new \UnexpectedValueException('config/app.php extensions.enabled must be a list of strings');
        }
        $extensions->setEnabledFilter($enabled);
        $extensions->loadFromPaths([$base . '/vendor/pulsar/framework/extensions']);

        $kernel = new Kernel(
            extensionBootstrap: $extensions,
            configManager: new ConfigManager(configPath: $base . '/config', envFilePath: $base . '/.env.example'),
        );
        $kernel->boot();

        return $kernel;
    }
}
