<?php

declare(strict_types=1);

namespace App\Support;

use function mb_ord;
use function mb_str_split;

/**
 * Contact details as numeric character references: the links work without JavaScript, while the served
 * HTML never exposes a plaintext address to naive harvesters. The email is deliberately absent from the
 * JSON-LD; the form remains the primary contact channel.
 */
final class Contact
{
    public const string EMAIL = 'contact@lennyobez.com';
    public const string PHONE = '+32495733136';
    public const string DOMAIN = 'lennyobez.com';
    // Canonical origin of every absolute URL (canonical, hreflang, og:url, JSON-LD, sitemap, feed)
    // served from a non-local host, so an alias domain never emits self-referential SEO signals.
    public const string ORIGIN = 'https://' . self::DOMAIN;

    /**
     * Entity-encoded contact fields shared with every view as `$contact`. `mailText` is the visible link
     * text: it renders and copies as the real address, while the raw HTML holds only numeric references.
     *
     * @return array{mailHref: string, mailText: string, telHref: string}
     */
    public static function links(): array
    {
        return [
            'mailHref' => self::entities('mailto:' . self::EMAIL),
            'mailText' => self::entities(self::EMAIL),
            'telHref' => self::entities('tel:' . self::PHONE),
        ];
    }

    /**
     * Per-world, per-locale "From" address for form mail. Any local part of the verified domain can send,
     * so these need no mailbox; they sort inbound mail by world. Anything else falls back to contact@.
     */
    public static function fromAddress(string $world, string $locale): string
    {
        $local = match ($world) {
            // A 'migration' enquiry belongs to the development world.
            'development', 'dev', 'migration' => match ($locale) {
                'fr' => 'developpement', 'nl' => 'ontwikkeling', 'de' => 'entwicklung', default => 'development',
            },
            'photography', 'photo' => match ($locale) {
                'fr' => 'photographie', 'nl', 'de' => 'fotografie', default => 'photography',
            },
            'explore', 'exploration' => match ($locale) {
                'fr' => 'exploration', 'nl' => 'verkenning', 'de' => 'erkundung', default => 'exploration',
            },
            default => 'contact',
        };

        return $local . '@' . self::DOMAIN;
    }
    /** Encode every character as a decimal HTML entity. */
    private static function entities(string $value): string
    {
        $out = '';
        foreach (mb_str_split($value) as $char) {
            $out .= '&#' . (int) mb_ord($char) . ';';
        }

        return $out;
    }
}
