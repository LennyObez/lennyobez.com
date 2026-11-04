<?php

declare(strict_types=1);

namespace App\View;

use Pulsar\I18n\Locale\LocalizedUrlGenerator;
use Pulsar\I18n\TranslatorInterface;
use Pulsar\View\Engine\ViewContext;

/**
 * View composer for 'errors.*': error pages render without a controller, so this supplies the localized
 * navigation the header and footer need. The locale middleware has already set the translator's locale
 * by the time an error renders. Registered in routes/web.php.
 */
final readonly class ErrorPagesComposer
{
    public function __construct(
        private TranslatorInterface $translator,
        private LocalizedUrlGenerator $urls,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function __invoke(ViewContext $context): array
    {
        $locale = $this->translator->locale;
        $navigation = new Navigation($this->translator, $this->urls);
        $nav = $navigation->build($locale);

        // An error URL has no localized equivalent, so the language switcher
        // sends the visitor to that language's home.
        $localeUrls = [];
        foreach (['en', 'fr', 'nl', 'de'] as $code) {
            $localeUrls[$code] = $this->urls->route('home', [], $code);
        }

        return [
            'localeUrls' => $localeUrls,
            'locale' => $locale,
            'theme' => $this->theme(),
            'section' => 'neutral',
            'megaWorlds' => $nav['worlds'],
            'megaLabels' => $nav['labels'],
            'navJson' => $navigation->json($nav),
            'sectionBar' => [
                'world' => 'Lenny Obez',
                'tagline' => '',
                'links' => $navigation->generalLinks($locale),
            ],
        ];
    }

    /**
     * The error page's theme, same rule as PageController::theme(). No ServerRequest reaches a composer,
     * so the cookie is read from the superglobal; rendering it server-side keeps the strict CSP free of
     * inline script.
     */
    private function theme(): string
    {
        /** @var mixed $cookie */
        $cookie = $_COOKIE['theme'] ?? null;

        return $cookie === 'light' ? 'light' : 'dark';
    }
}
