<?php

declare(strict_types=1);

return [
    'default_locale' => env('APP_LOCALE', 'en'),
    'supported_locales' => ['en', 'fr', 'nl', 'de'],
    'fallback_locales' => ['en'],
    'catalog_path' => resource_path('lang'),
    'url_strategy' => 'path_prefix',
    'default_locale_in_url' => false,
    'canonical_redirect' => true,

    // Unprefixed URLs are always English, never chosen by Accept-Language: otherwise a fr/nl/de browser would be
    // redirected away from every English URL. Negotiation happens only at the bare root "/" (HomeController).
    'negotiate_unprefixed_locale' => false,

    'localized_slugs' => [
        'development' => ['fr' => 'developpement', 'nl' => 'ontwikkeling', 'de' => 'entwicklung'],
        'development/case-studies' => ['fr' => 'developpement/etudes-de-cas', 'nl' => 'ontwikkeling/casestudies', 'de' => 'entwicklung/fallstudien'],
        'development/clients' => ['fr' => 'developpement/clients', 'nl' => 'ontwikkeling/klanten', 'de' => 'entwicklung/kunden'],
        'development/open-source' => ['fr' => 'developpement/open-source', 'nl' => 'ontwikkeling/open-source', 'de' => 'entwicklung/open-source'],
        'development/services' => ['fr' => 'developpement/services', 'nl' => 'ontwikkeling/diensten', 'de' => 'entwicklung/leistungen'],
        'development/stack' => ['fr' => 'developpement/stack', 'nl' => 'ontwikkeling/stack', 'de' => 'entwicklung/stack'],
        'development/tech-stack' => ['fr' => 'developpement/stack-technique', 'nl' => 'ontwikkeling/tech-stack', 'de' => 'entwicklung/tech-stack'],
        'development/uses' => ['fr' => 'developpement/outils', 'nl' => 'ontwikkeling/gereedschap', 'de' => 'entwicklung/werkzeuge'],
        'development/free-migration' => ['fr' => 'developpement/migration-gratuite', 'nl' => 'ontwikkeling/gratis-migratie', 'de' => 'entwicklung/kostenlose-migration'],
        'development/support' => ['fr' => 'developpement/support', 'nl' => 'ontwikkeling/support', 'de' => 'entwicklung/support'],
        'development/plans' => ['fr' => 'developpement/plans', 'nl' => 'ontwikkeling/plannen', 'de' => 'entwicklung/pakete'],
        'development/web-developer-belgium' => ['fr' => 'developpement/developpeur-web-belgique', 'nl' => 'ontwikkeling/webontwikkelaar-belgie', 'de' => 'entwicklung/webentwickler-belgien'],
        'development/articles' => ['fr' => 'developpement/articles', 'nl' => 'ontwikkeling/artikelen', 'de' => 'entwicklung/artikel'],

        'photography' => ['fr' => 'photographie', 'nl' => 'fotografie', 'de' => 'fotografie'],
        'photography/portfolio' => ['fr' => 'photographie/portfolio', 'nl' => 'fotografie/portfolio', 'de' => 'fotografie/portfolio'],
        'photography/clients' => ['fr' => 'photographie/clients', 'nl' => 'fotografie/klanten', 'de' => 'fotografie/kunden'],
        'photography/galleries' => ['fr' => 'photographie/galeries', 'nl' => 'fotografie/galerijen', 'de' => 'fotografie/galerien'],
        'photography/behind-the-scenes' => ['fr' => 'photographie/coulisses', 'nl' => 'fotografie/achter-de-schermen', 'de' => 'fotografie/hinter-den-kulissen'],
        'photography/services' => ['fr' => 'photographie/services', 'nl' => 'fotografie/diensten', 'de' => 'fotografie/leistungen'],
        'photography/articles' => ['fr' => 'photographie/articles', 'nl' => 'fotografie/artikelen', 'de' => 'fotografie/artikel'],
        'photography/deliveries' => ['fr' => 'photographie/livraisons', 'nl' => 'fotografie/leveringen', 'de' => 'fotografie/lieferungen'],
        'photography/quote' => ['fr' => 'photographie/devis', 'nl' => 'fotografie/offerte', 'de' => 'fotografie/angebot'],

        'explore' => ['fr' => 'exploration', 'nl' => 'verkennen', 'de' => 'erkunden'],
        'explore/portfolio' => ['fr' => 'exploration/portfolio', 'nl' => 'verkennen/portfolio', 'de' => 'erkunden/portfolio'],
        'explore/clients' => ['fr' => 'exploration/clients', 'nl' => 'verkennen/klanten', 'de' => 'erkunden/kunden'],
        'explore/locations' => ['fr' => 'exploration/lieux', 'nl' => 'verkennen/locaties', 'de' => 'erkunden/standorte'],
        'explore/gear' => ['fr' => 'exploration/equipement', 'nl' => 'verkennen/uitrusting', 'de' => 'erkunden/ausruestung'],
        'explore/articles' => ['fr' => 'exploration/articles', 'nl' => 'verkennen/artikelen', 'de' => 'erkunden/artikel'],
        'explore/services' => ['fr' => 'exploration/services', 'nl' => 'verkennen/diensten', 'de' => 'erkunden/leistungen'],
        // Prefix only, no landing route: it localizes /explore/disciplines, and DisciplineController appends the
        // per-locale discipline slug.
        'explore/disciplines' => ['fr' => 'exploration/disciplines', 'nl' => 'verkennen/disciplines', 'de' => 'erkunden/disziplinen'],

        // Legacy quote slugs, kept so the quote.redirect route still 301s every localized old URL to the plans page.
        'development/quote' => ['fr' => 'developpement/devis', 'nl' => 'ontwikkeling/offerte', 'de' => 'entwicklung/angebot'],
        'about' => ['fr' => 'a-propos', 'nl' => 'over', 'de' => 'ueber'],
        'contact' => ['fr' => 'contact', 'nl' => 'contact', 'de' => 'kontakt'],
        'colophon' => ['fr' => 'colophon', 'nl' => 'colofon', 'de' => 'kolophon'],
        'legal' => ['fr' => 'mentions-legales', 'nl' => 'juridisch', 'de' => 'rechtliches'],
        'terms-of-sale' => ['fr' => 'conditions-generales-de-vente', 'nl' => 'algemene-voorwaarden', 'de' => 'agb'],
        'accessibility' => ['fr' => 'accessibilite', 'nl' => 'toegankelijkheid', 'de' => 'barrierefreiheit'],
        'privacy' => ['fr' => 'politique-confidentialite', 'nl' => 'privacybeleid', 'de' => 'datenschutzerklaerung'],
        'sitemap' => ['fr' => 'plan-du-site', 'nl' => 'sitemap', 'de' => 'sitemap'],
        'status' => ['fr' => 'statut', 'nl' => 'status', 'de' => 'status'],
        'clients' => ['fr' => 'clients', 'nl' => 'klanten', 'de' => 'kunden'],
        'testimonials' => ['fr' => 'temoignages', 'nl' => 'getuigenissen', 'de' => 'referenzen'],
        'service-areas' => ['fr' => 'zones-desservies', 'nl' => 'werkgebied', 'de' => 'einsatzgebiete'],
        'press' => ['fr' => 'presse', 'nl' => 'pers', 'de' => 'presse'],
        'frequently-asked-questions' => ['fr' => 'foire-aux-questions', 'nl' => 'veelgestelde-vragen', 'de' => 'haeufige-fragen'],
    ],
];
