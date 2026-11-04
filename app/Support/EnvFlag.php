<?php

declare(strict_types=1);

namespace App\Support;

use UnexpectedValueException;

use function env;
use function get_debug_type;
use function is_bool;
use function is_string;
use function sprintf;
use function strtolower;

/**
 * Boolean environment flags, parsed strictly: a cast would read "off" or "no" as true and turn debug on.
 * env() maps true/false and (true)/(false) to booleans, null/(null) to null, empty/(empty) to ''.
 */
final class EnvFlag
{
    /** The variable when it holds a value; unset, empty or null means the default; anything unrecognised throws. */
    public static function read(string $name, bool $default): bool
    {
        $value = env($name, $default);

        return $value === null || $value === '' ? $default : self::parse($name, $value);
    }

    /** true/false, 1/0, yes/no, on/off in any case, or a real bool; anything else names the variable and throws. */
    public static function parse(string $name, mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            $flag = match (strtolower($value)) {
                'true', '1', 'yes', 'on' => true,
                'false', '0', 'no', 'off' => false,
                default => null,
            };
            if ($flag !== null) {
                return $flag;
            }

            throw new UnexpectedValueException(sprintf(
                '%s must be true/false, 1/0, yes/no or on/off, "%s" given.',
                $name,
                $value,
            ));
        }

        throw new UnexpectedValueException(sprintf(
            '%s must be true/false, 1/0, yes/no or on/off, %s given.',
            $name,
            get_debug_type($value),
        ));
    }
}
