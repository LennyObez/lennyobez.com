<?php

declare(strict_types=1);

// Discipline detail pages: only the chrome shared by the six disciplines (labels, kickers, safety frame,
// services bridge, empty field log, photo captions). Name, definition and facts live in
// App\Support\Disciplines; the fact band renders nothing until real figures are supplied.
return [
    // %s = the localized discipline name (App\Support\Disciplines::viewModel).
    'meta' => '%s, praktiziert und dokumentiert in Wallonien. Gelände, Rahmen der Praxis, und was die Disziplin Ihren Motivsuchen und Actionaufnahmen bringt.',

    // Hero + section kickers (mono, uppercased by the theme).
    'kicker_world' => 'erkunden',
    'kicker_discipline' => 'Disziplin',
    'kicker_of' => 'von',
    'sec_field_kick' => 'gelände',
    'sec_practice_kick' => 'praxis',
    'sec_bridge_kick' => 'produktionen',
    'sec_log_kick' => 'tagebuch',
    'sec_others_kick' => 'disziplinen',

    // 01 · On the field. Heading + transfer label are chrome; the lived account
    // (field prose + transfer line) is per-discipline in App\Support\Disciplines.
    'field_h2' => 'Im Gelände',
    'field_transfer_label' => 'Was die Disziplin lehrt:',

    // 02 · Where and how + the safety frame.
    'practice_h2' => 'Wo und wie',
    'where_spots_note' => 'Die Spot-Typen und die Zugangsnotizen stehen auf der Standortkarte, nicht hier.',
    'where_locations_cta' => 'Die Standortkarte öffnen',

    // Safety frame · factual, responsible, never dramatised, never glorified. The
    // kicker is chrome; lead, the three "nots" and the close are per-discipline in
    // App\Support\Disciplines (each discipline's specific safety points).
    'frame_kick' => 'rahmen //',

    // 03 · Bridge to the explore services. Generic, no figures.
    'bridge_h2' => 'Was es Ihren Produktionen bringt',
    'bridge_intro' => 'Diese Gelände zu praktizieren, macht die Standortarbeit verlässlich: zu wissen, wo eine Kamera steht, wo ein Athlet durchkommt, und was realistisch ist, bevor ein Team gebucht wird.',
    'bridge_a' => 'Kulissen- und Standortsuche: qualifizierte Spots, Zugang und Auflagen dokumentiert.',
    'bridge_b' => 'Actionfoto und -video: aus der Bewegung heraus aufgenommen, auf schwierigem Gelände.',
    'bridge_c' => 'Geländeunterstützung und Sicherheit: Anfahrtslogistik, Set-Sicherheit in unerschlossenen Umgebungen.',
    'bridge_cta' => 'Ein Projekt besprechen',

    // 04 · Field log. Two states drawn; the empty one shows for now.
    'log_h2' => 'Feldtagebuch',
    'log_intro' => 'Kurze, datierte Einträge, hinzugefügt, wenn es etwas zu sagen gibt. Der Abschnitt darf leer bleiben.',
    'log_state_label' => 'zustand // null einträge',
    'log_empty' => 'erster Eintrag in Arbeit // das Tagebuch füllt sich im Takt des Geländes.',

    // 05 · The five other terrains.
    'others_h2' => 'Die fünf anderen Gelände',
    'others_more_locations' => 'die geplotteten Standorte',
    'others_more_gear' => 'die Geländeausrüstung',

    // Photo placeholders (real photos swap in later at the same geometry).
    'photo_frame' => 'foto // hinzuzufügen',
    'photo_credit' => 'foto Lenny Obez',
    'photo_cap' => 'aufnahme folgt',

    // ARIA labels.
    'facts_aria' => 'Fakten',
    'field_photos_aria' => 'Geländefotos',
    'frame_aria' => 'Rahmen der Praxis',
    'others_aria' => 'Andere Disziplinen',

    // Fact-band labels (rendered only once a real value is filled in).
    'fact_years' => 'praxis',
    'fact_years_unit' => 'J.',
    'fact_years_note' => 'durchgehend',
    'fact_terrain' => 'gelände',
    'fact_terrain_note' => 'Wallonien',
    'fact_spots' => 'dokumentierte spots',
    'fact_spots_note' => 'mit zugangsnotizen',
];
