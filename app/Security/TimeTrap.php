<?php

declare(strict_types=1);

namespace App\Security;

use Pulsar\Security\Crypto\HmacInterface;
use Pulsar\Security\Crypto\MasterKey;
use SodiumException;

use function count;
use function ctype_digit;
use function explode;
use function time;

/**
 * Time-trap: a hidden field carrying an HMAC-signed render timestamp, using the framework's HMAC and
 * master key and working without JavaScript. It blocks only a validly signed token submitted faster than
 * a human could; a missing, tampered or old token never blocks, so a slow human never loses a message.
 */
final readonly class TimeTrap
{
    /** Form field carrying the signed render timestamp. */
    public const string FIELD = 'form_ts';

    /** Fewer than this many seconds between render and submit = automated. */
    private const int MIN_SECONDS = 3;

    /** KDF sub-key id + 8-byte context, distinct from the managed challenge (id 16, 'antispam'). */
    private const int SUBKEY_ID = 17;
    private const string CONTEXT = 'timetrap';

    public function __construct(
        private HmacInterface $hmac,
        private ?MasterKey $masterKey,
    ) {}

    /** A signed "{unixTime}.{hmacHex}" token to embed in a hidden form field. */
    public function issue(): string
    {
        if ($this->masterKey === null) {
            return ''; // no key bound: emit no token (verify then fails open)
        }

        try {
            $ts = (string) time();

            return $ts . '.' . $this->hmac->computeHex($ts, $this->key());
        } catch (SodiumException) {
            return ''; // crypto unavailable: emit no token (verify then fails open)
        }
    }

    /** True = allow. False = block (only a validly-signed, too-fast submission). */
    public function passes(string $token): bool
    {
        if ($this->masterKey === null) {
            return true; // no key bound: cannot verify, fail open (never block a lead)
        }

        $parts = explode('.', $token, 2);

        if (count($parts) !== 2 || !ctype_digit($parts[0])) {
            return true; // missing or malformed: other gates apply, never block here
        }

        [$ts, $mac] = $parts;

        try {
            if (!$this->hmac->verifyHex($ts, $mac, $this->key())) {
                return true; // not a token we signed: do not block on it
            }
        } catch (SodiumException) {
            return true; // crypto error: fail open, never lose a lead on our own bug
        }

        return (time() - (int) $ts) >= self::MIN_SECONDS;
    }

    /** @throws SodiumException */
    private function key(): string
    {
        if ($this->masterKey === null) {
            throw new SodiumException('Master key unavailable for time-trap signing.');
        }

        return $this->masterKey->deriveSubKey(self::SUBKEY_ID, self::CONTEXT, 32);
    }
}
