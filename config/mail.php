<?php

declare(strict_types=1);

return [
    'enabled' => App\Support\EnvFlag::read('MAIL_ENABLED', true),

    // 'log' by default: the message goes to the logger and nothing is sent, so a dev checkout needs no
    // credentials. Production selects its transport through MAIL_DRIVER.
    'default_driver' => env('MAIL_DRIVER', 'log'),

    'default_from_address' => env('MAIL_FROM_ADDRESS', 'contact@lennyobez.com'),
    'default_from_name' => env('MAIL_FROM_NAME', 'Lenny Obez'),
    'default_reply_to' => env('MAIL_REPLY_TO', 'contact@lennyobez.com'),
    'encryption_policy' => env('MAIL_ENCRYPTION_POLICY', 'require'),

    'driver_options' => [
        'mailgun' => [
            'domain' => env('MAILGUN_DOMAIN', ''),
            'api_key' => env('MAILGUN_API_KEY', ''),
            // EU region endpoint, so mail data stays in the EU.
            'endpoint' => env('MAILGUN_ENDPOINT', 'https://api.eu.mailgun.net'),
        ],

        'smtp' => [
            'host' => env('MAIL_HOST', 'localhost'),
            // env() hands the port over as a string: a value that is not a TCP port fails the boot, not the send.
            'port' => (static function (mixed $port): int {
                if (is_string($port) && preg_match('/^\d{1,5}$/', $port) === 1) {
                    $port = (int) $port;
                }
                if (!is_int($port) || $port < 1 || $port > 65535) {
                    throw new UnexpectedValueException('MAIL_PORT must be a TCP port number (1 to 65535).');
                }

                return $port;
            })(env('MAIL_PORT', 587)),
            'username' => env('MAIL_USERNAME'),
            'password' => env('MAIL_PASSWORD'),
            'encryption' => 'tls',
        ],
    ],
];
