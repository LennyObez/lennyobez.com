<?php

declare(strict_types=1);

namespace App\Support;

use function array_keys;

/**
 * Local city pages, one genuinely differentiated page per city and world, kept here so adding a city is one
 * array entry with no controller or template change. Slugs differ per locale, so canonical and hreflang
 * URLs are built from them; the copy is hand-written around a real local angle, never a swapped name.
 */
final class ServiceAreas
{
    /**
     * Canonical id => area definition.
     *
     * @var array<string, array{
     *     world: string,
     *     city: string,
     *     slugs: array<string, string>,
     *     content: array<string, array{
     *         h1: string, meta: string, intro: string, local_heading: string,
     *         local: string, offers: list<string>, proof: string, cta_heading: string,
     *         site_heading?: string, site_body?: string,
     *         site_plans_label?: string, site_migration_label?: string
     *     }>
     * }>
     */
    private const array AREAS = [
        'huy' => [
            'world' => 'development',
            'city' => 'Huy',
            'slugs' => [
                'fr' => 'developpeur-web-huy',
                'en' => 'web-developer-huy',
                // Dutch uses the exonym "Hoei", as everywhere on the site; the former slug 301s
                // here (LEGACY_CITY_SLUGS).
                'nl' => 'webontwikkelaar-hoei',
                'de' => 'webentwickler-huy',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web et création de site internet à Huy",
                    'meta' => "Développeur web indépendant à Huy : création de site internet, refonte et applications sur mesure pour les indépendants, PME et institutions de la région, avec intervention sur place.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant établi à Huy. Je conçois et développe des sites sur mesure, des applications et des plateformes web pour les indépendants, les PME et les institutions de la région. Huy est mon port d’attache, donc je travaille sur place, sans frais de déplacement en ville.",
                    'local_heading' => "Ancré à Huy",
                    'local' => "Huy occupe une position centrale sur la Meuse, entre Liège et Namur, au cœur de la province de Liège. C’est une ville à taille humaine où je connais le tissu local des commerces, des indépendants et des associations. J’interviens directement sur place pour cadrer un projet autour d’un café, et je couvre naturellement les communes voisines de Wanze, Amay et Andenne. Cette proximité change la façon de travailler : une réunion rapide vaut souvent mieux qu’un long échange de courriels.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "Mon travail dépasse largement la région : j’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin. La même rigueur s’applique à un site local.",
                    'site_heading' => "Création et refonte de site internet à Huy",
                    'site_body' => "Vous voulez faire créer un site internet à Huy, ou refondre un site qui ne vous ressemble plus ? Je construis des sites vitrines, e-commerce et institutionnels sur mesure, sans thème générique : rapides, accessibles et pensés pour durer. Les formules et les tarifs sont publics, et si vous avez déjà un site, je reprends son contenu sans frais dans le cadre de la migration gratuite.",
                    'site_plans_label' => "Voir les formules et tarifs",
                    'site_migration_label' => "Migration gratuite de votre site",
                    'cta_heading' => "Un projet à Huy ?",
                ],
                'en' => [
                    'h1' => "Web developer and website creation in Huy",
                    'meta' => "Freelance web developer in Huy: website creation, rebuilds and custom applications for the region's freelancers, SMEs and institutions, with on-site work.",
                    'intro' => "I'm Lenny Obez, a freelance web developer based in Huy. I design and build custom websites, applications and web platforms for the freelancers, SMEs and institutions of the region. Huy is my home base, so I work on site, with no travel charge within the town.",
                    'local_heading' => "Rooted in Huy",
                    'local' => "Huy sits centrally on the Meuse, between Liège and Namur, at the heart of the province of Liège. It's a human-scale town where I know the local fabric of shops, freelancers and associations. I come round in person to frame a project over a coffee, and I naturally cover the neighbouring municipalities of Wanze, Amay and Andenne. That closeness changes how the work goes: a quick meeting is often worth more than a long email thread.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "My work reaches well beyond the region: I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day. The same rigour applies to a local website.",
                    'site_heading' => "Website creation and rebuilds in Huy",
                    'site_body' => "Looking to have a website built in Huy, or to rebuild one that no longer serves you? I build custom showcase, e-commerce and institutional sites, with no generic theme: fast, accessible and made to last. Plans and prices are public, and if you already have a site, I take over its content at no cost as part of the free migration.",
                    'site_plans_label' => "See plans and prices",
                    'site_migration_label' => "Free migration of your site",
                    'cta_heading' => "A project in Huy?",
                ],
                // "Hoei (Huy)" on the first occurrence in title, meta and intro, plain "Hoei" after:
                // Dutch speakers also search "Huy", and snippets only bold terms present in the
                // displayed title and meta, so both spellings must appear there.
                'nl' => [
                    'h1' => "Webontwikkelaar en websites laten maken in Hoei (Huy)",
                    'meta' => "Zelfstandig webontwikkelaar in Hoei (Huy) : websites laten maken of vernieuwen, applicaties op maat voor zelfstandigen, kmo's en instellingen in de regio.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar gevestigd in Hoei (Huy). Ik ontwerp en bouw websites op maat, applicaties en webplatformen voor zelfstandigen, kmo's en instellingen in de regio. Hoei is mijn thuisbasis, dus ik werk ter plaatse, zonder verplaatsingskosten in de stad.",
                    'local_heading' => "Geworteld in Hoei",
                    'local' => "Hoei ligt centraal aan de Maas, tussen Luik en Namen, in het hart van de provincie Luik. Het is een stad op mensenmaat waar ik het lokale weefsel van handelaars, zelfstandigen en verenigingen ken. Ik kom rechtstreeks ter plaatse om een project bij een koffie uit te tekenen, en ik bedien vanzelfsprekend de buurgemeenten Wanze, Amay en Andenne. Die nabijheid verandert de manier van werken : een snelle vergadering is vaak meer waard dan een lange mailwisseling.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "Mijn werk reikt veel verder dan de regio : ik droeg bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt. Dezelfde grondigheid geldt voor een lokale website.",
                    'site_heading' => "Website laten maken of vernieuwen in Hoei",
                    'site_body' => "Wilt u een website laten maken in Hoei, of een site vernieuwen die niet meer bij u past? Ik bouw brochure-, e-commerce- en institutionele websites op maat, zonder generiek thema : snel, toegankelijk en gebouwd om te blijven. De formules en tarieven zijn openbaar, en hebt u al een site, dan neem ik de inhoud kosteloos over via de gratis migratie.",
                    'site_plans_label' => "Bekijk formules en tarieven",
                    'site_migration_label' => "Gratis migratie van uw site",
                    'cta_heading' => "Een project in Hoei?",
                ],
                'de' => [
                    'h1' => "Webentwickler und Website-Erstellung in Huy",
                    'meta' => "Selbstständiger Webentwickler in Huy: Website-Erstellung, Überarbeitungen und maßgeschneiderte Anwendungen für Selbstständige, KMU und Institutionen der Region, mit Arbeit vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler mit Sitz in Huy. Ich gestalte und entwickle maßgeschneiderte Websites, Anwendungen und Webplattformen für Selbstständige, KMU und Institutionen der Region. Huy ist mein Standort, daher arbeite ich vor Ort, ohne Anfahrtskosten innerhalb der Stadt.",
                    'local_heading' => "Verwurzelt in Huy",
                    'local' => "Huy liegt zentral an der Maas, zwischen Lüttich und Namur, im Herzen der Provinz Lüttich. Es ist eine Stadt mit menschlichem Maß, in der ich das lokale Gefüge aus Geschäften, Selbstständigen und Vereinen kenne. Ich komme direkt vorbei, um ein Projekt bei einem Kaffee zu umreißen, und betreue selbstverständlich die Nachbargemeinden Wanze, Amay und Andenne. Diese Nähe verändert die Arbeitsweise : ein kurzes Treffen ist oft mehr wert als ein langer Mailwechsel.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "Meine Arbeit reicht weit über die Region hinaus : Ich habe an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind. Dieselbe Sorgfalt gilt für eine lokale Website.",
                    'site_heading' => "Website erstellen oder überarbeiten lassen in Huy",
                    'site_body' => "Sie möchten in Huy eine Website erstellen lassen oder eine Website überarbeiten, die nicht mehr zu Ihnen passt? Ich baue maßgeschneiderte Visitenkarten-, E-Commerce- und Institutionswebsites, ohne generisches Theme : schnell, barrierefrei und auf Dauer angelegt. Die Pakete und Preise sind öffentlich, und wenn Sie bereits eine Website haben, übernehme ich deren Inhalte kostenlos im Rahmen der kostenlosen Migration.",
                    'site_plans_label' => "Pakete und Preise ansehen",
                    'site_migration_label' => "Kostenlose Migration Ihrer Website",
                    'cta_heading' => "Ein Projekt in Huy?",
                ],
            ],
        ],
        'liege' => [
            'world' => 'development',
            'city' => 'Liège',
            'slugs' => [
                'fr' => 'developpeur-web-liege',
                'en' => 'web-developer-liege',
                'nl' => 'webontwikkelaar-luik',
                'de' => 'webentwickler-luettich',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Liège",
                    'meta' => "Développeur web pour Liège et son agglomération. Sites sur mesure, refontes et applications web, avec déplacement sur place pour le suivi.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant. Depuis Huy, je travaille pour les entreprises et organisations liégeoises, à trente minutes de route. Je conçois des sites sur mesure, des refontes et des applications web, et je me déplace à Liège pour les réunions de cadrage et de suivi.",
                    'local_heading' => "Présent à Liège",
                    'local' => "Liège est la métropole wallonne, avec un tissu économique dense : PME industrielles, agences, spin-offs universitaires et institutions publiques. Les besoins y sont souvent plus exigeants, entre intégrations métier, volumétrie et contraintes de sécurité. Je connais bien l’agglomération, de Seraing à Herstal en passant par Ans, et je m’y rends régulièrement. Travailler avec un développeur basé à proximité évite les allers-retours interminables et les prestataires injoignables.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "À Liège même, j’ai travaillé pour des acteurs majeurs comme le CHU de Liège et FN Herstal (Herstal). Au-delà, j’ai contribué à des projets pour BNP Paribas Fortis, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin. La même exigence vaut pour un projet liégeois plus modeste.",
                    'cta_heading' => "Un projet à Liège ?",
                ],
                'en' => [
                    'h1' => "Web developer in Liège",
                    'meta' => "Web developer for Liège and its agglomeration. Custom websites, rebuilds and web applications, travelling on site for follow-up.",
                    'intro' => "I'm Lenny Obez, a freelance web developer. From Huy, I work for Liège businesses and organisations, thirty minutes away. I build custom websites, rebuilds and web applications, and I travel to Liège for scoping and follow-up meetings.",
                    'local_heading' => "Present in Liège",
                    'local' => "Liège is the Walloon metropolis, with a dense economic fabric: industrial SMEs, agencies, university spin-offs and public institutions. The needs there are often more demanding, between business integrations, data volume and security constraints. I know the agglomeration well, from Seraing through Herstal to Ans, and I'm there regularly. Working with a developer based nearby avoids endless back-and-forth and unreachable providers.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "In Liège itself, I've worked for major players such as the CHU de Liège and FN Herstal (Herstal). More broadly, I've contributed to projects for BNP Paribas Fortis, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day. The same standard holds for a smaller Liège project.",
                    'cta_heading' => "A project in Liège?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Luik",
                    'meta' => "Webontwikkelaar voor Luik en de agglomeratie. Websites op maat, vernieuwingen en webapplicaties, met opvolging ter plaatse.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar. Vanuit Huy werk ik voor Luikse bedrijven en organisaties, op dertig minuten rijden. Ik bouw websites op maat, vernieuwingen en webapplicaties, en ik kom naar Luik voor afstemmings- en opvolgingsvergaderingen.",
                    'local_heading' => "Aanwezig in Luik",
                    'local' => "Luik is de Waalse metropool, met een dicht economisch weefsel : industriële kmo's, agentschappen, universitaire spin-offs en openbare instellingen. De noden zijn er vaak veeleisender, met bedrijfsintegraties, datavolumes en beveiligingseisen. Ik ken de agglomeratie goed, van Seraing over Herstal tot Ans, en ik ben er regelmatig. Werken met een ontwikkelaar in de buurt voorkomt eindeloos heen-en-weer en onbereikbare webbouwers.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "In Luik zelf werkte ik voor grote namen zoals het CHU de Liège en FN Herstal (Herstal). Breder droeg ik bij aan projecten voor BNP Paribas Fortis, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt. Diezelfde standaard geldt ook voor een kleiner Luiks project.",
                    'cta_heading' => "Een project in Luik?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Lüttich",
                    'meta' => "Webentwickler für Lüttich und den Ballungsraum. Maßgeschneiderte Websites, Überarbeitungen und Webanwendungen, mit Betreuung vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler. Von Huy aus arbeite ich für Lütticher Unternehmen und Organisationen, dreißig Minuten entfernt. Ich baue maßgeschneiderte Websites, Überarbeitungen und Webanwendungen und komme für Abstimmungs- und Folgetermine nach Lüttich.",
                    'local_heading' => "Präsent in Lüttich",
                    'local' => "Lüttich ist die wallonische Metropole, mit einem dichten Wirtschaftsgefüge : Industrie-KMU, Agenturen, universitäre Ausgründungen und öffentliche Einrichtungen. Die Anforderungen sind dort oft höher, mit Fachintegrationen, Datenmengen und Sicherheitsauflagen. Ich kenne den Ballungsraum gut, von Seraing über Herstal bis Ans, und bin regelmäßig vor Ort. Die Zusammenarbeit mit einem Entwickler in der Nähe erspart endlose Hin-und-Her-Wege und unerreichbare Dienstleister.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "In Lüttich selbst habe ich für bedeutende Akteure wie das CHU de Liège und FN Herstal (Herstal) gearbeitet. Darüber hinaus habe ich an Projekten für BNP Paribas Fortis, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind. Derselbe Maßstab gilt auch für ein kleineres Lütticher Projekt.",
                    'cta_heading' => "Ein Projekt in Lüttich?",
                ],
            ],
        ],
        'namur' => [
            'world' => 'development',
            'city' => 'Namur',
            'slugs' => [
                'fr' => 'developpeur-web-namur',
                'en' => 'web-developer-namur',
                'nl' => 'webontwikkelaar-namen',
                'de' => 'webentwickler-namur',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Namur",
                    'meta' => "Développeur web pour Namur, capitale de la Wallonie. Sites sur mesure, refontes et applications pour institutions et PME, avec déplacement sur place.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant. Je travaille pour les entreprises et institutions namuroises depuis Huy, à une trentaine de minutes. Sites sur mesure, refontes, applications : je prends en charge le projet de la conception à la mise en ligne, et je me déplace à Namur quand le projet le demande.",
                    'local_heading' => "Présent à Namur",
                    'local' => "Namur est la capitale administrative de la Wallonie. On y trouve les institutions régionales, l’administration publique et un réseau dense de PME et d’indépendants. Ces projets demandent souvent de la rigueur sur l’accessibilité, la conformité et la pérennité, des sujets que je traite au quotidien. Je couvre Namur et ses environs, de Jambes à Gembloux, et la proximité me permet d’être présent aux moments clés du projet.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "J’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin. Cette expérience des projets exigeants sert directement les institutions et PME namuroises.",
                    'cta_heading' => "Un projet à Namur ?",
                ],
                'en' => [
                    'h1' => "Web developer in Namur",
                    'meta' => "Web developer for Namur, capital of Wallonia. Custom websites, rebuilds and applications for institutions and SMEs, travelling on site.",
                    'intro' => "I'm Lenny Obez, a freelance web developer. I work for Namur businesses and institutions from Huy, about thirty minutes away. Custom websites, rebuilds, applications: I take the project from concept to launch, and I travel to Namur when the project calls for it.",
                    'local_heading' => "Present in Namur",
                    'local' => "Namur is the administrative capital of Wallonia. It's home to the regional institutions, public administration and a dense network of SMEs and freelancers. These projects often call for rigour on accessibility, compliance and longevity, subjects I deal with daily. I cover Namur and its surroundings, from Jambes to Gembloux, and being close lets me be present at the project's key moments.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day. That experience of demanding projects serves Namur's institutions and SMEs directly.",
                    'cta_heading' => "A project in Namur?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Namen",
                    'meta' => "Webontwikkelaar voor Namen, hoofdstad van Wallonië. Websites op maat, vernieuwingen en applicaties voor instellingen en kmo's, met werk ter plaatse.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar. Ik werk voor Naamse bedrijven en instellingen vanuit Huy, op een dertigtal minuten. Websites op maat, vernieuwingen, applicaties : ik neem het project van ontwerp tot lancering in handen, en ik kom naar Namen wanneer het project dat vraagt.",
                    'local_heading' => "Aanwezig in Namen",
                    'local' => "Namen is de administratieve hoofdstad van Wallonië. Je vindt er de gewestelijke instellingen, het openbaar bestuur en een dicht netwerk van kmo's en zelfstandigen. Die projecten vragen vaak grondigheid op het vlak van toegankelijkheid, conformiteit en duurzaamheid, onderwerpen waar ik dagelijks mee bezig ben. Ik bedien Namen en omgeving, van Jambes tot Gembloux, en de nabijheid laat me toe aanwezig te zijn op de sleutelmomenten van het project.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "Ik droeg bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt. Die ervaring met veeleisende projecten komt de Naamse instellingen en kmo's rechtstreeks ten goede.",
                    'cta_heading' => "Een project in Namen?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Namur",
                    'meta' => "Webentwickler für Namur, Hauptstadt Walloniens. Maßgeschneiderte Websites, Überarbeitungen und Anwendungen für Institutionen und KMU, mit Arbeit vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler. Ich arbeite von Huy aus für Namurer Unternehmen und Institutionen, rund dreißig Minuten entfernt. Maßgeschneiderte Websites, Überarbeitungen, Anwendungen : Ich übernehme das Projekt von der Konzeption bis zum Livegang und komme nach Namur, wenn das Projekt es erfordert.",
                    'local_heading' => "Präsent in Namur",
                    'local' => "Namur ist die Verwaltungshauptstadt Walloniens. Hier finden sich die regionalen Institutionen, die öffentliche Verwaltung und ein dichtes Netz aus KMU und Selbstständigen. Diese Projekte verlangen oft Sorgfalt bei Barrierefreiheit, Konformität und Beständigkeit, Themen, mit denen ich täglich zu tun habe. Ich betreue Namur und Umgebung, von Jambes bis Gembloux, und die Nähe erlaubt mir, zu den entscheidenden Momenten des Projekts präsent zu sein.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "Ich habe an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind. Diese Erfahrung mit anspruchsvollen Projekten kommt den Namurer Institutionen und KMU direkt zugute.",
                    'cta_heading' => "Ein Projekt in Namur?",
                ],
            ],
        ],
        'charleroi' => [
            'world' => 'development',
            'city' => 'Charleroi',
            'slugs' => [
                'fr' => 'developpeur-web-charleroi',
                'en' => 'web-developer-charleroi',
                'nl' => 'webontwikkelaar-charleroi',
                'de' => 'webentwickler-charleroi',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Charleroi",
                    'meta' => "Développeur web pour Charleroi et sa région : sites sur mesure, refontes et applications web pour les PME et indépendants, avec déplacement sur place.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant. Depuis Huy, je travaille pour les entreprises et indépendants de Charleroi, à une petite heure de route. Sites sur mesure, refontes, applications web : je me déplace pour cadrer le projet sur place, puis j’assure le suivi à distance.",
                    'local_heading' => "Présent à Charleroi",
                    'local' => "Charleroi est la plus grande ville du Hainaut. Elle a tourné la page du charbon et du verre, et son économie se réinvente entre les PME du centre, le zoning de Gosselies et l’aéroport. Ce renouveau crée des besoins très concrets : des sites qui présentent clairement une activité, des outils métier en ligne et des refontes de sites laissés de côté depuis des années. Je couvre l’agglomération, de Châtelet à Courcelles en passant par Fleurus et Gerpinnes. À une heure de Huy, la distance reste raisonnable pour se voir aux étapes clés du projet.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "J’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin. La même rigueur s’applique à un projet carolo, du site vitrine à l’application métier.",
                    'cta_heading' => "Un projet à Charleroi ?",
                ],
                'en' => [
                    'h1' => "Web developer in Charleroi",
                    'meta' => "Web developer for Charleroi and its region: custom websites, rebuilds and web applications for SMEs and freelancers, travelling on site for key meetings.",
                    'intro' => "I'm Lenny Obez, a freelance web developer. From Huy, I work for Charleroi's businesses and freelancers, about an hour away by road. Custom websites, rebuilds, web applications: I come on site to frame the project, then handle the follow-up remotely.",
                    'local_heading' => "Present in Charleroi",
                    'local' => "Charleroi is the largest city in Hainaut. It has moved on from coal and glass, and its economy is rebuilding itself between the SMEs of the city centre, the Gosselies business park and the airport. That renewal creates very concrete needs: websites that present a business clearly, online business tools and rebuilds of sites left untouched for years. I cover the agglomeration, from Châtelet to Courcelles through Fleurus and Gerpinnes. An hour from Huy, the distance stays reasonable for meeting at the project's key stages.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day. The same rigour applies to a Charleroi project, from a showcase site to a business application.",
                    'cta_heading' => "A project in Charleroi?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Charleroi",
                    'meta' => "Webontwikkelaar voor Charleroi en de regio : websites op maat, vernieuwingen en webapplicaties voor kmo's en zelfstandigen, met vergaderingen ter plaatse.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar. Vanuit Huy werk ik voor bedrijven en zelfstandigen in Charleroi, op een klein uur rijden. Websites op maat, vernieuwingen, webapplicaties : ik kom ter plaatse om het project uit te tekenen, en daarna volg ik op afstand op.",
                    'local_heading' => "Aanwezig in Charleroi",
                    'local' => "Charleroi is de grootste stad van Henegouwen. De stad heeft het tijdperk van steenkool en glas achter zich gelaten, en de economie herpakt zich tussen de kmo's van het centrum, het bedrijvenpark van Gosselies en de luchthaven. Die vernieuwing zorgt voor heel concrete noden : websites die een activiteit helder voorstellen, online bedrijfstools en vernieuwingen van sites die jaren onaangeroerd bleven. Ik bedien de agglomeratie, van Châtelet tot Courcelles, over Fleurus en Gerpinnes. Op een uur van Huy blijft de afstand redelijk om elkaar te zien op de sleutelmomenten van het project.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "Ik droeg bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt. Dezelfde grondigheid geldt voor een project in Charleroi, van brochuresite tot bedrijfsapplicatie.",
                    'cta_heading' => "Een project in Charleroi?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Charleroi",
                    'meta' => "Webentwickler für Charleroi und die Region: maßgeschneiderte Websites, Überarbeitungen und Webanwendungen für KMU und Selbstständige, mit Terminen vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler. Von Huy aus arbeite ich für Unternehmen und Selbstständige in Charleroi, rund eine Stunde entfernt. Maßgeschneiderte Websites, Überarbeitungen, Webanwendungen : Ich komme zur Projektabstimmung vor Ort und betreue den Rest aus der Ferne.",
                    'local_heading' => "Präsent in Charleroi",
                    'local' => "Charleroi ist die größte Stadt des Hennegaus. Die Stadt hat das Kapitel Kohle und Glas hinter sich gelassen, und die Wirtschaft erfindet sich neu, zwischen den KMU des Zentrums, dem Gewerbegebiet Gosselies und dem Flughafen. Dieser Wandel schafft sehr konkrete Bedürfnisse : Websites, die eine Tätigkeit klar darstellen, Online-Fachwerkzeuge und Überarbeitungen von Websites, die jahrelang unangetastet blieben. Ich betreue den Ballungsraum, von Châtelet über Fleurus und Gerpinnes bis Courcelles. Eine Stunde von Huy entfernt bleibt die Distanz vernünftig, um sich zu den entscheidenden Momenten des Projekts zu treffen.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "Ich habe an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind. Dieselbe Sorgfalt gilt für ein Projekt in Charleroi, von der Visitenkarten-Website bis zur Fachanwendung.",
                    'cta_heading' => "Ein Projekt in Charleroi?",
                ],
            ],
        ],
        'waremme' => [
            'world' => 'development',
            'city' => 'Waremme',
            'slugs' => [
                'fr' => 'developpeur-web-waremme',
                'en' => 'web-developer-waremme',
                'nl' => 'webontwikkelaar-borgworm',
                'de' => 'webentwickler-waremme',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Waremme",
                    'meta' => "Développeur web pour Waremme et la Hesbaye : sites sur mesure, refontes et référencement local pour les commerces, indépendants et PME, à vingt minutes de Huy.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant basé à Huy, à une vingtaine de minutes de Waremme. Je construis des sites sur mesure, des refontes et des applications web pour les commerces, indépendants et PME de la Hesbaye, et la proximité permet de se voir en vrai, simplement.",
                    'local_heading' => "Présent à Waremme",
                    'local' => "Waremme est le chef-lieu de la Hesbaye liégeoise, un plateau agricole où le commerce de centre-ville, les artisans et les petites entreprises forment l’essentiel du tissu économique. Les besoins y sont concrets : une vitrine claire, un référencement local soigné pour être trouvé de Waremme à Hannut, et un interlocuteur joignable quand il faut modifier quelque chose. Je couvre naturellement les communes voisines de Berloz, Remicourt, Faimes et Braives. À vingt minutes de route, une réunion s’improvise sans difficulté, du premier cadrage au suivi.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "Je connais le tissu commerçant waremmien de première main : j’ai réalisé l’édition locale du magazine Lakasa, au contact direct des indépendants et annonceurs de la région. Au-delà, j’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin.",
                    'cta_heading' => "Un projet à Waremme ?",
                ],
                'en' => [
                    'h1' => "Web developer in Waremme",
                    'meta' => "Web developer for Waremme and the Hesbaye: custom websites, rebuilds and local search visibility for shops, freelancers and SMEs, twenty minutes from Huy.",
                    'intro' => "I'm Lenny Obez, a freelance web developer based in Huy, some twenty minutes from Waremme. I build custom websites, rebuilds and web applications for the shops, freelancers and SMEs of the Hesbaye, and being close means we can simply meet in person.",
                    'local_heading' => "Present in Waremme",
                    'local' => "Waremme is the main town of the Liège Hesbaye, a farming plateau where town-centre shops, tradespeople and small businesses make up most of the economic fabric. The needs there are concrete: a clear showcase, careful local search visibility to be found from Waremme to Hannut, and a contact who answers when something needs changing. I naturally cover the neighbouring municipalities of Berloz, Remicourt, Faimes and Braives. Twenty minutes away by road, a meeting comes together easily, from the first scoping session to the follow-up.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "I know Waremme's trading fabric first hand: I produced the local edition of Lakasa magazine, in direct contact with the region's freelancers and advertisers. Beyond that, I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day.",
                    'cta_heading' => "A project in Waremme?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Borgworm",
                    'meta' => "Webontwikkelaar voor Borgworm (Waremme) en Haspengouw : websites op maat, vernieuwingen en lokale vindbaarheid voor handelaars en kmo's uit de streek.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar gevestigd in Huy, op een twintigtal minuten van Borgworm. Ik bouw websites op maat, vernieuwingen en webapplicaties voor de handelaars, zelfstandigen en kmo's van Haspengouw, en door de nabijheid zien we elkaar gewoon in het echt.",
                    'local_heading' => "Aanwezig in Borgworm",
                    'local' => "Borgworm (Waremme) is de hoofdplaats van de Luikse Haspengouw, een landbouwplateau waar het handelscentrum, de ambachtslieden en de kleine bedrijven het grootste deel van het economische weefsel vormen. De noden zijn er concreet : een heldere brochuresite, verzorgde lokale vindbaarheid om gevonden te worden van Borgworm tot Hannuit, en een aanspreekpunt dat antwoordt wanneer iets moet veranderen. Ik bedien vanzelfsprekend de buurgemeenten Berloz, Remicourt, Faimes en Braives. Op twintig minuten rijden komt een vergadering er zonder moeite, van de eerste afstemming tot de opvolging.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "Ik ken het Borgwormse handelsweefsel uit de eerste hand : ik maakte de lokale editie van het magazine Lakasa, in rechtstreeks contact met de zelfstandigen en adverteerders van de streek. Daarnaast droeg ik bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt.",
                    'cta_heading' => "Een project in Borgworm?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Waremme",
                    'meta' => "Webentwickler für Waremme und den Hespengau: maßgeschneiderte Websites, Überarbeitungen und lokale Sichtbarkeit für Händler und KMU, zwanzig Minuten von Huy.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler mit Sitz in Huy, rund zwanzig Minuten von Waremme entfernt. Ich baue maßgeschneiderte Websites, Überarbeitungen und Webanwendungen für die Händler, Selbstständigen und KMU des Hespengaus, und die Nähe macht es leicht, sich einfach persönlich zu treffen.",
                    'local_heading' => "Präsent in Waremme",
                    'local' => "Waremme ist der Hauptort des Lütticher Hespengaus, einer Ackerbauhochebene, wo der Einzelhandel im Zentrum, das Handwerk und die kleinen Betriebe den Großteil des Wirtschaftsgefüges ausmachen. Die Bedürfnisse sind dort konkret : eine klare Visitenkarten-Website, sorgfältige lokale Sichtbarkeit, um von Waremme bis Hannut gefunden zu werden, und ein Ansprechpartner, der antwortet, wenn etwas geändert werden muss. Ich betreue selbstverständlich die Nachbargemeinden Berloz, Remicourt, Faimes und Braives. Zwanzig Minuten Fahrt entfernt lässt sich ein Treffen unkompliziert einrichten, von der ersten Abstimmung bis zur Betreuung.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "Ich kenne das Gewerbe in Waremme aus erster Hand : Ich habe die Lokalausgabe des Magazins Lakasa umgesetzt, in direktem Kontakt mit den Selbstständigen und Inserenten der Gegend. Darüber hinaus habe ich an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind.",
                    'cta_heading' => "Ein Projekt in Waremme?",
                ],
            ],
        ],
        'wavre' => [
            'world' => 'development',
            'city' => 'Wavre',
            'slugs' => [
                'fr' => 'developpeur-web-wavre',
                'en' => 'web-developer-wavre',
                'nl' => 'webontwikkelaar-waver',
                'de' => 'webentwickler-wavre',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Wavre",
                    'meta' => "Développeur web pour Wavre et le Brabant wallon : sites sur mesure, refontes et applications web pour PME et spin-offs, avec réunions sur place aux étapes clés.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant. Depuis Huy, je travaille pour les entreprises de Wavre et du Brabant wallon, à environ trois quarts d’heure de route. Sites sur mesure, refontes, applications web : je me déplace sur place quand le projet le demande.",
                    'local_heading' => "Présent à Wavre",
                    'local' => "Wavre est le chef-lieu du Brabant wallon, et avec Louvain-la-Neuve à quelques kilomètres, le coin concentre PME, spin-offs universitaires, commerces et parcs d’activités. Ces entreprises attendent des sites à la hauteur : rapides, multilingues quand il le faut, et capables d’évoluer avec l’activité. Je couvre Wavre et ses environs, d’Ottignies-Louvain-la-Neuve à Rixensart et Grez-Doiceau. À trois quarts d’heure de Huy, je réserve les déplacements aux moments qui comptent, le cadrage, les validations et la mise en ligne, et le reste se règle à distance.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "Dans le Brabant wallon, je travaille déjà pour le TURBO, le club de triathlon installé au centre sportif du Blocry à Ottignies-Louvain-la-Neuve. Au-delà, j’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin.",
                    'cta_heading' => "Un projet à Wavre ?",
                ],
                'en' => [
                    'h1' => "Web developer in Wavre",
                    'meta' => "Web developer for Wavre and Walloon Brabant: custom websites, rebuilds and web applications for SMEs and spin-offs, with on-site meetings at key stages.",
                    'intro' => "I'm Lenny Obez, a freelance web developer. From Huy, I work for the businesses of Wavre and Walloon Brabant, about forty-five minutes away by road. Custom websites, rebuilds, web applications: I come on site when the project calls for it.",
                    'local_heading' => "Present in Wavre",
                    'local' => "Wavre is the capital of Walloon Brabant, and with Louvain-la-Neuve a few kilometres away, the area gathers SMEs, university spin-offs, shops and business parks. These businesses expect websites that measure up: fast, multilingual when needed, and able to grow with the activity. I cover Wavre and its surroundings, from Ottignies-Louvain-la-Neuve to Rixensart and Grez-Doiceau. Forty-five minutes from Huy, I keep the trips for the moments that matter, scoping, sign-offs and launch, and the rest is handled remotely.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "In Walloon Brabant, I already work for TURBO, the triathlon club based at the Blocry sports centre in Ottignies-Louvain-la-Neuve. Beyond that, I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day.",
                    'cta_heading' => "A project in Wavre?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Waver",
                    'meta' => "Webontwikkelaar voor Waver en Waals-Brabant : websites op maat, vernieuwingen en webapplicaties voor kmo's en spin-offs, met vergaderingen ter plaatse.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar. Vanuit Huy werk ik voor de bedrijven van Waver en Waals-Brabant, op ongeveer drie kwartier rijden. Websites op maat, vernieuwingen, webapplicaties : ik kom ter plaatse wanneer het project dat vraagt.",
                    'local_heading' => "Aanwezig in Waver",
                    'local' => "Waver is de hoofdplaats van Waals-Brabant, en met Louvain-la-Neuve op enkele kilometers verzamelt de streek kmo's, universitaire spin-offs, handelszaken en bedrijvenparken. Die bedrijven verwachten websites die dat niveau volgen : snel, meertalig waar nodig, en in staat om mee te groeien met de activiteit. Ik bedien Waver en omgeving, van Ottignies-Louvain-la-Neuve tot Rixensart en Grez-Doiceau. Op drie kwartier van Huy hou ik de verplaatsingen voor de momenten die tellen, de afstemming, de validaties en de lancering, en de rest verloopt op afstand.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "In Waals-Brabant werk ik al voor TURBO, de triatlonclub met thuisbasis in het sportcentrum Blocry in Ottignies-Louvain-la-Neuve. Daarnaast droeg ik bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt.",
                    'cta_heading' => "Een project in Waver?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Wavre",
                    'meta' => "Webentwickler für Wavre und Wallonisch-Brabant: maßgeschneiderte Websites, Überarbeitungen und Webanwendungen für KMU und Spin-offs, mit Terminen vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler. Von Huy aus arbeite ich für die Unternehmen von Wavre und Wallonisch-Brabant, etwa eine Dreiviertelstunde entfernt. Maßgeschneiderte Websites, Überarbeitungen, Webanwendungen : Ich komme vor Ort, wenn das Projekt es erfordert.",
                    'local_heading' => "Präsent in Wavre",
                    'local' => "Wavre ist die Hauptstadt Wallonisch-Brabants, und mit Louvain-la-Neuve wenige Kilometer entfernt versammelt die Gegend KMU, universitäre Ausgründungen, Geschäfte und Gewerbeparks. Diese Unternehmen erwarten Websites auf entsprechendem Niveau : schnell, mehrsprachig, wo nötig, und fähig, mit der Tätigkeit zu wachsen. Ich betreue Wavre und Umgebung, von Ottignies-Louvain-la-Neuve über Rixensart bis Grez-Doiceau. Eine Dreiviertelstunde von Huy entfernt reserviere ich die Fahrten für die Momente, die zählen, die Abstimmung, die Freigaben und den Livegang, und der Rest läuft aus der Ferne.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "In Wallonisch-Brabant arbeite ich bereits für TURBO, den Triathlonclub am Sportzentrum Blocry in Ottignies-Louvain-la-Neuve. Darüber hinaus habe ich an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind.",
                    'cta_heading' => "Ein Projekt in Wavre?",
                ],
            ],
        ],
        'louvain-la-neuve' => [
            'world' => 'development',
            'city' => 'Louvain-la-Neuve',
            'slugs' => [
                'fr' => 'developpeur-web-louvain-la-neuve',
                'en' => 'web-developer-louvain-la-neuve',
                'nl' => 'webontwikkelaar-louvain-la-neuve',
                'de' => 'webentwickler-louvain-la-neuve',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Louvain-la-Neuve",
                    'meta' => "Développeur web pour Louvain-la-Neuve et le Brabant wallon : sites multilingues sur mesure, refontes et applications web, avec déplacement sur place.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant. Depuis Huy, à trois quarts d’heure de route, je travaille pour les entreprises, spin-offs et commerces de Louvain-la-Neuve et du Brabant wallon. Sites sur mesure, refontes, applications web : je me déplace sur place pour cadrer le projet et aux étapes clés.",
                    'local_heading' => "Présent à Louvain-la-Neuve",
                    'local' => "Louvain-la-Neuve est une ville née dans les années 1970 autour de l’UCLouvain, et son économie vit au rythme de l’université : centres de recherche, spin-offs, parc scientifique et commerces sur la dalle piétonne. Les projets y sont souvent multilingues et s’adressent à un public qui compare vite, ce qui place la barre haut sur la vitesse et la clarté d’un site. Je couvre aussi les communes voisines, d’Ottignies à Wavre en passant par Mont-Saint-Guibert et Court-Saint-Étienne. À cette distance de Huy, je groupe les rendez-vous : une réunion sur place aux moments clés, le reste du suivi à distance, avec des réponses dans la journée.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "Sur place, j’ai réalisé le kit du club de triathlon TURBO, installé au centre sportif du Blocry, un projet mené sous YnnovaSport. Au-delà, j’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin. La même rigueur s’applique à un projet du Brabant wallon.",
                    'cta_heading' => "Un projet à Louvain-la-Neuve ?",
                ],
                'en' => [
                    'h1' => "Web developer in Louvain-la-Neuve",
                    'meta' => "Web developer for Louvain-la-Neuve and Walloon Brabant: custom multilingual websites, rebuilds and web applications, with on-site meetings at key stages.",
                    'intro' => "I'm Lenny Obez, a freelance web developer. From Huy, about forty-five minutes away, I work for the businesses, spin-offs and shops of Louvain-la-Neuve and Walloon Brabant. Custom websites, rebuilds, web applications: I come on site to frame the project and at its key stages.",
                    'local_heading' => "Present in Louvain-la-Neuve",
                    'local' => "Louvain-la-Neuve was built in the 1970s around UCLouvain, and its economy runs on the university: research centres, spin-offs, the science park and the shops on the pedestrian slab. Projects there are often multilingual and aimed at an audience that compares quickly, which raises the bar on a site's speed and clarity. I also cover the neighbouring municipalities, from Ottignies through Mont-Saint-Guibert and Court-Saint-Étienne to Wavre. At this distance from Huy I group the meetings: one session on site at the key moments, the rest of the follow-up remotely, with same-day replies.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "Locally, I produced the kit of the TURBO triathlon club, based at the Blocry sports centre, a project carried out under YnnovaSport. Beyond that, I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day. The same rigour applies to a Walloon Brabant project.",
                    'cta_heading' => "A project in Louvain-la-Neuve?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Louvain-la-Neuve",
                    'meta' => "Webontwikkelaar voor Louvain-la-Neuve en Waals-Brabant : meertalige websites op maat, vernieuwingen en webapplicaties, met vergaderingen ter plaatse.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar. Vanuit Huy, op zowat drie kwartier rijden, werk ik voor de bedrijven, spin-offs en handelaars van Louvain-la-Neuve en Waals-Brabant. Websites op maat, vernieuwingen, webapplicaties : ik kom ter plaatse om het project uit te tekenen en op de sleutelmomenten.",
                    'local_heading' => "Aanwezig in Louvain-la-Neuve",
                    'local' => "Louvain-la-Neuve werd in de jaren zeventig rond de UCLouvain gebouwd, en de economie leeft op het ritme van de universiteit : onderzoekscentra, spin-offs, het wetenschapspark en de winkels op het voetgangersplateau. Projecten zijn er vaak meertalig en mikken op een publiek dat snel vergelijkt, wat de lat hoog legt voor de snelheid en helderheid van een site. Ik bedien ook de buurgemeenten, van Ottignies over Mont-Saint-Guibert en Court-Saint-Étienne tot Waver. Op deze afstand van Huy groepeer ik de afspraken : een vergadering ter plaatse op de sleutelmomenten, de rest van de opvolging op afstand, met een antwoord nog dezelfde dag.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "Ter plaatse maakte ik de clubkit van triatlonclub TURBO, met thuisbasis in het sportcentrum Blocry, een project uitgevoerd onder YnnovaSport. Daarnaast droeg ik bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt. Diezelfde grondigheid geldt voor een project in Waals-Brabant.",
                    'cta_heading' => "Een project in Louvain-la-Neuve?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Louvain-la-Neuve",
                    'meta' => "Webentwickler für Louvain-la-Neuve und Wallonisch-Brabant: mehrsprachige Websites nach Maß, Überarbeitungen und Webanwendungen, mit Terminen vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler. Von Huy aus, rund eine Dreiviertelstunde entfernt, arbeite ich für die Unternehmen, Spin-offs und Geschäfte von Louvain-la-Neuve und Wallonisch-Brabant. Maßgeschneiderte Websites, Überarbeitungen, Webanwendungen : Ich komme zur Projektabstimmung und zu den Schlüsseletappen vor Ort.",
                    'local_heading' => "Präsent in Louvain-la-Neuve",
                    'local' => "Louvain-la-Neuve entstand in den 1970er Jahren rund um die UCLouvain, und die Wirtschaft lebt im Takt der Universität : Forschungszentren, Spin-offs, der Wissenschaftspark und die Geschäfte auf der Fußgängerebene. Projekte sind dort oft mehrsprachig und richten sich an ein Publikum, das schnell vergleicht, was die Messlatte für Tempo und Klarheit einer Website hoch legt. Ich betreue auch die Nachbargemeinden, von Ottignies über Mont-Saint-Guibert und Court-Saint-Étienne bis Wavre. Bei dieser Entfernung von Huy bündle ich die Termine : ein Treffen vor Ort zu den Schlüsselmomenten, der Rest der Betreuung aus der Ferne, mit Antworten noch am selben Tag.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "Vor Ort habe ich das Club-Kit des Triathlonclubs TURBO umgesetzt, beheimatet im Sportzentrum Blocry, ein Projekt unter YnnovaSport. Darüber hinaus habe ich an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind. Dieselbe Sorgfalt gilt für ein Projekt in Wallonisch-Brabant.",
                    'cta_heading' => "Ein Projekt in Louvain-la-Neuve?",
                ],
            ],
        ],
        'verviers' => [
            'world' => 'development',
            'city' => 'Verviers',
            'slugs' => [
                'fr' => 'developpeur-web-verviers',
                'en' => 'web-developer-verviers',
                'nl' => 'webontwikkelaar-verviers',
                'de' => 'webentwickler-verviers',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Verviers",
                    'meta' => "Développeur web pour Verviers et l’est de la province de Liège : sites sur mesure, refontes et applications web, avec déplacement sur place pour le suivi.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant. Depuis Huy, à une petite heure de route, je travaille pour les commerces, PME et associations de Verviers et de son arrondissement. Sites sur mesure, refontes, applications web : je me déplace sur place pour cadrer le projet et assurer le suivi.",
                    'local_heading' => "Présent à Verviers",
                    'local' => "Ancienne capitale lainière posée sur la Vesdre, Verviers reste un pôle commerçant et industriel de l’est de la province de Liège, avec un tissu dense de commerces, de PME et d’ateliers. Je connais ce marché de première main, pour y avoir travaillé au contact direct des indépendants et des annonceurs locaux. Je couvre l’arrondissement, de Dison à Spa en passant par Pepinster, Theux et Herve, et la Communauté germanophone est la porte à côté, un contexte où un site en français et en allemand prend tout son sens. À une petite heure de Huy, je viens sur place pour les réunions qui comptent et j’assure le reste du suivi à distance.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "À Verviers même, j’ai réalisé l’édition verviétoise du magazine Lakasa et une campagne ciné diffusée via Cinépointcom. Au-delà, j’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin. La même rigueur s’applique à un site verviétois.",
                    'cta_heading' => "Un projet à Verviers ?",
                ],
                'en' => [
                    'h1' => "Web developer in Verviers",
                    'meta' => "Web developer for Verviers and the east of Liège province: custom websites, rebuilds and web applications for shops and SMEs, travelling on site.",
                    'intro' => "I'm Lenny Obez, a freelance web developer. From Huy, under an hour away, I work for the shops, SMEs and associations of Verviers and its district. Custom websites, rebuilds, web applications: I come on site to frame the project and handle the follow-up.",
                    'local_heading' => "Present in Verviers",
                    'local' => "Verviers, the former wool capital on the Vesdre, remains a commercial and industrial hub in the east of Liège province, with a dense fabric of shops, SMEs and workshops. I know that market first hand, having worked in direct contact with its freelancers and local advertisers. I cover the district, from Dison through Pepinster, Theux and Herve to Spa, and the German-speaking Community is right next door, a context where a website in French and German makes real sense. Under an hour from Huy, I come over for the meetings that matter and handle the rest of the follow-up remotely.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "In Verviers itself, I produced the Verviers edition of the Lakasa magazine and a cinema campaign that ran through Cinépointcom. Beyond that, I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day. The same rigour applies to a Verviers website.",
                    'cta_heading' => "A project in Verviers?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Verviers",
                    'meta' => "Webontwikkelaar voor Verviers en het oosten van de provincie Luik : websites op maat, vernieuwingen en webapplicaties, met opvolging ter plaatse.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar. Vanuit Huy, op minder dan een uur rijden, werk ik voor de winkels, kmo's en verenigingen van Verviers en het arrondissement. Websites op maat, vernieuwingen, webapplicaties : ik kom ter plaatse om het project uit te tekenen en de opvolging te verzorgen.",
                    'local_heading' => "Aanwezig in Verviers",
                    'local' => "Verviers, de vroegere wolhoofdstad aan de Vesder, blijft een handels- en industriepool in het oosten van de provincie Luik, met een dicht weefsel van winkels, kmo's en ateliers. Ik ken die markt uit de eerste hand, want ik werkte er in rechtstreeks contact met de zelfstandigen en lokale adverteerders. Ik bedien het arrondissement, van Dison over Pepinster, Theux en Herve tot Spa, en de Duitstalige Gemeenschap ligt om de hoek, een context waarin een website in het Frans en het Duits echt zin heeft. Op minder dan een uur van Huy kom ik langs voor de vergaderingen die ertoe doen en verzorg ik de rest van de opvolging op afstand.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "In Verviers zelf maakte ik de Verviers-editie van het magazine Lakasa en een bioscoopcampagne via Cinépointcom. Daarnaast droeg ik bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt. Diezelfde grondigheid geldt voor een website in Verviers.",
                    'cta_heading' => "Een project in Verviers?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Verviers",
                    'meta' => "Webentwickler für Verviers und den Osten der Provinz Lüttich: Websites nach Maß, Überarbeitungen und Webanwendungen für Geschäfte und KMU, mit Betreuung vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler. Von Huy aus, in knapp einer Stunde erreichbar, arbeite ich für die Geschäfte, KMU und Vereine von Verviers und dem Bezirk. Maßgeschneiderte Websites, Überarbeitungen, Webanwendungen : Ich komme zur Projektabstimmung und zur Betreuung vor Ort.",
                    'local_heading' => "Präsent in Verviers",
                    'local' => "Verviers, die einstige Wollhauptstadt an der Vesdre, ist bis heute ein Handels- und Industriezentrum im Osten der Provinz Lüttich, mit einem dichten Gefüge aus Geschäften, KMU und Werkstätten. Ich kenne diesen Markt aus erster Hand, denn ich habe dort in direktem Kontakt mit den Selbstständigen und lokalen Inserenten gearbeitet. Ich betreue den Bezirk, von Dison über Pepinster, Theux und Herve bis Spa, und die Deutschsprachige Gemeinschaft liegt gleich nebenan, ein Umfeld, in dem eine Website auf Französisch und Deutsch wirklich Sinn ergibt. In knapp einer Stunde von Huy aus komme ich zu den wichtigen Terminen vorbei und übernehme den Rest der Betreuung aus der Ferne.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "In Verviers selbst habe ich die Verviers-Ausgabe des Magazins Lakasa umgesetzt und eine Kinokampagne über Cinépointcom produziert. Darüber hinaus habe ich an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind. Dieselbe Sorgfalt gilt für eine Website in Verviers.",
                    'cta_heading' => "Ein Projekt in Verviers?",
                ],
            ],
        ],
        'marche-en-famenne' => [
            'world' => 'development',
            'city' => 'Marche-en-Famenne',
            'slugs' => [
                'fr' => 'developpeur-web-marche-en-famenne',
                'en' => 'web-developer-marche-en-famenne',
                'nl' => 'webontwikkelaar-marche-en-famenne',
                'de' => 'webentwickler-marche-en-famenne',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Marche-en-Famenne",
                    'meta' => "Développeur web pour Marche-en-Famenne, la Famenne et l’Ardenne : sites sur mesure, refontes et applications pour commerces, acteurs du tourisme et PME.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant. Depuis Huy, à une quarantaine de minutes de route, je travaille pour les commerces, acteurs touristiques et PME de Marche-en-Famenne et de sa région. Sites sur mesure, refontes, applications web : je me déplace sur place quand le projet le demande.",
                    'local_heading' => "Présent à Marche-en-Famenne",
                    'local' => "Porte d’entrée entre la Famenne et l’Ardenne, Marche-en-Famenne s’est imposée comme le pôle commercial et événementiel du nord de la province de Luxembourg, avec le WEX comme vaisseau amiral. On y croise des commerces, des PME de services et beaucoup d’acteurs du tourisme, pour qui un site multilingue fait simplement partie du métier. Je couvre la ville et ses environs, de Rochefort à Durbuy en passant par Hotton et La Roche-en-Ardenne. À cette distance de Huy, je viens cadrer le projet sur place, puis j’assure le suivi à distance, avec des réponses dans la journée.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "L’Ardenne est un terrain que je connais : j’ai réalisé le guide de la marque territoriale Ardenne pour Visit Ardenne, un travail mené sous Sports-Design/YnnovaSport. Au-delà, j’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin.",
                    'cta_heading' => "Un projet à Marche-en-Famenne ?",
                ],
                'en' => [
                    'h1' => "Web developer in Marche-en-Famenne",
                    'meta' => "Web developer for Marche-en-Famenne, the Famenne and the Ardennes: custom websites, rebuilds and applications for shops, tourism players and SMEs.",
                    'intro' => "I'm Lenny Obez, a freelance web developer. From Huy, about forty minutes away, I work for the shops, tourism players and SMEs of Marche-en-Famenne and its region. Custom websites, rebuilds, web applications: I come on site when the project calls for it.",
                    'local_heading' => "Present in Marche-en-Famenne",
                    'local' => "Marche-en-Famenne sits at the gateway between the Famenne and the Ardennes and has grown into the commercial and events hub of the north of Luxembourg province, with the WEX exhibition centre as its flagship. You'll find shops, service SMEs and many tourism players there, for whom a multilingual website is simply part of the trade. I cover the town and its surroundings, from Rochefort through Hotton and La Roche-en-Ardenne to Durbuy. At this distance from Huy, I come over to frame the project on site, then handle the follow-up remotely, with same-day replies.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "The Ardennes is familiar ground: I produced the brand guide of the Ardenne territorial brand for Visit Ardenne, work carried out under Sports-Design/YnnovaSport. Beyond that, I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day.",
                    'cta_heading' => "A project in Marche-en-Famenne?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Marche-en-Famenne",
                    'meta' => "Webontwikkelaar voor Marche-en-Famenne, de Famenne en de Ardennen : websites op maat, vernieuwingen en applicaties voor handelaars, toerisme en kmo's.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar. Vanuit Huy, op een veertigtal minuten rijden, werk ik voor de handelaars, toeristische spelers en kmo's van Marche-en-Famenne en de streek. Websites op maat, vernieuwingen, webapplicaties : ik kom ter plaatse wanneer het project dat vraagt.",
                    'local_heading' => "Aanwezig in Marche-en-Famenne",
                    'local' => "Marche-en-Famenne ligt op de grens van Famenne en Ardennen en groeide uit tot het handels- en evenementencentrum van het noorden van de provincie Luxemburg, met het WEX als uithangbord. Je vindt er winkels, dienstverlenende kmo's en veel toeristische spelers, voor wie een meertalige website gewoon bij het vak hoort. Ik bedien de stad en de omgeving, van Rochefort over Hotton en La Roche-en-Ardenne tot Durbuy. Op deze afstand van Huy kom ik het project ter plaatse uittekenen en verzorg ik daarna de opvolging op afstand, met een antwoord nog dezelfde dag.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "De Ardennen zijn vertrouwd terrein : ik maakte de gids van het territoriale merk Ardenne voor Visit Ardenne, een opdracht uitgevoerd onder Sports-Design/YnnovaSport. Daarnaast droeg ik bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt.",
                    'cta_heading' => "Een project in Marche-en-Famenne?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Marche-en-Famenne",
                    'meta' => "Webentwickler für Marche-en-Famenne, die Famenne und die Ardennen: Websites nach Maß, Überarbeitungen und Anwendungen für Handel, Tourismus und KMU.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler. Von Huy aus, rund vierzig Minuten entfernt, arbeite ich für die Geschäfte, Tourismusakteure und KMU von Marche-en-Famenne und der Region. Maßgeschneiderte Websites, Überarbeitungen, Webanwendungen : Ich komme vor Ort, wenn das Projekt es erfordert.",
                    'local_heading' => "Präsent in Marche-en-Famenne",
                    'local' => "Marche-en-Famenne liegt am Übergang von der Famenne zu den Ardennen und hat sich zum Handels- und Veranstaltungszentrum im Norden der Provinz Luxemburg entwickelt, mit dem Messegelände WEX als Aushängeschild. Man findet dort Geschäfte, Dienstleistungs-KMU und viele Tourismusakteure, für die eine mehrsprachige Website schlicht zum Handwerk gehört. Ich betreue die Stadt und ihre Umgebung, von Rochefort über Hotton und La Roche-en-Ardenne bis Durbuy. Bei dieser Entfernung von Huy komme ich zur Projektabstimmung vor Ort und übernehme danach die Betreuung aus der Ferne, mit Antworten noch am selben Tag.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "Die Ardennen sind mir vertraut : Ich habe den Leitfaden der Gebietsmarke Ardenne für Visit Ardenne umgesetzt, eine Arbeit unter Sports-Design/YnnovaSport. Darüber hinaus habe ich an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind.",
                    'cta_heading' => "Ein Projekt in Marche-en-Famenne?",
                ],
            ],
        ],
        'arlon' => [
            'world' => 'development',
            'city' => 'Arlon',
            'slugs' => [
                'fr' => 'developpeur-web-arlon',
                'en' => 'web-developer-arlon',
                'nl' => 'webontwikkelaar-aarlen',
                'de' => 'webentwickler-arel',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Arlon",
                    'meta' => "Développeur web pour Arlon et le sud de la province de Luxembourg : sites multilingues sur mesure, refontes et applications web, avec cadrage sur place.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant basé à Huy. Pour les entreprises et indépendants d’Arlon et du sud de la province de Luxembourg, je conçois des sites multilingues sur mesure, des refontes et des applications web. Je descends à Arlon pour cadrer le projet, à environ une heure et demie de route, puis j’assure le suivi à distance.",
                    'local_heading' => "Présent à Arlon",
                    'local' => "Arlon est le chef-lieu de la province de Luxembourg, et la ville vit tournée vers le Grand-Duché voisin : une grande partie des habitants y travaille chaque jour, et les entreprises locales servent souvent une clientèle des deux côtés de la frontière. Cela se retrouve dans les projets web, avec des sites multilingues, français, allemand et anglais compris, et un référencement pensé pour le corridor frontalier. Je couvre Arlon et les communes voisines, d’Attert et Habay à Messancy, Aubange et Étalle. À une heure et demie de Huy, je structure le travail en conséquence : un rendez-vous sur place pour cadrer le projet, un suivi à distance avec des points réguliers, et un déplacement aux étapes clés.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "J’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin. Je travaille aussi de l’autre côté de la frontière, au Grand-Duché, et cette habitude des projets frontaliers sert directement les entreprises arlonaises.",
                    'cta_heading' => "Un projet à Arlon ?",
                ],
                'en' => [
                    'h1' => "Web developer in Arlon",
                    'meta' => "Web developer for Arlon and the south of Belgian Luxembourg: custom multilingual websites, rebuilds and web applications, with on-site project scoping.",
                    'intro' => "I'm Lenny Obez, a freelance web developer based in Huy. For the businesses and freelancers of Arlon and the south of Belgium's province of Luxembourg, I build custom multilingual websites, rebuilds and web applications. I come down to Arlon to frame the project, about an hour and a half away by road, then handle the follow-up remotely.",
                    'local_heading' => "Present in Arlon",
                    'local' => "Arlon is the capital of Belgium's province of Luxembourg, and the town looks towards the neighbouring Grand Duchy: a large share of its residents cross the border every day, and local businesses often serve customers on both sides of it. That shows in the web projects, with multilingual sites, French, German and English included, and search visibility built for the border corridor. I cover Arlon and the neighbouring municipalities, from Attert and Habay to Messancy, Aubange and Étalle. An hour and a half from Huy, I structure the work accordingly: an on-site meeting to frame the project, remote follow-up with regular check-ins, and a trip down at the key stages.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day. I also work across the border in the Grand Duchy, and that familiarity with cross-border projects serves Arlon businesses directly.",
                    'cta_heading' => "A project in Arlon?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Aarlen",
                    'meta' => "Webontwikkelaar voor Aarlen en het zuiden van de provincie Luxemburg : meertalige websites op maat, vernieuwingen en webapplicaties, met afstemming ter plaatse.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar gevestigd in Huy. Voor de bedrijven en zelfstandigen van Aarlen en het zuiden van de Belgische provincie Luxemburg bouw ik meertalige websites op maat, vernieuwingen en webapplicaties. Ik kom naar Aarlen om het project uit te tekenen, op ongeveer anderhalf uur rijden, en volg daarna op afstand op.",
                    'local_heading' => "Aanwezig in Aarlen",
                    'local' => "Aarlen is de hoofdplaats van de Belgische provincie Luxemburg, en de stad leeft met de blik op het naburige Groothertogdom : een groot deel van de inwoners werkt er elke dag, en de lokale bedrijven bedienen vaak klanten aan beide kanten van de grens. Dat zie je in de webprojecten : meertalige sites, Frans, Duits en Engels inbegrepen, en vindbaarheid gericht op de grensstreek. Ik bedien Aarlen en de buurgemeenten, van Attert en Habay tot Messancy, Aubange en Étalle. Op anderhalf uur van Huy structureer ik het werk daarnaar : een afspraak ter plaatse om het project uit te tekenen, opvolging op afstand met regelmatige overlegmomenten, en een verplaatsing op de sleutelmomenten.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "Ik droeg bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt. Ik werk ook aan de andere kant van de grens, in het Groothertogdom, en die vertrouwdheid met grensoverschrijdende projecten komt de Aarlense bedrijven rechtstreeks ten goede.",
                    'cta_heading' => "Een project in Aarlen?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Arel",
                    'meta' => "Webentwickler für Arel (Arlon) und den Süden der Provinz Luxemburg: mehrsprachige Websites nach Maß, Überarbeitungen und Webanwendungen, mit Terminen vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler mit Sitz in Huy. Für die Unternehmen und Selbstständigen von Arel (Arlon) und dem Süden der belgischen Provinz Luxemburg baue ich mehrsprachige Websites nach Maß, Überarbeitungen und Webanwendungen. Für die Projektabstimmung komme ich nach Arel, rund anderthalb Stunden entfernt, danach betreue ich das Projekt aus der Ferne.",
                    'local_heading' => "Präsent in Arel",
                    'local' => "Arel ist der Hauptort der belgischen Provinz Luxemburg, und die Stadt lebt mit Blick auf das benachbarte Großherzogtum : ein großer Teil der Einwohner arbeitet dort, und die lokalen Unternehmen bedienen oft Kunden auf beiden Seiten der Grenze. Das zeigt sich in den Webprojekten : mehrsprachige Websites, Französisch, Deutsch und Englisch inbegriffen, und Sichtbarkeit, die auf den Grenzkorridor ausgerichtet ist. Ich betreue Arel und die Nachbargemeinden, von Attert und Habay bis Messancy, Aubange und Étalle. Anderthalb Stunden von Huy entfernt strukturiere ich die Arbeit entsprechend : ein Termin vor Ort zur Projektabstimmung, Betreuung aus der Ferne mit regelmäßigen Abstimmungen und eine Fahrt zu den Schlüsseletappen.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "Ich habe an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind. Ich arbeite auch jenseits der Grenze im Großherzogtum, und diese Vertrautheit mit grenzüberschreitenden Projekten kommt den Areler Unternehmen direkt zugute.",
                    'cta_heading' => "Ein Projekt in Arel?",
                ],
            ],
        ],
        'bruxelles' => [
            'world' => 'development',
            'city' => 'Bruxelles',
            'slugs' => [
                'fr' => 'developpeur-web-bruxelles',
                'en' => 'web-developer-brussels',
                'nl' => 'webontwikkelaar-brussel',
                'de' => 'webentwickler-bruessel',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Bruxelles",
                    'meta' => "Développeur web indépendant pour Bruxelles : sites multilingues sur mesure, refontes et reprise de sites existants, avec déplacement dans la capitale.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant. Depuis Huy, à environ une heure de la capitale, je travaille pour les entreprises et organisations bruxelloises : sites multilingues sur mesure, refontes et reprise de sites existants. Je monte à Bruxelles pour les réunions clés, le reste se règle à distance.",
                    'local_heading' => "Présent à Bruxelles",
                    'local' => "Bruxelles concentre les sièges d’entreprises, les institutions et de nombreuses agences, et pourtant beaucoup de structures y cherchent un interlocuteur unique, senior, qui construit et qui répond. Le marché bruxellois a aussi sa contrainte propre : un site sérieux y vit en plusieurs langues, français et néerlandais au minimum, souvent l’anglais en plus, et je livre ce multilinguisme nativement. J’interviens dans toute la Région, d’Ixelles à Schaerbeek en passant par Uccle, Anderlecht, Etterbeek et Saint-Gilles. À une heure de route, la formule est simple : les réunions de cadrage et les étapes clés sur place, le reste à distance, avec des réponses rapides.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "À Bruxelles même, l’Académie du Maquillage Annick Cayot m’a confié son site WordPress. Au-delà, j’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales belges utilisées le jour du scrutin.",
                    'cta_heading' => "Un projet à Bruxelles ?",
                ],
                'en' => [
                    'h1' => "Web developer in Brussels",
                    'meta' => "Freelance web developer for Brussels: custom multilingual websites, rebuilds and takeovers of existing sites, with meetings on site in the capital.",
                    'intro' => "I'm Lenny Obez, a freelance web developer. From Huy, about an hour from the capital, I work for Brussels businesses and organisations: custom multilingual websites, rebuilds and takeovers of existing sites. I come to Brussels for the key meetings, the rest is handled remotely.",
                    'local_heading' => "Present in Brussels",
                    'local' => "Brussels gathers head offices, institutions and plenty of agencies, yet many organisations there want a single senior contact who builds and who answers. The Brussels market has its own constraint too: a serious website lives in several languages, French and Dutch at minimum, often English on top, and I deliver that multilingualism natively. I work across the Region, from Ixelles to Schaerbeek through Uccle, Anderlecht, Etterbeek and Saint-Gilles. An hour away by road, the arrangement is simple: scoping meetings and key stages on site, the rest remotely, with fast answers.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "In Brussels itself, the Académie du Maquillage Annick Cayot trusted me with its WordPress site. Beyond that, I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with Belgian election platforms used on polling day.",
                    'cta_heading' => "A project in Brussels?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Brussel",
                    'meta' => "Zelfstandig webontwikkelaar voor Brussel : meertalige websites op maat, vernieuwingen en overname van bestaande sites, met vergaderingen ter plaatse.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar. Vanuit Huy, op ongeveer een uur van de hoofdstad, werk ik voor Brusselse bedrijven en organisaties : meertalige websites op maat, vernieuwingen en overname van bestaande sites. Voor de sleutelvergaderingen kom ik naar Brussel, de rest verloopt op afstand.",
                    'local_heading' => "Aanwezig in Brussel",
                    'local' => "Brussel verzamelt hoofdzetels, instellingen en talrijke agentschappen, en toch zoeken veel organisaties er één vast, ervaren aanspreekpunt dat bouwt en antwoordt. De Brusselse markt heeft ook zijn eigen vereiste : een degelijke website leeft er in meerdere talen, Frans en Nederlands op zijn minst, vaak ook Engels, en die meertaligheid lever ik standaard. Ik werk in het hele Gewest, van Elsene tot Schaarbeek, over Ukkel, Anderlecht, Etterbeek en Sint-Gillis. Op een uur rijden is de formule eenvoudig : de afstemmings- en sleutelmomenten ter plaatse, de rest op afstand, met snelle antwoorden.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "In Brussel zelf vertrouwde de Académie du Maquillage Annick Cayot me haar WordPress-site toe. Daarnaast droeg ik bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan Belgische verkiezingsplatformen die op de stembusdag worden gebruikt.",
                    'cta_heading' => "Een project in Brussel?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Brüssel",
                    'meta' => "Selbstständiger Webentwickler für Brüssel: mehrsprachige Websites nach Maß, Überarbeitungen und Übernahme bestehender Websites, mit Terminen vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler. Von Huy aus, rund eine Stunde von der Hauptstadt entfernt, arbeite ich für Brüsseler Unternehmen und Organisationen : mehrsprachige Websites nach Maß, Überarbeitungen und Übernahme bestehender Websites. Für die wichtigen Termine komme ich nach Brüssel, der Rest läuft aus der Ferne.",
                    'local_heading' => "Präsent in Brüssel",
                    'local' => "Brüssel versammelt Firmensitze, Institutionen und zahlreiche Agenturen, und doch suchen viele Organisationen dort einen einzigen erfahrenen Ansprechpartner, der baut und der antwortet. Der Brüsseler Markt hat zudem seine eigene Anforderung : eine seriöse Website lebt dort in mehreren Sprachen, Französisch und Niederländisch mindestens, oft auch Englisch, und diese Mehrsprachigkeit liefere ich von Haus aus. Ich arbeite in der ganzen Region, von Ixelles über Uccle, Anderlecht, Etterbeek und Saint-Gilles bis Schaerbeek. Eine Stunde entfernt ist die Formel einfach : Abstimmungstermine und Schlüsseletappen vor Ort, der Rest aus der Ferne, mit schnellen Antworten.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "In Brüssel selbst hat mir die Académie du Maquillage Annick Cayot ihre WordPress-Website anvertraut. Darüber hinaus habe ich an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an belgischen Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind.",
                    'cta_heading' => "Ein Projekt in Brüssel?",
                ],
            ],
        ],
        'luxembourg' => [
            'world' => 'development',
            'city' => 'Luxembourg',
            'slugs' => [
                'fr' => 'developpeur-web-luxembourg',
                'en' => 'web-developer-luxembourg',
                'nl' => 'webontwikkelaar-luxemburg',
                'de' => 'webentwickler-luxemburg',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Développeur web à Luxembourg",
                    'meta' => "Développeur web belge pour Luxembourg et le Grand-Duché : sites multilingues sur mesure, refontes et applications, avec rendez-vous sur place aux étapes clés.",
                    'intro' => "Je suis Lenny Obez, développeur web indépendant basé à Huy, en Belgique, à environ deux heures de route de Luxembourg. Pour les entreprises du Grand-Duché, je conçois des sites multilingues sur mesure, des refontes et des applications web. Le suivi se fait à distance, avec des rendez-vous sur place aux étapes clés du projet.",
                    'local_heading' => "Présent à Luxembourg",
                    'local' => "Luxembourg est une place financière et institutionnelle où les projets web se traitent naturellement en plusieurs langues, français, anglais et allemand compris, et c’est exactement ainsi que je construis mes sites. Le tissu économique déborde largement la capitale, et je couvre aussi le sud du pays, d’Esch-sur-Alzette à Differdange et Dudelange, ainsi que la première couronne, de Strassen à Bertrange et Mamer. Je connais aussi le pays de l’intérieur : j’ai été gérant d’une SARL luxembourgeoise en 2018 et 2019, donc les réalités administratives locales ne me sont pas étrangères. À deux heures de route, le travail s’organise clairement : cadrage et étapes clés sur place, le reste à distance, avec des points réguliers.",
                    'offers' => [
                        "Sites vitrines et institutionnels sur mesure",
                        "Refonte de sites vieillissants ou lents",
                        "Applications et plateformes web",
                        "Performance et référencement (SEO)",
                        "Maintenance et support continu",
                    ],
                    'proof' => "Au Grand-Duché, j’ai travaillé pour Luxinnovation, l’agence nationale de promotion de l’innovation, au sein de l’agence eTeamsys, et j’ai signé les projets de design de studiOse à Sonlez et de Little Bear à Esch-sur-Alzette. En Belgique, j’ai contribué à des projets pour BNP Paribas Fortis, FN Herstal, Ethias et Mercedes-Benz, ainsi qu’à des plateformes électorales utilisées le jour du scrutin.",
                    'cta_heading' => "Un projet à Luxembourg ?",
                ],
                'en' => [
                    'h1' => "Web developer in Luxembourg",
                    'meta' => "Belgian web developer for Luxembourg and the Grand Duchy: custom multilingual websites, rebuilds and applications, with on-site meetings at key stages.",
                    'intro' => "I'm Lenny Obez, a freelance web developer based in Huy, Belgium, about two hours from Luxembourg by road. For businesses in the Grand Duchy, I build custom multilingual websites, rebuilds and web applications. The follow-up runs remotely, with on-site meetings at the project's key stages.",
                    'local_heading' => "Present in Luxembourg",
                    'local' => "Luxembourg is a financial and institutional hub where web projects naturally run in several languages, French, English and German included, and that's exactly how I build my sites. The economic fabric spreads well beyond the capital, and I also cover the south of the country, from Esch-sur-Alzette to Differdange and Dudelange, as well as the first ring, from Strassen to Bertrange and Mamer. I also know the country from the inside: I managed a Luxembourg SARL in 2018 and 2019, so the local administrative realities are familiar ground. Two hours away by road, the work is organised plainly: scoping and key stages on site, the rest remotely, with regular check-ins.",
                    'offers' => [
                        "Custom showcase and institutional websites",
                        "Rebuilds of ageing or slow sites",
                        "Applications and web platforms",
                        "Performance and search optimisation (SEO)",
                        "Maintenance and ongoing support",
                    ],
                    'proof' => "In the Grand Duchy, I worked for Luxinnovation, the national innovation promotion agency, within the eTeamsys agency, and I signed the design projects for studiOse in Sonlez and Little Bear in Esch-sur-Alzette. In Belgium, I've contributed to projects for BNP Paribas Fortis, FN Herstal, Ethias and Mercedes-Benz, along with election platforms used on polling day.",
                    'cta_heading' => "A project in Luxembourg?",
                ],
                'nl' => [
                    'h1' => "Webontwikkelaar in Luxemburg",
                    'meta' => "Belgische webontwikkelaar voor Luxemburg en het Groothertogdom : meertalige websites op maat, vernieuwingen en applicaties, met afspraken ter plaatse.",
                    'intro' => "Ik ben Lenny Obez, zelfstandig webontwikkelaar gevestigd in Huy, België, op ongeveer twee uur rijden van Luxemburg. Voor bedrijven in het Groothertogdom bouw ik meertalige websites op maat, vernieuwingen en webapplicaties. De opvolging verloopt op afstand, met afspraken ter plaatse op de sleutelmomenten van het project.",
                    'local_heading' => "Aanwezig in Luxemburg",
                    'local' => "Luxemburg is een financieel en institutioneel centrum waar webprojecten vanzelf in meerdere talen lopen, Frans, Engels en Duits inbegrepen, en precies zo bouw ik mijn sites. Het economische weefsel reikt veel verder dan de hoofdstad, en ik bedien ook het zuiden van het land, van Esch-sur-Alzette tot Differdange en Dudelange, en de eerste rand, van Strassen tot Bertrange en Mamer. Ik ken het land ook van binnenuit : ik was in 2018 en 2019 zaakvoerder van een Luxemburgse SARL, dus de lokale administratieve realiteit is vertrouwd terrein. Op twee uur rijden is het werk helder georganiseerd : afstemming en sleutelmomenten ter plaatse, de rest op afstand, met regelmatige overlegmomenten.",
                    'offers' => [
                        "Brochure- en institutionele websites op maat",
                        "Vernieuwing van verouderde of trage sites",
                        "Applicaties en webplatformen",
                        "Prestaties en zoekmachineoptimalisatie (SEO)",
                        "Onderhoud en doorlopende ondersteuning",
                    ],
                    'proof' => "In het Groothertogdom werkte ik voor Luxinnovation, het nationale agentschap voor innovatiepromotie, binnen het agentschap eTeamsys, en ik tekende de designprojecten van studiOse in Sonlez en Little Bear in Esch-sur-Alzette. In België droeg ik bij aan projecten voor BNP Paribas Fortis, FN Herstal, Ethias en Mercedes-Benz, en aan verkiezingsplatformen die op de stembusdag worden gebruikt.",
                    'cta_heading' => "Een project in Luxemburg?",
                ],
                'de' => [
                    'h1' => "Webentwickler in Luxemburg",
                    'meta' => "Belgischer Webentwickler für Luxemburg und das Großherzogtum: mehrsprachige Websites nach Maß, Überarbeitungen und Anwendungen, mit Terminen vor Ort.",
                    'intro' => "Ich bin Lenny Obez, selbstständiger Webentwickler mit Sitz in Huy, Belgien, rund zwei Stunden von Luxemburg entfernt. Für Unternehmen im Großherzogtum baue ich mehrsprachige Websites nach Maß, Überarbeitungen und Webanwendungen. Die Betreuung läuft aus der Ferne, mit Terminen vor Ort zu den Schlüsseletappen des Projekts.",
                    'local_heading' => "Präsent in Luxemburg",
                    'local' => "Luxemburg ist ein Finanz- und Institutionenplatz, an dem Webprojekte wie selbstverständlich mehrsprachig laufen, Französisch, Englisch und Deutsch inbegriffen, und genau so baue ich meine Websites. Das Wirtschaftsgefüge reicht weit über die Hauptstadt hinaus, und ich betreue auch den Süden des Landes, von Esch-sur-Alzette über Differdange bis Dudelange, sowie den ersten Ring, von Strassen über Bertrange bis Mamer. Ich kenne das Land auch von innen : 2018 und 2019 war ich Geschäftsführer einer luxemburgischen SARL, die lokalen Verwaltungsabläufe sind mir also vertraut. Zwei Stunden entfernt ist die Arbeit klar organisiert : Abstimmung und Schlüsseletappen vor Ort, der Rest aus der Ferne, mit regelmäßigen Terminen.",
                    'offers' => [
                        "Maßgeschneiderte Visitenkarten- und Institutionswebsites",
                        "Überarbeitung veralteter oder langsamer Websites",
                        "Anwendungen und Webplattformen",
                        "Leistung und Suchmaschinenoptimierung (SEO)",
                        "Wartung und laufende Unterstützung",
                    ],
                    'proof' => "Im Großherzogtum habe ich für Luxinnovation, die nationale Innovationsagentur, innerhalb der Agentur eTeamsys gearbeitet und die Designprojekte von studiOse in Sonlez und Little Bear in Esch-sur-Alzette verantwortet. In Belgien habe ich an Projekten für BNP Paribas Fortis, FN Herstal, Ethias und Mercedes-Benz sowie an Wahlplattformen mitgewirkt, die am Wahltag im Einsatz sind.",
                    'cta_heading' => "Ein Projekt in Luxemburg?",
                ],
            ],
        ],
        'photo-huy' => [
            'world' => 'photography',
            'city' => 'Huy',
            'slugs' => [
                'fr' => 'photographe-huy',
                'en' => 'photographer-huy',
                'nl' => 'fotograaf-hoei',
                'de' => 'fotograf-huy',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Photographe à Huy",
                    'meta' => "Photographe professionnel à Huy : portrait, corporate et événementiel. Séances dans ma ville dès 200 € HTVA, repérage des lieux inclus, avis Google 4,8/5.",
                    'intro' => "Je suis Lenny Obez, photographe professionnel établi à Huy. Portrait, photo corporate et couverture d’événements : je travaille dans ma ville, chez vous, dans vos locaux ou en extérieur, sans frais de déplacement à Huy.",
                    'local_heading' => "Photographier à Huy",
                    'local' => "Huy est ma ville, et ça se voit dans les images : je sais quand la lumière tombe bien sur les quais de Meuse, quels coins autour de la collégiale restent calmes pour un portrait, et où placer une équipe pour un fond propre. Avant chaque séance, je repère le lieu et je prépare la lumière, naturelle ou façonnée. Je couvre aussi les communes voisines, de Wanze à Amay et Marchin, pour les séances à domicile ou en entreprise.",
                    'offers' => [
                        "Portrait individuel ou de famille, dès 200 € HTVA",
                        "Portraits corporate et photos d’équipe, dès 600 € HTVA",
                        "Événements et reportage, dès 600 € HTVA",
                        "Packshots et photos de produits, dès 200 € HTVA",
                        "Photographie immobilière, dès 300 € HTVA",
                    ],
                    'proof' => "Mes clients me notent 4,8/5 sur Google (17 avis, relevé en juillet 2026). Chaque séance suit le même déroulé : briefing, prise de vue, sélection, retouche soignée et livraison en fichiers web et impression, avec un aperçu rapide pour les événements.",
                    'cta_heading' => "Une séance photo à Huy ?",
                ],
                'en' => [
                    'h1' => "Photographer in Huy",
                    'meta' => "Professional photographer in Huy: portrait, corporate and event photography. Shoots in my home town from €200 excl. VAT, location scouting included, 4.8/5 on Google.",
                    'intro' => "I'm Lenny Obez, a professional photographer based in Huy. Portraits, corporate photography and event coverage: I shoot in my own town, at your home, in your workplace or outdoors, with no travel charge within Huy.",
                    'local_heading' => "Shooting in Huy",
                    'local' => "Huy is my town, and it shows in the images: I know when the light falls right on the Meuse quays, which corners around the collegiate church stay quiet for a portrait, and where to place a team for a clean backdrop. Before every session I scout the spot and plan the light, natural or shaped. I also cover the neighbouring municipalities, from Wanze to Amay and Marchin, for sessions at home or at work.",
                    'offers' => [
                        "Individual or family portrait, from €200 excl. VAT",
                        "Corporate headshots and team photos, from €600 excl. VAT",
                        "Events and reportage, from €600 excl. VAT",
                        "Packshots and product photos, from €200 excl. VAT",
                        "Real estate photography, from €300 excl. VAT",
                    ],
                    'proof' => "My clients rate me 4.8/5 on Google (17 reviews, as of July 2026). Every session runs the same way: briefing, shoot, selection, careful retouching and delivery as web and print files, with a fast preview gallery for events.",
                    'cta_heading' => "A photo session in Huy?",
                ],
                // Same double-form rule as the development entry above; the meta stays within the
                // snippet length so the review proof at its end remains visible.
                'nl' => [
                    'h1' => "Fotograaf in Hoei (Huy)",
                    'meta' => "Professioneel fotograaf in Hoei (Huy) : portret, corporate en evenementen. Shoots vanaf €200 excl. btw, locatieverkenning inbegrepen, 4,8/5 op Google.",
                    'intro' => "Ik ben Lenny Obez, professioneel fotograaf gevestigd in Hoei (Huy). Portret, bedrijfsfotografie en verslag van evenementen : ik fotografeer in mijn eigen stad, bij u thuis, in uw bedrijf of buiten, zonder verplaatsingskosten binnen Hoei.",
                    'local_heading' => "Fotograferen in Hoei",
                    'local' => "Hoei is mijn stad, en dat zie je in de beelden : ik weet wanneer het licht mooi valt op de Maaskades, welke hoekjes rond de collegiale kerk rustig blijven voor een portret, en waar een team staat voor een strakke achtergrond. Voor elke sessie verken ik de plek en bereid ik het licht voor, natuurlijk of gevormd. Ik bedien ook de buurgemeenten, van Wanze tot Amay en Marchin, voor sessies thuis of op de werkvloer.",
                    'offers' => [
                        "Individueel of familieportret, vanaf €200 excl. btw",
                        "Corporate portretten en teamfoto's, vanaf €600 excl. btw",
                        "Evenementen en reportage, vanaf €600 excl. btw",
                        "Packshots en productfoto's, vanaf €200 excl. btw",
                        "Vastgoedfotografie, vanaf €300 excl. btw",
                    ],
                    'proof' => "Mijn klanten geven me 4,8/5 op Google (17 reviews, peildatum juli 2026). Elke sessie verloopt op dezelfde manier : briefing, shoot, selectie, zorgvuldige retouche en levering als web- en printbestanden, met een snelle preview voor evenementen.",
                    'cta_heading' => "Een fotosessie in Hoei?",
                ],
                'de' => [
                    'h1' => "Fotograf in Huy",
                    'meta' => "Professioneller Fotograf in Huy: Porträt, Corporate und Events. Shootings in meiner Stadt ab 200 € zzgl. MwSt., Locationsuche inklusive, 4,8/5 bei Google.",
                    'intro' => "Ich bin Lenny Obez, professioneller Fotograf mit Sitz in Huy. Porträt, Unternehmensfotografie und Eventbegleitung : Ich fotografiere in meiner eigenen Stadt, bei Ihnen zu Hause, in Ihrem Unternehmen oder im Freien, ohne Anfahrtskosten innerhalb von Huy.",
                    'local_heading' => "Fotografieren in Huy",
                    'local' => "Huy ist meine Stadt, und das sieht man den Bildern an : Ich weiß, wann das Licht auf den Maaskais gut fällt, welche Ecken rund um die Stiftskirche für ein Porträt ruhig bleiben und wo ein Team für einen sauberen Hintergrund steht. Vor jeder Session erkunde ich den Ort und plane das Licht, natürlich oder geformt. Ich betreue auch die Nachbargemeinden, von Wanze über Amay bis Marchin, für Sessions zu Hause oder im Betrieb.",
                    'offers' => [
                        "Einzel- oder Familienporträt, ab 200 € zzgl. MwSt.",
                        "Corporate-Porträts und Teamfotos, ab 600 € zzgl. MwSt.",
                        "Events und Reportage, ab 600 € zzgl. MwSt.",
                        "Packshots und Produktfotos, ab 200 € zzgl. MwSt.",
                        "Immobilienfotografie, ab 300 € zzgl. MwSt.",
                    ],
                    'proof' => "Meine Kunden bewerten mich bei Google mit 4,8/5 (17 Bewertungen, Stand Juli 2026). Jede Session läuft gleich ab : Briefing, Shooting, Auswahl, sorgfältige Retusche und Lieferung als Web- und Druckdateien, mit einer schnellen Vorschau bei Events.",
                    'cta_heading' => "Ein Fotoshooting in Huy?",
                ],
            ],
        ],
        'photo-corporate-liege' => [
            'world' => 'photography',
            'city' => 'Liège',
            'slugs' => [
                'fr' => 'photographe-entreprise-liege',
                'en' => 'business-photographer-liege',
                'nl' => 'bedrijfsfotograaf-luik',
                'de' => 'unternehmensfotograf-luettich',
            ],
            'content' => [
                'fr' => [
                    'h1' => "Photographe d’entreprise à Liège",
                    'meta' => "Photographe d’entreprise à Liège : portraits corporate, photos d’équipe et reportages en entreprise. Déplacement inclus dans l’agglomération, dès 600 € HTVA, avis Google 4,8/5.",
                    'intro' => "Je suis Lenny Obez, photographe professionnel. Depuis Huy, à trente minutes de Liège, je photographie pour les entreprises liégeoises : portraits corporate homogènes, photos d’équipe, reportages métier et images pour vos supports de communication. Le déplacement dans l’agglomération est compris dans le devis.",
                    'local_heading' => "En entreprise à Liège",
                    'local' => "Liège concentre des sièges d’entreprises, des PME industrielles, des cabinets et des institutions, et tous ont besoin des mêmes images : des visages professionnels cohérents et des photos qui montrent le métier tel qu’il se pratique. Je photographie dans vos locaux, de Seraing à Herstal en passant par le centre : un coin de bureau suffit pour installer un fond et une lumière constants. Une demi-journée couvre souvent une équipe entière, et le rendu reste identique d’un collaborateur à l’autre, même quand les séances s’étalent sur plusieurs jours.",
                    'offers' => [
                        "Portraits corporate et trombinoscopes, dès 600 € HTVA",
                        "Reportage en entreprise et photos métier, dès 600 € HTVA",
                        "Événements d’entreprise, dès 600 € HTVA",
                        "Packshots et photos de produits, dès 200 € HTVA",
                        "Photos de locaux et d’immobilier d’entreprise, dès 300 € HTVA",
                    ],
                    'proof' => "Mes clients me notent 4,8/5 sur Google (17 avis, relevé en juillet 2026). Je livre des fichiers prêts pour vos usages : site web, LinkedIn, presse et impression, avec des recadrages adaptés à votre charte et une retouche homogène sur toute la série.",
                    'cta_heading' => "Un shooting en entreprise à Liège ?",
                ],
                'en' => [
                    'h1' => "Business photographer in Liège",
                    'meta' => "Business photographer in Liège: corporate headshots, team photos and workplace reportage. Travel included across the agglomeration, from €600 excl. VAT, 4.8/5 on Google.",
                    'intro' => "I'm Lenny Obez, a professional photographer. From Huy, thirty minutes from Liège, I shoot for Liège businesses: consistent corporate headshots, team photos, workplace reportage and images for your communication channels. Travel within the agglomeration is included in the quote.",
                    'local_heading' => "On site in Liège",
                    'local' => "Liège gathers head offices, industrial SMEs, firms and institutions, and they all need the same images: consistent professional faces and photos that show the work as it's actually done. I shoot in your workplace, from Seraing through the centre to Herstal: a corner of an office is enough to set up a constant backdrop and light. Half a day often covers a whole team, and the look stays identical from one colleague to the next, even when sessions spread over several days.",
                    'offers' => [
                        "Corporate headshots and staff directories, from €600 excl. VAT",
                        "Workplace reportage and trade photos, from €600 excl. VAT",
                        "Company events, from €600 excl. VAT",
                        "Packshots and product photos, from €200 excl. VAT",
                        "Premises and corporate real estate photos, from €300 excl. VAT",
                    ],
                    'proof' => "My clients rate me 4.8/5 on Google (17 reviews, as of July 2026). I deliver files ready for their use: website, LinkedIn, press and print, with crops matched to your brand guidelines and a consistent edit across the whole series.",
                    'cta_heading' => "A corporate shoot in Liège?",
                ],
                'nl' => [
                    'h1' => "Bedrijfsfotograaf in Luik",
                    'meta' => "Bedrijfsfotograaf in Luik : corporate portretten, teamfoto's en bedrijfsreportages. Verplaatsing inbegrepen in de agglomeratie, vanaf €600 excl. btw, 4,8/5 op Google.",
                    'intro' => "Ik ben Lenny Obez, professioneel fotograaf. Vanuit Huy, op dertig minuten van Luik, fotografeer ik voor Luikse bedrijven : consistente corporate portretten, teamfoto's, bedrijfsreportages en beelden voor uw communicatiekanalen. De verplaatsing binnen de agglomeratie zit in de offerte.",
                    'local_heading' => "Op de werkvloer in Luik",
                    'local' => "Luik verzamelt hoofdzetels, industriële kmo's, kantoren en instellingen, en ze hebben allemaal dezelfde beelden nodig : professionele gezichten in een consistente stijl en foto's die het vak tonen zoals het echt is. Ik fotografeer in uw gebouwen, van Seraing over het centrum tot Herstal : een hoek van een kantoor volstaat om een vaste achtergrond en een vast licht op te stellen. Een halve dag dekt vaak een volledig team, en het beeld blijft identiek van collega tot collega, ook wanneer de sessies over meerdere dagen lopen.",
                    'offers' => [
                        "Corporate portretten en smoelenboeken, vanaf €600 excl. btw",
                        "Bedrijfsreportage en vakfoto's, vanaf €600 excl. btw",
                        "Bedrijfsevenementen, vanaf €600 excl. btw",
                        "Packshots en productfoto's, vanaf €200 excl. btw",
                        "Foto's van gebouwen en bedrijfsvastgoed, vanaf €300 excl. btw",
                    ],
                    'proof' => "Mijn klanten geven me 4,8/5 op Google (17 reviews, peildatum juli 2026). Ik lever bestanden die klaar zijn voor gebruik : website, LinkedIn, pers en druk, met uitsneden volgens uw huisstijl en een consistente retouche over de hele reeks.",
                    'cta_heading' => "Een bedrijfsshoot in Luik?",
                ],
                'de' => [
                    'h1' => "Unternehmensfotograf in Lüttich",
                    'meta' => "Unternehmensfotograf in Lüttich: Corporate-Porträts, Teamfotos und Reportagen im Betrieb. Anfahrt im Ballungsraum inklusive, ab 600 € zzgl. MwSt., 4,8/5 bei Google.",
                    'intro' => "Ich bin Lenny Obez, professioneller Fotograf. Von Huy aus, dreißig Minuten von Lüttich, fotografiere ich für Lütticher Unternehmen : einheitliche Corporate-Porträts, Teamfotos, Reportagen im Betrieb und Bilder für Ihre Kommunikationskanäle. Die Anfahrt im Ballungsraum ist im Angebot enthalten.",
                    'local_heading' => "Im Betrieb in Lüttich",
                    'local' => "Lüttich versammelt Firmensitze, Industrie-KMU, Kanzleien und Institutionen, und alle brauchen dieselben Bilder : einheitliche professionelle Porträts und Fotos, die die Arbeit so zeigen, wie sie wirklich abläuft. Ich fotografiere in Ihren Räumen, von Seraing über das Zentrum bis Herstal : eine Büroecke genügt, um Hintergrund und Licht konstant aufzubauen. Ein halber Tag deckt oft ein ganzes Team ab, und der Look bleibt von Person zu Person identisch, auch wenn sich die Sessions über mehrere Tage verteilen.",
                    'offers' => [
                        "Corporate-Porträts und Mitarbeiterverzeichnisse, ab 600 € zzgl. MwSt.",
                        "Reportage im Betrieb und Berufsfotos, ab 600 € zzgl. MwSt.",
                        "Firmenevents, ab 600 € zzgl. MwSt.",
                        "Packshots und Produktfotos, ab 200 € zzgl. MwSt.",
                        "Fotos von Räumlichkeiten und Gewerbeimmobilien, ab 300 € zzgl. MwSt.",
                    ],
                    'proof' => "Meine Kunden bewerten mich bei Google mit 4,8/5 (17 Bewertungen, Stand Juli 2026). Ich liefere Dateien, die sofort einsetzbar sind : Website, LinkedIn, Presse und Druck, mit Zuschnitten nach Ihren Vorgaben und einer einheitlichen Retusche über die ganze Serie.",
                    'cta_heading' => "Ein Firmenshooting in Lüttich?",
                ],
            ],
        ],
    ];

    /**
     * Labels shared by all of a world's cities, per locale, so they stay out of every city entry.
     *
     * @var array<string, array<string, array<string, string>>>
     */
    private const array LABELS = [
        'development' => [
            'fr' => [
                'offers_heading' => "Ce que je propose",
                'proof_heading' => "Des références au-delà de la région",
                'related_heading' => "Aller plus loin",
                'neighbors_heading' => "Dans les villes voisines",
                'service_areas_link' => "Toutes les zones desservies",
                'services_link' => "Tous les services de développement",
                'cta_text' => "Décrivez-moi votre projet et son emplacement, et je vous réponds dans la journée.",
            ],
            'en' => [
                'offers_heading' => "What I offer",
                'proof_heading' => "References beyond the region",
                'related_heading' => "Go further",
                'neighbors_heading' => "In nearby cities",
                'service_areas_link' => "All service areas",
                'services_link' => "All development services",
                'cta_text' => "Tell me about your project and where it is, and I'll reply the same day.",
            ],
            'nl' => [
                'offers_heading' => "Wat ik aanbied",
                'proof_heading' => "Referenties buiten de regio",
                'related_heading' => "Verder kijken",
                'neighbors_heading' => "In nabijgelegen steden",
                'service_areas_link' => "Alle werkgebieden",
                'services_link' => "Alle ontwikkeldiensten",
                'cta_text' => "Beschrijf uw project en de locatie, en ik antwoord nog dezelfde dag.",
            ],
            'de' => [
                'offers_heading' => "Was ich anbiete",
                'proof_heading' => "Referenzen über die Region hinaus",
                'related_heading' => "Mehr erfahren",
                'neighbors_heading' => "In umliegenden Städten",
                'service_areas_link' => "Alle Einsatzgebiete",
                'services_link' => "Alle Entwicklungsleistungen",
                'cta_text' => "Beschreiben Sie mir Ihr Projekt und den Standort, und ich antworte noch am selben Tag.",
            ],
        ],
        'photography' => [
            'fr' => [
                'offers_heading' => "Prestations et tarifs",
                'proof_heading' => "Avis clients et méthode",
                'related_heading' => "Aller plus loin",
                'neighbors_heading' => "Dans les villes voisines",
                'service_areas_link' => "Toutes les zones desservies",
                'services_link' => "Tous les services photo",
                'cta_text' => "Décrivez-moi la séance que vous imaginez, et je vous réponds dans la journée.",
            ],
            'en' => [
                'offers_heading' => "Services and rates",
                'proof_heading' => "Client reviews and method",
                'related_heading' => "Go further",
                'neighbors_heading' => "In nearby cities",
                'service_areas_link' => "All service areas",
                'services_link' => "All photography services",
                'cta_text' => "Tell me about the shoot you have in mind, and I'll reply the same day.",
            ],
            'nl' => [
                'offers_heading' => "Diensten en tarieven",
                'proof_heading' => "Klantenreviews en werkwijze",
                'related_heading' => "Verder kijken",
                'neighbors_heading' => "In nabijgelegen steden",
                'service_areas_link' => "Alle werkgebieden",
                'services_link' => "Alle fotografiediensten",
                'cta_text' => "Beschrijf de shoot die u voor ogen hebt, en ik antwoord nog dezelfde dag.",
            ],
            'de' => [
                'offers_heading' => "Leistungen und Preise",
                'proof_heading' => "Kundenbewertungen und Arbeitsweise",
                'related_heading' => "Mehr erfahren",
                'neighbors_heading' => "In umliegenden Städten",
                'service_areas_link' => "Alle Einsatzgebiete",
                'services_link' => "Alle Fotografie-Leistungen",
                'cta_text' => "Beschreiben Sie mir das Shooting, das Ihnen vorschwebt, und ich antworte noch am selben Tag.",
            ],
        ],
    ];

    /**
     * Labels of the city-page template, one set per locale. In the format strings, %d is the distance
     * in km and %s the city name.
     *
     * @var array<string, array<string, string>>
     */
    private const array CITY_LABELS = [
        'fr' => [
            'kicker' => 'zones',
            'meta_base' => 'base',
            'meta_base_v' => 'Huy, à %d km',
            'meta_base_home' => 'Huy (ma ville)',
            'meta_radius' => 'rayon',
            'meta_reply' => 'réponse',
            'meta_reply_v' => 'un jour ouvré',
            'proof_kicker' => 'références',
            'proof_h2' => 'Livré dans la région',
            'svc_kicker' => 'services',
            'svc_kicker_v' => 'Ce que je fais',
            'svc_h2' => 'Ce que je construis pour les entreprises de %s',
            'svc1_title' => 'Sites et plateformes',
            'svc1_line' => 'Sites multilingues, plateformes métier, outils internes. Laravel ou CMS selon le besoin.',
            'svc2_title' => 'E-commerce',
            'svc2_line' => 'Boutiques PrestaShop et WooCommerce, catalogues B2B, connexion à votre gestion.',
            'svc3_title' => 'Reprise et maintenance',
            'svc3_line' => "Audit d’un site existant, correctifs, hébergement et suivi après la mise en ligne.",
            'svc_go' => 'services',
            'why_label' => 'interlocuteur local //',
            'why_line' => "Onze ans d’indépendance, une centaine de projets livrés. Le cadrage se fait chez vous quand c’est utile, le reste avance à distance, et vous parlez à la personne qui code.",
            'why_base' => 'base',
            'why_base_v' => 'Huy, 4500',
            'why_travel' => 'déplacement',
            'why_travel_v' => 'cadrage et formation sur site',
            'why_contact' => 'contact',
            'why_contact_v' => 'une personne, du devis à la mise en ligne',
            'cta_meta' => 'devis // réponse sous un jour ouvré',
            'cta_line' => "Décrivez le besoin en quelques lignes, vous recevez une estimation honnête, et non un rendez-vous commercial.",
            'cta_btn' => 'Recevoir un devis',
            'cta_alt' => 'voir les projets',
            'zones_label' => 'zones desservies //',
            'zones_note' => 'Cette page existe aussi en NL, DE et EN.',
            'reviews_label' => 'ils en parlent //',
        ],
        'nl' => [
            'kicker' => 'werkgebied',
            'meta_base' => 'basis',
            'meta_base_v' => 'Hoei, op %d km',
            'meta_base_home' => 'Hoei (mijn stad)',
            'meta_radius' => 'omgeving',
            'meta_reply' => 'antwoord',
            'meta_reply_v' => 'één werkdag',
            'proof_kicker' => 'referenties',
            'proof_h2' => 'Geleverd in de regio',
            'svc_kicker' => 'diensten',
            'svc_kicker_v' => 'Wat ik doe',
            'svc_h2' => 'Wat ik bouw voor bedrijven in %s',
            'svc1_title' => 'Websites en platformen',
            'svc1_line' => 'Meertalige websites, businessplatformen, interne tools. Laravel of CMS naargelang de behoefte.',
            'svc2_title' => 'E-commerce',
            'svc2_line' => 'PrestaShop- en WooCommerce-shops, B2B-catalogi, koppeling met uw beheer.',
            'svc3_title' => 'Overname en onderhoud',
            'svc3_line' => 'Audit van een bestaande site, fixes, hosting en opvolging na de lancering.',
            'svc_go' => 'diensten',
            'why_label' => 'lokale contactpersoon //',
            'why_line' => 'Elf jaar zelfstandig, een honderdtal opgeleverde projecten. De scoping gebeurt bij u wanneer dat nuttig is, de rest verloopt op afstand, en u spreekt met de persoon die codeert.',
            'why_base' => 'basis',
            'why_base_v' => 'Hoei, 4500',
            'why_travel' => 'verplaatsing',
            'why_travel_v' => 'scoping en opleiding ter plaatse',
            'why_contact' => 'contact',
            'why_contact_v' => 'één persoon, van offerte tot lancering',
            'cta_meta' => 'offerte // antwoord binnen één werkdag',
            'cta_line' => 'Beschrijf de behoefte in enkele regels, u krijgt een eerlijke inschatting, geen verkoopgesprek.',
            'cta_btn' => 'Vraag een offerte',
            'cta_alt' => 'bekijk de projecten',
            'zones_label' => 'werkgebied //',
            'zones_note' => 'Deze pagina bestaat ook in FR, DE en EN.',
            'reviews_label' => 'zij vertellen erover //',
        ],
        'de' => [
            'kicker' => 'einzugsgebiet',
            'meta_base' => 'standort',
            'meta_base_v' => 'Huy, %d km entfernt',
            'meta_base_home' => 'Huy (meine Stadt)',
            'meta_radius' => 'umkreis',
            'meta_reply' => 'antwort',
            'meta_reply_v' => 'ein Werktag',
            'proof_kicker' => 'referenzen',
            'proof_h2' => 'Geliefert in der Region',
            'svc_kicker' => 'leistungen',
            'svc_kicker_v' => 'Was ich mache',
            'svc_h2' => 'Was ich für Unternehmen in %s baue',
            'svc1_title' => 'Websites und Plattformen',
            'svc1_line' => 'Mehrsprachige Websites, Business-Plattformen, interne Tools. Laravel oder CMS je nach Bedarf.',
            'svc2_title' => 'E-Commerce',
            'svc2_line' => 'PrestaShop- und WooCommerce-Shops, B2B-Kataloge, Anbindung an Ihre Verwaltung.',
            'svc3_title' => 'Übernahme und Wartung',
            'svc3_line' => 'Audit einer bestehenden Website, Korrekturen, Hosting und Betreuung nach dem Livegang.',
            'svc_go' => 'leistungen',
            'why_label' => 'lokaler ansprechpartner //',
            'why_line' => 'Elf Jahre selbstständig, rund hundert gelieferte Projekte. Das Scoping findet bei Ihnen statt, wenn es sinnvoll ist, der Rest läuft aus der Ferne, und Sie sprechen mit der Person, die programmiert.',
            'why_base' => 'standort',
            'why_base_v' => 'Huy, 4500',
            'why_travel' => 'anfahrt',
            'why_travel_v' => 'Scoping und Schulung vor Ort',
            'why_contact' => 'kontakt',
            'why_contact_v' => 'eine Person, vom Angebot bis zum Livegang',
            'cta_meta' => 'angebot // antwort innerhalb eines Werktags',
            'cta_line' => 'Beschreiben Sie den Bedarf in wenigen Zeilen, Sie erhalten eine ehrliche Einschätzung, kein Verkaufsgespräch.',
            'cta_btn' => 'Angebot anfragen',
            'cta_alt' => 'Projekte ansehen',
            'zones_label' => 'einzugsgebiet //',
            'zones_note' => 'Diese Seite gibt es auch auf FR, NL und EN.',
            'reviews_label' => 'stimmen von kunden //',
        ],
        'en' => [
            'kicker' => 'areas served',
            'meta_base' => 'base',
            'meta_base_v' => 'Huy, %d km away',
            'meta_base_home' => 'Huy (my town)',
            'meta_radius' => 'nearby',
            'meta_reply' => 'response',
            'meta_reply_v' => 'one business day',
            'proof_kicker' => 'references',
            'proof_h2' => 'Delivered in the region',
            'svc_kicker' => 'services',
            'svc_kicker_v' => 'What I do',
            'svc_h2' => 'What I build for businesses in %s',
            'svc1_title' => 'Websites and platforms',
            'svc1_line' => 'Multilingual sites, business platforms, internal tools. Laravel or a CMS depending on the need.',
            'svc2_title' => 'E-commerce',
            'svc2_line' => 'PrestaShop and WooCommerce stores, B2B catalogues, connected to your back office.',
            'svc3_title' => 'Takeover and maintenance',
            'svc3_line' => 'Audit of an existing site, fixes, hosting and follow-up after launch.',
            'svc_go' => 'services',
            'why_label' => 'local contact //',
            'why_line' => 'Eleven years independent, around a hundred projects delivered. Scoping happens at your place when useful, the rest moves remotely, and you talk to the person who writes the code.',
            'why_base' => 'base',
            'why_base_v' => 'Huy, 4500',
            'why_travel' => 'on site',
            'why_travel_v' => 'scoping and training at your office',
            'why_contact' => 'contact',
            'why_contact_v' => 'one person, from quote to launch',
            'cta_meta' => 'quote // answered within one business day',
            'cta_line' => 'Describe the need in a few lines and you get an honest estimate, not a sales meeting.',
            'cta_btn' => 'Request a quote',
            'cta_alt' => 'view projects',
            'zones_label' => 'areas served //',
            'zones_note' => 'This page also exists in FR, NL and DE.',
            'reviews_label' => 'client voices //',
        ],
    ];

    /**
     * Photography wording of CITY_LABELS (same slots). Every line is grounded in the photography AREAS
     * copy, so the labels claim nothing the city pages do not.
     *
     * @var array<string, array<string, string>>
     */
    private const array CITY_LABELS_PHOTO = [
        'fr' => [
            'kicker' => 'zones desservies',
            'meta_base' => 'base',
            'meta_base_v' => 'Huy, à %d km',
            'meta_base_home' => 'Huy (ma ville)',
            'meta_radius' => 'rayon',
            'meta_reply' => 'réponse',
            'meta_reply_v' => 'un jour ouvré',
            'proof_kicker' => 'références',
            'proof_h2' => 'Photographié dans la région',
            'svc_kicker' => 'séances',
            'svc_kicker_v' => 'Ce que je fais',
            'svc_h2' => 'Ce que je photographie à %s',
            'svc1_title' => 'Portraits',
            'svc1_line' => "Portrait individuel ou de famille dès 200 € HTVA, photos d’identité conformes dès 25 €, portraits corporate dès 600 € HTVA.",
            'svc2_title' => 'Entreprise et événements',
            'svc2_line' => 'Reportages métier, couverture d’événements et images pour vos supports de communication, dès 600 € HTVA.',
            'svc3_title' => 'Produits et immobilier',
            'svc3_line' => "Packshots et photos de produits dès 200 € HTVA, photographie immobilière et locaux d’entreprise dès 300 € HTVA.",
            'svc_go' => 'les services',
            'why_label' => 'photographe local //',
            'why_line' => 'Photographe professionnel basé à Huy, noté 4,8/5 sur Google (17 avis). Repérage du lieu avant chaque séance, retouche soignée et livraison en fichiers web et impression.',
            'why_base' => 'base',
            'why_base_v' => 'Huy, 4500',
            'why_travel' => 'sur place',
            'why_travel_v' => 'repérage et séance chez vous',
            'why_contact' => 'contact',
            'why_contact_v' => 'une personne, du devis à la livraison',
            'cta_meta' => 'devis // réponse sous un jour ouvré',
            'cta_line' => 'Décrivez la séance en quelques lignes, vous recevez une estimation honnête, et non un rendez-vous commercial.',
            'cta_btn' => 'Recevoir un devis',
            'cta_alt' => 'voir les galeries',
            'zones_label' => 'zones desservies //',
            'zones_note' => 'Cette page existe aussi en NL, DE et EN.',
            'reviews_label' => 'ils en parlent //',
        ],
        'nl' => [
            'kicker' => 'werkgebied',
            'meta_base' => 'basis',
            'meta_base_v' => 'Hoei, op %d km',
            'meta_base_home' => 'Hoei (mijn stad)',
            'meta_radius' => 'straal',
            'meta_reply' => 'antwoord',
            'meta_reply_v' => 'één werkdag',
            'proof_kicker' => 'referenties',
            'proof_h2' => 'Gefotografeerd in de streek',
            'svc_kicker' => 'sessies',
            'svc_kicker_v' => 'Wat ik doe',
            'svc_h2' => 'Wat ik fotografeer in %s',
            'svc1_title' => 'Portretten',
            'svc1_line' => "Individueel of familieportret vanaf €200 excl. btw, conforme pasfoto's vanaf €25, corporate portretten vanaf €600 excl. btw.",
            'svc2_title' => 'Bedrijven en evenementen',
            'svc2_line' => 'Bedrijfsreportages, verslag van evenementen en beelden voor uw communicatiekanalen, vanaf €600 excl. btw.',
            'svc3_title' => 'Producten en vastgoed',
            'svc3_line' => "Packshots en productfoto's vanaf €200 excl. btw, vastgoed- en bedrijfsfotografie vanaf €300 excl. btw.",
            'svc_go' => 'de diensten',
            'why_label' => 'lokale fotograaf //',
            'why_line' => 'Professioneel fotograaf gevestigd in Hoei, 4,8/5 op Google (17 reviews). Locatieverkenning voor elke sessie, zorgvuldige retouche en levering als web- en printbestanden.',
            'why_base' => 'basis',
            'why_base_v' => 'Hoei, 4500',
            'why_travel' => 'ter plaatse',
            'why_travel_v' => 'verkenning en sessie bij u',
            'why_contact' => 'contact',
            'why_contact_v' => 'één persoon, van offerte tot levering',
            'cta_meta' => 'offerte // antwoord binnen één werkdag',
            'cta_line' => 'Beschrijf de sessie in enkele regels, u krijgt een eerlijke inschatting, geen verkoopgesprek.',
            'cta_btn' => 'Vraag een offerte',
            'cta_alt' => 'bekijk de galerijen',
            'zones_label' => 'werkgebied //',
            'zones_note' => 'Deze pagina bestaat ook in FR, DE en EN.',
            'reviews_label' => 'zij vertellen erover //',
        ],
        'de' => [
            'kicker' => 'einzugsgebiet',
            'meta_base' => 'standort',
            'meta_base_v' => 'Huy, %d km entfernt',
            'meta_base_home' => 'Huy (meine Stadt)',
            'meta_radius' => 'umkreis',
            'meta_reply' => 'antwort',
            'meta_reply_v' => 'ein Werktag',
            'proof_kicker' => 'referenzen',
            'proof_h2' => 'Fotografiert in der Region',
            'svc_kicker' => 'sessions',
            'svc_kicker_v' => 'Was ich mache',
            'svc_h2' => 'Was ich in %s fotografiere',
            'svc1_title' => 'Porträts',
            'svc1_line' => 'Einzel- oder Familienporträt ab 200 € zzgl. MwSt., normkonforme Passfotos ab 25 €, Corporate-Porträts ab 600 € zzgl. MwSt.',
            'svc2_title' => 'Unternehmen und Events',
            'svc2_line' => 'Reportagen im Betrieb, Eventbegleitung und Bilder für Ihre Kommunikationskanäle, ab 600 € zzgl. MwSt.',
            'svc3_title' => 'Produkte und Immobilien',
            'svc3_line' => 'Packshots und Produktfotos ab 200 € zzgl. MwSt., Immobilien- und Firmenfotografie ab 300 € zzgl. MwSt.',
            'svc_go' => 'leistungen',
            'why_label' => 'lokaler fotograf //',
            'why_line' => 'Professioneller Fotograf mit Sitz in Huy, 4,8/5 bei Google (17 Bewertungen). Locationsuche vor jeder Session, sorgfältige Retusche und Lieferung als Web- und Druckdateien.',
            'why_base' => 'standort',
            'why_base_v' => 'Huy, 4500',
            'why_travel' => 'vor ort',
            'why_travel_v' => 'Erkundung und Session bei Ihnen',
            'why_contact' => 'kontakt',
            'why_contact_v' => 'eine Person, vom Angebot bis zur Lieferung',
            'cta_meta' => 'angebot // antwort innerhalb eines Werktags',
            'cta_line' => 'Beschreiben Sie die Session in wenigen Zeilen, Sie erhalten eine ehrliche Einschätzung, kein Verkaufsgespräch.',
            'cta_btn' => 'Angebot anfragen',
            'cta_alt' => 'Galerien ansehen',
            'zones_label' => 'einzugsgebiet //',
            'zones_note' => 'Diese Seite gibt es auch auf FR, NL und EN.',
            'reviews_label' => 'stimmen von kunden //',
        ],
        'en' => [
            'kicker' => 'areas served',
            'meta_base' => 'base',
            'meta_base_v' => 'Huy, %d km away',
            'meta_base_home' => 'Huy (my town)',
            'meta_radius' => 'nearby',
            'meta_reply' => 'response',
            'meta_reply_v' => 'one business day',
            'proof_kicker' => 'references',
            'proof_h2' => 'Shot in the region',
            'svc_kicker' => 'sessions',
            'svc_kicker_v' => 'What I do',
            'svc_h2' => 'What I photograph in %s',
            'svc1_title' => 'Portraits',
            'svc1_line' => 'Individual or family portrait from €200 excl. VAT, compliant ID photos from €25, corporate headshots from €600 excl. VAT.',
            'svc2_title' => 'Business and events',
            'svc2_line' => 'Workplace reportage, event coverage and images for your communication channels, from €600 excl. VAT.',
            'svc3_title' => 'Products and real estate',
            'svc3_line' => 'Packshots and product photos from €200 excl. VAT, real estate and premises photography from €300 excl. VAT.',
            'svc_go' => 'services',
            'why_label' => 'local photographer //',
            'why_line' => 'Professional photographer based in Huy, rated 4.8/5 on Google (17 reviews). Location scouting before every session, careful retouching, delivery as web and print files.',
            'why_base' => 'base',
            'why_base_v' => 'Huy, 4500',
            'why_travel' => 'on site',
            'why_travel_v' => 'scouting and session at your place',
            'why_contact' => 'contact',
            'why_contact_v' => 'one person, from quote to delivery',
            'cta_meta' => 'quote // answered within one business day',
            'cta_line' => 'Describe the session in a few lines and you get an honest estimate, not a sales meeting.',
            'cta_btn' => 'Request a quote',
            'cta_alt' => 'view the galleries',
            'zones_label' => 'areas served //',
            'zones_note' => 'This page also exists in FR, NL and DE.',
            'reviews_label' => 'client voices //',
        ],
    ];

    /**
     * Geography and local references per city page; distance_km is the road distance from the Huy base.
     * `clients` holds only confirmed local references, and an empty list omits the proof section rather
     * than faking one.
     *
     * @var array<string, array{
     *     province: array<string, string>,
     *     distance_km: int,
     *     nearby: list<string>,
     *     clients: list<array{name: string, place: string, what: array<string, string>, chip: string, route: array{name: string, slug: string}}>
     * }>
     */
    private const array CITY_META = [
        'huy' => [
            'province' => ['fr' => 'Province de Liège', 'nl' => 'Provincie Luik', 'de' => 'Provinz Lüttich', 'en' => 'Province of Liège'],
            'distance_km' => 0,
            'nearby' => ['Amay', 'Wanze', 'Marchin', 'Andenne'],
            'clients' => [
                [
                    'name' => 'SpookySo',
                    'place' => 'Andenne',
                    'what' => [
                        'fr' => 'Site sur mesure et photographie pour la tatoueuse.',
                        'nl' => 'Website op maat en fotografie voor de tattoo-artieste.',
                        'de' => 'Maßgeschneiderte Website und Fotografie für die Tätowiererin.',
                        'en' => 'Custom website and photography for the tattoo artist.',
                    ],
                    'chip' => 'Pulsar',
                    'route' => ['name' => 'clients.detail', 'slug' => 'spookyso'],
                ],
                [
                    'name' => 'Dis-moi Huy',
                    'place' => 'Huy',
                    'what' => [
                        'fr' => 'Design pour un restaurant hutois.',
                        'nl' => 'Design voor een restaurant in Hoei.',
                        'de' => 'Design für ein Restaurant in Huy.',
                        'en' => 'Design for a restaurant in Huy.',
                    ],
                    'chip' => 'Design',
                    'route' => ['name' => 'clients.detail', 'slug' => 'dis-moi-huy'],
                ],
                // Based in the Liège area but developed from Huy, so listed on both pages.
                [
                    'name' => 'JCR BioEnergy',
                    'place' => 'Grivegnée',
                    'what' => [
                        'fr' => 'Site refait sous Pulsar (2026), infogérance depuis 2018.',
                        'nl' => 'Site herbouwd op Pulsar (2026), beheer sinds 2018.',
                        'de' => 'Website neu aufgebaut mit Pulsar (2026), Betreuung seit 2018.',
                        'en' => 'Site rebuilt on Pulsar (2026), management since 2018.',
                    ],
                    'chip' => 'Pulsar',
                    'route' => ['name' => 'clients.detail', 'slug' => 'jcr-bioenergy'],
                ],
                // The work was done in Amay, within the Huy area, so it is listed here only.
                [
                    'name' => 'Lakasa → Lokaloo',
                    'place' => 'Amay',
                    'what' => [
                        'fr' => 'Éditions locales du magazine de bons plans.',
                        'nl' => 'Lokale edities van het koopjesmagazine.',
                        'de' => 'Lokalausgaben des Magazins für lokale Angebote.',
                        'en' => 'Local editions of the deals magazine.',
                    ],
                    'chip' => 'Print',
                    'route' => ['name' => 'clients.detail', 'slug' => 'lokaloo'],
                ],
            ],
            // Reviews of work done in this area; the texts live in the `testimonials` catalog.
            'reviews' => [
                ['id' => 't_guiot', 'author' => 'Sophie Guiot', 'org' => 'SpookySo', 'place' => 'Andenne'],
                ['id' => 't_rousselle', 'author' => 'Jean-Claude Rousselle', 'org' => 'JCR BioEnergy', 'place' => 'Grivegnée'],
            ],
        ],
        'liege' => [
            'province' => ['fr' => 'Province de Liège', 'nl' => 'Provincie Luik', 'de' => 'Provinz Lüttich', 'en' => 'Province of Liège'],
            'distance_km' => 30,
            'nearby' => ['Herstal', 'Seraing', 'Ans', 'Chaudfontaine', 'Esneux'],
            'clients' => [
                // Delivered within the Liège agglomeration, so listed here rather than under Huy.
                [
                    'name' => 'GEBEL',
                    'place' => 'Grâce-Hollogne',
                    'what' => [
                        'fr' => 'Plateforme des bureaux de vote, élections 2024.',
                        'nl' => 'Platform voor de stembureaus, verkiezingen 2024.',
                        'de' => 'Plattform der Wahlbüros, Wahlen 2024.',
                        'en' => 'Polling-station platform, 2024 elections.',
                    ],
                    'chip' => 'Laravel',
                    'route' => ['name' => 'development/case-studies.detail', 'slug' => 'site-gebel'],
                ],
                [
                    'name' => 'Aderis',
                    'place' => 'Liège',
                    'what' => [
                        'fr' => "Site de l’entreprise de lettrage et d’enseignes.",
                        'nl' => 'Website van het beletterings- en signalisatiebedrijf.',
                        'de' => 'Website der Firma für Beschriftung und Beschilderung.',
                        'en' => 'Website of the lettering and signage company.',
                    ],
                    'chip' => 'WordPress',
                    'route' => ['name' => 'clients.detail', 'slug' => 'aderis'],
                ],
                [
                    'name' => 'Volvo Nordicar & Scandia',
                    'place' => 'Liège',
                    'what' => [
                        'fr' => 'Site du concessionnaire Volvo, neuf et occasion.',
                        'nl' => 'Website van de Volvo-dealer, nieuw en tweedehands.',
                        'de' => 'Website des Volvo-Autohauses, neu und gebraucht.',
                        'en' => 'Volvo dealership website, new and used.',
                    ],
                    'chip' => 'WordPress',
                    'route' => ['name' => 'clients.detail', 'slug' => 'nordicar'],
                ],
                [
                    'name' => 'Mercedes-Benz CentrEtoile',
                    'place' => 'Liège',
                    'what' => [
                        'fr' => 'Site du concessionnaire Mercedes-Benz, AMG et Smart.',
                        'nl' => 'Website van de Mercedes-Benz-, AMG- en Smart-dealer.',
                        'de' => 'Website des Mercedes-Benz-, AMG- und Smart-Händlers.',
                        'en' => 'Mercedes-Benz, AMG and Smart dealership website.',
                    ],
                    'chip' => 'WordPress',
                    'route' => ['name' => 'clients.detail', 'slug' => 'mercedes-centretoile'],
                ],
                [
                    'name' => 'JCR BioEnergy',
                    'place' => 'Grivegnée',
                    'what' => [
                        'fr' => 'Site refait sous Pulsar (2026), infogérance depuis 2018.',
                        'nl' => 'Site herbouwd op Pulsar (2026), beheer sinds 2018.',
                        'de' => 'Website neu aufgebaut mit Pulsar (2026), Betreuung seit 2018.',
                        'en' => 'Site rebuilt on Pulsar (2026), management since 2018.',
                    ],
                    'chip' => 'Pulsar',
                    'route' => ['name' => 'clients.detail', 'slug' => 'jcr-bioenergy'],
                ],
            ],
            'reviews' => [
                ['id' => 't_rousselle', 'author' => 'Jean-Claude Rousselle', 'org' => 'JCR BioEnergy', 'place' => 'Grivegnée'],
            ],
        ],
        'namur' => [
            'province' => ['fr' => 'Province de Namur', 'nl' => 'Provincie Namen', 'de' => 'Provinz Namur', 'en' => 'Province of Namur'],
            'distance_km' => 35,
            'nearby' => ['Jambes', 'Gembloux', 'Andenne', 'Profondeville'],
            'clients' => [
                [
                    'name' => 'Verdicci',
                    'place' => 'Profondeville',
                    'what' => [
                        'fr' => "Design pour l’enseigne de décoration d’intérieur.",
                        'nl' => 'Design voor het interieurdecoratiemerk.',
                        'de' => 'Design für die Inneneinrichtungsmarke.',
                        'en' => 'Design for the interior decoration brand.',
                    ],
                    'chip' => 'Design',
                    'route' => ['name' => 'clients.detail', 'slug' => 'verdicci'],
                ],
            ],
        ],
        'charleroi' => [
            'province' => ['fr' => 'Province de Hainaut', 'nl' => 'Provincie Henegouwen', 'de' => 'Provinz Hennegau', 'en' => 'Province of Hainaut'],
            'distance_km' => 70,
            'nearby' => ['Gosselies', 'Fleurus', 'Châtelet', 'Thuin'],
            'clients' => [
                // An agency engagement, so worded as team work, never solo. The two sites belong to
                // one client, whose page uses the crefilux slug.
                [
                    'name' => 'Crefibel & Crefilux',
                    'place' => 'Charleroi',
                    'what' => [
                        'fr' => "Sites et simulateur de crédit, au sein de l’agence eTeamsys.",
                        'nl' => 'Websites en kredietsimulator, binnen het agentschap eTeamsys.',
                        'de' => 'Websites und Kreditsimulator, innerhalb der Agentur eTeamsys.',
                        'en' => 'Websites and credit simulator, within the eTeamsys agency.',
                    ],
                    'chip' => 'WordPress',
                    'route' => ['name' => 'clients.detail', 'slug' => 'crefilux'],
                ],
            ],
        ],
        'waremme' => [
            'province' => ['fr' => 'Province de Liège', 'nl' => 'Provincie Luik', 'de' => 'Provinz Lüttich', 'en' => 'Province of Liège'],
            'distance_km' => 20,
            'nearby' => ['Hannut', 'Oreye', 'Berloz', 'Remicourt'],
            // No confirmed local reference: work for this area's editions was done from the Huy area.
            'clients' => [],
        ],
        'wavre' => [
            'province' => ['fr' => 'Brabant wallon', 'nl' => 'Waals-Brabant', 'de' => 'Wallonisch-Brabant', 'en' => 'Walloon Brabant'],
            'distance_km' => 60,
            'nearby' => ['Ottignies', 'Rixensart', 'Grez-Doiceau', 'Limal'],
            'clients' => [],
        ],
        'louvain-la-neuve' => [
            'province' => ['fr' => 'Brabant wallon', 'nl' => 'Waals-Brabant', 'de' => 'Wallonisch-Brabant', 'en' => 'Walloon Brabant'],
            'distance_km' => 55,
            'nearby' => ['Ottignies', 'Mont-Saint-Guibert', 'Court-Saint-Étienne'],
            'clients' => [
                [
                    'name' => 'TURBO',
                    'place' => 'Ottignies-LLN',
                    'what' => [
                        'fr' => 'Kit graphique du club de triathlon du Blocry.',
                        'nl' => 'Grafische kit voor de triatlonclub van Blocry.',
                        'de' => 'Grafik-Kit für den Triathlonclub in Blocry.',
                        'en' => 'Design kit for the Blocry triathlon club.',
                    ],
                    'chip' => 'Design',
                    'route' => ['name' => 'clients.detail', 'slug' => 'triathlon-universite-racing-blocry'],
                ],
            ],
        ],
        'verviers' => [
            'province' => ['fr' => 'Province de Liège', 'nl' => 'Provincie Luik', 'de' => 'Provinz Lüttich', 'en' => 'Province of Liège'],
            'distance_km' => 55,
            'nearby' => ['Spa', 'Dison', 'Pepinster', 'Theux'],
            // The local edition's work was done from the Huy area, whose entry already covers it.
            'clients' => [],
        ],
        'marche-en-famenne' => [
            'province' => ['fr' => 'Province de Luxembourg', 'nl' => 'Provincie Luxemburg', 'de' => 'Provinz Luxemburg', 'en' => 'Province of Luxembourg'],
            'distance_km' => 45,
            'nearby' => ['Rochefort', 'Durbuy', 'Hotton', 'Nassogne'],
            'clients' => [
                [
                    'name' => 'GEIE Destination Ardenne',
                    'place' => 'Ardenne',
                    'what' => [
                        'fr' => 'Guide de la marque territoriale Visit Ardenne.',
                        'nl' => 'Gids van het territoriale merk Visit Ardenne.',
                        'de' => 'Leitfaden der Gebietsmarke Visit Ardenne.',
                        'en' => 'Guide of the Visit Ardenne territorial brand.',
                    ],
                    'chip' => 'Print',
                    'route' => ['name' => 'clients.detail', 'slug' => 'geie-destination-ardenne'],
                ],
            ],
        ],
        'arlon' => [
            'province' => ['fr' => 'Province de Luxembourg', 'nl' => 'Provincie Luxemburg', 'de' => 'Provinz Luxemburg', 'en' => 'Province of Luxembourg'],
            'distance_km' => 110,
            'nearby' => ['Attert', 'Habay', 'Messancy', 'Aubange'],
            'clients' => [],
        ],
        'bruxelles' => [
            'province' => ['fr' => 'Région de Bruxelles-Capitale', 'nl' => 'Brussels Hoofdstedelijk Gewest', 'de' => 'Region Brüssel-Hauptstadt', 'en' => 'Brussels-Capital Region'],
            'distance_km' => 85,
            'nearby' => ['Ixelles', 'Uccle', 'Schaerbeek', 'Zaventem'],
            'clients' => [
                [
                    'name' => 'Académie Annick Cayot',
                    'place' => 'Bruxelles',
                    'what' => [
                        'fr' => "Site de l’académie de maquillage professionnel.",
                        'nl' => 'Website van de professionele make-upacademie.',
                        'de' => 'Website der Akademie für professionelles Make-up.',
                        'en' => 'Website of the professional makeup academy.',
                    ],
                    'chip' => 'WordPress',
                    'route' => ['name' => 'clients.detail', 'slug' => 'annick-cayot'],
                ],
            ],
        ],
        'luxembourg' => [
            'province' => ['fr' => 'Grand-Duché de Luxembourg', 'nl' => 'Groothertogdom Luxemburg', 'de' => 'Großherzogtum Luxemburg', 'en' => 'Grand Duchy of Luxembourg'],
            'distance_km' => 160,
            'nearby' => ['Esch-sur-Alzette', 'Strassen', 'Bertrange', 'Kirchberg'],
            'clients' => [
                [
                    'name' => 'Luxinnovation',
                    'place' => 'Luxembourg',
                    'what' => [
                        'fr' => "Plateforme de l’agence nationale de l’innovation.",
                        'nl' => 'Platform van het nationale innovatieagentschap.',
                        'de' => 'Plattform der nationalen Innovationsagentur.',
                        'en' => 'Platform of the national innovation agency.',
                    ],
                    'chip' => 'WordPress',
                    'route' => ['name' => 'clients.detail', 'slug' => 'luxinnovation'],
                ],
                [
                    'name' => 'Codipro',
                    'place' => 'Luxembourg',
                    'what' => [
                        'fr' => 'Catalogue des anneaux de levage brevetés.',
                        'nl' => 'Catalogus van de gepatenteerde hijsogen.',
                        'de' => 'Katalog der patentierten Anschlagringe.',
                        'en' => 'Catalogue of the patented lifting rings.',
                    ],
                    'chip' => 'WordPress',
                    'route' => ['name' => 'clients.detail', 'slug' => 'codipro'],
                ],
                [
                    'name' => 'studiOse',
                    'place' => 'Sonlez',
                    'what' => [
                        'fr' => 'Identité du studio de yoga et pilates aérien.',
                        'nl' => 'Identiteit voor de aerial yoga- en pilatesstudio.',
                        'de' => 'Identität für das Aerial-Yoga- und Pilates-Studio.',
                        'en' => 'Identity for the aerial yoga and pilates studio.',
                    ],
                    'chip' => 'Identité',
                    'route' => ['name' => 'clients.detail', 'slug' => 'studiose'],
                ],
            ],
        ],
        // Photography lists only confirmed references with a known place, so the Liège corporate
        // page stays empty rather than invented; reviews reuse the `testimonials` catalog ids.
        'photo-huy' => [
            'province' => ['fr' => 'Province de Liège', 'nl' => 'Provincie Luik', 'de' => 'Provinz Lüttich', 'en' => 'Province of Liège'],
            'distance_km' => 0,
            'nearby' => ['Amay', 'Wanze', 'Marchin', 'Andenne'],
            'clients' => [
                [
                    'name' => 'SpookySo',
                    'place' => 'Andenne',
                    'what' => [
                        'fr' => 'Photographies de la tatoueuse, pour son site et sa communication.',
                        'nl' => "Foto's van de tattoo-artieste, voor haar site en communicatie.",
                        'de' => 'Fotografien der Tätowiererin, für ihre Website und Kommunikation.',
                        'en' => 'Photographs of the tattoo artist, for her site and communication.',
                    ],
                    'chip' => 'Portrait',
                    'route' => ['name' => 'clients.detail', 'slug' => 'spookyso'],
                ],
            ],
            'reviews' => [
                ['id' => 't_guiot', 'author' => 'Sophie Guiot', 'org' => 'SpookySo', 'place' => 'Andenne'],
            ],
        ],
        'photo-corporate-liege' => [
            'province' => ['fr' => 'Province de Liège', 'nl' => 'Provincie Luik', 'de' => 'Provinz Lüttich', 'en' => 'Province of Liège'],
            'distance_km' => 30,
            'nearby' => ['Herstal', 'Seraing', 'Ans', 'Chaudfontaine', 'Esneux'],
            'clients' => [],
        ],
    ];

    private const string FALLBACK_LOCALE = 'en';

    /**
     * Retired city slugs => canonical area id, so old URLs 301 instead of 404 (slugs renamed when the
     * Dutch pages moved to the local exonyms).
     *
     * @var array<string, string>
     */
    public const array LEGACY_CITY_SLUGS = [
        'webontwikkelaar-huy' => 'huy',
    ];

    /**
     * Resolve a canonical area id by matching $slug against any locale's slug, optionally restricted to
     * one world so a services URL never serves another world's city. Null (a 404) when no entry owns it.
     */
    public static function resolveId(string $slug, ?string $world = null): ?string
    {
        if ($slug === '') {
            return null;
        }

        foreach (self::AREAS as $id => $area) {
            if ($world !== null && $area['world'] !== $world) {
                continue;
            }

            foreach ($area['slugs'] as $localeSlug) {
                if ($localeSlug === $slug) {
                    return $id;
                }
            }
        }

        return null;
    }

    /**
     * Full area definition by canonical id, or null when unknown.
     *
     * @return ?array{world: string, city: string, slugs: array<string, string>, content: array<string, array<string, mixed>>}
     */
    public static function find(string $id): ?array
    {
        return self::AREAS[$id] ?? null;
    }

    /**
     * All canonical ids, in declaration (display) order.
     *
     * @return list<string>
     */
    public static function ids(): array
    {
        return array_keys(self::AREAS);
    }

    /**
     * Per-city content for one locale, with the owning world's chrome labels
     * merged in. Falls back to English for any locale without copy.
     *
     * @return array<string, mixed>
     */
    public static function content(string $id, string $locale): array
    {
        $area = self::AREAS[$id];
        $content = $area['content'][$locale] ?? $area['content'][self::FALLBACK_LOCALE];

        return [...self::labels($area['world'], $locale), ...$content, 'city' => $area['city']];
    }

    /**
     * Localized URL slug for an area in a given locale (falls back to English).
     */
    public static function slug(string $id, string $locale): string
    {
        $slugs = self::AREAS[$id]['slugs'];

        return $slugs[$locale] ?? $slugs[self::FALLBACK_LOCALE];
    }

    /**
     * The other areas of $id's world, for internal links between cities; the controller prefixes each
     * locale slug with the localized /{world}/services path.
     *
     * @return list<array{id: string, city: string, slug: string}>
     */
    public static function siblings(string $id, string $locale): array
    {
        $world = self::AREAS[$id]['world'] ?? null;
        if ($world === null) {
            return [];
        }

        $out = [];
        foreach (self::AREAS as $otherId => $area) {
            if ($otherId === $id || $area['world'] !== $world) {
                continue;
            }
            $out[] = ['id' => $otherId, 'city' => $area['city'], 'slug' => self::slug($otherId, $locale)];
        }

        return $out;
    }

    /** @return array<string, string> */
    public static function labels(string $world, string $locale): array
    {
        $labels = self::LABELS[$world] ?? self::LABELS['development'];

        return $labels[$locale] ?? $labels[self::FALLBACK_LOCALE];
    }

    /**
     * Localized city names (exonyms) for the services heading and the zones band; the photography ids
     * reuse the development geography.
     *
     * @var array<string, array<string, string>>
     */
    private const array CITY_NAMES = [
        'huy' => ['fr' => 'Huy', 'nl' => 'Hoei', 'de' => 'Huy', 'en' => 'Huy'],
        'liege' => ['fr' => 'Liège', 'nl' => 'Luik', 'de' => 'Lüttich', 'en' => 'Liège'],
        'namur' => ['fr' => 'Namur', 'nl' => 'Namen', 'de' => 'Namur', 'en' => 'Namur'],
        'charleroi' => ['fr' => 'Charleroi', 'nl' => 'Charleroi', 'de' => 'Charleroi', 'en' => 'Charleroi'],
        'waremme' => ['fr' => 'Waremme', 'nl' => 'Borgworm', 'de' => 'Waremme', 'en' => 'Waremme'],
        'wavre' => ['fr' => 'Wavre', 'nl' => 'Waver', 'de' => 'Wavre', 'en' => 'Wavre'],
        'louvain-la-neuve' => ['fr' => 'Louvain-la-Neuve', 'nl' => 'Louvain-la-Neuve', 'de' => 'Louvain-la-Neuve', 'en' => 'Louvain-la-Neuve'],
        'verviers' => ['fr' => 'Verviers', 'nl' => 'Verviers', 'de' => 'Verviers', 'en' => 'Verviers'],
        'marche-en-famenne' => ['fr' => 'Marche-en-Famenne', 'nl' => 'Marche-en-Famenne', 'de' => 'Marche-en-Famenne', 'en' => 'Marche-en-Famenne'],
        'arlon' => ['fr' => 'Arlon', 'nl' => 'Aarlen', 'de' => 'Arel', 'en' => 'Arlon'],
        'bruxelles' => ['fr' => 'Bruxelles', 'nl' => 'Brussel', 'de' => 'Brüssel', 'en' => 'Brussels'],
        'luxembourg' => ['fr' => 'Luxembourg', 'nl' => 'Luxemburg', 'de' => 'Luxemburg', 'en' => 'Luxembourg'],
        'photo-huy' => ['fr' => 'Huy', 'nl' => 'Hoei', 'de' => 'Huy', 'en' => 'Huy'],
        'photo-corporate-liege' => ['fr' => 'Liège', 'nl' => 'Luik', 'de' => 'Lüttich', 'en' => 'Liège'],
    ];

    /** Localized display name for a city id (falls back to the canonical AREAS name). */
    public static function cityName(string $id, string $locale): string
    {
        return self::CITY_NAMES[$id][$locale] ?? (self::AREAS[$id]['city'] ?? $id);
    }

    /**
     * The city-page chrome labels for a locale, in the development or the photography wording.
     *
     * @return array<string, string>
     */
    public static function cityLabels(string $locale, string $world = 'development'): array
    {
        $set = $world === 'photography' ? self::CITY_LABELS_PHOTO : self::CITY_LABELS;

        return $set[$locale] ?? $set[self::FALLBACK_LOCALE];
    }

    /**
     * Geographic metadata + confirmed local references for a city page, with
     * the province label already localized. Returns null for unknown ids so
     * the template can degrade gracefully.
     *
     * @return ?array{province: string, distance_km: int, nearby: list<string>, clients: list<array{name: string, place: string, what: array<string, string>, chip: string, route: array{name: string, slug: string}}>, reviews: list<array{id: string, author: string, org: string, place: string}>}
     */
    public static function cityMeta(string $id, string $locale): ?array
    {
        $meta = self::CITY_META[$id] ?? null;
        if ($meta === null) {
            return null;
        }

        return [
            'province' => $meta['province'][$locale] ?? $meta['province'][self::FALLBACK_LOCALE],
            'distance_km' => $meta['distance_km'],
            'nearby' => $meta['nearby'],
            'clients' => $meta['clients'],
            'reviews' => $meta['reviews'] ?? [],
        ];
    }
}
