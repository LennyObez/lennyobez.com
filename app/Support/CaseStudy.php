<?php

declare(strict_types=1);

namespace App\Support;

/**
 * View helpers for the case-study page: numbered, anchored sections for the table of contents, and a
 * metrics band from the numeric non-year facts. Pure string work; the body is trusted single-author HTML.
 */
final class CaseStudy
{
    /**
     * Number every h2/h3 in the body into a `.cd-sec-h` block with an `id`, and
     * return the transformed body plus a table-of-contents list.
     *
     * @return array{body: string, toc: list<array{id: string, n: string, title: string}>}
     */
    public static function sectioned(?string $html): array
    {
        $html = (string) $html;
        $toc = [];
        $n = 0;

        $body = preg_replace_callback(
            '#<h([23])\b[^>]*>(.*?)</h\1>#is',
            static function (array $m) use (&$toc, &$n): string {
                $n++;
                $num = str_pad((string) $n, 2, '0', STR_PAD_LEFT);
                $id = 's-' . $num;
                $title = trim(html_entity_decode(strip_tags($m[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                $toc[] = ['id' => $id, 'n' => $num, 'title' => $title];

                return '<div class="cd-sec-h" id="' . $id . '">'
                    . '<span class="cd-sec-h__no">' . $num . '</span>'
                    . '<span class="cd-sec-h__t">' . htmlspecialchars($title, ENT_QUOTES) . '</span></div>';
            },
            $html,
        ) ?? $html;

        return ['body' => $body, 'toc' => $toc];
    }

    /**
     * Numeric, non-year facts as big-number metrics (with count-up parts). A bare
     * 4-digit year or a "year/status" label is skipped (those stay in the rail).
     *
     * @param  list<object{value: string, label: string}> $facts
     * @return list<array{display: string, label: string, to: int, prefix: string, suffix: string, comma: bool}>
     */
    public static function metrics(array $facts): array
    {
        $out = [];
        foreach ($facts as $f) {
            $value = trim((string) $f->value);
            if (!preg_match('/\d/', $value)) {
                continue;
            }
            if (!preg_match('/^(\D*)([\d][\d.,]*[\d]|\d)\s*(.*)$/us', $value, $m)) {
                continue;
            }
            $prefix = trim($m[1]);
            $suffix = trim($m[3]);
            $digits = (string) preg_replace('/\D/', '', $m[2]);
            if ($digits === '') {
                continue;
            }
            if ($prefix === '' && $suffix === '' && preg_match('/^(19|20)\d{2}$/', $digits)) {
                continue; // bare year
            }
            if (preg_match('/ann[eé]e|jahr|\byear\b|shipped|statut|status/iu', (string) $f->label)) {
                continue;
            }
            $out[] = [
                'display' => $value,
                'label' => (string) $f->label,
                'to' => (int) $digits,
                'prefix' => $prefix,
                'suffix' => $suffix,
                'comma' => (int) $digits >= 1000,
            ];
        }

        return $out;
    }
}
