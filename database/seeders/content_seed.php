<?php

declare(strict_types=1);

/**
 * Seeds only facts already stated on the site, no invented data; idempotent, it clears its own rows first.
 * Credentials come from the DB_* environment variables: run it through database/seed.php, which loads .env.
 */

$dsn = sprintf(
    'pgsql:host=%s;port=%s;dbname=%s',
    getenv('DB_HOST') ?: '127.0.0.1',
    getenv('DB_PORT') ?: '5432',
    getenv('DB_DATABASE') ?: 'lennyobez',
);
$pdo = new PDO($dsn, getenv('DB_USERNAME') ?: 'lennyobez_app', getenv('DB_PASSWORD') ?: '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

// Each lookup follows a write to the same row, so no row, or an id that is neither an integer nor a digit string
// (the driver's two forms), is a broken seed that stops here instead of linking children to id 0.
$toId = static function (mixed $id, string $what): int {
    if (is_string($id) && preg_match('/^\d+$/', $id) === 1) {
        $id = (int) $id;
    }
    if (!is_int($id)) {
        throw new UnexpectedValueException('Expected an integer id for ' . $what . '.');
    }

    return $id;
};
$fetchId = static function (string $sql) use ($pdo, $toId): int {
    $statement = $pdo->query($sql);
    if ($statement === false) {
        throw new RuntimeException('Query failed: ' . $sql);
    }

    return $toId($statement->fetchColumn(), $sql);
};

// Open source, featured on /development/open-source. Children are deleted first: the translation foreign keys
// are not ON DELETE CASCADE.
$pdo->exec("DELETE FROM oss_project_translations WHERE oss_project_id IN (SELECT id FROM oss_projects WHERE slug = 'pulsar')");
$pdo->exec("DELETE FROM oss_projects WHERE slug = 'pulsar'");
$pdo->exec("INSERT INTO oss_projects (slug, name, url, language, stars, is_featured, status, sort) VALUES ('pulsar', 'Pulsar', 'https://github.com/LennyObez', 'PHP', NULL, TRUE, 'published', 0)");
$ossId = $fetchId("SELECT id FROM oss_projects WHERE slug = 'pulsar'");
$ossDesc = [
    'en' => 'The PHP 8.5 framework behind this site: routing, native i18n, security and resilience built in, no CMS. Built in the open.',
    'fr' => "Le framework PHP 8.5 derrière ce site : routage, i18n natif, sécurité et résilience intégrées, sans CMS. Développé à découvert.",
    'nl' => 'Het PHP 8.5-framework achter deze site: routing, native i18n, ingebouwde beveiliging en veerkracht, zonder CMS. In de openbaarheid gebouwd.',
    'de' => 'Das PHP-8.5-Framework hinter dieser Seite: Routing, natives i18n, eingebaute Sicherheit und Resilienz, ohne CMS. Quelloffen entwickelt.',
];
$st = $pdo->prepare('INSERT INTO oss_project_translations (oss_project_id, locale, description) VALUES (:id, :loc, :d)');
foreach ($ossDesc as $loc => $d) {
    $st->execute([':id' => $ossId, ':loc' => $loc, ':d' => $d]);
}

$pdo->exec("INSERT INTO technologies (slug, name) VALUES ('laravel', 'Laravel') ON CONFLICT (slug) DO NOTHING");
$techId = $fetchId("SELECT id FROM technologies WHERE slug = 'laravel'");

/**
 * Every table referencing `projects` is ON DELETE RESTRICT and two of them have translation children, so a
 * project can only be deleted once that tree is unwound.
 */
$purgeProject = static function (string $slug) use ($pdo): void {
    $sub = "(SELECT id FROM projects WHERE slug = " . $pdo->quote($slug) . ")";

    // The two child tables name their foreign key differently (fact_id, project_screenshot_id).
    $children = [
        'project_fact_translations' => ['fact_id', 'project_facts'],
        'project_screenshot_translations' => ['project_screenshot_id', 'project_screenshots'],
    ];
    foreach ($children as $child => [$fk, $parent]) {
        $pdo->exec("DELETE FROM $child WHERE $fk IN (SELECT id FROM $parent WHERE project_id IN $sub)");
    }
    foreach (['project_facts', 'project_screenshots', 'project_press', 'project_technology', 'project_translations'] as $table) {
        $pdo->exec("DELETE FROM $table WHERE project_id IN $sub");
    }
    $pdo->exec("DELETE FROM project_related WHERE project_id IN $sub OR related_project_id IN $sub");
    $pdo->exec("DELETE FROM projects WHERE slug = " . $pdo->quote($slug));
};

// The projects below are recreated on every run, so their client_id is resolved again from the slug, or the card
// loses the client logo it falls back to.
$clientIdBySlug = static function (string $slug) use ($pdo, $toId): ?int {
    $st = $pdo->prepare('SELECT id FROM clients WHERE slug = :s');
    $st->execute([':s' => $slug]);
    $id = $st->fetchColumn();

    return $id === false ? null : $toId($id, 'client ' . $slug);
};

$purgeProject('site-gebel');
$pdo->prepare("INSERT INTO projects (slug, role, year, url, image, is_featured, status, sort, client_id)
     VALUES ('site-gebel', 'Full-stack developer & webmaster', 2024, 'https://gebel.be', NULL, TRUE, 'published', 0, :c)")
    ->execute([':c' => $clientIdBySlug('iwc-elections')]);
$projId = $fetchId("SELECT id FROM projects WHERE slug = 'site-gebel'");
$projTr = [
    'en' => ['gebel.be', 'Belgian polling-bureau platform. Laravel, peaks around 4,500 visitors a day on election day.'],
    'fr' => ['gebel.be', "Plateforme belge pour les bureaux de vote. Laravel, pics d'environ 4 500 visiteurs par jour le jour des élections."],
    'nl' => ['gebel.be', 'Belgisch platform voor stembureaus. Laravel, pieken van zo\'n 4.500 bezoekers per dag op verkiezingsdag.'],
    'de' => ['gebel.be', 'Belgische Plattform für Wahlbüros. Laravel, Spitzen von rund 4.500 Besuchern pro Tag am Wahltag.'],
];
$st = $pdo->prepare('INSERT INTO project_translations (project_id, locale, title, excerpt) VALUES (:id, :loc, :t, :e)');
foreach ($projTr as $loc => $v) {
    $st->execute([':id' => $projId, ':loc' => $loc, ':t' => $v[0], ':e' => $v[1]]);
}
$pdo->prepare('INSERT INTO project_technology (project_id, technology_id, sort) VALUES (:p, :t, 0)')->execute([':p' => $projId, ':t' => $techId]);

// The adoption figure cited on the development index belongs to this project, whose row must exist for that
// link to resolve.
$purgeProject('site-iwc-procurations');
$pdo->prepare("INSERT INTO projects (slug, role, year, url, image, is_featured, status, sort, client_id)
     VALUES ('site-iwc-procurations', 'Full-stack developer & webmaster', 2024, 'https://iwc-procurations.be', NULL, TRUE, 'published', 1, :c)")
    ->execute([':c' => $clientIdBySlug('iwc-elections')]);
$procId = $fetchId("SELECT id FROM projects WHERE slug = 'site-iwc-procurations'");
$procTr = [
    'en' => ['iwc-procurations.be', 'Proxy-voting encoding platform for the 2024 Belgian elections. Laravel 11, adopted by 63 of the 133 municipalities concerned.'],
    'fr' => ['iwc-procurations.be', 'Plateforme d’encodage des procurations de vote pour les élections belges de 2024. Laravel 11, adoptée par 63 des 133 communes concernées.'],
    'nl' => ['iwc-procurations.be', 'Platform voor het encoderen van volmachten voor de Belgische verkiezingen van 2024. Laravel 11, ingevoerd door 63 van de 133 betrokken gemeenten.'],
    'de' => ['iwc-procurations.be', 'Plattform zur Erfassung von Wahlvollmachten für die belgischen Wahlen 2024. Laravel 11, von 63 der 133 betroffenen Gemeinden eingeführt.'],
];
foreach ($procTr as $loc => $v) {
    $st->execute([':id' => $procId, ':loc' => $loc, ':t' => $v[0], ':e' => $v[1]]);
}
$pdo->prepare('INSERT INTO project_technology (project_id, technology_id, sort) VALUES (:p, :t, 0)')->execute([':p' => $procId, ':t' => $techId]);

// Intermediaries each engagement went through, upserted by slug; the role is a slug translated in the view.
$intermediaries = [
    // slug, name, enterprise_number, role
    ['obez-lenny-ind', 'Obez, Lenny Ind.',                       'BE 0713.634.146', 'freelance'],
    ['ynnovasport',    'YnnovaSport.be SRL',                     'BE 0502.881.157', 'employee'],
    ['eteamsys',       'eTeamsys SRL',                           'BE 0812.368.367', 'employee'],
    ['belgapubs',      'Belgapubs ASBL',                         'BE 0507.662.762', 'manager'],
    ['oficolux',       'Oficolux S.à r.l.',                      'RCS LU B228548',  'manager'],
    ['iwc',            'Imprimerie Wallonne des Communes SA',    'BE 0404.243.936', 'employee'],
    ['prism3',         'PRISM3 SRL',                             'BE 0679.574.179', 'employee'],
];
$interId = [];
$stInter = $pdo->prepare(
    'INSERT INTO intermediaries (slug, name, enterprise_number, role, sort)
     VALUES (:slug, :name, :num, :role, :sort)
     ON CONFLICT (slug) DO UPDATE SET name = EXCLUDED.name, enterprise_number = EXCLUDED.enterprise_number, role = EXCLUDED.role, sort = EXCLUDED.sort
     RETURNING id'
);
foreach ($intermediaries as $i => [$slug, $name, $num, $role]) {
    $stInter->execute([':slug' => $slug, ':name' => $name, ':num' => $num, ':role' => $role, ':sort' => $i]);
    $interId[$slug] = $toId($stInter->fetchColumn(), 'intermediary ' . $slug);
}

// FOREM sector taxonomy, keyed by slug: French is canonical, the other locales are translations.
$forem = [
    'automobile'       => ['fr'=>'Automobile','en'=>'Automotive','nl'=>'Automotive','de'=>'Automobil'],
    'finance'          => ['fr'=>'Finances, banques et assurances','en'=>'Finance, banking & insurance','nl'=>'Financiën, banken & verzekeringen','de'=>'Finanzen, Banken & Versicherungen'],
    'admin-publique'   => ['fr'=>'Administration publique','en'=>'Public administration','nl'=>'Openbaar bestuur','de'=>'Öffentliche Verwaltung'],
    'sante'            => ['fr'=>'Santé','en'=>'Healthcare','nl'=>'Gezondheidszorg','de'=>'Gesundheitswesen'],
    'education'        => ['fr'=>'Éducation et formation','en'=>'Education & training','nl'=>'Onderwijs & opleiding','de'=>'Bildung & Ausbildung'],
    'construction'     => ['fr'=>'Construction','en'=>'Construction','nl'=>'Bouw','de'=>'Bauwesen'],
    'bois'             => ['fr'=>'Bois et carton','en'=>'Wood & cardboard','nl'=>'Hout & karton','de'=>'Holz & Karton'],
    'commerce-detail'  => ['fr'=>'Commerce de détail','en'=>'Retail','nl'=>'Detailhandel','de'=>'Einzelhandel'],
    'horeca'           => ['fr'=>'Horeca','en'=>'Hospitality (Horeca)','nl'=>'Horeca','de'=>'Gastgewerbe'],
    'energie'          => ['fr'=>'Énergie, eau, assainissement et dépollution','en'=>'Energy, water & environment','nl'=>'Energie, water & milieu','de'=>'Energie, Wasser & Umwelt'],
    'genie-meca'       => ['fr'=>'Génie mécanique','en'=>'Mechanical engineering','nl'=>'Werktuigbouw','de'=>'Maschinenbau'],
    'icc'              => ['fr'=>'Industries culturelles et créatives','en'=>'Cultural & creative industries','nl'=>'Culturele & creatieve sector','de'=>'Kultur- & Kreativwirtschaft'],
    'informatique'     => ['fr'=>'Informatique','en'=>'IT','nl'=>'Informatica','de'=>'Informatik'],
    'meuble-textile'   => ['fr'=>'Meuble, textile et autres','en'=>'Furniture, textile & other','nl'=>'Meubel, textiel & overige','de'=>'Möbel, Textil & Sonstiges'],
    'pharma-chimie'    => ['fr'=>'Pharma, chimie et plastique','en'=>'Pharma, chemicals & plastics','nl'=>'Farma, chemie & kunststof','de'=>'Pharma, Chemie & Kunststoff'],
    'mineraux'         => ['fr'=>'Industries extractives, produits minéraux, verre et béton','en'=>'Minerals, glass & concrete','nl'=>'Mineralen, glas & beton','de'=>'Mineralien, Glas & Beton'],
    'svc-entreprises'  => ['fr'=>'Services aux entreprises','en'=>'Business services','nl'=>'Zakelijke dienstverlening','de'=>'Unternehmensdienstleistungen'],
    'associatif'       => ['fr'=>'Activités associatives','en'=>'Associations & non-profit','nl'=>'Verenigingsleven','de'=>'Vereinswesen'],
    'immobilier'       => ['fr'=>'Activités immobilières','en'=>'Real estate','nl'=>'Vastgoed','de'=>'Immobilien'],
];

// Every client engagement (web, communication, graphic design). Enterprise numbers come from the public business
// registers; summary stays null where the work is not documented, never invented.
// Row: [slug, name, sectorKey, intermediarySlug, enterprise_number|null, is_featured, sort, summary|null]
$devClients = [
    // Featured references (genuine web/SEO work, high confidence).
    ['nordicar',           'Volvo Nordicar',            'automobile',   'eteamsys', 'BE 0424.927.801', true, 0,
        ['fr'=>'Site web du concessionnaire Volvo.','en'=>'Website for the Volvo dealership.','nl'=>'Website voor de Volvo-dealer.','de'=>'Website für das Volvo-Autohaus.']],
    ['fn-herstal',         'FN Herstal',                'genie-meca',   'eteamsys', 'BE 0441.928.931', true, 1, null],
    ['luxinnovation',      'Luxinnovation',             'admin-publique','eteamsys', 'RCS LU C16',     true, 2,
        ['fr'=>'Développement web pour l\'agence publique d\'innovation du Luxembourg.','en'=>'Web development for Luxembourg\'s public innovation agency.','nl'=>'Webontwikkeling voor het publieke innovatieagentschap van Luxemburg.','de'=>'Webentwicklung für die öffentliche Innovationsagentur Luxemburgs.']],
    ['codipro',            'Codipro',                   'genie-meca',   'eteamsys', 'RCS LU B101659',  true, 3,
        ['fr'=>'Thème WordPress sur mesure, fidèle à la maquette Adobe XD, pour ce fabricant industriel.','en'=>'Custom WordPress theme, faithful to the Adobe XD design, for this industrial manufacturer.','nl'=>'Custom WordPress-thema, trouw aan het Adobe XD-ontwerp, voor deze industriële fabrikant.','de'=>'Maßgeschneidertes WordPress-Theme, originalgetreu zum Adobe-XD-Design, für diesen Industriehersteller.']],
    ['mery-bois',          'Méry Bois',                 'bois',         'eteamsys', 'BE 0447.723.987', true, 4, null],
    ['aderis',             'Aderis',                    'svc-entreprises','eteamsys','BE 0445.214.261',true, 5, null],
    ['myconsultation',     'MyConsultation',            'sante',        'prism3',   null,              true, 6,
        ['fr'=>'Développement de la plateforme MyConsultation.','en'=>'MyConsultation platform development.','nl'=>'Ontwikkeling van het MyConsultation-platform.','de'=>'Entwicklung der MyConsultation-Plattform.']],

    // Corporate references through a sportswear intermediary (work detail unconfirmed).
    ['bnp-paribas-fortis', 'BNP Paribas Fortis',        'finance',      'ynnovasport', 'BE 0403.199.702', false, 20, null],
    ['ku-leuven',          'KU Leuven',                 'education',    'ynnovasport', 'BE 0419.052.173', false, 21, null],
    ['chu-liege',          'CHU de Liège',              'sante',        'ynnovasport', 'BE 0232.988.060', false, 22, null],
    ['exki',               'Exki',                      'horeca',       'ynnovasport', 'BE 0472.429.986', false, 23, null],
    ['lampiris',           'Lampiris → TotalEnergies',  'energie',      'ynnovasport', 'BE 0859.655.570', false, 24, null],
    ['ethias',             'Ethias',                    'finance',      'ynnovasport', 'BE 0404.484.654', false, 25, null],
    ['sport-vlaanderen',   'Sport Vlaanderen',          'admin-publique','ynnovasport', 'BE 0248.142.826', false, 26, null],
    ['physiol',            'PhysIOL',                   'pharma-chimie','ynnovasport', 'BE 0428.242.033', false, 27, null],
    ['uplf',               'UPLF',                      'associatif',   'ynnovasport', 'BE 0438.133.558', false, 28,
        ['fr'=>'Cartes de visite et identité imprimée pour l\'union professionnelle des logopèdes (2018).','en'=>'Business cards and print identity for the francophone speech therapists\' professional union (2018).','nl'=>'Visitekaartjes en printidentiteit voor de beroepsvereniging van logopedisten (2018).','de'=>'Visitenkarten und Print-Identität für den Berufsverband der Logopäden (2018).']],

    // Further web clients through an agency, verified sector.
    ['scandia',            'Scandia',                   'automobile',   'eteamsys', 'BE 0881.852.140', false, 40,
        ['fr'=>'Site web du concessionnaire Volvo.','en'=>'Website for the Volvo dealership.','nl'=>'Website voor de Volvo-dealer.','de'=>'Website für das Volvo-Autohaus.']],
    ['centracar',          'Centracar',                 'automobile',   'eteamsys', 'BE 0464.341.077', false, 41, null],
    ['mercedes-centretoile','Mercedes-Benz CentrEtoile','automobile',   'eteamsys', 'BE 0419.946.355', false, 42,
        ['fr'=>'Nouveau site WordPress responsive et référencement (SEO) pour la concession Mercedes-Benz de Huy.','en'=>'New responsive WordPress website and SEO for the Mercedes-Benz dealership in Huy.','nl'=>'Nieuwe responsieve WordPress-website en SEO voor de Mercedes-Benz-dealer in Hoei.','de'=>'Neue responsive WordPress-Website und SEO für das Mercedes-Benz-Autohaus in Huy.']],
    ['linea-ceramica',     'Linea Ceramica',            'mineraux',     'eteamsys', 'BE 0476.568.027', false, 43, null],
    ['rives-ardentes',     'Rives Ardentes',            'construction', 'eteamsys', 'BE 0897.073.024', false, 44, null],
    ['naturhome',          'NaturHome',                 'construction', 'eteamsys', 'RCS LU B97728',   false, 45, null],
    ['dwelling',           'Dwelling',                  'construction', 'eteamsys', 'BE 0550.368.793', false, 46, null],
    ['crefilux',           'Crefilux',                  'finance',      'eteamsys', 'RCS LU B48969',   false, 47, null],

    // Freelance clients, verified sector.
    ['stan-clothes',       'Stan Clothes',              'meuble-textile','obez-lenny-ind', 'BE 0832.982.253', false, 60, null],
    ['gold-wood',          'Gold & Wood',               'meuble-textile','obez-lenny-ind', 'RCS LU B93658',   false, 61, null],
    ['jcr-bioenergy',      'JCR BioEnergy',             'energie',      'obez-lenny-ind', 'BE 0597.499.412', false, 62, null],
    ['videns',             'Videns',                    'informatique', 'obez-lenny-ind', 'BE 0697.651.912', false, 63, null],
    ['bv-store',           'BV Store',                  'commerce-detail','obez-lenny-ind','BE 0667.595.966', false, 64,
        ['fr'=>'Hébergement web et nom de domaine.','en'=>'Web hosting and domain name.','nl'=>'Webhosting en domeinnaam.','de'=>'Webhosting und Domainname.']],
    ['alfa-prevent',       'Alfa Prévent',              'svc-entreprises','obez-lenny-ind','BE 0846.678.950', false, 65,
        ['fr'=>'Développement et maintenance de quatre sites web pour ce spécialiste de la prévention.','en'=>'Development and maintenance of four websites for this prevention and safety specialist.','nl'=>'Ontwikkeling en onderhoud van vier websites voor deze preventiespecialist.','de'=>'Entwicklung und Wartung von vier Websites für diesen Präventionsspezialisten.']],

    // Graphic-design clients whose sector is documented.
    ['bubba-ride',         'Bubba Ride',                'meuble-textile','belgapubs', 'BE 0544.593.533', false, 80,
        ['fr'=>'Identité visuelle complète : logo, bâches, flyers, annonce magazine et film adhésif.','en'=>'Full visual identity: logo, banners, flyers, magazine ad and adhesive film.','nl'=>'Volledige huisstijl: logo, spandoeken, flyers, magazineadvertentie en plakfolie.','de'=>'Komplettes Erscheinungsbild: Logo, Banner, Flyer, Magazinanzeige und Klebefolie.']],
    ['grandmaison',        'Atelier d\'Architecture Emmanuel Grandmaison', 'construction', 'belgapubs', 'BE 0897.329.974', false, 81, null],
    ['dn-clotures',        'DN-Clôtures',               'construction', 'belgapubs', 'BE 0536.607.661', false, 82,
        ['fr'=>'Conception d\'un pack de services publicitaires pour cette entreprise de clôtures.','en'=>'Design of an advertising services package for this fencing company.','nl'=>'Ontwerp van een pakket reclamediensten voor dit omheiningsbedrijf.','de'=>'Gestaltung eines Werbedienstleistungspakets für dieses Zaunbauunternehmen.']],
    ['century-21',         'Century 21',                'immobilier',   'belgapubs', 'BE 0451.724.941', false, 83,
        ['fr'=>'Modernisation de leur bibliothèque d\'assets en formats réutilisables, pour une chaîne de production plus fluide.','en'=>'Modernisation of their asset library into reusable formats, for a smoother production pipeline.','nl'=>'Modernisering van hun assetbibliotheek naar herbruikbare formaten, voor een vlottere productieketen.','de'=>'Modernisierung ihrer Asset-Bibliothek in wiederverwendbare Formate, für eine reibungslosere Produktionskette.']],
];
// Retire slugs that were replaced by the actual contracting entities.
foreach (['volvo'] as $retired) {
    $pdo->exec("DELETE FROM client_translations WHERE client_id IN (SELECT id FROM clients WHERE slug = '$retired')");
    $pdo->exec("DELETE FROM clients WHERE slug = '$retired'");
}

/**
 * UPSERT by slug, never DELETE + INSERT: a reinserted client would get a new id and detach every project pointing
 * at it. RETURNING id gives the row id whether it was inserted or updated.
 */
$stTr = $pdo->prepare('INSERT INTO client_translations (client_id, locale, sector, summary) VALUES (:id, :loc, :s, :sum)');
$stClient = $pdo->prepare(
    "INSERT INTO clients (slug, name, world, is_featured, status, sort, enterprise_number, intermediary_id)
     VALUES (:slug, :name, 'development', :feat, 'published', :sort, :num, :inter)
     ON CONFLICT (slug) DO UPDATE SET
         name = EXCLUDED.name, world = EXCLUDED.world, is_featured = EXCLUDED.is_featured,
         status = EXCLUDED.status, sort = EXCLUDED.sort,
         enterprise_number = EXCLUDED.enterprise_number, intermediary_id = EXCLUDED.intermediary_id
     RETURNING id"
);
$stDelTr = $pdo->prepare('DELETE FROM client_translations WHERE client_id = :id');
foreach ($devClients as [$slug, $name, $sectorKey, $inter, $num, $featured, $sort, $summary]) {
    $stClient->execute([
        ':slug' => $slug, ':name' => $name, ':feat' => $featured ? 'true' : 'false',
        ':sort' => $sort, ':num' => $num, ':inter' => $interId[$inter] ?? null,
    ]);
    $cId = $toId($stClient->fetchColumn(), 'client ' . $slug);
    // Translations are replaced wholesale, but the client row (and its id) survives.
    $stDelTr->execute([':id' => $cId]);
    foreach ($forem[$sectorKey] as $loc => $sector) {
        $stTr->execute([':id' => $cId, ':loc' => $loc, ':s' => $sector, ':sum' => $summary[$loc] ?? null]);
    }
}

$featuredCount = count(array_filter($devClients, static fn ($c) => $c[5]));
echo 'seeded: oss_projects(pulsar)=' . $ossId . ', projects(site-gebel)=' . $projId . ', technologies(laravel)=' . $techId
    . ', intermediaries=' . count($intermediaries) . ', clients=' . count($devClients) . " ($featuredCount featured)\n";
