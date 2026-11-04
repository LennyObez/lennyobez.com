<?php

declare(strict_types=1);

/*
 * Read by the framework's AntiSpamWiring; without this file the self-hosted challenge is off. Hard gates reject
 * outright, while content scorers are score-only in the controllers so a content signal never silently drops a
 * lead: a message is only flagged "to verify" when several strong signals add up.
 */

return [
    // Hard gate: honeypot. Each controller silently accepts a filled trap so the bot cannot tell it was rejected.
    // The name is semantic-free on purpose: browsers ignore autocomplete="off" and autofill a field whose name
    // suggests a type, and a real visitor whose browser filled the off-screen trap would be silently dropped.
    'honeypot_enabled' => true,
    'honeypot_field_name' => 'ref_code',

    // Hard gate: sender domain, which a bot running no JS cannot dodge the way it skips the challenge. A disposable
    // domain or one that cannot receive mail (no MX, no A/AAAA) is rejected; the MX lookup fails open on a resolver
    // outage so it can never block everyone.
    'email_domain_check_enabled' => true,
    'disposable_block' => 'hard',              // 'hard' | 'score' | 'off'
    'disposable_list' => [],                   // inline domains that EXTEND the bundled list
    'mx_check_enabled' => true,
    'mx_block' => 'hard',                       // 'hard' | 'score' | 'off'
    'mx_fail_open' => true,
    'mx_cache_ttl' => 86400,

    // Hard gate: self-hosted proof-of-work, solved invisibly by a Web Worker under a `script-src 'self'` CSP.
    // Tokens are signed, single-use and freshness-bound.
    'captcha_enabled' => true,
    'captcha_provider' => 'managed',
    'managed_challenge_bits' => 16,            // ~65k SHA-256 tries, <0.2s on mobile
    // 30 minutes, not the 300 s default: the quote forms can take well over 5 minutes to fill. Replay protection
    // needs the tagged cache, so keep config/cache.php enabled or single-use and duplicate checks silently stop.
    'managed_challenge_ttl_seconds' => 1800,
    'managed_challenge_field_name' => 'pulsar-challenge-response',

    // Content scorers, score-only in the controllers. Thresholds loosened to minimise false positives even before the score-only
    // handling (a real client may paste a portfolio link or write tersely).
    'link_density_enabled' => true,
    'max_link_density' => 0.5,                 // default 0.3, loosened

    'content_quality_enabled' => true,
    'min_content_length' => 10,
    'max_uppercase_ratio' => 0.9,              // default 0.8
    'max_repeated_char_ratio' => 0.6,          // default 0.5

    // Needs the tagged cache (config/cache.php enabled). Score-only like the other content checks: it flags
    // near-identical floods for review and never blocks a one-off enquiry.
    'duplicate_detection_enabled' => true,
    'duplicate_window_seconds' => 300,
    'duplicate_similarity_threshold' => 90.0,  // default 85; looser, fewer false positives

    // All visitors are anonymous: the account-age gate does not apply, and the reputation cooldown would put a
    // cross-form block on every visitor, while the per-IP rate limit already handles volume.
    'account_age_gate_enabled' => false,
    'reputation_cooldown_enabled' => false,

    // Run every check, aggregate scores; the controller decides per-check.
    'short_circuit' => false,
];
