<?php

declare(strict_types=1);

namespace App\Support;

use Pulsar\I18n\TranslatorInterface;

use function array_filter;
use function array_keys;
use function array_values;
use function in_array;
use function sprintf;

/**
 * Per-discipline data of the explore detail pages, kept out of the controller so a change is one array
 * edit; shared page copy lives in the `disciplines` catalog. No invented numbers: a fact renders only once
 * its `value` holds a real figure, and definitions describe the activity, never a claim about practice.
 */
final class Disciplines
{
    private const string FALLBACK_LOCALE = 'en';

    /**
     * The optional fact schema shared by every discipline, so the band reads identically on every page.
     * `label`, `unit` and `note` are catalog keys; a null `value` is skipped.
     *
     * @var list<array{label: string, value: ?string, unit: ?string, note: ?string}>
     */
    private const array FACT_SCHEMA = [
        ['label' => 'disciplines.fact_years',   'value' => null, 'unit' => 'disciplines.fact_years_unit', 'note' => 'disciplines.fact_years_note'],
        ['label' => 'disciplines.fact_terrain', 'value' => null, 'unit' => null,                           'note' => 'disciplines.fact_terrain_note'],
        ['label' => 'disciplines.fact_spots',   'value' => null, 'unit' => null,                           'note' => 'disciplines.fact_spots_note'],
    ];

    /**
     * Canonical id => discipline. `safetyLead` makes the safety frame lead its column so it is read first;
     * `slugs` differ per locale, so canonical and hreflang are built from them; `index` is the fixed "NN"
     * of the kicker and cross-link band.
     *
     * @var array<string, array{
     *     index: string,
     *     safetyLead: bool,
     *     slugs: array<string, string>,
     *     names: array<string, string>,
     *     def: array<string, string>,
     *     facts: list<array{label: string, value: ?string, unit: ?string, note: ?string}>
     * }>
     */
    private const array DISCIPLINES = [
        'airsoft' => [
            'index' => '01',
            'safetyLead' => false,
            'slugs' => ['en' => 'airsoft', 'fr' => 'airsoft', 'nl' => 'airsoft', 'de' => 'airsoft'],
            'names' => ['en' => 'Airsoft', 'fr' => 'Airsoft', 'nl' => 'Airsoft', 'de' => 'Airsoft'],
            'def' => [
                'en' => 'Team tactical simulation game, with replicas and scenarios, on a marked field.',
                'fr' => 'Jeu de simulation tactique en équipe, à répliques et scénarios, sur terrain balisé.',
                'nl' => 'Tactisch simulatiespel in team, met replica’s en scenario’s, op afgebakend terrein.',
                'de' => 'Taktisches Simulationsspiel im Team, mit Nachbildungen und Szenarien, auf markiertem Gelände.',
            ],
            'facts' => self::FACT_SCHEMA,
        ],
        'free-solo' => [
            'index' => '02',
            'safetyLead' => true,
            'slugs' => ['en' => 'free-solo-climbing', 'fr' => 'escalade-free-solo', 'nl' => 'free-solo-klimmen', 'de' => 'free-solo-klettern'],
            'names' => ['en' => 'Free solo climbing', 'fr' => 'Escalade free solo', 'nl' => 'Free solo klimmen', 'de' => 'Free-Solo-Klettern'],
            'def' => [
                'en' => 'Climbing without rope or protection, where the margin rests on real ability and preparation.',
                'fr' => 'Grimper sans corde ni assurage, où la marge tient au niveau réel et à la préparation.',
                'nl' => 'Klimmen zonder touw of zekering, waar de marge steunt op werkelijk niveau en voorbereiding.',
                'de' => 'Klettern ohne Seil und Sicherung, wo die Marge auf echtem Können und Vorbereitung beruht.',
            ],
            'facts' => self::FACT_SCHEMA,
        ],
        'franchissement' => [
            'index' => '03',
            'safetyLead' => false,
            'slugs' => ['en' => 'off-roading', 'fr' => 'franchissement', 'nl' => 'offroad-rijden', 'de' => 'gelaendefahren'],
            'names' => ['en' => 'Off-roading', 'fr' => 'Franchissement', 'nl' => 'Offroad rijden', 'de' => 'Geländefahren'],
            'def' => [
                'en' => 'Crossing difficult terrain in an off-road vehicle, one line at a time.',
                'fr' => 'Franchir un terrain difficile en véhicule tout-terrain, une ligne après l’autre.',
                'nl' => 'Moeilijk terrein nemen met een terreinwagen, lijn voor lijn.',
                'de' => 'Schwieriges Gelände mit einem Geländewagen bewältigen, Linie für Linie.',
            ],
            'facts' => self::FACT_SCHEMA,
        ],
        'parkour' => [
            'index' => '04',
            'safetyLead' => false,
            'slugs' => ['en' => 'parkour', 'fr' => 'parkour', 'nl' => 'parkour', 'de' => 'parkour'],
            'names' => ['en' => 'Parkour', 'fr' => 'Parkour', 'nl' => 'Parkour', 'de' => 'Parkour'],
            'def' => [
                'en' => 'Crossing the urban space through movement, running, jumping, climbing.',
                'fr' => 'Franchir l’espace urbain par le mouvement, courir, sauter, grimper.',
                'nl' => 'De stedelijke ruimte overbruggen door beweging, rennen, springen, klimmen.',
                'de' => 'Den urbanen Raum durch Bewegung überwinden, laufen, springen, klettern.',
            ],
            'facts' => self::FACT_SCHEMA,
        ],
        'urbex' => [
            'index' => '05',
            'safetyLead' => true,
            'slugs' => ['en' => 'urbex', 'fr' => 'urbex', 'nl' => 'urbex', 'de' => 'urbex'],
            'names' => ['en' => 'Urbex', 'fr' => 'Urbex', 'nl' => 'Urbex', 'de' => 'Urbex'],
            'def' => [
                'en' => 'Exploring and documenting abandoned places, without forcing or damaging anything.',
                'fr' => 'Explorer et documenter des lieux abandonnés, sans rien forcer ni dégrader.',
                'nl' => 'Verlaten plekken verkennen en documenteren, zonder iets te forceren of te beschadigen.',
                'de' => 'Verlassene Orte erkunden und dokumentieren, ohne etwas aufzubrechen oder zu beschädigen.',
            ],
            'facts' => self::FACT_SCHEMA,
        ],
        'vtt' => [
            'index' => '06',
            'safetyLead' => false,
            'slugs' => ['en' => 'mountain-biking', 'fr' => 'vtt', 'nl' => 'mountainbiken', 'de' => 'mountainbiking'],
            'names' => ['en' => 'Mountain biking', 'fr' => 'VTT', 'nl' => 'Mountainbiken', 'de' => 'Mountainbiking'],
            'def' => [
                'en' => 'Riding and descending trails on a mountain bike.',
                'fr' => 'Parcourir et descendre des sentiers en vélo tout-terrain.',
                'nl' => 'Paden verkennen en afdalen met de mountainbike.',
                'de' => 'Trails befahren und abfahren mit dem Mountainbike.',
            ],
            'facts' => self::FACT_SCHEMA,
        ],
    ];

    /**
     * Disciplines held back from indexing (noindex, out of the sitemap) until their page is complete;
     * drop an id once it is.
     *
     * @var list<string>
     */
    private const array HELD_NOINDEX = ['vtt'];

    /**
     * Per-discipline, per-locale first-hand narrative, qualitative only with no invented figure; falls back
     * to English. `field` holds the motivation and practice paragraphs; `safety` states the frame
     * factually, never glorified.
     *
     * @var array<string, array<string, array{
     *     field: array{0: string, 1: string},
     *     transfer: string,
     *     where: string,
     *     safety: array{lead: string, nots: array{0: string, 1: string, 2: string}, close: string}
     * }>>
     */
    private const array NARRATIVES = [
        'airsoft' => [
            'en' => [
                'field' => [
                    'Airsoft is where I get the realism that paintball never gave me. The replicas, the loadout, the scenario played straight: that is the appeal, closer to a simulation than a game.',
                    'I play it without a club, on a handful of fields, with my own gear. Milsim scenarios and close-quarters work are what I look for, sometimes in a support or medic role rather than up front.',
                ],
                'transfer' => 'reading a space fast, moving under cover, and staying calm when everything moves at once.',
                'where' => 'Marked fields and close-quarters sites, some of them set up in places that had a first life before airsoft. The point is a contained, agreed terrain, not open ground.',
                'safety' => [
                    'lead' => 'Airsoft is only as safe as the eye protection on the field. Full-seal goggles stay on, from the first replica out of the bag to the last.',
                    'nots' => [
                        'No shot taken until every eye on the field is protected.',
                        'Replicas carried and stored within Belgian law, orange tip and transport rules included.',
                        'No field entered without the organiser’s agreement.',
                    ],
                    'close' => 'Same on a set: the gear and the ground rules come before the first take.',
                ],
            ],
            'fr' => [
                'field' => [
                    'L’airsoft, c’est là que je trouve le réalisme que le paintball ne m’a jamais donné. Les répliques, l’équipement, le scénario joué sérieusement : voilà ce qui m’attire, plus proche d’une simulation que d’un jeu.',
                    'J’y joue sans club, sur quelques terrains, avec mon propre matériel. Ce que je recherche, ce sont les scénarios milsim et le combat rapproché, parfois dans un rôle de soutien ou de médecin plutôt qu’en première ligne.',
                ],
                'transfer' => 'lire un espace vite, se déplacer à couvert, et garder son calme quand tout bouge en même temps.',
                'where' => 'Des terrains balisés et des sites de combat rapproché, dont certains ont eu une première vie avant l’airsoft. L’idée, c’est un terrain délimité et convenu, pas un espace ouvert.',
                'safety' => [
                    'lead' => 'L’airsoft ne vaut que la protection oculaire portée sur le terrain. Les lunettes à joint intégral restent en place, de la première réplique sortie du sac à la dernière.',
                    'nots' => [
                        'Aucun tir tant que tous les yeux du terrain ne sont pas protégés.',
                        'Répliques transportées et rangées dans le cadre de la loi belge, embout orange et règles de transport compris.',
                        'Aucun terrain investi sans l’accord de l’organisateur.',
                    ],
                    'close' => 'Pareil sur un plateau : le matériel et les règles passent avant la première prise.',
                ],
            ],
            'nl' => [
                'field' => [
                    'Airsoft is waar ik het realisme vind dat paintball me nooit gaf. De replica’s, de uitrusting, het scenario dat serieus wordt gespeeld: dat is wat me aantrekt, dichter bij een simulatie dan bij een spel.',
                    'Ik speel het zonder club, op een handvol terreinen, met mijn eigen materiaal. Wat ik zoek zijn milsim-scenario’s en gevecht op korte afstand, soms in een steun- of hulpverlenersrol in plaats van vooraan.',
                ],
                'transfer' => 'een ruimte snel lezen, gedekt bewegen, en kalm blijven wanneer alles tegelijk beweegt.',
                'where' => 'Afgebakende terreinen en sites voor gevecht op korte afstand, sommige met een eerste leven vóór airsoft. Het gaat om een begrensd en afgesproken terrein, geen open veld.',
                'safety' => [
                    'lead' => 'Airsoft is maar zo veilig als de oogbescherming op het terrein. Een volledig afsluitende bril blijft op, van de eerste replica uit de tas tot de laatste.',
                    'nots' => [
                        'Geen schot zolang niet elk oog op het terrein beschermd is.',
                        'Replica’s vervoerd en bewaard binnen de Belgische wet, oranje tip en transportregels inbegrepen.',
                        'Geen terrein betreden zonder akkoord van de organisator.',
                    ],
                    'close' => 'Op een set net zo: het materiaal en de regels komen vóór de eerste opname.',
                ],
            ],
            'de' => [
                'field' => [
                    'Airsoft ist der Ort, an dem ich den Realismus finde, den mir Paintball nie gab. Die Nachbildungen, die Ausrüstung, das ernsthaft gespielte Szenario: genau das reizt mich, näher an einer Simulation als an einem Spiel.',
                    'Ich spiele es ohne Verein, auf einer Handvoll Gelände, mit eigener Ausrüstung. Was ich suche, sind Milsim-Szenarien und Nahkampf, manchmal in einer Unterstützungs- oder Sanitäterrolle statt vorn.',
                ],
                'transfer' => 'einen Raum schnell lesen, in Deckung bewegen und ruhig bleiben, wenn sich alles gleichzeitig bewegt.',
                'where' => 'Markierte Gelände und Nahkampf-Sites, manche mit einem ersten Leben vor dem Airsoft. Es geht um ein begrenztes, vereinbartes Gelände, nicht um offenes Feld.',
                'safety' => [
                    'lead' => 'Airsoft ist nur so sicher wie der Augenschutz auf dem Gelände. Eine vollständig dichte Schutzbrille bleibt auf, von der ersten Nachbildung aus der Tasche bis zur letzten.',
                    'nots' => [
                        'Kein Schuss, solange nicht jedes Auge auf dem Gelände geschützt ist.',
                        'Nachbildungen im Rahmen des belgischen Rechts transportiert und gelagert, orange Spitze und Transportregeln inbegriffen.',
                        'Kein Gelände ohne Zustimmung des Veranstalters betreten.',
                    ],
                    'close' => 'Am Set genauso: Ausrüstung und Regeln kommen vor der ersten Aufnahme.',
                ],
            ],
        ],
        'free-solo' => [
            'en' => [
                'field' => [
                    'I climbed free solo, without rope or protection, for the pure contact with the rock and the focus it forces. It is in the past tense here: I am less in shape than I was, and getting back to it is a goal, not a claim.',
                    'At its best it was the cleanest form of climbing I know, nothing between hands and stone, every move earned. The margin was never in the risk, it was in the preparation.',
                ],
                'transfer' => 'route reading, an honest read of what is possible, and the discipline to back off when it is not.',
                'where' => 'Natural rock, scouted and climbed within reach of home. Exact lines stay off this page: free solo is documented here, never advertised as a spot to try.',
                'safety' => [
                    'lead' => 'Free solo has no second chance, and nothing on this page is an invitation to try it. What made it survivable was years of roped preparation first.',
                    'nots' => [
                        'Nothing attempted that was not first climbed and prepared with protection.',
                        'No move pushed for the camera beyond the level actually held.',
                        'No glamour: the absence of a rope is a fact, not a dare.',
                    ],
                    'close' => 'The same rule frames a shoot: what is not ready is not filmed.',
                ],
            ],
            'fr' => [
                'field' => [
                    'J’ai grimpé en free solo, sans corde ni assurage, pour le contact pur avec la roche et la concentration que cela impose. C’est au passé ici : je suis moins en forme qu’avant, et m’y remettre est un objectif, pas une vantardise.',
                    'Au mieux, c’était la forme d’escalade la plus épurée que je connaisse, rien entre les mains et la pierre, chaque mouvement mérité. La marge n’a jamais tenu au risque, elle tenait à la préparation.',
                ],
                'transfer' => 'lire une voie, évaluer honnêtement ce qui est possible, et la discipline de renoncer quand ça ne l’est pas.',
                'where' => 'De la roche naturelle, repérée et grimpée près de chez moi. Les lignes exactes restent hors de cette page : le free solo y est documenté, jamais présenté comme un spot à essayer.',
                'safety' => [
                    'lead' => 'Le free solo n’offre pas de seconde chance, et rien sur cette page n’invite à l’essayer. Ce qui le rendait survivable, c’était d’abord des années de préparation encordée.',
                    'nots' => [
                        'Rien qui n’a pas d’abord été grimpé et préparé avec assurage.',
                        'Aucun mouvement poussé pour la caméra au-delà du niveau réellement acquis.',
                        'Aucune esbroufe : l’absence de corde est un fait, pas un défi.',
                    ],
                    'close' => 'La même règle cadre un tournage : ce qui n’est pas prêt ne se tourne pas.',
                ],
            ],
            'nl' => [
                'field' => [
                    'Ik klom free solo, zonder touw of zekering, voor het pure contact met de rots en de focus die het afdwingt. Het is hier in de verleden tijd: ik ben minder fit dan vroeger, en er weer aan beginnen is een doel, geen grootspraak.',
                    'Op zijn best was het de zuiverste vorm van klimmen die ik ken, niets tussen handen en steen, elke beweging verdiend. De marge zat nooit in het risico, ze zat in de voorbereiding.',
                ],
                'transfer' => 'een route lezen, eerlijk inschatten wat mogelijk is, en de discipline om af te haken wanneer het dat niet is.',
                'where' => 'Natuurlijke rots, verkend en beklommen dicht bij huis. De exacte lijnen blijven buiten deze pagina: free solo wordt hier gedocumenteerd, nooit aangeprezen als een spot om te proberen.',
                'safety' => [
                    'lead' => 'Free solo geeft geen tweede kans, en niets op deze pagina nodigt uit om het te proberen. Wat het overleefbaar maakte, waren eerst jaren van gezekerde voorbereiding.',
                    'nots' => [
                        'Niets wat niet eerst met zekering is beklommen en voorbereid.',
                        'Geen beweging voor de camera boven het niveau dat werkelijk beheerst is.',
                        'Geen bravoure: de afwezigheid van een touw is een feit, geen uitdaging.',
                    ],
                    'close' => 'Dezelfde regel kadert een opname: wat niet klaar is, wordt niet gefilmd.',
                ],
            ],
            'de' => [
                'field' => [
                    'Ich bin Free Solo geklettert, ohne Seil und Sicherung, für den puren Kontakt mit dem Fels und die Konzentration, die er erzwingt. Hier steht es in der Vergangenheit: Ich bin weniger fit als früher, und wieder einzusteigen ist ein Ziel, keine Angeberei.',
                    'Im besten Fall war es die reinste Form des Kletterns, die ich kenne, nichts zwischen Händen und Stein, jede Bewegung verdient. Die Marge lag nie im Risiko, sie lag in der Vorbereitung.',
                ],
                'transfer' => 'eine Route lesen, ehrlich einschätzen, was möglich ist, und die Disziplin, abzubrechen, wenn es das nicht ist.',
                'where' => 'Natürlicher Fels, erkundet und geklettert in Heimatnähe. Die genauen Linien bleiben von dieser Seite fern: Free Solo wird hier dokumentiert, nie als Spot zum Ausprobieren angepriesen.',
                'safety' => [
                    'lead' => 'Free Solo gibt keine zweite Chance, und nichts auf dieser Seite lädt zum Ausprobieren ein. Überlebbar machte es zuerst jahrelange gesicherte Vorbereitung.',
                    'nots' => [
                        'Nichts, was nicht zuerst mit Sicherung geklettert und vorbereitet wurde.',
                        'Keine Bewegung für die Kamera über dem tatsächlich beherrschten Niveau.',
                        'Keine Effekthascherei: das Fehlen eines Seils ist eine Tatsache, keine Mutprobe.',
                    ],
                    'close' => 'Dieselbe Regel rahmt einen Dreh: Was nicht bereit ist, wird nicht gefilmt.',
                ],
            ],
        ],
        'franchissement' => [
            'en' => [
                'field' => [
                    'Off-roading is the closest thing I know to total freedom: a capable vehicle and a line across terrain that no road reaches.',
                    'I read the ground one obstacle at a time, tyre placement and momentum over brute force. Reaching a place under your own traction, where nothing else goes, is the whole reward.',
                ],
                'transfer' => 'picking a viable line, judging what a vehicle and a crew can actually clear, and planning the approach to a hard-to-reach location.',
                'where' => 'Private and authorised ground, forest tracks where driving is allowed. Off-road stays on terrain that permits it, never across protected nature.',
                'safety' => [
                    'lead' => 'Off-roading is only free where it is legal. The line I pick starts with where I am allowed to drive.',
                    'nots' => [
                        'No driving on protected sites or closed paths.',
                        'No damage to tracks, watercourses or vegetation.',
                        'Recovery gear and a second pair of hands before any committing line.',
                    ],
                    'close' => 'On location it is the same: access is cleared and agreed before a wheel turns.',
                ],
            ],
            'fr' => [
                'field' => [
                    'Le franchissement, c’est ce que je connais de plus proche de la liberté totale : un véhicule capable et une ligne à travers un terrain qu’aucune route n’atteint.',
                    'Je lis le sol un obstacle à la fois, placement des roues et élan plutôt que force brute. Atteindre un endroit par sa seule motricité, là où rien d’autre ne passe, est toute la récompense.',
                ],
                'transfer' => 'choisir une ligne viable, juger ce qu’un véhicule et une équipe peuvent réellement franchir, et planifier l’approche d’un lieu difficile d’accès.',
                'where' => 'Terrains privés et autorisés, chemins forestiers où la conduite est permise. Le tout-terrain reste sur un terrain qui l’autorise, jamais à travers une nature protégée.',
                'safety' => [
                    'lead' => 'Le franchissement n’est libre que là où il est légal. La ligne que je choisis commence par l’endroit où j’ai le droit de rouler.',
                    'nots' => [
                        'Aucune conduite sur site protégé ou chemin fermé.',
                        'Aucune dégradation des chemins, des cours d’eau ou de la végétation.',
                        'Matériel de treuillage et une deuxième paire de mains avant toute ligne engagée.',
                    ],
                    'close' => 'Sur place, c’est pareil : l’accès est dégagé et convenu avant qu’une roue ne tourne.',
                ],
            ],
            'nl' => [
                'field' => [
                    'Offroad rijden is het dichtste wat ik ken bij totale vrijheid: een capabel voertuig en een lijn door terrein dat geen weg bereikt.',
                    'Ik lees de grond obstakel per obstakel, wielplaatsing en momentum in plaats van brute kracht. Een plek bereiken op eigen tractie, waar niets anders komt, is de hele beloning.',
                ],
                'transfer' => 'een haalbare lijn kiezen, inschatten wat een voertuig en een ploeg echt kunnen nemen, en de nadering van een moeilijk bereikbare locatie plannen.',
                'where' => 'Private en toegestane terreinen, bospaden waar rijden mag. Offroad blijft op terrein dat het toelaat, nooit door beschermde natuur.',
                'safety' => [
                    'lead' => 'Offroad is enkel vrij waar het legaal is. De lijn die ik kies begint bij waar ik mag rijden.',
                    'nots' => [
                        'Geen rijden op beschermde sites of gesloten paden.',
                        'Geen schade aan paden, waterlopen of vegetatie.',
                        'Bergingsmateriaal en een tweede paar handen vóór elke lastige lijn.',
                    ],
                    'close' => 'Op locatie net zo: de toegang is vrijgemaakt en afgesproken voordat een wiel draait.',
                ],
            ],
            'de' => [
                'field' => [
                    'Geländefahren ist das Nächste, was ich zur völligen Freiheit kenne: ein fähiges Fahrzeug und eine Linie durch Gelände, das keine Straße erreicht.',
                    'Ich lese den Boden Hindernis für Hindernis, Radstellung und Schwung statt roher Kraft. Einen Ort aus eigener Traktion zu erreichen, wo sonst nichts hinkommt, ist der ganze Lohn.',
                ],
                'transfer' => 'eine fahrbare Linie wählen, einschätzen, was ein Fahrzeug und ein Team wirklich bewältigen, und die Anfahrt zu einem schwer erreichbaren Ort planen.',
                'where' => 'Private und genehmigte Gelände, Waldwege, wo Fahren erlaubt ist. Geländefahren bleibt auf Gelände, das es zulässt, nie durch geschützte Natur.',
                'safety' => [
                    'lead' => 'Geländefahren ist nur frei, wo es legal ist. Die Linie, die ich wähle, beginnt dort, wo ich fahren darf.',
                    'nots' => [
                        'Kein Fahren auf geschützten Sites oder gesperrten Wegen.',
                        'Keine Schäden an Wegen, Gewässern oder Vegetation.',
                        'Bergungsausrüstung und ein zweites Paar Hände vor jeder anspruchsvollen Linie.',
                    ],
                    'close' => 'Vor Ort genauso: Der Zugang ist freigemacht und vereinbart, bevor sich ein Rad dreht.',
                ],
            ],
        ],
        'parkour' => [
            'en' => [
                'field' => [
                    'Parkour, for me, lives mostly in industrial and abandoned settings: it is how I reach and move through the places urbex opens up.',
                    'Crossing a space by movement alone, running, climbing, dropping, teaches a body where it can and cannot go. Years of it are what make an exposed line readable rather than reckless.',
                ],
                'transfer' => 'moving safely on unbuilt terrain, judging a takeoff and a landing, and finding the way up or across that a crew can follow.',
                'where' => 'Urban space and industrial sites, read for movement rather than for looks. The how of choosing them sits on the locations page.',
                'safety' => [
                    'lead' => 'Every move shown was drilled long before it was filmed. Nothing here is a tutorial.',
                    'nots' => [
                        'Nothing attempted above the level actually trained.',
                        'No jump taken without checking the landing first.',
                        'No trespass to force a line.',
                    ],
                    'close' => 'On a set the same discipline caps the risk: what is not prepared is not performed.',
                ],
            ],
            'fr' => [
                'field' => [
                    'Le parkour, chez moi, vit surtout dans l’industriel et l’abandonné : c’est ma façon d’atteindre et de traverser les lieux que l’urbex ouvre.',
                    'Franchir un espace par le seul mouvement, courir, grimper, se laisser tomber, apprend à un corps où il peut aller et où il ne peut pas. Des années de pratique rendent une ligne exposée lisible plutôt qu’imprudente.',
                ],
                'transfer' => 'se déplacer sûrement sur un terrain non aménagé, juger un appel et une réception, et trouver le passage qu’une équipe peut suivre.',
                'where' => 'L’espace urbain et les sites industriels, lus pour le mouvement plutôt que pour l’image. Le choix des lieux est détaillé sur la page locations.',
                'safety' => [
                    'lead' => 'Chaque mouvement montré a été répété bien avant d’être filmé. Rien ici n’est un tutoriel.',
                    'nots' => [
                        'Rien de tenté au-dessus du niveau réellement entraîné.',
                        'Aucun saut sans avoir d’abord vérifié la réception.',
                        'Aucune intrusion pour forcer un passage.',
                    ],
                    'close' => 'Sur un plateau, la même discipline plafonne le risque : ce qui n’est pas préparé ne s’exécute pas.',
                ],
            ],
            'nl' => [
                'field' => [
                    'Parkour leeft bij mij vooral in het industriële en het verlatene: het is mijn manier om de plekken die urbex opent te bereiken en te doorkruisen.',
                    'Een ruimte overbruggen met alleen beweging, rennen, klimmen, je laten vallen, leert een lichaam waar het wel en niet kan. Jaren oefening maken een blootgestelde lijn leesbaar in plaats van roekeloos.',
                ],
                'transfer' => 'veilig bewegen op onbebouwd terrein, een afzet en een landing inschatten, en de doorgang vinden die een ploeg kan volgen.',
                'where' => 'Stedelijke ruimte en industriële sites, gelezen voor de beweging in plaats van voor het beeld. De keuze van de plekken staat op de locationspagina.',
                'safety' => [
                    'lead' => 'Elke getoonde beweging is lang vóór het filmen ingeoefend. Niets hier is een tutorial.',
                    'nots' => [
                        'Niets geprobeerd boven het werkelijk getrainde niveau.',
                        'Geen sprong zonder eerst de landing te controleren.',
                        'Geen inbraak om een doorgang te forceren.',
                    ],
                    'close' => 'Op een set plafonneert dezelfde discipline het risico: wat niet voorbereid is, wordt niet uitgevoerd.',
                ],
            ],
            'de' => [
                'field' => [
                    'Parkour lebt bei mir vor allem im Industriellen und Verlassenen: So erreiche und durchquere ich die Orte, die Urbex öffnet.',
                    'Einen Raum allein durch Bewegung überwinden, laufen, klettern, sich fallen lassen, lehrt einen Körper, wohin er kann und wohin nicht. Jahre der Übung machen eine exponierte Linie lesbar statt leichtsinnig.',
                ],
                'transfer' => 'sich sicher auf unbebautem Gelände bewegen, Absprung und Landung einschätzen und den Weg finden, dem ein Team folgen kann.',
                'where' => 'Urbaner Raum und Industrie-Sites, gelesen für die Bewegung statt für das Bild. Die Wahl der Orte steht auf der Locations-Seite.',
                'safety' => [
                    'lead' => 'Jede gezeigte Bewegung wurde lange vor dem Filmen eingeübt. Nichts hier ist eine Anleitung.',
                    'nots' => [
                        'Nichts über dem tatsächlich trainierten Niveau versucht.',
                        'Kein Sprung, ohne zuerst die Landung zu prüfen.',
                        'Kein Eindringen, um einen Durchgang zu erzwingen.',
                    ],
                    'close' => 'Am Set deckelt dieselbe Disziplin das Risiko: Was nicht vorbereitet ist, wird nicht ausgeführt.',
                ],
            ],
        ],
        'urbex' => [
            'en' => [
                'field' => [
                    'Urbex is my quiet habit: exploring and documenting places the world has left behind, out of plain curiosity about what a building holds once everyone has gone.',
                    'Some of it is named public heritage, like the Lessive earth station, and some is left deliberately unnamed. The camera is the point, not the trophy: I take pictures, nothing else.',
                ],
                'transfer' => 'reading a derelict structure for what is safe, finding light in a dead space, and documenting a location without disturbing it.',
                'where' => 'Abandoned structures and public heritage sites. Fragile locations stay unnamed on purpose, shared on request, so they stay fragile a while longer.',
                'safety' => [
                    'lead' => 'The urbex rule comes first: take nothing, break nothing, leave nothing but footprints. A place outlives your visit only if you treat it that way.',
                    'nots' => [
                        'No forcing an entrance, no breaking in.',
                        'Nothing taken, nothing moved, nothing damaged.',
                        'Fragile spots never located publicly.',
                    ],
                    'close' => 'On a shoot the same care applies: the location is left exactly as it was found.',
                ],
            ],
            'fr' => [
                'field' => [
                    'L’urbex est mon péché mignon : explorer et documenter des lieux que le monde a laissés derrière lui, par simple curiosité de ce qu’un bâtiment garde une fois que tout le monde est parti.',
                    'Une partie est du patrimoine public nommé, comme la station terrienne de Lessive, une autre reste volontairement anonyme. L’appareil est le but, pas le trophée : je prends des photos, rien d’autre.',
                ],
                'transfer' => 'lire une structure à l’abandon pour ce qui est sûr, trouver la lumière dans un espace mort, et documenter un lieu sans le déranger.',
                'where' => 'Des structures abandonnées et des sites patrimoniaux publics. Les lieux fragiles restent anonymes à dessein, partagés sur demande, pour qu’ils restent fragiles un peu plus longtemps.',
                'safety' => [
                    'lead' => 'La règle de l’urbex passe avant tout : ne rien prendre, ne rien casser, ne laisser que des traces de pas. Un lieu ne survit à votre visite que si vous le traitez ainsi.',
                    'nots' => [
                        'Aucune entrée forcée, aucune effraction.',
                        'Rien de pris, rien de déplacé, rien d’abîmé.',
                        'Les spots fragiles ne sont jamais localisés publiquement.',
                    ],
                    'close' => 'Sur un tournage, le même soin s’applique : le lieu est laissé exactement tel qu’il a été trouvé.',
                ],
            ],
            'nl' => [
                'field' => [
                    'Urbex is mijn stille zonde: verlaten plekken verkennen en documenteren, uit pure nieuwsgierigheid naar wat een gebouw bewaart zodra iedereen weg is.',
                    'Een deel is benoemd openbaar erfgoed, zoals het grondstation van Lessive, een ander deel blijft bewust naamloos. De camera is het doel, niet de trofee: ik maak foto’s, niets anders.',
                ],
                'transfer' => 'een vervallen structuur lezen op wat veilig is, licht vinden in een dode ruimte, en een plek documenteren zonder ze te verstoren.',
                'where' => 'Verlaten structuren en openbare erfgoedsites. Kwetsbare plekken blijven bewust naamloos, gedeeld op aanvraag, zodat ze wat langer kwetsbaar blijven.',
                'safety' => [
                    'lead' => 'De urbexregel komt eerst: neem niets, breek niets, laat niets achter dan voetsporen. Een plek overleeft je bezoek alleen als je ze zo behandelt.',
                    'nots' => [
                        'Geen geforceerde toegang, geen inbraak.',
                        'Niets genomen, niets verplaatst, niets beschadigd.',
                        'Kwetsbare plekken worden nooit publiek gelokaliseerd.',
                    ],
                    'close' => 'Op een opname geldt dezelfde zorg: de plek wordt precies achtergelaten zoals ze werd gevonden.',
                ],
            ],
            'de' => [
                'field' => [
                    'Urbex ist meine heimliche Leidenschaft: verlassene Orte erkunden und dokumentieren, aus purer Neugier, was ein Gebäude bewahrt, sobald alle fort sind.',
                    'Ein Teil ist benanntes öffentliches Erbe, wie die Erdefunkstelle Lessive, ein anderer bleibt bewusst namenlos. Die Kamera ist das Ziel, nicht die Trophäe: Ich mache Fotos, sonst nichts.',
                ],
                'transfer' => 'eine verfallene Struktur darauf lesen, was sicher ist, Licht in einem toten Raum finden und einen Ort dokumentieren, ohne ihn zu stören.',
                'where' => 'Verlassene Strukturen und öffentliche Erbe-Sites. Fragile Orte bleiben bewusst namenlos, auf Anfrage geteilt, damit sie ein wenig länger fragil bleiben.',
                'safety' => [
                    'lead' => 'Die Urbex-Regel kommt zuerst: nimm nichts, brich nichts, hinterlasse nichts als Fußspuren. Ein Ort überlebt deinen Besuch nur, wenn du ihn so behandelst.',
                    'nots' => [
                        'Kein gewaltsames Eindringen, kein Einbruch.',
                        'Nichts genommen, nichts bewegt, nichts beschädigt.',
                        'Fragile Spots werden nie öffentlich verortet.',
                    ],
                    'close' => 'Bei einem Dreh gilt dieselbe Sorgfalt: Der Ort wird genau so verlassen, wie er vorgefunden wurde.',
                ],
            ],
        ],
        'vtt' => [
            'en' => [
                'field' => [
                    'Mountain biking is the ground-level counterpart to the rest: trails ridden and descended for the sheer flow of it.',
                    'Confident rather than expert, I ride the region’s trails to know them by feel, which is its own kind of scouting.',
                ],
                'transfer' => 'knowing a trail network from the saddle, judging a descent, and covering ground a car cannot.',
                'where' => 'Regional trails and forest paths, ridden in the seasons that suit them.',
                'safety' => [
                    'lead' => 'Ridden with a helmet and within the limit of the trail and the light.',
                    'nots' => [
                        'Nothing ridden beyond the line of sight.',
                        'No trail cut or widened.',
                        'Right of way to walkers, always.',
                    ],
                    'close' => 'On location the same reading of the ground plans the approach.',
                ],
            ],
            'fr' => [
                'field' => [
                    'Le VTT est le pendant au ras du sol du reste : des sentiers parcourus et descendus pour le pur plaisir du flow.',
                    'Confirmé plutôt qu’expert, je roule les sentiers de la région pour les connaître au feeling, ce qui est une forme de repérage en soi.',
                ],
                'transfer' => 'connaître un réseau de sentiers depuis la selle, juger une descente, et couvrir un terrain qu’une voiture ne peut pas.',
                'where' => 'Les sentiers régionaux et les chemins forestiers, roulés aux saisons qui s’y prêtent.',
                'safety' => [
                    'lead' => 'Roulé avec un casque et dans la limite du sentier et de la lumière.',
                    'nots' => [
                        'Rien de roulé au-delà de la ligne de vue.',
                        'Aucun sentier coupé ni élargi.',
                        'La priorité aux marcheurs, toujours.',
                    ],
                    'close' => 'Sur place, la même lecture du terrain planifie l’approche.',
                ],
            ],
            'nl' => [
                'field' => [
                    'Mountainbiken is de tegenhanger op grondniveau van de rest: paden verkend en afgedaald voor het pure plezier van de flow.',
                    'Eerder ervaren dan expert, ik rij de paden van de regio om ze op gevoel te kennen, wat op zich een vorm van verkenning is.',
                ],
                'transfer' => 'een padennetwerk kennen vanuit het zadel, een afdaling inschatten, en terrein bestrijken dat een auto niet kan.',
                'where' => 'Regionale paden en bospaden, gereden in de seizoenen die zich ertoe lenen.',
                'safety' => [
                    'lead' => 'Gereden met een helm en binnen de grens van het pad en het licht.',
                    'nots' => [
                        'Niets gereden voorbij de zichtlijn.',
                        'Geen pad afgesneden of verbreed.',
                        'Voorrang aan wandelaars, altijd.',
                    ],
                    'close' => 'Op locatie plant dezelfde terreinlezing de nadering.',
                ],
            ],
            'de' => [
                'field' => [
                    'Mountainbiking ist das bodennahe Gegenstück zum Rest: Trails befahren und abgefahren für die pure Freude am Flow.',
                    'Eher versiert als Experte, fahre ich die Trails der Region, um sie nach Gefühl zu kennen, was für sich schon eine Art Erkundung ist.',
                ],
                'transfer' => 'ein Trail-Netz aus dem Sattel kennen, eine Abfahrt einschätzen und Gelände abdecken, das ein Auto nicht schafft.',
                'where' => 'Regionale Trails und Waldwege, gefahren in den Jahreszeiten, die sich dafür eignen.',
                'safety' => [
                    'lead' => 'Gefahren mit Helm und in den Grenzen von Trail und Licht.',
                    'nots' => [
                        'Nichts über die Sichtlinie hinaus gefahren.',
                        'Kein Trail abgekürzt oder verbreitert.',
                        'Vorrang für Wanderer, immer.',
                    ],
                    'close' => 'Vor Ort plant dieselbe Geländelesung die Anfahrt.',
                ],
            ],
        ],
    ];

    /**
     * Resolve a canonical id by matching $slug against any locale's slug; null (a 404) when no
     * discipline owns it.
     */
    public static function resolveId(string $slug): ?string
    {
        if ($slug === '') {
            return null;
        }

        foreach (self::DISCIPLINES as $id => $discipline) {
            foreach ($discipline['slugs'] as $localeSlug) {
                if ($localeSlug === $slug) {
                    return $id;
                }
            }
        }

        return null;
    }

    /**
     * All canonical ids, in the fixed display order.
     *
     * @return list<string>
     */
    public static function ids(): array
    {
        return array_keys(self::DISCIPLINES);
    }

    public static function has(string $id): bool
    {
        return isset(self::DISCIPLINES[$id]);
    }

    /**
     * True while a discipline is held back from indexing: the controller emits `noindex` and
     * SitemapController omits it.
     */
    public static function isHeld(string $id): bool
    {
        return in_array($id, self::HELD_NOINDEX, true);
    }

    /**
     * Canonical ids that are live (indexable), in display order.
     *
     * @return list<string>
     */
    public static function published(): array
    {
        return array_values(array_filter(self::ids(), static fn(string $id): bool => !self::isHeld($id)));
    }

    /** The fixed "NN" index for a discipline (01..06). */
    public static function index(string $id): string
    {
        return self::DISCIPLINES[$id]['index'];
    }

    /** Localized display name for a discipline (falls back to English). */
    public static function name(string $id, string $locale): string
    {
        $names = self::DISCIPLINES[$id]['names'];

        return $names[$locale] ?? $names[self::FALLBACK_LOCALE];
    }

    /** Localized URL slug for a discipline in a given locale (falls back to English). */
    public static function slug(string $id, string $locale): string
    {
        $slugs = self::DISCIPLINES[$id]['slugs'];

        return $slugs[$locale] ?? $slugs[self::FALLBACK_LOCALE];
    }

    /**
     * Localized one-line definition (falls back to English), exposed for build tooling that has no
     * translator; viewModel() owns the runtime view.
     */
    public static function def(string $id, string $locale): string
    {
        $def = self::DISCIPLINES[$id]['def'];

        return $def[$locale] ?? $def[self::FALLBACK_LOCALE];
    }

    /**
     * The localized view model of one discipline page, keeping data shaping out of the controller and
     * template.
     *
     * @return array{
     *     id: string, index: string, name: string, def: string, meta: string,
     *     safetyLead: bool,
     *     field: array{0: string, 1: string}, transfer: string, where: string,
     *     safety: array{lead: string, nots: array{0: string, 1: string, 2: string}, close: string},
     *     facts: list<array{k: string, v: string, unit: ?string, note: ?string}>
     * }
     */
    public static function viewModel(TranslatorInterface $t, string $id, string $locale): array
    {
        $name = self::name($id, $locale);
        $narr = self::NARRATIVES[$id][$locale] ?? self::NARRATIVES[$id][self::FALLBACK_LOCALE];

        return [
            'id' => $id,
            'index' => self::DISCIPLINES[$id]['index'],
            'name' => $name,
            'def' => self::DISCIPLINES[$id]['def'][$locale] ?? self::DISCIPLINES[$id]['def'][self::FALLBACK_LOCALE],
            'meta' => sprintf($t->translate('disciplines.meta'), $name),
            'safetyLead' => self::DISCIPLINES[$id]['safetyLead'],
            'field' => $narr['field'],
            'transfer' => $narr['transfer'],
            'where' => $narr['where'],
            'safety' => $narr['safety'],
            'facts' => self::facts($t, $id),
        ];
    }

    /**
     * The localized fact band: only facts with a `value` render, and an empty result makes the template
     * omit the band entirely.
     *
     * @return list<array{k: string, v: string, unit: ?string, note: ?string}>
     */
    private static function facts(TranslatorInterface $t, string $id): array
    {
        $out = [];

        foreach (self::DISCIPLINES[$id]['facts'] as $fact) {
            $row = self::fact($t, $fact);
            if ($row !== null) {
                $out[] = $row;
            }
        }

        return $out;
    }

    /**
     * One fact row, or null while its value is unset. Typed on the schema rather than on the current
     * data, so a row renders as soon as a value is filled in.
     *
     * @param array{label: string, value: ?string, unit: ?string, note: ?string} $fact
     *
     * @return ?array{k: string, v: string, unit: ?string, note: ?string}
     */
    private static function fact(TranslatorInterface $t, array $fact): ?array
    {
        if ($fact['value'] === null) {
            return null;
        }

        return [
            'k' => $t->translate($fact['label']),
            'v' => $fact['value'],
            'unit' => $fact['unit'] !== null ? $t->translate($fact['unit']) : null,
            'note' => $fact['note'] !== null ? $t->translate($fact['note']) : null,
        ];
    }
}
