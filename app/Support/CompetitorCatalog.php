<?php

declare(strict_types=1);

namespace App\Support;

use LogicException;
use Pulsar\I18n\TranslatorInterface;

use function array_is_list;
use function array_keys;
use function array_map;
use function count;
use function is_array;
use function is_dir;
use function is_file;
use function is_string;
use function mb_strtolower;
use function preg_match;
use function sprintf;
use function vsprintf;

/**
 * "Alternative to {competitor}" comparison pages: one generic template, one entry per competitor.
 * The entries live in a private content directory outside the repository; without it the catalog is
 * empty, so no comparison page, link or sitemap entry exists.
 *
 * @phpstan-type Cell array{kind: 'nc'|'fact', v: string, vArgs: list<string>, sub: ?string, subArgs: list<string>}
 * @phpstan-type Source array{label: string, url: ?string}
 * @phpstan-type Competitor array{
 *     slugs: array<string, string>, name: string, form: string, place: string, common: string,
 *     pricing_scope: ?string, cells: list<Cell>, sources: list<Source>,
 *     texts: array<string, array<string, string>>
 * }
 */
final readonly class CompetitorCatalog
{
    private const string FALLBACK_LOCALE = 'en';

    // \z, not $: a dollar anchor also matches before a trailing newline.
    private const string ID_PATTERN = '/^[a-z0-9]+(?:-[a-z0-9]+)*\z/';

    /** The seven criteria in display order: [title key, "why it matters" key]. */
    private const array CRITERIA = [
        ['crit_pricing_title', 'crit_pricing_why'],
        ['crit_contact_title', 'crit_contact_why'],
        ['crit_ownership_title', 'crit_ownership_why'],
        ['crit_recurring_title', 'crit_recurring_why'],
        ['crit_reviews_title', 'crit_reviews_why'],
        ['crit_reply_title', 'crit_reply_why'],
        ['crit_langs_title', 'crit_langs_why'],
    ];

    /** The site owner's column, identical on every page: [value key, sub key, "verified" pill]. */
    private const array OWNER = [
        ['lenny_pricing_v', 'lenny_pricing_sub', false],
        ['lenny_contact_v', 'lenny_contact_sub', false],
        ['lenny_ownership_v', 'lenny_ownership_sub', false],
        ['lenny_recurring_v', 'lenny_recurring_sub', false],
        ['lenny_reviews_v', 'lenny_reviews_sub', true],
        ['lenny_reply_v', 'lenny_reply_sub', false],
        ['lenny_langs_v', null, false],
    ];

    /** @param array<string, Competitor> $competitors */
    private function __construct(
        private array $competitors,
        private string $directory,
    ) {}

    /** Loads `<directory>/competitors.php`; a missing directory or file yields an empty catalog. */
    public static function load(string $directory): self
    {
        $file = $directory . '/competitors.php';
        if (!is_dir($directory) || !is_file($file)) {
            return new self([], $directory);
        }

        return self::fromArray(require $file, $directory);
    }

    /** Validates raw entries; a malformed entry fails loudly instead of rendering a broken page. */
    public static function fromArray(mixed $raw, string $directory): self
    {
        if (!is_array($raw)) {
            throw new LogicException('The competitor catalog must return an array keyed by competitor id.');
        }

        $competitors = [];
        $owners = [];
        foreach ($raw as $id => $entry) {
            if (!is_string($id) || preg_match(self::ID_PATTERN, $id) !== 1 || !is_array($entry)) {
                throw new LogicException(sprintf('Competitor "%s" has an invalid id or entry.', (string) $id));
            }
            $competitors[$id] = self::entry($id, $entry);
            // A slug resolves to exactly one entry, whatever its locale.
            foreach ($competitors[$id]['slugs'] as $slug) {
                if (isset($owners[$slug]) && $owners[$slug] !== $id) {
                    throw new LogicException(sprintf('Slug "%s" is used by "%s" and "%s".', $slug, $owners[$slug], $id));
                }
                $owners[$slug] = $id;
            }
        }

        return new self($competitors, $directory);
    }

    /** @return list<string> */
    public function ids(): array
    {
        return array_keys($this->competitors);
    }

    public function has(string $id): bool
    {
        return isset($this->competitors[$id]);
    }

    /** Resolves a slug of any locale to its competitor id, or null when none owns it. */
    public function resolveId(string $slug): ?string
    {
        foreach ($this->competitors as $id => $competitor) {
            foreach ($competitor['slugs'] as $localeSlug) {
                if ($slug !== '' && $localeSlug === $slug) {
                    return $id;
                }
            }
        }

        return null;
    }

    public function name(string $id): string
    {
        return $this->get($id)['name'];
    }

    public function slug(string $id, string $locale): string
    {
        $slugs = $this->get($id)['slugs'];

        return $slugs[$locale] ?? $slugs[self::FALLBACK_LOCALE];
    }

    /** Absolute path of the competitor's social card for a locale, or null when none was generated. */
    public function cardPath(string $id, string $locale): ?string
    {
        // The path is built only from the catalog's own key and a fixed locale, never from the caller's strings.
        $knownId = null;
        foreach (array_keys($this->competitors) as $key) {
            if ($key === $id) {
                $knownId = $key;
            }
        }
        $knownLocale = match ($locale) {
            'en' => 'en',
            'fr' => 'fr',
            'nl' => 'nl',
            'de' => 'de',
            default => null,
        };
        if ($knownId === null || $knownLocale === null) {
            return null;
        }
        $path = sprintf('%s/og/competitor_%s.%s.png', $this->directory, $knownId, $knownLocale);

        return is_file($path) ? $path : null;
    }

    /**
     * Everything the template renders, as plain strings.
     *
     * @return array{
     *     id: string, name: string, meta_title: string, meta_desc: string, h1: string, lead: string,
     *     header: array{comp_name: string, comp_who: string, comp_wholabel: string},
     *     rows: list<array{
     *         crit: string, why: string,
     *         lenny: array{v: string, sub: ?string, pill: bool, scope: ?string},
     *         comp: array{nc: bool, v: string, sub: ?string, pill: bool, scope: ?string}
     *     }>,
     *     sources: list<Source>, note: string,
     *     common: array{p1: string, p2: string, p3: string},
     *     faq: list<array{q: string, a: string}>
     * }
     */
    public function viewModel(TranslatorInterface $t, string $id, string $locale): array
    {
        $c = $this->get($id);
        $name = $c['name'];
        $place = $c['place'];
        $text = fn (string $key): string => $this->text($t, $c, $key, $locale);

        return [
            'id' => $id,
            'name' => $name,
            'meta_title' => sprintf($text('meta_title'), $name),
            'meta_desc' => sprintf($text('meta_desc'), $name),
            'h1' => sprintf($text('h1'), $name),
            // Name and place only: the form word stays in the column header, so no gendered article is needed.
            'lead' => sprintf($text('lead'), $name, $place),
            'header' => [
                'comp_name' => $name,
                'comp_who' => $text('form_' . $c['form']) . ' · ' . $place,
                'comp_wholabel' => mb_strtolower($name) . ' //',
            ],
            'rows' => $this->rows($c, $text),
            'sources' => array_map(
                static fn (array $s): array => [
                    'label' => $s['label'] === '#google' ? $text('src_google') : $s['label'],
                    'url' => $s['url'],
                ],
                $c['sources'],
            ),
            'note' => sprintf($text('cmp_note'), $name),
            'common' => [
                'p1' => sprintf($text('common_p1'), $name),
                'p2' => sprintf($text('common_p2'), $text($c['common'])),
                'p3' => $text('common_p3'),
            ],
            'faq' => [
                ['q' => sprintf($text('faq_migrate_q'), $name), 'a' => $text('faq_migrate_a')],
                ['q' => $text('faq_online_q'), 'a' => $text('faq_online_a')],
                ['q' => $text('faq_data_q'), 'a' => $text('faq_data_a')],
                ['q' => sprintf($text('faq_best_q'), $name), 'a' => sprintf($text('faq_best_a'), $name)],
            ],
        ];
    }

    /**
     * @param Competitor $c
     * @param \Closure(string): string $text
     * @return list<array{
     *     crit: string, why: string,
     *     lenny: array{v: string, sub: ?string, pill: bool, scope: ?string},
     *     comp: array{nc: bool, v: string, sub: ?string, pill: bool, scope: ?string}
     * }>
     */
    private function rows(array $c, \Closure $text): array
    {
        $rows = [];
        foreach (self::CRITERIA as $i => [$critKey, $whyKey]) {
            [$ownerValue, $ownerSub, $ownerPill] = self::OWNER[$i];
            // The entry-price scope appears on the pricing row only, so prices are compared at stated scopes.
            $isPricing = $critKey === 'crit_pricing_title';
            $cell = $c['cells'][$i];

            if ($cell['kind'] === 'nc') {
                $comp = ['nc' => true, 'v' => $text('nc'), 'sub' => $text($cell['v']), 'pill' => true];
            } else {
                $sub = $cell['sub'];
                // One published review reads as a singular.
                if ($sub === 'sub_reviews_count' && ($cell['subArgs'][0] ?? null) === '1') {
                    $sub = 'sub_reviews_count_one';
                }
                $comp = [
                    'nc' => false,
                    'v' => self::fill($text($cell['v']), $cell['vArgs']),
                    'sub' => $sub === null ? null : self::fill($text($sub), $cell['subArgs']),
                    'pill' => true,
                ];
            }
            $comp['scope'] = $isPricing && $c['pricing_scope'] !== null ? $text($c['pricing_scope']) : null;

            $rows[] = [
                'crit' => $text($critKey),
                'why' => $text($whyKey),
                'lenny' => [
                    'v' => $text($ownerValue),
                    'sub' => $ownerSub !== null ? $text($ownerSub) : null,
                    'pill' => $ownerPill,
                    'scope' => $isPricing ? $text('lenny_pricing_scope') : null,
                ],
                'comp' => $comp,
            ];
        }

        return $rows;
    }

    /**
     * A competitor's own sentences come from its entry; shared scaffolding comes from the catalog.
     *
     * @param Competitor $c
     */
    private function text(TranslatorInterface $t, array $c, string $key, string $locale): string
    {
        return $c['texts'][$locale][$key]
            ?? $c['texts'][self::FALLBACK_LOCALE][$key]
            ?? $t->translate('competitors.' . $key, [], $locale);
    }

    /**
     * Only filled templates go through vsprintf: a literal % in an argument-free string stays as is.
     *
     * @param list<string> $args
     */
    private static function fill(string $template, array $args): string
    {
        return $args === [] ? $template : vsprintf($template, $args);
    }

    /** @return Competitor */
    private function get(string $id): array
    {
        return $this->competitors[$id] ?? throw new LogicException(sprintf('Unknown competitor "%s".', $id));
    }

    /**
     * @param array<mixed> $e
     * @return Competitor
     */
    private static function entry(string $id, array $e): array
    {
        $string = static function (mixed $v, string $field) use ($id): string {
            return is_string($v) && $v !== ''
                ? $v
                : throw new LogicException(sprintf('Competitor "%s": "%s" must be a non-empty string.', $id, $field));
        };
        $strings = static function (mixed $v, string $field) use ($id): array {
            if (!is_array($v) || !array_is_list($v)) {
                throw new LogicException(sprintf('Competitor "%s": "%s" must be a list of strings.', $id, $field));
            }
            $out = [];
            foreach ($v as $item) {
                $out[] = is_string($item) ? $item : throw new LogicException(sprintf('Competitor "%s": "%s" must be a list of strings.', $id, $field));
            }

            return $out;
        };
        $map = static function (mixed $v, string $field) use ($id, $string): array {
            if (!is_array($v)) {
                throw new LogicException(sprintf('Competitor "%s": "%s" must be a map of strings.', $id, $field));
            }
            $out = [];
            foreach ($v as $key => $value) {
                $out[$string($key, $field)] = $string($value, $field . '.' . (string) $key);
            }

            return $out;
        };

        $slugs = $map($e['slugs'] ?? null, 'slugs');
        if (!isset($slugs[self::FALLBACK_LOCALE])) {
            throw new LogicException(sprintf('Competitor "%s" needs an English slug.', $id));
        }
        foreach ($slugs as $locale => $slug) {
            if (preg_match('/^[a-z]{2}\z/', $locale) !== 1 || preg_match(self::ID_PATTERN, $slug) !== 1) {
                throw new LogicException(sprintf('Competitor "%s" has an invalid slug for "%s".', $id, $locale));
            }
        }

        $rawCells = $e['cells'] ?? null;
        if (!is_array($rawCells) || !array_is_list($rawCells) || count($rawCells) !== count(self::CRITERIA)) {
            throw new LogicException(sprintf('Competitor "%s" needs exactly %d cells.', $id, count(self::CRITERIA)));
        }
        $cells = [];
        foreach ($rawCells as $cell) {
            $kind = is_array($cell) ? ($cell['kind'] ?? null) : null;
            if (!is_array($cell) || ($kind !== 'nc' && $kind !== 'fact')) {
                throw new LogicException(sprintf('Competitor "%s": a cell must be of kind "nc" or "fact".', $id));
            }
            $sub = $cell['sub'] ?? null;
            $cells[] = [
                'kind' => $kind,
                'v' => $string($cell['v'] ?? null, 'cells.v'),
                'vArgs' => $strings($cell['vArgs'] ?? [], 'cells.vArgs'),
                'sub' => $sub === null ? null : $string($sub, 'cells.sub'),
                'subArgs' => $strings($cell['subArgs'] ?? [], 'cells.subArgs'),
            ];
        }

        $rawSources = $e['sources'] ?? null;
        if (!is_array($rawSources) || !array_is_list($rawSources) || $rawSources === []) {
            throw new LogicException(sprintf('Competitor "%s" needs at least one dated source.', $id));
        }
        $sources = [];
        foreach ($rawSources as $source) {
            $url = is_array($source) ? ($source['url'] ?? null) : null;
            if (!is_array($source) || ($url !== null && (!is_string($url) || preg_match('#^https?://#', $url) !== 1))) {
                throw new LogicException(sprintf('Competitor "%s" has a malformed source.', $id));
            }
            $sources[] = ['label' => $string($source['label'] ?? null, 'sources.label'), 'url' => $url];
        }

        $texts = [];
        $rawTexts = $e['texts'] ?? [];
        if (!is_array($rawTexts)) {
            throw new LogicException(sprintf('Competitor "%s": "texts" must be a map of locales.', $id));
        }
        foreach ($rawTexts as $locale => $entries) {
            $texts[$string($locale, 'texts')] = $map($entries, 'texts.' . (string) $locale);
        }

        $scope = $e['pricing_scope'] ?? null;

        return [
            'slugs' => $slugs,
            'name' => $string($e['name'] ?? null, 'name'),
            'form' => $string($e['form'] ?? null, 'form'),
            'place' => $string($e['place'] ?? null, 'place'),
            'common' => $string($e['common'] ?? null, 'common'),
            'pricing_scope' => $scope === null ? null : $string($scope, 'pricing_scope'),
            'cells' => $cells,
            'sources' => $sources,
            'texts' => $texts,
        ];
    }
}
