<?php

declare(strict_types=1);

$basePath = dirname(__DIR__);
putenv('PULSAR_BASE_PATH=' . $basePath);

require $basePath . '/vendor/autoload.php';

use Pulsar\Config\ConfigManager;
use Pulsar\Core\Kernel;
use Pulsar\Extensibility\ExtensionBootstrap;

$configManager = new ConfigManager(
    configPath: $basePath . '/config',
    envFilePath: $basePath . '/.env',
);

$extensions = ExtensionBootstrap::create();

$extensionPaths = [];
$fwExt = $basePath . '/vendor/pulsar/framework/extensions';
if (is_dir($fwExt)) {
    $extensionPaths[] = $fwExt;
}
$projExt = $basePath . '/extensions';
if (is_dir($projExt)) {
    $extensionPaths[] = $projExt;
}

$appCfg = $basePath . '/config/app.php';
if (is_file($appCfg)) {
    $cfg = require $appCfg;
    $extensionsCfg = is_array($cfg) ? $cfg['extensions'] ?? null : null;
    $enabled = is_array($extensionsCfg) ? $extensionsCfg['enabled'] ?? null : null;
    if (is_array($enabled)) {
        // The allowlist decides which extensions load: a non-name entry is a config error, never skipped.
        $names = [];
        foreach ($enabled as $name) {
            if (!is_string($name)) {
                throw new UnexpectedValueException('config/app.php extensions.enabled must list extension names, ' . get_debug_type($name) . ' given.');
            }
            $names[] = $name;
        }
        $extensions->setEnabledFilter($names);
    }
}

$extensions->loadFromPaths($extensionPaths);

$kernel = new Kernel(
    extensionBootstrap: $extensions,
    configManager: $configManager,
);

$kernel->run();
