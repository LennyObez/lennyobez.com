<?php

declare(strict_types=1);

namespace App\Security;

use Pulsar\Security\AntiSpam\AntiSpamResult;

use function in_array;

/**
 * How every form reads the anti-spam result, shared so the forms cannot drift. Hard gates reject; the
 * challenge is hard only when a token was sent (a missing token means no JS); content scorers never
 * reject and only flag a delivered message for review, so no real lead is lost.
 */
final readonly class FormSpamVerdict
{
    /** Checks whose failure rejects; everything else only scores. The managed challenge is handled
     *  separately under 'captcha'; 'email_domain' is configured hard in config/anti-spam.php. */
    private const array HARD_CHECKS = ['honeypot', 'time_trap', 'email_domain'];

    /** Managed-challenge response field name; matches config/anti-spam.php. */
    public const string CAPTCHA_FIELD = 'pulsar-challenge-response';

    /** Cumulative content-signal score at/above which a delivered message is flagged for review. */
    public const int REVIEW_SCORE = 50;

    public function __construct(
        public bool $hardFailed,
        public int $contentScore,
        /** Name of the check that triggered the hard reject (null when none did),
         *  so the controller can show a gate-specific message. */
        public ?string $hardCheck = null,
    ) {}

    /** Whether a delivered submission should be flagged ("[?]") for manual review. */
    public function flagged(): bool
    {
        return $this->contentScore >= self::REVIEW_SCORE;
    }

    public static function from(AntiSpamResult $result, bool $captchaProvided): self
    {
        $hardFailed = false;
        $hardCheck = null;
        $contentScore = 0;

        foreach ($result->checkResults as $check) {
            if ($check->passed) {
                continue;
            }

            if ($check->checkName === 'captcha') {
                if ($captchaProvided) { // absent token = no-JS, do not block
                    $hardFailed = true;
                    $hardCheck ??= 'captcha';
                }
            } elseif (in_array($check->checkName, self::HARD_CHECKS, true)) {
                $hardFailed = true;
                $hardCheck ??= $check->checkName;
            } else {
                $contentScore += $check->score; // content signal: scored, never blocks
            }
        }

        return new self($hardFailed, $contentScore, $hardCheck);
    }
}
