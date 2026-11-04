<?php

declare(strict_types=1);

// Discipline detail pages: only the chrome shared by the six disciplines (labels, kickers, safety frame,
// services bridge, empty field log, photo captions). Name, definition and facts live in
// App\Support\Disciplines; the fact band renders nothing until real figures are supplied.
return [
    // %s = the localized discipline name (App\Support\Disciplines::viewModel).
    'meta' => '%s, pratiqué et documenté en Wallonie. Terrain, cadre de pratique, et ce que la discipline apporte à vos repérages et à vos images d’action.',

    // Hero + section kickers (mono, uppercased by the theme).
    'kicker_world' => 'exploration',
    'kicker_discipline' => 'discipline',
    'kicker_of' => 'de',
    'sec_field_kick' => 'terrain',
    'sec_practice_kick' => 'pratique',
    'sec_bridge_kick' => 'productions',
    'sec_log_kick' => 'carnet',
    'sec_others_kick' => 'disciplines',

    // 01 · On the field. Heading + transfer label are chrome; the lived account
    // (field prose + transfer line) is per-discipline in App\Support\Disciplines.
    'field_h2' => 'Sur le terrain',
    'field_transfer_label' => 'Ce que la discipline apprend :',

    // 02 · Where and how + the safety frame.
    'practice_h2' => 'Où et comment',
    'where_spots_note' => 'Les types de spots et les notes d’accès sont listés sur la carte des locations, pas ici.',
    'where_locations_cta' => 'Ouvrir la carte des locations',

    // Safety frame · factual, responsible, never dramatised, never glorified. The
    // kicker is chrome; lead, the three "nots" and the close are per-discipline in
    // App\Support\Disciplines (each discipline's specific safety points).
    'frame_kick' => 'cadre //',

    // 03 · Bridge to the explore services. Generic, no figures.
    'bridge_h2' => 'Ce que ça apporte à vos productions',
    'bridge_intro' => 'Pratiquer ces terrains, c’est ce qui rend le travail de repérage fiable : savoir où poser une caméra, par où faire passer un athlète, et ce qui est réaliste avant d’engager une équipe.',
    'bridge_a' => 'Repérage de décors et de lieux : spots qualifiés, accès et contraintes documentés.',
    'bridge_b' => 'Photo et vidéo d’action : prises depuis l’intérieur du mouvement, sur terrain difficile.',
    'bridge_c' => 'Support terrain et sécurité : logistique d’approche, sécurité de plateau en environnement non aménagé.',
    'bridge_cta' => 'Parler d’un projet',

    // 04 · Field log. Two states drawn; the empty one shows for now.
    'log_h2' => 'Carnet de terrain',
    'log_intro' => 'Entrées courtes et datées, ajoutées quand il y a quelque chose à dire. La section peut vivre vide.',
    'log_state_label' => 'état // zéro entrée',
    'log_empty' => 'première entrée en cours d’écriture // le carnet se remplit au rythme du terrain.',

    // 05 · The five other terrains.
    'others_h2' => 'Les cinq autres terrains',
    'others_more_locations' => 'les locations plottées',
    'others_more_gear' => 'le matériel de terrain',

    // Photo placeholders (real photos swap in later at the same geometry).
    'photo_frame' => 'photo // à ajouter',
    'photo_credit' => 'photo Lenny Obez',
    'photo_cap' => 'cliché à venir',

    // ARIA labels.
    'facts_aria' => 'Faits',
    'field_photos_aria' => 'Photos de terrain',
    'frame_aria' => 'Cadre de pratique',
    'others_aria' => 'Autres disciplines',

    // Fact-band labels (rendered only once a real value is filled in).
    'fact_years' => 'pratique',
    'fact_years_unit' => 'ans',
    'fact_years_note' => 'en continu',
    'fact_terrain' => 'terrain',
    'fact_terrain_note' => 'Wallonie',
    'fact_spots' => 'spots documentés',
    'fact_spots_note' => 'avec notes d’accès',
];
